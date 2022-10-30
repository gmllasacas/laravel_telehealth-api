<?php

namespace App\Models;

use Auth;

class AuditLog extends BaseModel
{
    protected $table = 'audit_logs';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id', 'type', 'log_data',
    ];

    protected $visible = [
        'id', 'type', 'log_data', 'created_at', 'updated_at'
    ];

    const TYPE_PRODUCT_EDIT = 'product_edit';
    const TYPE_PATIENT_SIGNIN = 'patient_signin';
    const TYPE_IMPERSONATE = 'impersonate';
    const TYPE_CREATE_ORDER = 'create_order';
    const TYPE_FAILED_ORDER = 'failed_order';
    const TYPE_FAILED_VAL_ORDER = 'failed_validation_order';
    const TYPE_CREATE_PRESCRIPTION = 'create_prescription';
    const TYPE_FAILED_PRESCRIPTION = 'failed_prescription';
    const TYPE_FAILED_VAL_PRESCRIPTION = 'failed_validation_prescription';

    public function getLogDataAttribute($value)
    {
        return json_decode($value, true);
    }

    public function setLogDataAttribute($value)
    {
        $this->attributes['log_data'] = isJson($value) ? $value : json_encode($value);
    }

    public function user()
    {
        return $this->belongsTo(User::class, "user_id");
    }

    public function getData()
    {
        $data = $this->toArray();

        $data['user'] = $this->user ? $this->user->getProfile() : null;

        return $data;
    }

    public static function createLog($type, array $data, $user_id = null)
    {
        $log = new AuditLog();
        $log->user_id = Auth::user() ? Auth::user()->id : null;
        if (Auth::user()) {
            if (Auth::user()->impersonate_by) {
                $log->user_id = Auth::user()->impersonate_by;
                $data['impersonate_user_id'] = Auth::user()->id;
            } else {
                $log->user_id = Auth::user()->id;
            }
        } elseif ($user_id) {
            $log->user_id = $user_id;
        }

        $log->type = $type;
        $log->log_data = $data;
        $log->save();
    }

    public static function buildProductData(Product $item)
    {
        $changed = [
            'id' => $item->id,
            'data' => [],
        ];
        foreach ($item->getAttributes() as $attr => $val) {
            if ($item->isDirty($attr)) {
                $changed['data'][$attr] = [
                    'current' => $item->getOriginal($attr),
                    'new' => $val
                ];
            }
        }

        return $changed;
    }

    public static function buildOrderData(Order $order)
    {
        $data = [
            'order_id' => $order->id,
            'order_type' => $order->rx_type ? 'Rx' : 'OTC',
            'renew' => $order->rx_renew ? 1 : 0,
            'refill' => $order->refill ? 1 : 0,
            'prescription_id' => $order->prescription_id,
        ];

        return $data;
    }

    public static function buildPrescriptionData(Prescription $prescription, $active)
    {
        $data = [
            'active_raw' => $active,
            'active' => $prescription->active ? 1 : 0,
            'patient_id' => $prescription->patient_id,
            'patient_medvantx_id' => $prescription->patient_medvantx_id,
            'quantity_written' => $prescription->quantity_written,
            'quantity_remaining' => $prescription->quantity_remaining,
            'refills' => $prescription->refills,
            'date_expires' => $prescription->date_expires,
            'ndc' => $prescription->ndc,
            'doctor_npi' => $prescription->doctor_npi,
            'available_to_refill' => $prescription->available_to_refill ? 1 : 0,
            'medvantx_id' => $prescription->medvantx_id,
        ];

        return $data;
    }

    public static function getTypes($string = false)
    {
        $tmp = [
            self::TYPE_PRODUCT_EDIT, self::TYPE_PATIENT_SIGNIN,
            self::TYPE_IMPERSONATE, self::TYPE_CREATE_ORDER,
            self::TYPE_FAILED_ORDER, self::TYPE_CREATE_PRESCRIPTION,
            self::TYPE_FAILED_PRESCRIPTION
        ];

        return $string ? implode(',', $tmp) : $tmp;
    }

    public static function search($filters, $limit, $offset)
    {
        $date_from = isset($filters['date_from']) ? $filters['date_from'] . ' 00:00:00' : null;
        $date_to = isset($filters['date_to']) ? $filters['date_to'] . ' 23:59:59' : null;
        $sort_by = isset($filters['sort_by']) ? strtolower($filters['sort_by']) : null;
        $sort_order = isset($filters['sort_order']) && strtolower($filters['sort_order']) == 'asc' ? 'asc' : 'desc';

        $query = self::query();

        if (isset($filters['user_id']) && $filters['user_id']) {
            $query->where('user_id', $filters['user_id']);
        }

        if (isset($filters['type']) && $filters['type']) {
            $query->where('type', $filters['type']);
        }

        if ($date_from) {
            $query->where('created_at', '>=', $date_from);
        }

        if ($date_to) {
            $query->where('created_at', '<=', $date_to);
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
