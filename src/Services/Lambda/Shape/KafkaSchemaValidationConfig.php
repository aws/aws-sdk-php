<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Specific schema validation configuration settings that tell Lambda the message attributes you want to validate and
 * filter using your schema registry.
 */
final class KafkaSchemaValidationConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#KafkaSchemaValidationConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ATTRIBUTE;

    public readonly ?KafkaSchemaValidationAttribute $attribute;

    /**
     * @param ?KafkaSchemaValidationAttribute $attribute The attributes you want your schema registry to validate and filter
     *        for. If you selected JSON as the EventRecordFormat, Lambda also deserializes the selected message attributes.
     */
    public function __construct(
        KafkaSchemaValidationAttribute|string|null $attribute = null
    ) {
        $this->attribute = $attribute === null || $attribute instanceof KafkaSchemaValidationAttribute ? $attribute : KafkaSchemaValidationAttribute::fromValue($attribute);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::kafkaSchemaValidationConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ATTRIBUTE = $m[0];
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
        if (isset($this->attribute)) {
            $serializer->serializeString(self::$SCHEMA_ATTRIBUTE, $this->attribute->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->attribute,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->attribute
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
