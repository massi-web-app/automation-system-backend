<?php

namespace Modules\User\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Modules\User\Repositories\UserRepository;


class AuthService
{
    public function __construct(
        protected UserRepository $userRepository,
    ) {}

    public function authenticate(string $personalCode, string $password)
    {
        $user = $this->userRepository->findByPersonalCode($personalCode);

        if (is_null($user)) return null;

        return $this->isValidPassword($password,  $user->password) ?
            $user :
            null;
    }

    private function isValidPassword(string $password, string $userPass)
    {
        return (Hash::check($password, $userPass));
    }
}
