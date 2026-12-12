<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\MovesSortOrder;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\TradeTerm;
use Illuminate\Http\Request;

class TradeTermController extends Controller
{
    use MovesSortOrder;

    public function create()
    {
        return view('admin.wholesale.term-form', ['term' => new TradeTerm]);
    }

    public function store(Request $request)
    {
        $this->authorize('manage-content');
        $data = $request->validate([
            'label' => ['required', 'string', 'max:60'],
            'value' => ['required', 'string', 'max:160'],
        ]);
        $term = TradeTerm::query()->create([
            'label' => $data['label'],
            'value' => $data['value'],
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $this->nextSortOrder(TradeTerm::class),
        ]);
        AuditLog::record('created', $term, 'Created trade term');

        return redirect()->route('admin.wholesale.edit')->with('status', 'Trade term added.');
    }

    public function edit(TradeTerm $term)
    {
        return view('admin.wholesale.term-form', compact('term'));
    }

    public function update(Request $request, TradeTerm $term)
    {
        $this->authorize('manage-content');
        $data = $request->validate([
            'label' => ['required', 'string', 'max:60'],
            'value' => ['required', 'string', 'max:160'],
        ]);
        $term->update([...$data, 'is_active' => $request->boolean('is_active')]);
        AuditLog::record('updated', $term, 'Updated trade term');

        return redirect()->route('admin.wholesale.edit')->with('status', 'Trade term updated.');
    }

    public function destroy(TradeTerm $term)
    {
        $this->authorize('manage-content');
        $term->delete();
        AuditLog::record('deleted', $term, 'Deleted trade term');

        return redirect()->route('admin.wholesale.edit')->with('status', 'Trade term deleted.');
    }

    public function move(Request $request, TradeTerm $term)
    {
        $this->authorize('manage-content');
        $this->moveRecord($term, $request->route('direction', 'up'));

        return redirect()->route('admin.wholesale.edit')->with('status', 'Trade term order updated.');
    }
}
