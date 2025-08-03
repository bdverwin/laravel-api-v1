<?php

namespace App\Enums;

enum ResponseCategory: string
{
    case HTTP_CREATED = 201;
    case HTTP_OK = 200;
}
