<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\DeletionRequest;
use App\Models\User;
use App\Services\DeletionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Antrean permintaan hapus. Hanya admin pusat (dijaga middleware di rute). */
class DeletionRequestController extends Controller
{
    public function index(Request $request): View
    {
        $pendingPerPage = in_array((int) $request->input('pending_per_page'), [10, 25, 50], true) ? (int) $request->input('pending_per_page') : 10;
        $historyPerPage = in_array((int) $request->input('history_per_page'), [10, 25, 50], true) ? (int) $request->input('history_per_page') : 10;

        $pending = DeletionRequest::where('status', 'pending')->orderBy('created_at')->paginate($pendingPerPage, ['*'], 'pending_page')->withQueryString();
        $history = DeletionRequest::where('status', '<>', 'pending')->orderByDesc('decided_at')->paginate($historyPerPage, ['*'], 'history_page')->withQueryString();
        $all = $pending->getCollection()->concat($history->getCollection());

        $branchNames = Branch::withTrashed()
            ->whereIn('branch_id', $all->where('entity_type', 'branch')->pluck('entity_id'))
            ->get()->mapWithKeys(fn ($b) => [$b->branch_id => $b->branch_name . ' (' . $b->branch_code . ')']);

        $userIds = $all->where('entity_type', 'branch_admin')->pluck('entity_id')
            ->merge($all->pluck('requested_by'))->merge($all->pluck('decided_by')->filter())->unique();
        $users = User::withTrashed()->whereIn('user_id', $userIds)->get()->keyBy('user_id');

        $label = function (DeletionRequest $r) use ($branchNames, $users): string {
            return $r->entity_type === 'branch'
                ? 'Cabang ' . ($branchNames[$r->entity_id] ?? '#' . $r->entity_id)
                : 'Admin cabang ' . ($users[$r->entity_id]->name ?? '#' . $r->entity_id);
        };

        return view('deletion_requests.index', [
            'pending' => $pending,
            'history' => $history,
            'users'   => $users,
            'label'   => $label,
            'meId'    => $request->user()->user_id,
        ]);
    }

    public function store(Request $request, DeletionService $service): RedirectResponse
    {
        $data = $request->validate([
            'entity_type' => ['required', 'in:branch,branch_admin'],
            'entity_id'   => ['required', 'integer', 'min:1'],
            'reason'      => ['required', 'string', 'min:5', 'max:255'],
        ]);

        $service->request($request->user(), $data['entity_type'], (int) $data['entity_id'], $data['reason']);

        return back()->with('status', 'Permintaan hapus diajukan. Menunggu persetujuan admin pusat lain.');
    }

    public function approve(Request $request, int $id, DeletionService $service): RedirectResponse
    {
        $service->decide($request->user(), DeletionRequest::findOrFail($id), true);

        return redirect()->route('deletion-requests.index')->with('status', 'Permintaan disetujui. Data dihapus.');
    }

    public function reject(Request $request, int $id, DeletionService $service): RedirectResponse
    {
        $data = $request->validate(['note' => ['nullable', 'string', 'max:255']]);
        $service->decide($request->user(), DeletionRequest::findOrFail($id), false, $data['note'] ?? null);

        return redirect()->route('deletion-requests.index')->with('status', 'Permintaan ditolak.');
    }
}
