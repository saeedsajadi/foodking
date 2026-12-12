<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContactStatus;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContactMessageController extends Controller
{
    public function index(Request $request)
    {
        $query = ContactMessage::query()->with(['category', 'product', 'assignee']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($request->input('read') === 'unread') {
            $query->unread();
        }
        if ($request->input('read') === 'read') {
            $query->whereNotNull('read_at');
        }
        if ($search = trim((string) $request->input('q'))) {
            $query->where(fn ($q) => $q
                ->where('reference', 'like', "%{$search}%")
                ->orWhere('full_name', 'like', "%{$search}%")
                ->orWhere('company', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('product_name', 'like', "%{$search}%"));
        }

        $messages = $query->latest()->paginate(25)->withQueryString();

        return view('admin.messages.index', [
            'messages' => $messages,
            'statuses' => ContactStatus::cases(),
        ]);
    }

    public function show(ContactMessage $message)
    {
        if ($message->read_at === null) {
            $message->forceFill(['read_at' => now()])->save();
            AuditLog::record('message_read', $message, 'Read contact message '.$message->reference);
        }

        $message->load(['notes.user', 'assignee', 'category', 'product']);
        $staff = User::query()->whereIn('role', ['super_admin', 'sales'])->orderBy('name')->get();

        return view('admin.messages.show', [
            'message' => $message,
            'statuses' => ContactStatus::cases(),
            'staff' => $staff,
        ]);
    }

    public function update(Request $request, ContactMessage $message)
    {
        $this->authorize('manage-messages');
        $statuses = array_map(fn (ContactStatus $s) => $s->value, ContactStatus::cases());

        $data = $request->validate([
            'status' => ['required', Rule::in($statuses)],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'last_contacted_at' => ['nullable', 'date'],
        ]);

        $message->update([
            ...$data,
            'last_contacted_at' => $data['last_contacted_at'] ? Carbon::parse($data['last_contacted_at']) : null,
        ]);
        AuditLog::record('updated', $message, 'Updated contact message '.$message->reference);

        return back()->with('status', 'Message updated.');
    }

    public function markAllRead()
    {
        $this->authorize('manage-messages');
        ContactMessage::query()->unread()->update(['read_at' => now()]);
        AuditLog::record('updated', null, 'Marked all contact messages as read');

        return back()->with('status', 'All messages marked as read.');
    }

    public function destroy(ContactMessage $message)
    {
        $this->authorize('manage-users');
        $message->delete();
        AuditLog::record('deleted', $message, 'Deleted contact message '.$message->reference);

        return redirect()->route('admin.messages.index')->with('status', 'Message deleted.');
    }

    public function export(Request $request): StreamedResponse
    {
        $this->authorize('manage-messages');

        $query = ContactMessage::query()->latest();
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($request->input('read') === 'unread') {
            $query->unread();
        }

        AuditLog::record('exported', null, 'Exported contact messages');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Reference', 'Received', 'Name', 'Company', 'Email', 'Country', 'Interest', 'Product', 'Volume', 'Status', 'Message']);
            $query->chunk(200, function ($messages) use ($out) {
                foreach ($messages as $message) {
                    fputcsv($out, [
                        $message->reference,
                        $message->created_at?->toDateTimeString(),
                        $message->full_name,
                        $message->company,
                        $message->email,
                        $message->destination_country,
                        $message->product_interest,
                        $message->product_name,
                        $message->estimated_volume,
                        $message->status?->value,
                        $message->message,
                    ]);
                }
            });
            fclose($out);
        }, 'contact-messages-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
