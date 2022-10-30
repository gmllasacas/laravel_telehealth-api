<?php

namespace App\Models;
use Storage;

class DemoMedia extends BaseModel
{
	protected $table = 'demo_medias';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'file_name',
    ];

	protected $visible = [
		'id', 'file_name', 'created_at', 'updated_at'
	];

	public function getNameAttribute()
    {
        return str_replace(['.jpg', '.jpeg', '.png'], '', $this->file_name);
    }

	public function getData()
    {
		$disk = 'azure_demo';

		$data = $this->toArray();
		$data['file_name'] = $this->name;
		$data['url'] = Storage::disk($disk)->url($this->file_name);

		return $data;
	}

	public static function search($term)
    {
        $q = self::query();

        if ($term) {
            $q->where('file_name', 'LIKE', '%'.$term.'%');
        }

        return $q->get();
    }
}
