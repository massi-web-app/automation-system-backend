<?php

namespace Modules\Product\Services\FormSessionService;

use Illuminate\Database\Eloquent\Model;
use Modules\Product\Models\FormSession;
use Modules\Product\Repositories\FormSessionRepository;

class FormSessionService
{

    public function __construct(protected FormSessionRepository $formSessionRepository)
    {

    }

    public function save(string $sessionId, string $formType, string $currentStep, array $data): void
    {

        $this->formSessionRepository->updateOrCreate(
            ['session_id' => $sessionId, 'form_type' => $formType],
            ['current_step' => $currentStep, 'data' => $data, 'expires_at' => now()->addHours(24)]
        );
    }

    public function find(string $sessionId, string $formType): ?Model
    {
        return $this->formSessionRepository->where('session_id', $sessionId)
            ->where('form_type', $formType)
            ->where('expires_at', '>', now())
            ->first();
    }

    public function delete(string $sessionId, string $formType): void
    {
        $resultDelete = $this->formSessionRepository->where('session_id', $sessionId)
            ->where('form_type', $formType)->firstOrFail();

        $resultDelete->delete();
    }

    public function cleanup(): int
    {
        return $this->formSessionRepository->deleteWhere('expires_at', '<', now());
    }
}
