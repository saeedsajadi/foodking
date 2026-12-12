<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class InquiryNoteController extends Controller
{
    public function store(Request $request, ContactMessage $message)
    {
        $this->authorize('manage-messages');
        $data = $request->validate(['body' => ['required', 'string', 'max:4000']]);

        $message->notes()->create([
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);
        AuditLog::record('updated', $message, 'Added note to '.$message->reference);

        return back()->with('status', 'Note added.');
    }
}
