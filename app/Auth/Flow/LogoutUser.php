<?php

namespace App\Auth\Flow;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

final class LogoutUser
{
    public function execute(): FlowResult
    {
        $user = Auth::user();

        Auth::logout();
        Session::invalidate();
        Session::regenerateToken();

        return FlowResult::ok($user);
    }
}
