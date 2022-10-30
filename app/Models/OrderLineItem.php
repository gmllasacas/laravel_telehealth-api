<?php

namespace App\Models;

class OrderLineItem extends BaseModel
{
	protected $table = 'order_line_items';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'order_id', 'line_number', 'product_id', 'product_ndc', 'product_display_name', 'quantity', 'price',
    ];

	protected $visible = [
		'id', 'line_number', 'product_id', 'product_ndc', 'product_display_name', 'quantity', 'price', 'created_at', 'updated_at'
	];

    public function product(){
        return $this->belongsTo(Product::class, "product_id");
    }

    public function getData() {
        $data = $this->toArray();

        $data['product_name'] = $this->product ? $this->product->name : null;

        return $data;
    }
}
