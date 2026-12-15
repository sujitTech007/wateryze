<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Http\Request;

class EnsureUserAuthenticated extends Authenticate
{
    protected function redirectTo(Request $request): ?string
    {
        return route('login');
    }
}
