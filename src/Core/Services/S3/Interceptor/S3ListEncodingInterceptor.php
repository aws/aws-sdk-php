<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Core\Services\S3\Interceptor;

use Smithy\Client\Interceptor\AbstractInterceptor;
use Smithy\Client\Interceptor\InputContext;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;

/**
 * Ask S3 to URL-encode listed keys and decode them in the output.
 *
 * An object key can hold characters that XML 1.0 forbids, such as the control
 * character `\x15`, so S3 cannot return that key in a plain XML listing. For
 * `ListObjects`, `ListObjectsV2`, `ListObjectVersions` and
 * `ListMultipartUploads`, this interceptor sets `EncodingType` to `url` when
 * the caller left it unset, then URL-decodes the keys, prefixes, delimiters
 * and markers in the output. It clears `EncodingType` on that output, because
 * the values are no longer encoded.
 *
 * When the caller sets `EncodingType` itself, the call is left alone and the
 * output keeps the encoded values. Continuation tokens are never decoded.
 */
final class S3ListEncodingInterceptor extends AbstractInterceptor
{
    private const ENCODING_TYPE = 'EncodingType';

    /**
     * Output members to decode, by operation.
     *
     * `top` lists string members of the output. `lists` maps a list member to
     * the string member to decode in each of its elements.
     */
    private const FIELDS = [
        'ListObjects' => [
            'top' => ['Delimiter', 'Marker', 'NextMarker', 'Prefix'],
            'lists' => ['Contents' => 'Key', 'CommonPrefixes' => 'Prefix'],
        ],
        'ListObjectsV2' => [
            'top' => ['Delimiter', 'Prefix', 'StartAfter'],
            'lists' => ['Contents' => 'Key', 'CommonPrefixes' => 'Prefix'],
        ],
        'ListObjectVersions' => [
            'top' => ['Delimiter', 'KeyMarker', 'NextKeyMarker', 'Prefix'],
            'lists' => [
                'Versions' => 'Key',
                'DeleteMarkers' => 'Key',
                'CommonPrefixes' => 'Prefix',
            ],
        ],
        'ListMultipartUploads' => [
            'top' => ['Delimiter', 'KeyMarker', 'NextKeyMarker', 'Prefix'],
            'lists' => ['Uploads' => 'Key', 'CommonPrefixes' => 'Prefix'],
        ],
    ];

    /** @inheritDoc */
    public function appliesTo(OperationInterface $operation): bool
    {
        return isset(self::FIELDS[$operation->getName()]);
    }

    /** @inheritDoc */
    public function interceptCalls(): bool
    {
        return true;
    }

    /** @inheritDoc */
    public function interceptCall(
        InputContext $ctx,
        callable $next
    ): SerializableStructInterface
    {
        $fields = self::FIELDS[$ctx->operation->getName()] ?? null;
        $member = $ctx->input->getSchema()->getMember(self::ENCODING_TYPE);
        if ($fields === null
            || $member === null
            || $ctx->input->getMemberValue($member) !== null
        ) {
            return $next($ctx);
        }

        $output = $next($ctx->withInput(
            $ctx->input->withMemberValue($member, 'url')
        ));

        return self::decode($output, $fields);
    }

    /**
     * @param array{top: list<string>, lists: array<string, string>} $fields
     */
    private static function decode(
        SerializableStructInterface $output,
        array $fields
    ): SerializableStructInterface
    {
        $schema = $output->getSchema();
        foreach ($fields['top'] as $name) {
            $member = $schema->getMember($name);
            $value = $member === null ? null : $output->getMemberValue($member);
            if ($member !== null && \is_string($value)) {
                $output = $output->withMemberValue($member, \urldecode($value));
            }
        }

        foreach ($fields['lists'] as $listName => $itemName) {
            $member = $schema->getMember($listName);
            $items = $member === null ? null : $output->getMemberValue($member);
            if ($member === null || !\is_array($items)) {
                continue;
            }
            $decoded = [];
            foreach ($items as $item) {
                $decoded[] = $item instanceof SerializableStructInterface
                    ? self::decodeItem($item, $itemName)
                    : $item;
            }
            $output = $output->withMemberValue($member, $decoded);
        }

        $encoding = $schema->getMember(self::ENCODING_TYPE);

        return $encoding === null
            ? $output
            : $output->withMemberValue($encoding, null);
    }

    private static function decodeItem(
        SerializableStructInterface $item,
        string $name
    ): SerializableStructInterface
    {
        $member = $item->getSchema()->getMember($name);
        $value = $member === null ? null : $item->getMemberValue($member);

        return $member !== null && \is_string($value)
            ? $item->withMemberValue($member, \urldecode($value))
            : $item;
    }
}
