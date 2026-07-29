<?php

namespace Tests\Unit\Auth\Flow;

use App\Auth\Flow\LogoutUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->flow = new LogoutUser();
});

it('logs out a user successfully', function () {
    Auth::shouldReceive('user')->once()->andReturn(null);
    Auth::shouldReceive('logout')->once();
    Session::shouldReceive('invalidate')->once();
    Session::shouldReceive('regenerateToken')->once();

    $result = $this->flow->execute();

    expect($result->success())->toBeTrue();
});
