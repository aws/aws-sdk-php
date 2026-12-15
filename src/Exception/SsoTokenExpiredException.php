<?php
namespace Aws\Exception;

/**
 * Raised when the cached SSO token has expired and could not be refreshed,
 * either because it lacks the refresh token or client registration, or
 * because the refresh attempt failed.
 *
 * Extends {@see TokenException} so existing callers that catch TokenException
 * continue to handle it.
 */
class SsoTokenExpiredException extends TokenException {}
