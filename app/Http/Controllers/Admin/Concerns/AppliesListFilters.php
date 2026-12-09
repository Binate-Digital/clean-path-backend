<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

trait AppliesListFilters
{
    protected function perPage(Request $request, int $default = 25): int
    {
        return max(10, min(100, (int) $request->input('per_page', $default)));
    }

    /**
     * @param  list<string>  $columns
     */
    protected function applySearch(Builder $query, Request $request, array $columns): void
    {
        $q = trim((string) $request->input('q', ''));
        if ($q === '' || $columns === []) {
            return;
        }

        // Escape LIKE wildcards so user input cannot broaden the match unexpectedly.
        $like = '%'.addcslashes($q, '%_\\').'%';

        $query->where(function (Builder $inner) use ($like, $columns) {
            foreach ($columns as $column) {
                // Column names come only from hard-coded controller allow-lists (never request input).
                $inner->orWhere($column, 'like', $like);
            }
        });
    }

    protected function applyExactFilter(Builder $query, Request $request, string $param, ?string $column = null): void
    {
        $column ??= $param;
        $value = $request->input($param);

        if ($value === null || $value === '' || $value === 'all') {
            return;
        }

        $query->where($column, $value);
    }

    protected function applyBoolFilter(Builder $query, Request $request, string $param, ?string $column = null): void
    {
        $column ??= $param;
        $value = $request->input($param);

        if ($value === null || $value === '' || $value === 'all') {
            return;
        }

        $query->where($column, filter_var($value, FILTER_VALIDATE_BOOLEAN));
    }

    /**
     * @param  list<string>  $allowed
     */
    protected function applySort(
        Builder $query,
        Request $request,
        array $allowed,
        string $default = 'id',
        string $defaultDir = 'desc'
    ): void {
        $sort = (string) $request->input('sort', $default);
        if (! in_array($sort, $allowed, true)) {
            $sort = $default;
        }

        $dir = strtolower((string) $request->input('direction', $defaultDir)) === 'asc' ? 'asc' : 'desc';
        // $sort is restricted to the hard-coded $allowed list above (SQL injection safe).
        $query->orderBy($sort, $dir);
    }

    /**
     * @param  array<string, mixed>  $extra
     * @return array<string, mixed>
     */
    protected function listQueryState(Request $request, array $extra = []): array
    {
        return array_merge([
            'q' => trim((string) $request->input('q', '')),
            'sort' => $request->input('sort'),
            'direction' => $request->input('direction'),
            'per_page' => $this->perPage($request),
        ], $extra);
    }
}
