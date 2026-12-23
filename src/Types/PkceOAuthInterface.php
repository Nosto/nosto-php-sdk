<?php
/**
 * Copyright (c) 2026, Nosto Solutions Ltd
 * All rights reserved.
 */

namespace Nosto\Types;

/**
 * OAuth metadata for an authorization-code flow protected with PKCE.
 */
interface PkceOAuthInterface extends OAuthInterface
{
    /**
     * The high-entropy verifier generated for this authorization transaction.
     *
     * @return string
     */
    public function getCodeVerifier();

    /**
     * The opaque value that binds the authorization response to its request.
     *
     * @return string
     */
    public function getState();
}
