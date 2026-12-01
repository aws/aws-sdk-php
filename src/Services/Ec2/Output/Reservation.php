<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Describes a launch request for one or more instances, and includes owner, requester, and security group information
 * that applies to all instances in the launch request.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class Reservation implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#Reservation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESERVATION_ID;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_REQUESTER_ID;
    private static Schema $SCHEMA_GROUPS;
    private static Schema $SCHEMA_INSTANCES;

    /**
     * @param ?string $reservationId The ID of the reservation.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the reservation.
     * @param ?string $requesterId The ID of the requester that launched the instances on your behalf (for example, Amazon
     *        Web Services Management Console or Auto Scaling).
     * @param list<\Aws\Services\Ec2\Shape\GroupIdentifier>|null $groups
     * @param list<\Aws\Services\Ec2\Shape\Instance>|null $instances
     */
    public function __construct(
        public readonly ?string $reservationId = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $requesterId = null,
        public readonly ?array $groups = null,
        public readonly ?array $instances = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::reservation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESERVATION_ID = $m[0];
        self::$SCHEMA_OWNER_ID = $m[1];
        self::$SCHEMA_REQUESTER_ID = $m[2];
        self::$SCHEMA_GROUPS = $m[3];
        self::$SCHEMA_INSTANCES = $m[4];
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
        if (isset($this->reservationId)) {
            $serializer->serializeString(self::$SCHEMA_RESERVATION_ID, $this->reservationId, 0);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 1);
        }
        if (isset($this->requesterId)) {
            $serializer->serializeString(self::$SCHEMA_REQUESTER_ID, $this->requesterId, 2);
        }
        if (isset($this->groups)) {
            $serializer->serializeList(self::$SCHEMA_GROUPS, $this->groups, 3);
        }
        if (isset($this->instances)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCES, $this->instances, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->reservationId,
            1 => $this->ownerId,
            2 => $this->requesterId,
            3 => $this->groups,
            4 => $this->instances,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->reservationId,
            $this->ownerId,
            $this->requesterId,
            $this->groups,
            $this->instances
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
