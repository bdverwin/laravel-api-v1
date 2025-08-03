<?php

namespace App\Enums;

enum ApiErrorCode: string
{
    case VALIDATION = 'VALIDATION_ERROR';
    case BAD_REQUEST = 'BAD_REQUEST_ERROR';
}
