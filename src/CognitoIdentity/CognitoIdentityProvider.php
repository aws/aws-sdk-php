<?php
namespace Aws\CognitoIdentity;

use Aws\Credentials\Credentials;
use Aws\Credentials\CredentialSources;
use Aws\Credentials\CredentialsUtils;
use Aws\Exception\CredentialsException;
use GuzzleHttp\Promise;

class CognitoIdentityProvider
{
    /** @var CognitoIdentityClient */
    private $client;
    /** @var string */
    private $identityPoolId;
    /** @var string|null */
    private $accountId;
    /** @var array */
    private $logins;

    public function __construct(
        $poolId,
        array $clientOptions,
        array $logins = [],
        $accountId = null
    ) {
        $this->identityPoolId = $poolId;
        $this->logins = $logins;
        $this->accountId = $accountId;
        // Timeouts the caller set in $clientOptions['http'] are kept.
        $clientOptions['http'] = CredentialsUtils::withSourceClientTimeouts(
            $clientOptions['http'] ?? []
        );
        $this->client = new CognitoIdentityClient($clientOptions + [
            'credentials' => false,
        ]);
    }

    public function __invoke()
    {
        return Promise\Coroutine::of(function () {
            $params = $this->logins ? ['Logins' => $this->logins] : [];
            $getIdParams = $params + ['IdentityPoolId' => $this->identityPoolId];
            if ($this->accountId) {
                $getIdParams['AccountId'] = $this->accountId;
            }

            $id = (yield $this->client->getId($getIdParams));
            $result = (yield $this->client->getCredentialsForIdentity([
                'IdentityId' => $id['IdentityId'],
            ] + $params));

            // Name the missing field instead of failing on a null value.
            if (!isset($result['Credentials']['Expiration'])) {
                throw new CredentialsException(
                    'Cognito GetCredentialsForIdentity response is missing '
                    . 'Credentials.Expiration'
                );
            }

            yield new Credentials(
                $result['Credentials']['AccessKeyId'],
                $result['Credentials']['SecretKey'],
                $result['Credentials']['SessionToken'],
                (int) $result['Credentials']['Expiration']->format('U'),
                null,
                CredentialSources::COGNITO_IDENTITY
            );
        });
    }

    public function updateLogin($key, $value)
    {
        $this->logins[$key] = $value;

        return $this;
    }
}
