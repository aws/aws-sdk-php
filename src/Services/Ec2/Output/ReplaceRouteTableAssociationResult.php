<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\RouteTableAssociationState;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class ReplaceRouteTableAssociationResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ReplaceRouteTableAssociationResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NEW_ASSOCIATION_ID;
    private static Schema $SCHEMA_ASSOCIATION_STATE;

    /**
     * @param ?string $newAssociationId The ID of the new association.
     * @param ?RouteTableAssociationState $associationState The state of the association.
     */
    public function __construct(
        public readonly ?string $newAssociationId = null,
        public readonly ?RouteTableAssociationState $associationState = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::replaceRouteTableAssociationResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NEW_ASSOCIATION_ID = $m[0];
        self::$SCHEMA_ASSOCIATION_STATE = $m[1];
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
        if (isset($this->newAssociationId)) {
            $serializer->serializeString(self::$SCHEMA_NEW_ASSOCIATION_ID, $this->newAssociationId, 0);
        }
        if (isset($this->associationState)) {
            $serializer->serializeStruct(self::$SCHEMA_ASSOCIATION_STATE, $this->associationState, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->newAssociationId,
            1 => $this->associationState,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->newAssociationId,
            $this->associationState
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
