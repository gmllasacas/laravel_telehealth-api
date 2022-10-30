<?php

namespace App\Models;

class Order extends BaseModel
{
	protected $table = 'orders';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'order_number', 'order_amount', 'shipping_amount', 'user_id', 'email', 'first_name', 'cc_last4',
		'shipping_address_id', 'billing_address_id', 'tenant_id', 'status',
		'easyship_shipment_id', 'tracking_number', 'min_delivery_time', 'max_delivery_time',
        'prescription_id', 'refill', 'rx_renew', 'rx_type', 'doctor_npi', 'pharmacy_name', 'pharmacy_address_1',
        'pharmacy_address_2', 'pharmacy_city', 'pharmacy_state', 'pharmacy_zipcode',
        'pharmacy_phone', 'medvantx_id', 'medvantx_shipping_id', 'assessment_id', 'encounter_id',
    ];

	protected $visible = [
		'order_number', 'order_amount', 'shipping_amount', 'user_id', 'email', 'first_name', 'cc_last4',
		'shipping_address_id', 'billing_address_id', 'tenant_id', 'status',
		'easyship_shipment_id', 'tracking_number', 'min_delivery_time', 'max_delivery_time',
        'prescription_id', 'refill', 'rx_renew', 'rx_type', 'doctor_npi', 'pharmacy_name', 'pharmacy_address_1',
        'pharmacy_address_2', 'pharmacy_city', 'pharmacy_state', 'pharmacy_zipcode',
        'pharmacy_phone', 'medvantx_id', 'medvantx_shipping_id', 'assessment_id', 'encounter_id', 'created_at', 'updated_at'
	];

	public function line_items(){
		return $this->hasMany("App\Models\OrderLineItem", 'order_id');
	}

	public function payment(){
		return $this->hasOne("App\Models\Payment", 'order_id');
	}

    public function prescription(){
        return $this->belongsTo(Prescription::class, 'prescription_id');
    }

    public function shipping_address(){
        return $this->belongsTo(Address::class, 'shipping_address_id');
    }

    public function billing_address(){
        return $this->belongsTo(Address::class, 'billing_address_id');
    }

    public function tenant(){
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function patient(){
        return $this->belongsTo(Patient::class, 'user_id');
    }

    public function shipping_method(){
        return $this->belongsTo(ShippingMethod::class, 'medvantx_shipping_id');
    }

	const STATUS_PENDING = 'pending';
	const STATUS_SHIPPED = 'shipped';
	const STATUS_RECEIVED = 'orderreceived';

    const RX_TYPE_NORMAL = 'rx_normal';
	const RX_TYPE_REQUEST = 'rx_request';
    const RX_TYPE_TRANSFER = 'rx_transfer';
    const RX_TYPE_TELEHEALTH = 'telehealth';

	public function getData() {
		$data = $this->toArray();
		$data['tenant_name'] = $this->tenant ? $this->tenant->name : null;
		$data['line_items'] = [];
		foreach ($this->line_items as $item) {
			$data['line_items'][] = $item->getData();
		}
		$data['prescription'] = $this->prescription ? $this->prescription->getData() : null;

		return $data;
	}

	public function getMdvType() {
	    $map = [
            self::RX_TYPE_REQUEST => 'RX_REQUEST',
            self::RX_TYPE_TRANSFER => 'RX_TRANSFER',
            self::RX_TYPE_TELEHEALTH => 'TELEHEALTH',
        ];

	    if (isset($map[$this->rx_type])) {
            return $map[$this->rx_type];
        }

        if ($this->refill) {
            return 'RX_REFILL';
        }

        if ($this->rx_renew) {
            return 'RX_RENEW';
        }

        return null;
    }

    public static function mapMdvTypes($type) {
        $map = [
            'RX_REQUEST' => self::RX_TYPE_REQUEST,
            'RX_TRANSFER' => self::RX_TYPE_TRANSFER,
            'RX_REFILL' => self::RX_TYPE_NORMAL,
            'RX_RENEW' => self::RX_TYPE_NORMAL,
        ];

        if (isset($map[$type])) {
            return $map[$type];
        }

        return null;
    }

	public static function getRXTypes($string = false) {
        $tmp = [
            self::RX_TYPE_NORMAL, self::RX_TYPE_REQUEST, self::RX_TYPE_TRANSFER,
            self::RX_TYPE_TELEHEALTH,
        ];

        return $string ? implode(',', $tmp) : $tmp;
    }

	public static function generateOrderNumber($is_rx = false) {
	    $prefix = $is_rx ? 'rx-' : 'otc-';

		$last = self::query()
            ->where('order_number', 'LIKE', $prefix.'%')
			->orderBy('id', 'DESC')
			->first();

		$number = 10000;
		if ($last) {
			$number = (int) str_replace($prefix, '', $last->order_number);
			$number++;
		}

		return $prefix.$number;
	}

	public static function updateGuestToPatient($email, $fields) {
		self::query()
			->where('email', $email)
			->whereNull('user_id')
			->update($fields);
	}

    public static function filter($filters) {
        $query = self::select('orders.*')
            ->leftJoin('order_line_items as ol', 'ol.order_id', '=', 'orders.id');

        if (isset($filters['user_id']) && $filters['user_id']) {
            $query->where('orders.user_id', $filters['user_id']);
        }

        if (isset($filters['product_ids']) && $filters['product_ids']) {
            $query->whereIn('ol.product_id', $filters['product_ids']);
        }

        $query->groupBy('orders.id');

        return $query->get();
    }

    public static function getSummary($filters) {
        $query = self::select('orders.id');

        if (isset($filters['tenant_id'])) {
            $query->where('orders.tenant_id', $filters['tenant_id']);
        }

        if (isset($filters['start_date'])) {
            $query->where('orders.created_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('orders.created_at', '<=', $filters['end_date']);
        }

        $total_count = $query->get();
        $new_count = $query->where('orders.refill', 0)->get();
        $refill_count = $query->where('orders.refill', 1)->get();

        $tmp = [
            'tenant_id' => $filters['tenant_id'],
            'total_orders' => count($total_count),
            'refill_order_count' => count($refill_count),
            'new_order_count' => count($new_count),
            'start_date' => $filters['start_date'],
            'end_date' => $filters['end_date'],
        ];

        return $tmp;
    }

    public static function isFirstForUser($user_id) {
        $q = self::query()
            ->where('user_id', $user_id)
            ->first();

        return $q ? false : true;
    }

    public function getTrackingLink() {
	    if (!$this->rx_type) {
            return 'https://www.trackmyshipment.co/shipment-tracking/'.$this->tracking_number;
        } elseif ($this->shipping_method) {
            if (strpos($this->shipping_method->shipping_vendor, 'UPS') !== false) {
                return 'https://www.ups.com/track?tracknum=' . $this->tracking_number;
            } elseif (strpos($this->shipping_method->shipping_vendor, 'USPS') !== false) {
                return 'https://tools.usps.com/go/TrackConfirmAction?tRef=fullpage&tLabels=' . $this->tracking_number;
            }
        }

        return '';
    }

    public function checkReviveNDCList() {
        $list = ['67877-455-90'];

        foreach ($this->line_items as $item) {
            if (in_array($item->product_ndc, $list)) {
                return true;
            }
        }

        return false;
    }
}
