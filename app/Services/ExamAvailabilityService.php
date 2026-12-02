<?php

namespace App\Services;

use App\Models\TrainingSession;

class ExamAvailabilityService
{
    public const REASON_NOT_REQUIRED = 'not_required';

    public const REASON_NOT_ENABLED = 'not_enabled';

    public const REASON_NOT_STARTED = 'not_started';

    public const REASON_EXPIRED = 'expired';

    public function unavailableReason(TrainingSession $session): ?string
    {
        if (! $session->require_exam) {
            return self::REASON_NOT_REQUIRED;
        }

        if (! $session->exam_enabled) {
            return self::REASON_NOT_ENABLED;
        }

        if ($session->scheduled_at?->isFuture()) {
            return self::REASON_NOT_STARTED;
        }

        if ($session->exam_expires_at?->lessThanOrEqualTo(now())) {
            return self::REASON_EXPIRED;
        }

        return null;
    }

    /**
     * @return array{title: string, description: string}
     */
    public function details(string $reason, TrainingSession $session): array
    {
        return match ($reason) {
            self::REASON_NOT_REQUIRED => [
                'title' => 'Esta programación no requiere evaluación',
                'description' => 'No necesitas realizar un examen para esta capacitación.',
            ],
            self::REASON_NOT_ENABLED => [
                'title' => 'La evaluación aún no está habilitada',
                'description' => 'El administrador de capacitación todavía no ha habilitado el examen. Intenta nuevamente cuando te lo indiquen.',
            ],
            self::REASON_NOT_STARTED => [
                'title' => 'La evaluación todavía no está disponible',
                'description' => 'Podrás realizarla a partir del '.$this->formattedDate($session->scheduled_at).'.',
            ],
            self::REASON_EXPIRED => [
                'title' => 'El plazo de la evaluación ya finalizó',
                'description' => 'El horario para realizar la evaluación venció el '.$this->formattedDate($session->exam_expires_at).'. Ya no es posible enviar respuestas.',
            ],
        };
    }

    public function message(string $reason, TrainingSession $session): string
    {
        return $this->details($reason, $session)['description'];
    }

    private function formattedDate($date): string
    {
        return $date?->translatedFormat('d/m/Y \a \l\a\s H:i') ?? 'horario configurado';
    }
}
