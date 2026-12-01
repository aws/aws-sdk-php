<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Input;

use Aws\Services\Sns\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Input for SetEndpointAttributes action.
 */
final class SetEndpointAttributesInput implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#SetEndpointAttributesInput';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENDPOINT_ARN;
    private static Schema $SCHEMA_ATTRIBUTES;

    /**
     * @param ?string $endpointArn EndpointArn used for SetEndpointAttributes action.
     * @param array<string, string>|null $attributes
     */
    public function __construct(
        public readonly ?string $endpointArn = null,
        public readonly ?array $attributes = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::setEndpointAttributesInput();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENDPOINT_ARN = $m[0];
        self::$SCHEMA_ATTRIBUTES = $m[1];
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
        if (isset($this->endpointArn)) {
            $serializer->serializeString(self::$SCHEMA_ENDPOINT_ARN, $this->endpointArn, 0);
        }
        if (isset($this->attributes)) {
            $serializer->serializeMap(self::$SCHEMA_ATTRIBUTES, $this->attributes, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->endpointArn,
            1 => $this->attributes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->endpointArn,
            $this->attributes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
