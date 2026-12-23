<?php
/**
 * Copyright (c) 2026, Nosto Solutions Ltd
 * All rights reserved.
 */

namespace Nosto;

use Nosto\Types\PkceOAuthInterface;

/**
 * OAuth metadata for an authorization-code flow protected with PKCE.
 */
class PkceOAuth extends OAuth implements PkceOAuthInterface
{
    /** @var string */
    private $codeVerifier;

    /** @var string */
    private $state;

    /**
     * @inheritdoc
     */
    public function getCodeVerifier()
    {
        return $this->codeVerifier;
    }

    /**
     * @param string $codeVerifier
     * @return void
     */
    public function setCodeVerifier($codeVerifier)
    {
        $this->codeVerifier = $codeVerifier;
    }

    /**
     * @inheritdoc
     */
    public function getState()
    {
        return $this->state;
    }

    /**
     * @param string $state
     * @return void
     */
    public function setState($state)
    {
        $this->state = $state;
    }
}
