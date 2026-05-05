<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\MemberResource;
use App\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DueSummaryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $perPage = (int) ($validated['per_page'] ?? 10);

        $members = Member::query()
            ->with(['deposits' => fn ($query) => $query->whereBetween('month', [1, 12])])
            ->when($validated['search'] ?? null, function ($query, string $search) {
                $term = '%'.trim($search).'%';
                $query->where(function ($q) use ($term) {
                    $q->where('full_name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('nid', 'like', $term);
                });
            })
            ->orderBy('full_name')
            ->paginate($perPage);

        $data = $members->getCollection()->map(function (Member $member) {
            $summary = $member->dueSummary(null, $member->deposits);

            return [
                'member' => new MemberResource($member),
                'due_total' => (float) $summary['total'],
                'due_months_count' => count($summary['months']),
            ];
        })->values();

        return response()->json([
            'data' => $data,
            'meta' => [
                'current_page' => $members->currentPage(),
                'last_page' => $members->lastPage(),
                'per_page' => $members->perPage(),
                'total' => $members->total(),
            ],
        ]);
    }
}
