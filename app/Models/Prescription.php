<?php

namespace App\Models;

use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Uuid;
use DB;

class Prescription extends BaseModel
{
    use Uuid;

    protected $keyType = 'string';
    public $incrementing = false;
    protected $guarded = [];

    protected $table = 'prescriptions';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'active', 'patient_id', 'product_id', 'limbo_id', 'quantity_written',
        'quantity_remaining', 'dose',
        'instructions', 'refills', 'script_number',
        'date_expires', 'date_filled', 'date_refill_after',
        'doctor_npi', 'ndc', 'available_to_refill', 'days_supply', 'medvantx_id',
    ];

    protected $visible = [
        'id', 'active', 'patient_id', 'product_id', 'limbo_id', 'quantity_written',
        'quantity_remaining', 'dose',
        'instructions', 'refills', 'script_number',
        'date_expires', 'date_filled', 'date_refill_after',
        'doctor_npi', 'ndc', 'available_to_refill', 'days_supply', 'medvantx_id',
        'created_at', 'updated_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function limboList()
    {
        return $this->belongsTo(LimboList::class, 'limbo_id');
    }

    public static function filter($filters)
    {
        $query = self::query();

        if (isset($filters['patient_id']) && $filters['patient_id']) {
            $query->where('patient_id', $filters['patient_id']);
        }

//        if (isset($filters['product_ids']) && $filters['product_ids']) {
//            $query->whereIn('product_id', $filters['product_ids']);
//        }

        return $query->get();
    }

    public function getData()
    {
        $data = $this->toArray();
//        $data['doctor_name'] = $this->doctor ? $this->doctor->first_name.' '.$this->doctor->last_name : null;
//        $data['product'] = $this->product ? $this->product->getData() : null;
        $data['renew_enabled'] = (int) Prescription::checkRenewEnabled($this->id);

        $orders = Order::getBy('prescription_id', $this->id);
        $data['order_ids'] = [];
        foreach ($orders as $order) {
            $data['order_ids'][] = $order->id;
        }

        return $data;
    }

    public static function getSummary($filters)
    {
        $query = Prescription::select('prescriptions.id')
            ->leftJoin('orders as o', 'o.prescription_id', '=', 'prescriptions.id');

        if (isset($filters['tenant_id'])) {
            $query->where('o.tenant_id', $filters['tenant_id']);
        }

        if (isset($filters['start_date'])) {
            $query->where('prescriptions.created_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('prescriptions.created_at', '<=', $filters['end_date']);
        }

        $total_rx_count = $query->get();
        $new_rx_count = $query->where('o.rx_renew', 0)->get();
        $renew_rx_count = $query->where('o.rx_renew', 1)->get();

        $tmp = [
            'tenant_id' => $filters['tenant_id'],
            'total_rx_count' => count($total_rx_count),
            'new_rx_count' => count($new_rx_count),
            'renew_rx_count' => count($renew_rx_count),
            'start_date' => $filters['start_date'],
            'end_date' => $filters['end_date'],
        ];

        return $tmp;
    }

    public static function checkRenewEnabled($id)
    {
        $date = date('Y-m-d');

        $query = self::query()
            ->select('prescriptions.id')
            ->leftjoin('orders as o', function ($join) {
                $join->on('o.prescription_id', '=', 'prescriptions.id')
                    ->on('o.rx_renew', '=', DB::raw(1));
            })
            ->where('prescriptions.id', $id)
            ->where('prescriptions.date_expires', '<', $date)
            ->where('prescriptions.quantity_remaining', '>', 0)
            ->whereNull('o.id')
            ->first();

        return (bool)$query;
    }

    public static function setPatientByLimbo($limbo_id, $patient_id)
    {
        Prescription::query()
            ->where('limbo_id', $limbo_id)
            ->update(['patient_id' => $patient_id, 'limbo_id' => null]);
    }
}
