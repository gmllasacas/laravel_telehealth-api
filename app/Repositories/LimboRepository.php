<?php

namespace App\Repositories;

use App\Models\LimboList;
use DB;
use Auth;
use Str;

class LimboRepository
{
    public static function listMatches($filters, $limit, $offset) {
        $sort_by = isset($filters['sort_by']) ? strtolower($filters['sort_by']) : null;
        $sort_order = isset($filters['sort_order']) && strtolower($filters['sort_order']) == 'asc' ? 'asc' : 'desc';

        $query = LimboList::query();

        if (isset($filters['first_name']) && $filters['first_name']) {
            $query->where('first_name', 'LIKE', '%'.$filters['first_name'].'%');
        }

        if (isset($filters['last_name']) && $filters['last_name']) {
            $query->where('last_name', 'LIKE', '%'.$filters['last_name'].'%');
        }

        if (isset($filters['date_of_birth']) && $filters['date_of_birth']) {
            $query->where('date_of_birth', $filters['date_of_birth']);
        }

        if (isset($filters['zip_code']) && $filters['zip_code']) {
            $query->where('zip_code', $filters['zip_code']);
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
