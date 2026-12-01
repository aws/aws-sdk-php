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
 * Describes the meta data tags associated with a transit gateway policy rule.
 */
final class TransitGatewayPolicyRuleMetaData implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayPolicyRuleMetaData';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_META_DATA_KEY;
    private static Schema $SCHEMA_META_DATA_VALUE;

    /**
     * @param ?string $metaDataKey The key name for the transit gateway policy rule meta data tag.
     * @param ?string $metaDataValue The value of the key for the transit gateway policy rule meta data tag.
     */
    public function __construct(
        public readonly ?string $metaDataKey = null,
        public readonly ?string $metaDataValue = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayPolicyRuleMetaData();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_META_DATA_KEY = $m[0];
        self::$SCHEMA_META_DATA_VALUE = $m[1];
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
        if (isset($this->metaDataKey)) {
            $serializer->serializeString(self::$SCHEMA_META_DATA_KEY, $this->metaDataKey, 0);
        }
        if (isset($this->metaDataValue)) {
            $serializer->serializeString(self::$SCHEMA_META_DATA_VALUE, $this->metaDataValue, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->metaDataKey,
            1 => $this->metaDataValue,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->metaDataKey,
            $this->metaDataValue
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
