<?php

namespace App\Http\Controllers;

use App\Models\DemoMedia;
use App\Models\Media;
use App\Models\Tenant;
use Illuminate\Http\Request;
use DB;
use Crew\Unsplash;

class MediaController extends ApiController
{
	public function upload(Request $request, $tenant_id) {
		if (!Tenant::find($tenant_id)) {
			return $this->returnError('Invalid tenant Id', $this->status_bad_request);
		}

		$input = $request->input() + $request->file();
		$rules = array(
			'file' => 'required|file',
		);

		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				$item = Media::upload($tenant_id, $input);

				DB::connection()->getPdo()->commit();
			} catch (\Exception $e) {
				DB::connection()->getPdo()->rollBack();
				return $this->returnError($e->getMessage(), $this->status_bad_request);
			}

			return $this->returnSuccess($item->getData(), $this->status_success);
		} else {
			$errors = $this->validationErrors();
			return $this->returnError($errors, $this->status_bad_request);
		}
	}

	public function searchPhotosUnsplash(Request $request) {
		$input = $request->input();
		$rules = array(
			'search' => 'required|string',
			'page' => 'nullable|integer|min:1',
			'per_page' => 'nullable|integer|min:1|max:30',
			'orientation' => 'nullable|string|in:landscape,portrait,squarish',
			'collections' => 'nullable|string',
		);

		if ($this->validateRequest($input, $rules)) {
			Unsplash\HttpClient::init([
				'applicationId'	=> env('UNSPLASH_APP_ID'),
				'secret'	=> env('UNSPLASH_SECRET'),
				'utmSource' => env('UNSPLASH_APP_NAME'),
			]);

			$photos = Unsplash\Search::photos(
				$request->input('search'),
				$request->input('page', 1),
				$request->input('per_page', 10),
				$request->input('orientation'),
				$request->input('collections')
			);

			$data = [
				'total' => $photos->getTotal(),
				'totalPages' => $photos->getTotalPages(),
				'results' => $photos->getResults(),
			];

			return $this->returnSuccess($data, $this->status_success);
		} else {
			$errors = $this->validationErrors();
			return $this->returnError($errors, $this->status_bad_request);
		}
	}

	public function searchCollectionsUnsplash(Request $request) {
		$input = $request->input();
		$rules = array(
			'query' => 'required|string',
			'page' => 'nullable|integer|min:1',
			'per_page' => 'nullable|integer|min:1|max:30',
		);

		if ($this->validateRequest($input, $rules)) {
			Unsplash\HttpClient::init([
				'applicationId'	=> env('UNSPLASH_APP_ID'),
				'secret'	=> env('UNSPLASH_SECRET'),
				'utmSource' => env('UNSPLASH_APP_NAME'),
			]);

			$items = Unsplash\Search::collections(
				$request->input('query'),
				$request->input('page', 1),
				$request->input('per_page', 10)
			);

			$data = [
				'total' => $items->getTotal(),
				'totalPages' => $items->getTotalPages(),
				'results' => $items->getResults(),
			];

			return $this->returnSuccess($data, $this->status_success);
		} else {
			$errors = $this->validationErrors();
			return $this->returnError($errors, $this->status_bad_request);
		}
	}

    public function getDemoImages(Request $request) {
        $input = $request->input();
        $rules = array(
            'search' => 'nullable|string',
        );

        if ($this->validateRequest($input, $rules)) {
            $items = DemoMedia::search($request->input('search'));
            $data = [];
            foreach ($items as $item) {
                $data[] = $item->getData();
            }

            return $this->returnSuccess($data, $this->status_success);
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }
}
