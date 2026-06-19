<?php

namespace Modules\User\Http\Controllers\V1;

use Modules\Core\Controllers\BaseController;
use Illuminate\Http\Request;
use Modules\User\Http\Requests\User\LoginRequest;
use Modules\User\Http\Resources\User\AuthResource;
use Modules\User\Services\AuthService;
use Modules\User\Services\UserService;

class AuthController extends BaseController
{

    public function __construct(
        protected AuthService $authService,
        protected UserService $userService,
    ) {}

    public function login(LoginRequest $request)
    {

        $user = $this->authService->authenticate(
            $request->validated('username'),
            $request->validated('password'),
        );

        if (is_null($user) || $user->notActive()) {
            return $this->error('Invalid credentials', 401);
        }

        return $this->success(new AuthResource($user), 'login successfully');
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return $this->success(null, 'Logged out successfully');
    }
}
