<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use File;
use Session;

class DocsController extends BaseController
{
	public function index(Request $request, $version = 10) {
		return view('docs.layout', array(
			'version' => $version,
		));
	}

    public function login(Request $request) {
	    if (md5($request->input('password')) == env('DOCS_ACCESS_PASS')) {
            Session::put('docs_access', true);

            return redirect(route('docs_api_version'));
        }

        if (md5($request->input('password')) == env('DOCS_SALES_ACCESS_PASS')) {
            Session::put('docs_access', true);
            Session::put('docs_sales_access', true);

            return redirect(route('docs_api_version'));
        }

        if (md5($request->input('password')) == env('DOCS_PHARMACY_ACCESS_PASS')) {
            Session::put('docs_access', true);
            Session::put('docs_pharmacy_access', true);

            return redirect(route('docs_api_version'));
        }

        Session::flash('invalid_pass', true);
        return redirect(route('docs_api_version'));
    }

    public function logout(Request $request) {
        Session::forget('docs_access');
        Session::forget('docs_sales_access');
        Session::forget('docs_pharmacy_access');

        return redirect(route('docs_api_version'));
    }

	public function content(Request $request, $version = 10) {
		$version = str_replace(['v', '.'], '', $version);

		if (!File::exists(resource_path('views/docs/'.$version))) {
			abort(404);
		}

		$views = [];

		foreach (File::allFiles(resource_path('views/docs/'.$version)) as $file) {
			$file = str_replace('.blade.php', '', $file->getFileName());
			$views[] = $version.'.'.$file;
		}
		natsort($views);

		return view('docs.index', array(
			'views' => $views,
			'version' => $version,
		));
	}
}
