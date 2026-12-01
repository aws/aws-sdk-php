<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\SSEType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetEbsEncryptionByDefaultResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetEbsEncryptionByDefaultResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EBS_ENCRYPTION_BY_DEFAULT;
    private static Schema $SCHEMA_SSE_TYPE;

    public readonly ?SSEType $sseType;

    /**
     * @param ?bool $ebsEncryptionByDefault Indicates whether encryption by default is enabled.
     * @param ?SSEType $sseType Reserved for future use.
     */
    public function __construct(
        public readonly ?bool $ebsEncryptionByDefault = null,
        SSEType|string|null $sseType = null
    ) {
        $this->sseType = $sseType === null || $sseType instanceof SSEType ? $sseType : SSEType::fromValue($sseType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getEbsEncryptionByDefaultResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EBS_ENCRYPTION_BY_DEFAULT = $m[0];
        self::$SCHEMA_SSE_TYPE = $m[1];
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
        if (isset($this->ebsEncryptionByDefault)) {
            $serializer->serializeBoolean(self::$SCHEMA_EBS_ENCRYPTION_BY_DEFAULT, $this->ebsEncryptionByDefault, 0);
        }
        if (isset($this->sseType)) {
            $serializer->serializeString(self::$SCHEMA_SSE_TYPE, $this->sseType->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ebsEncryptionByDefault,
            1 => $this->sseType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ebsEncryptionByDefault,
            $this->sseType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
