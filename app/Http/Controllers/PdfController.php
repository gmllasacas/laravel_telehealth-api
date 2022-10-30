<?php

namespace App\Http\Controllers;

use function GuzzleHttp\Psr7\build_query;
use Illuminate\Http\Request;
use mikehaertl\wkhtmlto\Pdf;
use Str;
use Storage;

class PdfController extends ApiController
{
	public function generate(Request $request) {
		$input = $request->input();
		$rules = array(
			'pages' => 'array|required',
			'pages.*.route' => 'url|required',
			'pages.*.params' => 'array',
			'params' => 'array',
		);

		if ($this->validateRequest($input, $rules)) {
			try {
				$options = [
					'dpi' => 144,
					'orientation' => 'Landscape',
					'viewport-size' => '1366×768',
				];

				$page_options = [
				];
				$pdf = new Pdf($options);
				$pdf->binary = config('app.wkhtmltopdf');

				foreach ($input['pages'] as $page) {
					$params = [];
					$url = $page['route'];

					if (isset($page['params'])) {
						foreach ($page['params'] as $p) {
							$params[$p] = isset($input['params'][$p]) ? $input['params'][$p] : '';
						}
						$params = build_query($params);

						if (strpos($url, '?') === false) {
							$url .= '?'.$params;
						} else {
							$url .= '&'.$params;
						}
					}

					$pdf->addPage($url, $page_options);
				}

				$storage = storage_path('app/public');
				$name = date('YmdHis-').Str::random(5).'.pdf';

				$content = $pdf->toString();
				if (!$content) {
					throw new \Exception($pdf->getError());
				}
				Storage::disk('azure')->put($name, $content);

				$file_url = Storage::disk('azure')->url($name);
			} catch (\Exception $e) {
				return $this->returnError($e->getMessage(), $this->status_bad_request);
			}

			return $this->returnSuccess(['file_url' => $file_url], $this->status_success);
		} else {
			$errors = $this->validationErrors();
			return $this->returnError($errors, $this->status_bad_request);
		}
	}
}
