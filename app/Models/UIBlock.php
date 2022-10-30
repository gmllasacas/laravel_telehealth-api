<?php

namespace App\Models;

use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Uuid;

class UIBlock extends BaseModel
{
	use Uuid;
	protected $keyType = 'string';
	public $incrementing = false;
	protected $guarded = [];

	protected $table = 'ui_blocks';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'block_group_id', 'attributes', 'order', 'status',
    ];

	protected $visible = [
		'id', 'block_group_id', 'attributes', 'order', 'status', 'created_at', 'updated_at'
	];

	public static function getByGroupAndId($group_id, $id) {
		$query = self::query()
			->where('block_group_id', $group_id)
			->where('id', $id)
			->first();

		return $query;
	}

	public static function getAllByGroup($group_id) {
		$query = self::query()
			->where('block_group_id', $group_id)
            ->orderBy('order', 'ASC')
			->get();

		return $query;
	}

	public static function getByProductIdAndType($id, $type) {
        $q = self::select('ui_blocks.*')
            ->leftJoin('site_product_mapping as sp', 'sp.site_id', '=', 'ui_blocks.block_group_id')
            ->where('sp.product_id', $id)
            ->where('ui_blocks.attributes', 'LIKE', '%"type":"'.$type.'"%')
            ->first();

        return $q;
    }
}
