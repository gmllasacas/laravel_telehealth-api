<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class WebhookAuthenticate
{
    /**
     * Handle an incoming webhook request.
     *
     * @param Request $request
     * @param Closure $next
     *
     * @return \Illuminate\Http\JsonResponse|mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $partner_name = $request->route('partner_name');

        if (empty(Config::get('webhooks.shared_key.' . $partner_name))) {
            return response()->json(['status' => 'Error', 'statusReason' => 'Not Found'], 404);
        }

        $server_signature = hash_hmac('sha256', $request->getContent(), Config::get('webhooks.shared_key.' . $partner_name));

        $signature_header = Config::get('webhooks.signature_header', 'X-Webhook-Signature');

        if (!hash_equals($server_signature, (string) $request->header($signature_header))) {
            return response()->json(['status' => 'Error', 'statusReason' => 'Invalid Signature'], 401);
        }

        return $next($request);
	}
}
