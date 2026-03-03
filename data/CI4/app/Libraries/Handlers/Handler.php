<?php

namespace App\Libraries\Handlers;

use CodeIgniter\HTTP\RedirectResponse;

interface Handler
{
    public function setNext(Handler $next): Handler;

    public function handle(array $data): ?RedirectResponse;
}
