<?php

namespace App\Exceptions;

use Symfony\Component\HttpKernel\Exception\HttpException;

final class ExamUnavailableException extends HttpException
{
    public function __construct(
        public readonly string $title,
        public readonly string $description,
    ) {
        parent::__construct(403, $description);
    }
}
