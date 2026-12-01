<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AttributeBooleanValue;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class DescribeVolumeAttributeResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeVolumeAttributeResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AUTO_ENABLE_IO;
    private static Schema $SCHEMA_PRODUCT_CODES;
    private static Schema $SCHEMA_VOLUME_ID;

    /**
     * @param ?AttributeBooleanValue $autoEnableIO The state of autoEnableIO attribute.
     * @param list<\Aws\Services\Ec2\Shape\ProductCode>|null $productCodes
     * @param ?string $volumeId The ID of the volume.
     */
    public function __construct(
        public readonly ?AttributeBooleanValue $autoEnableIO = null,
        public readonly ?array $productCodes = null,
        public readonly ?string $volumeId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeVolumeAttributeResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AUTO_ENABLE_IO = $m[0];
        self::$SCHEMA_PRODUCT_CODES = $m[1];
        self::$SCHEMA_VOLUME_ID = $m[2];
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
        if (isset($this->autoEnableIO)) {
            $serializer->serializeStruct(self::$SCHEMA_AUTO_ENABLE_IO, $this->autoEnableIO, 0);
        }
        if (isset($this->productCodes)) {
            $serializer->serializeList(self::$SCHEMA_PRODUCT_CODES, $this->productCodes, 1);
        }
        if (isset($this->volumeId)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_ID, $this->volumeId, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->autoEnableIO,
            1 => $this->productCodes,
            2 => $this->volumeId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->autoEnableIO,
            $this->productCodes,
            $this->volumeId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
