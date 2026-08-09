<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class AppointmentConflictException extends Exception
{
        public function render(): JsonResponse
    {
        return response()->json([
            'message'=> $this->getMessage()
        ],409);
    }
}
