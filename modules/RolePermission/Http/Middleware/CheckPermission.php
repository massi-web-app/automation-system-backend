<?php

namespace Modules\RolePermission\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpFoundation\Response;
use Modules\Core\Interfaces\Access\AccessGatewayInterface;

class CheckPermission
{

    public function __construct(
        private AccessGatewayInterface $accessGateway
    ) {}

    public function handle(Request $request, Closure $next, string $mode, string ...$permissions): Response
    {
        $user = Auth::user();

        if ($this->isUserManagerSystem($user)) return $next($request);

        $isAllowed = match ($mode) {
            'all' => $this->accessGateway->hasAllPermission($user, $permissions),
            'any' => $this->accessGateway->hasAnyPermission($user, $permissions),
            default => throw new \InvalidArgumentException("$mode mode not exists")
        };

        return $isAllowed ?
            $next($request) :
            $this->errorResponse();
    }

    private function errorResponse(): JsonResponse
    {
        return response()
            ->json(
                ['status' => 'error', 'message' => 'Access denied.'],
                403
            );
    }

    private function isUserManagerSystem(Model $user): bool
    {
        return $user->isRoleManagerSystem();
    }
}
