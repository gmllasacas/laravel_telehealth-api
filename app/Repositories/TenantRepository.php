<?php

namespace App\Repositories;

use App\Models\Tenant;
use DB;
use Auth;
use Str;

class TenantRepository
{
    public static function listTenants($filters, $limit, $offset) {
        $sort_by = isset($filters['sort_by']) ? strtolower($filters['sort_by']) : null;
        $sort_order = isset($filters['sort_order']) && strtolower($filters['sort_order']) == 'asc' ? 'asc' : 'desc';

        $query = Tenant::query();

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->orWhere('name', 'LIKE', '%'.$filters['search'].'%')
                    ->orWhere('id', 'LIKE', '%'.$filters['search'].'%');
            });
        }

        if (isset($filters['enabled'])) {
            $query->where('enabled', $filters['enabled']);
        }

        if ($sort_by) {
            $query->orderBy($sort_by, $sort_order);
        }

        $tpl = getAPIMultipleDataTemplate();
        $tpl['total'] = $query->count();

        if ($limit) {
            $query->limit($limit)
                ->offset($offset);
        }

        $items = [];
        foreach ($query->get() as $item) {
            $items[] = $item->getData();
        }

        $tpl['offset'] = $offset;
        $tpl['limit'] = $limit;
        $tpl['items'] = $items;

        return $tpl;
    }
}
