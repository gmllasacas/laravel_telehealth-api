<?php

namespace App\Models;

class PRC extends BaseModel
{
	protected $table = 'prcs';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'site_id', 'prc_media_uri', 'requested_by_email', 'requested_by',
    ];

	protected $visible = [
		'id', 'site_id', 'prc_media_uri', 'requested_by_email', 'requested_by', 'created_at', 'updated_at'
	];

	public static function getLast($site_id, $limit = 5) {
		$query = self::query()
			->where('site_id', $site_id)
			->orderBy('updated_at', 'DESC')
			->limit($limit);

		if ($limit > 1) {
            $items = [];
            foreach ($query->get() as $item) {
                $items[] = $item->getData();
            }

            return $items;
        } else {
		    $item = $query->first();

		    return $item ? $item->getData() : null;
        }
	}
}
