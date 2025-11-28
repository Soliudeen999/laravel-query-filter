<?php

declare(strict_types=1);

namespace Soliudeen999\QueryFilter\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InvalidQueryParameter extends Exception
{
    protected int $statusCode;

    public function __construct(
        string $message = 'Invalid Query Param Value',
        int $statusCode = Response::HTTP_BAD_REQUEST
    ) {
        parent::__construct($message);
        $this->statusCode = $statusCode;
    }

    public function render(Request $request): Response|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'error'   => 'invalid_query_parameter',
                'message' => $this->getMessage(),
                'status'  => $this->statusCode,
            ], $this->statusCode);
        }

        return response($this->getMessage(), $this->statusCode);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
}
