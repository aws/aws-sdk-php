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
 * Describes the state of an association between a route table and a subnet or gateway.
 */
final class RouteTableAssociationState implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RouteTableAssociationState';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATUS_MESSAGE;

    public readonly ?RouteTableAssociationStateCode $state;

    /**
     * @param ?RouteTableAssociationStateCode $state The state of the association.
     * @param ?string $statusMessage The status message, if applicable.
     */
    public function __construct(
        RouteTableAssociationStateCode|string|null $state = null,
        public readonly ?string $statusMessage = null
    ) {
        $this->state = $state === null || $state instanceof RouteTableAssociationStateCode ? $state : RouteTableAssociationStateCode::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::routeTableAssociationState();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_STATE = $m[0];
        self::$SCHEMA_STATUS_MESSAGE = $m[1];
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
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 0);
        }
        if (isset($this->statusMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATUS_MESSAGE, $this->statusMessage, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->state,
            1 => $this->statusMessage,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->state,
            $this->statusMessage
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
