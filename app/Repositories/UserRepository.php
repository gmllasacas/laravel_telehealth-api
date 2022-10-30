<?php

namespace App\Repositories;

use App\Models\User;
use App\Models\OauthClient;
use App\Models\OauthUser;
use DB;
use Auth;
use Str;

class UserRepository
{
	public static function register($data) {
		$original_pass = isset($data['password']) ? $data['password'] : null;
		$data['password'] = $original_pass ? bcrypt($original_pass) : '';

		$user = User::create($data);
		$user->save();

		$clien_id = $user->email;
		$client_secret = Str::random(40);

		$client = OauthClient::create([
				'client_id' => $clien_id,
				'client_secret' => $client_secret,
				'user_id' => $user->id,
				'redirect_uri' => '',
		]);
		$client = OauthUser::create([
				'username' => $clien_id,
				'password' => sha1($client_secret),
		]);

		return $user;
	}

	public static function checkIfLoginValid($email, $password) {
		$user = User::where('email', $email)->first();
		if (!$user) {
			return 10;
		}

		if (!$user->password) {
            return 13;
        }

		if (!password_verify($password, $user->password)) {
			return 11;
		}

        if (!$user->active) {
            return 12;
        }

		return $user;
	}

	public static function checkEmail($user, $email) {
		if ($new_user = User::getOneBy('email', $email)) {
			if ($new_user->id == $user->id) {
				return true;
			} else {
				return false;
			}
		}

		return true;
	}

    public static function listAll($filters, $limit, $offset) {
        $sort_by = isset($filters['sort_by']) ? strtolower($filters['sort_by']) : null;
        $sort_order = isset($filters['sort_order']) && strtolower($filters['sort_order']) == 'asc' ? 'asc' : 'desc';

        $query = User::query();

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->orWhere('first_name', 'LIKE', '%'.$filters['search'].'%')
                    ->orWhere('last_name', 'LIKE', '%'.$filters['search'].'%')
                    ->orWhere('email', 'LIKE', '%'.$filters['search'].'%');
            });
        }

        if (isset($filters['roles'])) {
            $query->whereIn('role', $filters['roles']);
        }

        if (isset($filters['active'])) {
            $query->where('active', $filters['active']);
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
            $items[] = $item->getProfile();
        }

        $tpl['offset'] = $offset;
        $tpl['limit'] = $limit;
        $tpl['items'] = $items;

        return $tpl;
    }

	public static function listPartners($filters, $limit, $offset) {
        $sort_by = isset($filters['sort_by']) ? strtolower($filters['sort_by']) : null;
        $sort_order = isset($filters['sort_order']) && strtolower($filters['sort_order']) == 'asc' ? 'asc' : 'desc';

        $query = User::query()
            ->whereIn('role', [User::ROLE_PARTNER_ADMIN, User::ROLE_PARTNER_USER]);

        if (isset($filters['tenant_id'])) {
            $query->where('tenant_id', $filters['tenant_id']);
        }

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->orWhere('first_name', 'LIKE', '%'.$filters['search'].'%')
                    ->orWhere('last_name', 'LIKE', '%'.$filters['search'].'%')
                    ->orWhere('email', 'LIKE', '%'.$filters['search'].'%');
            });
        }

        if (isset($filters['active'])) {
            $query->where('active', $filters['active']);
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
            $items[] = $item->getProfile();
        }

        $tpl['offset'] = $offset;
        $tpl['limit'] = $limit;
        $tpl['items'] = $items;

        return $tpl;
    }

    public static function listPatients($filters, $limit, $offset) {
        $sort_by = isset($filters['sort_by']) ? strtolower($filters['sort_by']) : null;
        $sort_order = isset($filters['sort_order']) && strtolower($filters['sort_order']) == 'asc' ? 'asc' : 'desc';

        $query = User::query()
            ->leftJoin('patients as p', 'p.id', '=', 'users.id')
            ->where('role', User::ROLE_CONSUMER);

        if (isset($filters['tenant_id'])) {
            $query->where('tenant_id', $filters['tenant_id']);
        }

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->orWhere('first_name', 'LIKE', '%'.$filters['search'].'%')
                    ->orWhere('last_name', 'LIKE', '%'.$filters['search'].'%')
                    ->orWhere('email', 'LIKE', '%'.$filters['search'].'%');
            });
        }

        if (isset($filters['active'])) {
            $query->where('active', $filters['active']);
        }

        if (isset($filters['first_name']) && $filters['first_name']) {
            $query->where('users.first_name', 'LIKE', '%'.$filters['first_name'].'%');
        }

        if (isset($filters['last_name']) && $filters['last_name']) {
            $query->where('users.last_name', 'LIKE', '%'.$filters['last_name'].'%');
        }

        if (isset($filters['date_of_birth']) && $filters['date_of_birth']) {
            $query->where('p.date_of_birth', $filters['date_of_birth']);
        }

        if (isset($filters['zip_code']) && $filters['zip_code']) {
            $query->where('p.zip_code', $filters['zip_code']);
        }

        if ($sort_by) {
            $query->orderBy('users.'.$sort_by, $sort_order);
        }

        $tpl = getAPIMultipleDataTemplate();
        $tpl['total'] = $query->count();

        if ($limit) {
            $query->limit($limit)
                ->offset($offset);
        }

        $items = [];
        foreach ($query->get() as $item) {
            $items[] = $item->getProfile();
        }

        $tpl['offset'] = $offset;
        $tpl['limit'] = $limit;
        $tpl['items'] = $items;

        return $tpl;
    }

    public static function listForLimbo($filters, $limit, $offset) {
        $sort_by = isset($filters['sort_by']) ? strtolower($filters['sort_by']) : null;
        $sort_order = isset($filters['sort_order']) && strtolower($filters['sort_order']) == 'asc' ? 'asc' : 'desc';

        $query = User::query()
            ->select('users.*')
            ->leftJoin('patients as p', 'p.id', '=', 'users.id')
            ->where(function ($q) {
                $q->orWhereNull('p.medvantx_id')
                    ->orWhere('p.is_limbo', 1);
            })
            ->whereNotNull('p.id')
            ->whereIn('users.role', [User::ROLE_CONSUMER]);

        if (isset($filters['email']) && $filters['email']) {
            $query->where('users.email', 'LIKE', '%'.$filters['email'].'%');
        }

        if (isset($filters['first_name']) && $filters['first_name']) {
            $query->where('users.first_name', 'LIKE', '%'.$filters['first_name'].'%');
        }

        if (isset($filters['last_name']) && $filters['last_name']) {
            $query->where('users.last_name', 'LIKE', '%'.$filters['last_name'].'%');
        }

        if (isset($filters['full_name']) && $filters['full_name']) {
            $expr = DB::getDriverName() === 'sqlite'
                ? "(COALESCE(users.first_name, '') || ' ' || COALESCE(users.last_name, ''))"
                : 'CONCAT_WS(" ", users.first_name, users.last_name)';
            $query->where(DB::raw($expr), 'LIKE', '%'.$filters['full_name'].'%');
        }

        if (isset($filters['date_of_birth']) && $filters['date_of_birth']) {
            $query->where('p.date_of_birth', $filters['date_of_birth']);
        }

        if (isset($filters['zip_code']) && $filters['zip_code']) {
            $query->where('p.zip_code', $filters['zip_code']);
        }

        if (isset($filters['join_date']) && $filters['join_date']) {
            $query->where('users.created_at', '>=', $filters['join_date'].' 00:00:00')
                ->where('users.created_at', '<=', $filters['join_date'].' 23:59:59');
        }

        if ($sort_by) {
            $query->orderBy($sort_by, $sort_order);
        }

        $query->groupBy('users.id');

        $tpl = getAPIMultipleDataTemplate();
        $tpl['total'] = count($query->get());

        if ($limit) {
            $query->limit($limit)
                ->offset($offset);
        }

        $items = [];
        foreach ($query->get() as $item) {
            $items[] = $item->getProfile();
        }

        $tpl['offset'] = $offset;
        $tpl['limit'] = $limit;
        $tpl['items'] = $items;

        return $tpl;
    }
}
