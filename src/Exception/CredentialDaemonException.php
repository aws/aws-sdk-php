<?php
namespace Aws\Exception;

/**
 * Raised by {@see \Aws\Credentials\CredentialDaemonProvider} when a profile
 * that uses a credential daemon cannot get credentials from it.
 *
 * The error code can be read with {@see getErrorCode()} and is one of the
 * constants of this class.
 */
class CredentialDaemonException extends CredentialsException
{
    const NOT_RUNNING = 'NOT_RUNNING';
    const REAUTH_REQUIRED = 'REAUTH_REQUIRED';
    const CREDENTIAL_NOT_FOUND = 'CREDENTIAL_NOT_FOUND';
    const REQUEST_REJECTED = 'REQUEST_REJECTED';
    const UNSUPPORTED_MATERIAL = 'UNSUPPORTED_MATERIAL';
    const PROTOCOL_ERROR = 'PROTOCOL_ERROR';
    const INVALID_CONFIG = 'INVALID_CONFIG';
    const UNSUPPORTED_PLATFORM = 'UNSUPPORTED_PLATFORM';

    /**
     * Codes that need customer action, such as signing in again or updating
     * the SDK, so a later refresh would fail the same way.
     */
    const NON_RECOVERABLE_CODES = [
        self::REAUTH_REQUIRED,
        self::CREDENTIAL_NOT_FOUND,
        self::UNSUPPORTED_MATERIAL,
        self::INVALID_CONFIG,
        self::UNSUPPORTED_PLATFORM,
    ];

    /** @var string */
    private $errorCode;

    /**
     * Use {@see fromCode()} instead, which gives the non-recoverable class
     * for a code in NON_RECOVERABLE_CODES.
     *
     * @param string          $message
     * @param string          $errorCode One of the constants of this class.
     * @param \Throwable|null $previous
     */
    public function __construct(
        string $message,
        string $errorCode,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, 0, $previous);
        $this->errorCode = $errorCode;
    }

    /**
     * Creates the error for a code. A code in NON_RECOVERABLE_CODES gives a
     * {@see NonRecoverableCredentialDaemonException}, which
     * {@see \Aws\Credentials\CredentialProvider::memoize()} raises without
     * retrying. Other codes are recoverable: memoize() keeps any cached
     * credentials and retries after a backoff.
     *
     * @param string          $message
     * @param string          $errorCode One of the constants of this class.
     * @param \Throwable|null $previous
     *
     * @return CredentialDaemonException
     */
    public static function fromCode(
        string $message,
        string $errorCode,
        ?\Throwable $previous = null
    ): CredentialDaemonException
    {
        return in_array($errorCode, self::NON_RECOVERABLE_CODES, true)
            ? new NonRecoverableCredentialDaemonException($message, $errorCode, $previous)
            : new self($message, $errorCode, $previous);
    }

    /**
     * Returns the error code, one of the constants of this class.
     *
     * @return string
     */
    public function getErrorCode(): string
    {
        return $this->errorCode;
    }
}
