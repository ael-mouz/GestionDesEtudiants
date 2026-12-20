<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * Lists return a plain array, or one page when the client sends
     * `page` or `per_page` (1 to 100, default 15): { data, links, meta }.
     */
    protected function liste(Request $request, Builder $query): Collection|LengthAwarePaginator
    {
        if (! $request->hasAny(['page', 'per_page'])) {
            return $query->get();
        }

        $parPage = min(max($request->integer('per_page', 15), 1), 100);

        return $query->paginate($parPage)->withQueryString();
    }
}
