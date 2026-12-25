<?php

namespace App\Http\Controllers;

use App\Enums\GrantCategory;
use App\Enums\GrantStatus;
use App\Models\Grant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicGrantController extends Controller
{
    public function index(Request $request): View
    {
        $grants = Grant::public()
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('year'), fn ($q) => $q->where('fiscal_year', (int) $request->year))
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = '%'.mb_strtolower($request->q).'%';
                $query->where(function ($sub) use ($keyword) {
                    $sub->whereRaw('LOWER(title) LIKE ?', [$keyword])
                        ->orWhereRaw('LOWER(scheme) LIKE ?', [$keyword]);
                });
            })
            ->orderByDesc('fiscal_year')
            ->orderBy('deadline_date')
            ->paginate(9)
            ->withQueryString();

        return view('public.grants.index', [
            'grants' => $grants,
            'categories' => GrantCategory::cases(),
            'statuses' => [GrantStatus::Open, GrantStatus::Upcoming, GrantStatus::Closed],
            'years' => Grant::public()->distinct()->orderByDesc('fiscal_year')->pluck('fiscal_year'),
        ]);
    }

    public function show(Grant $grant): View
    {
        abort_if($grant->status === GrantStatus::Draft, 404);

        return view('public.grants.show', compact('grant'));
    }
}
