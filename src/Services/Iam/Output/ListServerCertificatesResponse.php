<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Output;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the response to a successful ListServerCertificates request.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class ListServerCertificatesResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#ListServerCertificatesResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERVER_CERTIFICATE_METADATA_LIST;
    private static Schema $SCHEMA_IS_TRUNCATED;
    private static Schema $SCHEMA_MARKER;

    public readonly bool $isTruncated;

    /**
     * @param list<\Aws\Services\Iam\Shape\ServerCertificateMetadata>|null $serverCertificateMetadataList
     * @param ?bool $isTruncated A flag that indicates whether there are more items to return. If your results were
     *        truncated, you can make a subsequent pagination request using the Marker request parameter to retrieve more
     * items.
     *        Note that IAM might return fewer than the MaxItems number of results even when there are more results
     * available. We
     *        recommend that you check IsTruncated after every call to ensure that you receive all your results.
     * @param ?string $marker When IsTruncated is true, this element is present and contains the value to use for the Marker
     *        parameter in a subsequent pagination request.
     */
    public function __construct(
        public readonly ?array $serverCertificateMetadataList = null,
        ?bool $isTruncated = null,
        public readonly ?string $marker = null
    ) {
        $this->isTruncated = $isTruncated ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listServerCertificatesResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERVER_CERTIFICATE_METADATA_LIST = $m[0];
        self::$SCHEMA_IS_TRUNCATED = $m[1];
        self::$SCHEMA_MARKER = $m[2];
        return self::$SCHEMA = $s;
    }

    /**
     * Get the shape schema for this instance.
     */
    public function getSchema(): Schema
    {
        return self::schema();
    }

    /**
     * Serialize the shape to the desired wire format.
     *
     * @return void
     */
    public function serialize(ShapeSerializerInterface $serializer, int $idx): void
    {
        $serializer->serializeStruct(self::schema(), $this, $idx);
    }

    /**
     * Serialize the shape members to the desired wire format.
     *
     * @return void
     */
    public function serializeMembers(ShapeSerializerInterface $serializer): void
    {
        if (isset($this->serverCertificateMetadataList)) {
            $serializer->serializeList(self::$SCHEMA_SERVER_CERTIFICATE_METADATA_LIST, $this->serverCertificateMetadataList, 0);
        }
        $serializer->serializeBoolean(self::$SCHEMA_IS_TRUNCATED, $this->isTruncated, 1);
        if (isset($this->marker)) {
            $serializer->serializeString(self::$SCHEMA_MARKER, $this->marker, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serverCertificateMetadataList,
            1 => $this->isTruncated,
            2 => $this->marker,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->serverCertificateMetadataList,
            $this->isTruncated,
            $this->marker
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
