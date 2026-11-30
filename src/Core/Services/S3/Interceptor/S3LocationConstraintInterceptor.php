<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Core\Services\S3\Interceptor;

use Smithy\Client\Interceptor\AbstractInterceptor;
use Smithy\Client\Interceptor\ResponseContext;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Transport\TransportResponseInterface;
use Smithy\Http\Message\HttpTransportResponse;
use Smithy\Http\Message\StringResponseStream;

/**
 * Read the unwrapped `GetBucketLocation` response.
 *
 * S3 answers `GetBucketLocation` with the Region as the text of the root
 * element: `<LocationConstraint>eu-west-1</LocationConstraint>`. The output
 * shape expects that text in a `LocationConstraint` member inside a root
 * element. This interceptor runs in `modifyBeforeDeserialization` and nests
 * the value in a second `LocationConstraint` element, which the codec reads
 * as the member. An empty root element (a us-east-1 bucket) becomes an
 * element without a member, so the output carries no location constraint.
 *
 * A body that is not XML with a `LocationConstraint` root is passed on
 * unchanged, so the deserializer reports it as it does today.
 */
final class S3LocationConstraintInterceptor extends AbstractInterceptor
{
    private const OPERATION = 'GetBucketLocation';
    private const ROOT = 'LocationConstraint';

    /** @inheritDoc */
    public function appliesTo(OperationInterface $operation): bool
    {
        return $operation->getName() === self::OPERATION;
    }

    /** @inheritDoc */
    public function modifyBeforeDeserialization(
        ResponseContext $ctx
    ): TransportResponseInterface
    {
        if (!$ctx->response instanceof HttpTransportResponse
            || $ctx->operation->getName() !== self::OPERATION
        ) {
            return $ctx->response;
        }
        $response = $ctx->response->response;
        $status = $response->getStatusCode();
        if ($status < 200 || $status >= 300) {
            return $ctx->response;
        }

        $body = $response->getBody();
        if ($body->isSeekable()) {
            $body->rewind();
        }
        $contents = $body->getContents();
        $wrapped = self::wrap($contents);

        return $ctx->response->withResponse(
            $response
                ->withBody(new StringResponseStream($wrapped))
                ->withHeader('Content-Length', (string) \strlen($wrapped))
        );
    }

    /**
     * Nest the root element's text in a child element of the same name.
     */
    private static function wrap(string $contents): string
    {
        $useInternalErrors = \libxml_use_internal_errors(true);
        try {
            $xml = new \SimpleXMLElement($contents, LIBXML_NONET | LIBXML_NOBLANKS);
        } catch (\Exception) {
            return $contents;
        } finally {
            \libxml_clear_errors();
            \libxml_use_internal_errors($useInternalErrors);
        }
        if ($xml->getName() !== self::ROOT) {
            return $contents;
        }

        $namespace = $xml->getNamespaces()[''] ?? null;
        $open = $namespace === null
            ? '<' . self::ROOT . '>'
            : '<' . self::ROOT . ' xmlns="'
                . \htmlspecialchars($namespace, ENT_XML1 | ENT_QUOTES) . '">';
        $value = (string) $xml;
        $member = $value === ''
            ? ''
            : '<' . self::ROOT . '>'
                . \htmlspecialchars($value, ENT_XML1 | ENT_QUOTES)
                . '</' . self::ROOT . '>';

        return '<?xml version="1.0" encoding="UTF-8"?>'
            . $open . $member . '</' . self::ROOT . '>';
    }
}
