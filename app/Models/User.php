<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Auth\Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Uuid;
use Illuminate\Support\Facades\Crypt;
use Auth;

class User extends BaseModel implements AuthenticatableContract, AuthorizableContract
{
	use Notifiable, Authenticatable, Authorizable;

	use Uuid;
	protected $keyType = 'string';
	public $incrementing = false;
	protected $guarded = [];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
		'id', 'first_name', 'last_name', 'email', 'role', 'tenant_id', 'zendesk_id', 'password', 'reset_password', 'last_activity',
        'active', 'demo', 'site_url', 'verification_code',
    ];

    protected $hidden = [
        'password', 'geniemd_password', 'reset_password', 'verification_code', 'remember_token',
    ];

	protected $visible = [
		'id', 'first_name', 'last_name', 'email', 'role', 'tenant_id', 'zendesk_id', 'last_activity',
        'active', 'demo', 'site_url', 'created_at', 'updated_at',
	];

	const ROLE_SUPER_USER = 'super_user';
	const ROLE_INFRA_ADMIN = 'infra_admin';
	const ROLE_CUSTOMER_REP = 'customer_rep';
	const ROLE_CONSUMER = 'consumer';
	const ROLE_PARTNER_ADMIN = 'partner_admin';
	const ROLE_PARTNER_USER = 'partner_user';
	const ROLE_INTEGRATOR = 'integrator';

	public function oauth_client() {
		return $this->hasOne(OauthClient::class);
	}

	public function oauth_user() {
		return $this->hasOne(OauthUser::class, 'username', 'email');
	}

	public function patient() {
		return $this->hasOne(Patient::class, 'id');
	}

    public function partner() {
        return $this->hasOne(Partner::class, 'id');
    }

    public function orders() {
        return $this->hasMany(Order::class, 'user_id');
    }

    public function tenant() {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

	public static function selfRegisterRoles($string = false) {
		$arr = [
			self::ROLE_CONSUMER, self::ROLE_PARTNER_ADMIN,
		];

		return $string ? implode(',', $arr) : $arr;
	}

	public static function getRolesToCreate($role, $string = false, $get_all = false) {
		$arr = [
			self::ROLE_SUPER_USER => [
				self::ROLE_SUPER_USER, self::ROLE_INFRA_ADMIN,
				self::ROLE_CUSTOMER_REP, self::ROLE_CONSUMER,
				self::ROLE_PARTNER_ADMIN, self::ROLE_PARTNER_USER,
			],
			self::ROLE_INFRA_ADMIN => [
				self::ROLE_INFRA_ADMIN, self::ROLE_CUSTOMER_REP,
                self::ROLE_PARTNER_ADMIN, self::ROLE_PARTNER_USER,
			],
			self::ROLE_PARTNER_ADMIN => [
				self::ROLE_PARTNER_ADMIN, self::ROLE_PARTNER_USER,
			],
		];

		if ($get_all) {
			return $string ? implode(',', $arr) : $arr;
		}

		if ($role && isset($arr[$role])) {
			return $string ? implode(',', $arr[$role]) : $arr[$role];
		}

		return null;
	}

    public static function getRolesToUpdate($role, $string = false, $get_all = false) {
        $arr = [
            self::ROLE_SUPER_USER => [
                self::ROLE_SUPER_USER, self::ROLE_INFRA_ADMIN,
                self::ROLE_CUSTOMER_REP,
            ],
            self::ROLE_INFRA_ADMIN => [
                self::ROLE_INFRA_ADMIN, self::ROLE_CUSTOMER_REP,
            ],
            self::ROLE_CUSTOMER_REP => [
                self::ROLE_INFRA_ADMIN, self::ROLE_CUSTOMER_REP,
            ],
        ];

        if ($get_all) {
            return $string ? implode(',', $arr) : $arr;
        }

        if ($role && isset($arr[$role])) {
            return $string ? implode(',', $arr[$role]) : $arr[$role];
        }

        return null;
    }

	public function getProfile() {
		$data = $this->toArray();

		if ($this->role == self::ROLE_CONSUMER) {
            if (!$this->patient) {
                Patient::create(['id' => $this->id]);
                $this->refresh();
            }
			$data['profile']= $this->patient->getProfileData();
		} elseif (in_array($this->role, [self::ROLE_PARTNER_ADMIN, self::ROLE_PARTNER_USER])) {
		    if (!$this->partner) {
		        Partner::create(['id' => $this->id]);
                $this->refresh();
            }
            $data['profile']= $this->partner->getData();
        }

		return $data;
	}

	public static function mapMdvRoles($role)
    {
        $map = [
            'USER' => self::ROLE_CONSUMER,
            'TENANT_USER' => self::ROLE_PARTNER_USER,
            'TENANT_ADMIN' => self::ROLE_PARTNER_ADMIN,
            'SUPERUSER' => self::ROLE_SUPER_USER,
        ];

        return isset($map[$role]) ? $map[$role] : null;
    }

    /**
     * Return (or generate, encrypt, and persist) a per-user GenieMD password.
     */
    public function genieMDPassGenerate() {
        if (!empty($this->geniemd_password)) {
            return Crypt::decryptString($this->geniemd_password);
        }

        $generated = 'Pv1' . bin2hex(random_bytes(12));
        $this->geniemd_password = Crypt::encryptString($generated);
        $this->save();

        return $generated;
    }

    public function isAdmin() {
	    $admins = [
	        User::ROLE_SUPER_USER,
            User::ROLE_INFRA_ADMIN,
            User::ROLE_CUSTOMER_REP,
        ];

	    if (in_array($this->role, $admins)) {
            return true;
        } else {
	        return false;
        }
    }
}
