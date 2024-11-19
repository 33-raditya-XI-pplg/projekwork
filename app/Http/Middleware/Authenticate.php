<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if ($this->isPassportRoute($request)) {
            $params = $request->only(['client_id', 'redirect_uri', 'authentication_uri', 'scope', 'state', 'response_type']);
            $params = http_build_query($params);

            return route('sso-login').'?'.$params;
        }

        return $request->expectsJson() ? null : route('login');
    }

    protected function isPassportRoute(Request $request)
    {
        return $request->route() && strpos($request->route()->getName(), 'passport.') === 0;
    }
}
