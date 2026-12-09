<?php

namespace App\Http\Middleware;

use Illuminate\Contracts\Cache\Factory as CacheFactory;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Session\SessionManager;
use Illuminate\Support\Facades\Date;

class StartAdminAwareSession extends StartSession
{
    public function __construct(SessionManager $manager, CacheFactory $cache)
    {
        parent::__construct($manager, fn () => $cache);
    }

    protected function getCookieExpirationDate()
    {
        $session = $this->manager->driver();

        if (! $session->has('admin_password_fingerprint') || ! $session->has('admin_remember')) {
            return parent::getCookieExpirationDate();
        }

        return $session->get('admin_remember')
            ? Date::now()->addSeconds($this->getSessionLifetimeInSeconds())
            : 0;
    }
}
