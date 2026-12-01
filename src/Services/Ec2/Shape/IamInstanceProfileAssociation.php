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
 * Describes an association between an IAM instance profile and an instance.
 */
final class IamInstanceProfileAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IamInstanceProfileAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ASSOCIATION_ID;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_IAM_INSTANCE_PROFILE;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_TIMESTAMP;

    public readonly ?IamInstanceProfileAssociationState $state;

    /**
     * @param ?string $associationId The ID of the association.
     * @param ?string $instanceId The ID of the instance.
     * @param ?IamInstanceProfile $iamInstanceProfile The IAM instance profile.
     * @param ?IamInstanceProfileAssociationState $state The state of the association.
     * @param ?float $timestamp The time the IAM instance profile was associated with the instance.
     */
    public function __construct(
        public readonly ?string $associationId = null,
        public readonly ?string $instanceId = null,
        public readonly ?IamInstanceProfile $iamInstanceProfile = null,
        IamInstanceProfileAssociationState|string|null $state = null,
        public readonly ?float $timestamp = null
    ) {
        $this->state = $state === null || $state instanceof IamInstanceProfileAssociationState ? $state : IamInstanceProfileAssociationState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::iamInstanceProfileAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ASSOCIATION_ID = $m[0];
        self::$SCHEMA_INSTANCE_ID = $m[1];
        self::$SCHEMA_IAM_INSTANCE_PROFILE = $m[2];
        self::$SCHEMA_STATE = $m[3];
        self::$SCHEMA_TIMESTAMP = $m[4];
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
        if (isset($this->associationId)) {
            $serializer->serializeString(self::$SCHEMA_ASSOCIATION_ID, $this->associationId, 0);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 1);
        }
        if (isset($this->iamInstanceProfile)) {
            $serializer->serializeStruct(self::$SCHEMA_IAM_INSTANCE_PROFILE, $this->iamInstanceProfile, 2);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 3);
        }
        if (isset($this->timestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_TIMESTAMP, $this->timestamp, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->associationId,
            1 => $this->instanceId,
            2 => $this->iamInstanceProfile,
            3 => $this->state,
            4 => $this->timestamp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->associationId,
            $this->instanceId,
            $this->iamInstanceProfile,
            $this->state,
            $this->timestamp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
