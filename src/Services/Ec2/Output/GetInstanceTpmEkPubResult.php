<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\EkPubKeyFormat;
use Aws\Services\Ec2\Shape\EkPubKeyType;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetInstanceTpmEkPubResult implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetInstanceTpmEkPubResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_KEY_TYPE;
    private static Schema $SCHEMA_KEY_FORMAT;
    private static Schema $SCHEMA_KEY_VALUE;

    public readonly ?EkPubKeyType $keyType;
    public readonly ?EkPubKeyFormat $keyFormat;

    /**
     * @param ?string $instanceId The ID of the instance.
     * @param ?EkPubKeyType $keyType The public endorsement key type.
     * @param ?EkPubKeyFormat $keyFormat The public endorsement key format.
     * @param ?string $keyValue The public endorsement key material.
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        EkPubKeyType|string|null $keyType = null,
        EkPubKeyFormat|string|null $keyFormat = null,
        /** @sensitive */
        public readonly ?string $keyValue = null
    ) {
        $this->keyType = $keyType === null || $keyType instanceof EkPubKeyType ? $keyType : EkPubKeyType::fromValue($keyType);
        $this->keyFormat = $keyFormat === null || $keyFormat instanceof EkPubKeyFormat ? $keyFormat : EkPubKeyFormat::fromValue($keyFormat);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getInstanceTpmEkPubResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_KEY_TYPE = $m[1];
        self::$SCHEMA_KEY_FORMAT = $m[2];
        self::$SCHEMA_KEY_VALUE = $m[3];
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
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 0);
        }
        if (isset($this->keyType)) {
            $serializer->serializeString(self::$SCHEMA_KEY_TYPE, $this->keyType->value, 1);
        }
        if (isset($this->keyFormat)) {
            $serializer->serializeString(self::$SCHEMA_KEY_FORMAT, $this->keyFormat->value, 2);
        }
        if (isset($this->keyValue)) {
            $serializer->serializeString(self::$SCHEMA_KEY_VALUE, $this->keyValue, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->keyType,
            2 => $this->keyFormat,
            3 => $this->keyValue,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceId,
            $this->keyType,
            $this->keyFormat,
            $this->keyValue
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
