<?php

namespace App\Models;

class Payment extends BaseModel
{
	protected $table = 'payments';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'order_id', 'cc_last4', 'cc_type', 'cc_id', 'trans_uuid', 'trans_type',
		'trans_amount', 'trans_number', 'trans_status', 'trans_description',
		'trans_record_date',
    ];

	protected $visible = [
		'id', 'order_id', 'cc_last4', 'cc_type', 'cc_id', 'trans_uuid', 'trans_type',
		'trans_amount', 'trans_number', 'trans_status', 'trans_description',
		'trans_record_date', 'created_at', 'updated_at'
	];
}
