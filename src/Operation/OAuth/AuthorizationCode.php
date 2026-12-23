<?php
/**
 * Copyright (c) 2020, Nosto Solutions Ltd
 * All rights reserved.
 *
 * Redistribution and use in source and binary forms, with or without modification,
 * are permitted provided that the following conditions are met:
 *
 * 1. Redistributions of source code must retain the above copyright notice,
 * this list of conditions and the following disclaimer.
 *
 * 2. Redistributions in binary form must reproduce the above copyright notice,
 * this list of conditions and the following disclaimer in the documentation
 * and/or other materials provided with the distribution.
 *
 * 3. Neither the name of the copyright holder nor the names of its contributors
 * may be used to endorse or promote products derived from this software without
 * specific prior written permission.
 *
 * THIS SOFTWARE IS PROVIDED BY THE COPYRIGHT HOLDERS AND CONTRIBUTORS "AS IS" AND
 * ANY EXPRESS OR IMPLIED WARRANTIES, INCLUDING, BUT NOT LIMITED TO, THE IMPLIED
 * WARRANTIES OF MERCHANTABILITY AND FITNESS FOR A PARTICULAR PURPOSE ARE
 * DISCLAIMED. IN NO EVENT SHALL THE COPYRIGHT HOLDER OR CONTRIBUTORS BE LIABLE FOR
 * ANY DIRECT, INDIRECT, INCIDENTAL, SPECIAL, EXEMPLARY, OR CONSEQUENTIAL DAMAGES
 * (INCLUDING, BUT NOT LIMITED TO, PROCUREMENT OF SUBSTITUTE GOODS OR SERVICES;
 * LOSS OF USE, DATA, OR PROFITS; OR BUSINESS INTERRUPTION) HOWEVER CAUSED AND ON
 * ANY THEORY OF LIABILITY, WHETHER IN CONTRACT, STRICT LIABILITY, OR TORT
 * (INCLUDING NEGLIGENCE OR OTHERWISE) ARISING IN ANY WAY OUT OF THE USE OF THIS
 * SOFTWARE, EVEN IF ADVISED OF THE POSSIBILITY OF SUCH DAMAGE.
 *
 * @author Nosto Solutions Ltd <contact@nosto.com>
 * @copyright 2020 Nosto Solutions Ltd
 * @license http://opensource.org/licenses/BSD-3-Clause BSD 3-Clause
 *
 */

namespace Nosto\Operation\OAuth;

use Nosto\Nosto;
use Nosto\NostoException;
use Nosto\Model\NostoOAuthToken;
use Nosto\Request\Http\HttpRequest;
use Nosto\Types\OAuthInterface;
use Nosto\Types\PkceOAuthInterface;
use Nosto\Operation\AbstractOperation;
use Nosto\Result\Api\JsonResultHandler;

/**
 * Helper class for doing OAuth2 authorization with Nosto.
 * The client implements the 'Authorization Code' grant type.
 */
class AuthorizationCode extends AbstractOperation
{
    // phpcs:ignore Generic.Files.LineLength.TooLong
    const PATH_TOKEN = '/token?code={cod}&client_id={cid}&client_secret={sec}&redirect_uri={uri}&grant_type=authorization_code';
    // phpcs:ignore Generic.Files.LineLength.TooLong
    const PATH_TOKEN_PKCE = self::PATH_TOKEN . '&code_verifier={ver}';

    /**
     * @var string the client id the identify this application to the oauth2 server.
     */
    private $clientId;

    /**
     * @var string the client secret the identify this application to the oauth2 server.
     */
    private $clientSecret;

    /**
     * @var string the redirect url that will be used by the oauth2 server when authenticating the client.
     */
    private $redirectUrl;

    /**
     * @var string the language ISO code used for localization on the oauth2 server.
     */
    private $languageIsoCode;

    /**
     * @var array list of scopes to request access for during "PATH_AUTH" request.
     */
    private $scopes;

    /** @var string|null */
    private $codeVerifier;

    /**
     * @param OAuthInterface $metaData
     */
    public function __construct(OAuthInterface $metaData)
    {
        $this->scopes = $metaData->getScopes();
        $this->clientId = $metaData->getClientId();
        $this->clientSecret = $metaData->getClientSecret();
        $this->redirectUrl = $metaData->getRedirectUrl();
        $this->languageIsoCode = $metaData->getLanguageIsoCode();
        if ($metaData instanceof PkceOAuthInterface) {
            $this->codeVerifier = $metaData->getCodeVerifier();
        }
    }

    /**
     * Authenticates the application with the given code to receive an access token.
     *
     * @param string $code code sent by the authorization server to exchange for an access token.
     * @return NostoOAuthToken
     * @throws NostoException
     */
    public function authenticate($code)
    {
        if (empty($code)) {
            throw new NostoException('Invalid authentication token');
        }

        $request = $this->initRequest(null, null, null, false);
        $replaceParams = [
            '{cid}' => $this->clientId,
            '{sec}' => $this->clientSecret,
            '{uri}' => $this->redirectUrl,
            '{cod}' => $code
        ];
        $path = self::PATH_TOKEN;
        if ($this->codeVerifier !== null) {
            $path = self::PATH_TOKEN_PKCE;
            $replaceParams['{ver}'] = $this->codeVerifier;
        }
        $request->setUrl(Nosto::getOAuthBaseUrl() . $path);
        $request->setReplaceParams($replaceParams);
        $response = $request->get();
        $result = $request->getResultHandler()->parse($response);

        if (empty($result['access_token'])) {
            throw new NostoException('No "access_token" returned after authenticating with code');
        }
        if (empty($result['merchant_name'])) {
            throw new NostoException('No "merchant_name" returned after authenticating with code');
        }

        return NostoOAuthToken::create($result);
    }

    /**
     * @inheritdoc
     */
    protected function getRequestType()
    {
        return new HttpRequest();
    }

    /**
     * @inheritdoc
     */
    protected function getContentType()
    {
        return self::CONTENT_TYPE_APPLICATION_JSON;
    }

    /**
     * @inheritdoc
     */
    protected function getPath()
    {
        return self::PATH_TOKEN;
    }

    /**
     * @inheritdoc
     */
    protected function getResultHandler()
    {
        return new JsonResultHandler();
    }
}
