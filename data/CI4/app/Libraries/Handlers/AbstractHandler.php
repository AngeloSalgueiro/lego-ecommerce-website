<?php

namespace App\Libraries\Handlers;

use CodeIgniter\HTTP\RedirectResponse;

abstract class AbstractHandler implements Handler
{
    private ?Handler $next;

    public final function setNext(Handler $next): Handler
    {
        $this->next = $next;
        return $next;
    }

    public function handle(array $data): ?RedirectResponse
    {
        if ($this->next) {
            return $this->next->handle($data);
        }
        return null;
    }
}
