<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Core\RecursionDetection;

use Smithy\Client\Interceptor\AbstractInterceptor;
use Smithy\Client\Interceptor\RequestContext;
use Smithy\Core\Transport\TransportRequestInterface;
use Smithy\Http\Message\HttpTransportRequest;

/**
 * Add the `X-Amzn-Trace-Id` header for Lambda recursion detection.
 *
 * `X-Amzn-Trace-Id` is the X-Ray tracing header, and Lambda uses X-Ray
 * tracing headers to detect recursive loops. The header is added when
 * `AWS_LAMBDA_FUNCTION_NAME` and `_X_AMZN_TRACE_ID` both have a value and
 * the request does not already carry it.
 *
 * It runs in `modifyBeforeRetryLoop`, before signing. Each retry attempt
 * sends the same value. The SigV4 signer leaves the header unsigned.
 *
 * Both variables are read for each operation call, not at client
 * construction, because the trace ID changes with each invocation of
 * a function and one client can serve many invocations.
 */
final class RecursionDetectionInterceptor extends AbstractInterceptor
{
    public const HEADER = 'X-Amzn-Trace-Id';

    public const FUNCTION_NAME_ENV = 'AWS_LAMBDA_FUNCTION_NAME';

    public const TRACE_ID_ENV = '_X_AMZN_TRACE_ID';

    /**
     * Characters that stay as they are in the header value. Every other
     * character outside the RFC 3986 unreserved set is percent-encoded.
     */
    private const KEEP = [
        '=', ';', ':', '+', '&', '[', ']', '{', '}', '"', '\'', ','
    ];

    private static ?self $instance = null;

    public static function instance(): self
    {
        return self::$instance ??= new self();
    }

    private function __construct() {}

    /** @inheritDoc */
    public function modifyBeforeRetryLoop(
        RequestContext $ctx
    ): TransportRequestInterface
    {
        $transport = $ctx->request;
        if (!$transport instanceof HttpTransportRequest) {
            return $transport;
        }

        $request = $transport->request;
        if ($request->hasHeader(self::HEADER)) {
            return $transport;
        }

        $functionName = self::readEnv(self::FUNCTION_NAME_ENV);
        $traceId = self::readEnv(self::TRACE_ID_ENV);
        if ($functionName === null || $traceId === null) {
            return $transport;
        }

        return $transport->withRequest(
            $request->withHeader(self::HEADER, self::encode($traceId))
        );
    }

    /**
     * Encode a trace ID for the header.
     *
     * C-style escape sequences such as `\e` and `\n` become the characters
     * they name, the result is percent-encoded per RFC 3986, and the
     * characters of {@see self::KEEP} are restored.
     */
    public static function encode(string $traceId): string
    {
        $encoded = \rawurlencode(
            \stripcslashes(\str_replace('\e', '\x1b', $traceId))
        );

        return \str_replace(
            \array_map('rawurlencode', self::KEEP),
            self::KEEP,
            $encoded
        );
    }

    /**
     * Read an env var. A value in `$_ENV` wins over `getenv()`. Null when
     * the value is not set, is empty or is "0".
     */
    private static function readEnv(string $name): ?string
    {
        $value = $_ENV[$name] ?? \getenv($name);
        if ($value === false || $value === '' || $value === '0') {
            return null;
        }

        return (string) $value;
    }
}
