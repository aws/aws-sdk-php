<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Core\QueryCompatible;

use Smithy\Client\Interceptor\{
    AbstractInterceptor,
    OutputContext,
    RequestContext
};
use Smithy\Core\Exception\{
    ApiException,
    ErrorFault
};
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Transport\TransportRequestInterface;
use Smithy\Http\Message\{
    HttpTransportRequest,
    HttpTransportResponse
};
use Smithy\Protocol\Aws\{
    AwsErrorInterface,
    AwsExtendedRequestIdInterface
};

/**
 * Apply AWS Query compatibility to requests and errors of a service with
 * the `aws.protocols#awsQueryCompatible` trait.
 *
 * Before signing, the interceptor sends `x-amzn-query-mode: true`, so the
 * service returns AWS Query error details. In `modifyBeforeAttemptCompletion`,
 * before the retry strategy classifies the error, it reads the
 * `x-amzn-query-error` header. The header holds `Code;Type`, and the
 * interceptor uses it only when both parts are non-empty.
 *
 * - `Code` becomes the AWS error code of modeled and unmodeled errors.
 * - `Type` sets the fault of unmodeled errors: `Sender` is a client fault
 *   and `Receiver` is a server fault. Modeled errors keep the fault of
 *   their `smithy.api#error` trait.
 *
 * @internal Registered by {@see AwsQueryCompatiblePlugin}.
 */
final class AwsQueryCompatibleInterceptor extends AbstractInterceptor
{
    private const MODE_HEADER = 'x-amzn-query-mode';

    private const ERROR_HEADER = 'x-amzn-query-error';

    private static ?self $instance = null;

    private function __construct() {}

    /**
     * Access the shared interceptor.
     */
    public static function instance(): self
    {
        return self::$instance ??= new self();
    }

    /** @inheritDoc */
    public function modifyBeforeSigning(
        RequestContext $ctx
    ): TransportRequestInterface
    {
        $transport = $ctx->request;
        if (!$transport instanceof HttpTransportRequest) {
            return $transport;
        }

        return $transport->withRequest(
            $transport->request->withHeader(self::MODE_HEADER, 'true')
        );
    }

    /**
     * @inheritDoc
     *
     * @throws \Throwable The attempt error, with the query error applied.
     */
    public function modifyBeforeAttemptCompletion(
        OutputContext $ctx,
        ?\Throwable $error
    ): SerializableStructInterface
    {
        if ($error instanceof AwsErrorInterface
            && $error instanceof ApiException
            && $ctx->response instanceof HttpTransportResponse
        ) {
            $queryError = self::parseQueryError(
                $ctx->response->response->getHeaderLine(self::ERROR_HEADER)
            );
            if ($queryError !== null) {
                $error = self::applyQueryError($error, ...$queryError);
            }
        }

        return parent::modifyBeforeAttemptCompletion($ctx, $error);
    }

    /**
     * Split a `Code;Type` header value into its two non-empty parts.
     *
     * @return array{string, string}|null
     */
    private static function parseQueryError(string $value): ?array
    {
        $parts = \explode(';', $value);
        if (\count($parts) !== 2 || $parts[0] === '' || $parts[1] === '') {
            return null;
        }

        return [$parts[0], $parts[1]];
    }

    /**
     * Return `$error` with the query error code, and for an unmodeled error
     * the fault of the query error type.
     */
    private static function applyQueryError(
        AwsErrorInterface&ApiException $error,
        string $code,
        string $type
    ): AwsErrorInterface&ApiException
    {
        $fault = match ($type) {
            'Sender' => ErrorFault::Client,
            'Receiver' => ErrorFault::Server,
            default => $error->fault
        };
        if ($error instanceof SerializableStructInterface
            || $fault === $error->fault
        ) {
            $error->setAwsErrorMetadata(
                $error->getMessage(),
                $code,
                $error->getAwsRequestId(),
                $error->getHttpStatusCode()
            );

            return $error;
        }

        $rebuilt = $error::fromAwsError(
            $error->getMessage(),
            $fault,
            $error->getPrevious(),
            $code,
            $error->getAwsRequestId(),
            $error->getHttpStatusCode()
        );
        if (!$rebuilt instanceof ApiException) {
            return $error;
        }
        $rebuilt->setRetryAfter($error->getRetryAfter());
        if ($error instanceof AwsExtendedRequestIdInterface
            && $rebuilt instanceof AwsExtendedRequestIdInterface
        ) {
            $rebuilt->setExtendedRequestId($error->getExtendedRequestId());
        }

        return $rebuilt;
    }
}
