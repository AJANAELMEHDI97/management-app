<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    /** @var array|string|null */
    protected $proxies = '*'; // trust Plesk/nginx proxy

    /** @var int */
    protected $headers = Request::HEADER_X_FORWARDED_ALL;
}
