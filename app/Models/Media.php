<?php

namespace App\Models;
use Storage;

class Media extends BaseModel
{
	protected $table = 'medias';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'tenant_id', 'url',
    ];

	protected $visible = [
		'id', 'tenant_id', 'url', 'created_at', 'updated_at'
	];

	public function getData() {
		$disk = 'azure';

		$data = $this->toArray();
		$data['url'] = Storage::disk($disk)->url($this->url);

		return $data;
	}

	public static function upload($tenant_id, $input) {
		$disk = 'azure';

		$item = new Media();
		$item->tenant_id = $tenant_id;

		$file = $input['file'];

		$filename = $tenant_id.'/'.$file->getClientOriginalName();
		Storage::disk($disk)->putFileAs('', $file, $filename);

		$item->url = $filename;

		$item->save();
		$item->refresh();

		return $item;
	}
}
