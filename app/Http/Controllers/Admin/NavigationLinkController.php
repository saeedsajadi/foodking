<?php

namespace App\Http\Controllers\Admin;

use App\Enums\NavigationLocation;
use App\Http\Controllers\Admin\Concerns\MovesSortOrder;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\NavigationLink;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NavigationLinkController extends Controller
{
    use MovesSortOrder;

    public function index()
    {
        $links = NavigationLink::query()->orderBy('location')->orderBy('sort_order')->orderBy('id')->paginate(50);

        return view('admin.navigation.index', compact('links'));
    }

    public function create()
    {
        return view('admin.navigation.form', [
            'link' => new NavigationLink(['location' => NavigationLocation::Header]),
            'locations' => NavigationLocation::cases(),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('manage-navigation');
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['open_in_new_tab'] = $request->boolean('open_in_new_tab');
        $data['sort_order'] = $this->nextSortOrder(NavigationLink::class);

        $link = NavigationLink::query()->create($data);
        AuditLog::record('created', $link, 'Created navigation link');

        return redirect()->route('admin.navigation.index')->with('status', 'Link created.');
    }

    public function edit(NavigationLink $navigation)
    {
        return view('admin.navigation.form', [
            'link' => $navigation,
            'locations' => NavigationLocation::cases(),
        ]);
    }

    public function update(Request $request, NavigationLink $navigation)
    {
        $this->authorize('manage-navigation');
        $data = $this->validated($request, $navigation);
        $data['is_active'] = $request->boolean('is_active');
        $data['open_in_new_tab'] = $request->boolean('open_in_new_tab');
        $navigation->update($data);
        AuditLog::record('updated', $navigation, 'Updated navigation link');

        return redirect()->route('admin.navigation.index')->with('status', 'Link updated.');
    }

    public function destroy(NavigationLink $navigation)
    {
        $this->authorize('manage-navigation');
        $navigation->delete();
        AuditLog::record('deleted', $navigation, 'Deleted navigation link');

        return redirect()->route('admin.navigation.index')->with('status', 'Link deleted.');
    }

    public function move(Request $request, NavigationLink $navigation)
    {
        $this->authorize('manage-navigation');
        $this->moveRecord($navigation, $request->route('direction', 'up'));

        return redirect()->route('admin.navigation.index')->with('status', 'Link order updated.');
    }

    protected function validated(Request $request, ?NavigationLink $link = null): array
    {
        $locations = array_map(fn (NavigationLocation $l) => $l->value, NavigationLocation::cases());

        return $request->validate([
            'location' => ['required', Rule::in($locations)],
            'label' => ['required', 'string', 'max:60'],
            'href' => ['required', 'string', 'max:2048', function ($attribute, $value, $fail) {
                if (! str_starts_with($value, '#') && ! str_starts_with($value, 'https://') && ! str_starts_with($value, 'http://')) {
                    $fail('Use a section anchor (#story) or a full http(s) URL.');
                }
            }],
        ]);
    }
}
