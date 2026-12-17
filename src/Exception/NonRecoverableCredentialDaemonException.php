<?php
namespace Aws\Exception;

/**
 * A {@see CredentialDaemonException} that a later refresh would not fix, such
 * as REAUTH_REQUIRED. Create it with {@see CredentialDaemonException::fromCode()}.
 *
 * {@see \Aws\Credentials\CredentialProvider::memoize()} raises it at once,
 * without the refresh backoff, and raises it again for a few seconds without
 * calling the credential daemon.
 */
class NonRecoverableCredentialDaemonException extends CredentialDaemonException implements
    NonRecoverableCredentialsExceptionInterface
{
}
