<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes a product code.
 */
final class ProductCode implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ProductCode';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PRODUCT_CODE_ID;
    private static Schema $SCHEMA_PRODUCT_CODE_TYPE;

    public readonly ?ProductCodeValues $productCodeType;

    /**
     * @param ?string $productCodeId The product code.
     * @param ?ProductCodeValues $productCodeType The type of product code.
     */
    public function __construct(
        public readonly ?string $productCodeId = null,
        ProductCodeValues|string|null $productCodeType = null
    ) {
        $this->productCodeType = $productCodeType === null || $productCodeType instanceof ProductCodeValues ? $productCodeType : ProductCodeValues::fromValue($productCodeType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::productCode();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PRODUCT_CODE_ID = $m[0];
        self::$SCHEMA_PRODUCT_CODE_TYPE = $m[1];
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
        if (isset($this->productCodeId)) {
            $serializer->serializeString(self::$SCHEMA_PRODUCT_CODE_ID, $this->productCodeId, 0);
        }
        if (isset($this->productCodeType)) {
            $serializer->serializeString(self::$SCHEMA_PRODUCT_CODE_TYPE, $this->productCodeType->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->productCodeId,
            1 => $this->productCodeType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->productCodeId,
            $this->productCodeType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
