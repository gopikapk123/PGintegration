<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    protected $except = [
        'orders',            // exclude /orders POST from CSRF
        'webhook/payment',   // exclude /webhook/payment POST from CSRF
    ];
}