<?php

namespace App\Auth;

use Illuminate\Auth\SessionGuard;
use Illuminate\Contracts\Auth\Authenticatable;

class CustomSessionGuard extends SessionGuard
{
    /**
     * Create a "remember me" cookie for the user.
     *
     * @param  \Illuminate\Contracts\Auth\Authenticatable  $user
     * @return \Symfony\Component\HttpFoundation\Cookie
     */
    protected function createRememberMeCookie(Authenticatable $user)
    {
        return $this->getCookieJar()->make(
            $this->getRecallerName(),
            $this->getRecallerValue($user),
            // Set expiration to 24 hours (1440 minutes) instead of default 5 years
            1440
        );
    }
}

