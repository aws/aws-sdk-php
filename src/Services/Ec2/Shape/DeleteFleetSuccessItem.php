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
 * Describes an EC2 Fleet that was successfully deleted.
 */
final class DeleteFleetSuccessItem implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DeleteFleetSuccessItem';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CURRENT_FLEET_STATE;
    private static Schema $SCHEMA_PREVIOUS_FLEET_STATE;
    private static Schema $SCHEMA_FLEET_ID;

    public readonly ?FleetStateCode $currentFleetState;
    public readonly ?FleetStateCode $previousFleetState;

    /**
     * @param ?FleetStateCode $currentFleetState The current state of the EC2 Fleet.
     * @param ?FleetStateCode $previousFleetState The previous state of the EC2 Fleet.
     * @param ?string $fleetId The ID of the EC2 Fleet.
     */
    public function __construct(
        FleetStateCode|string|null $currentFleetState = null,
        FleetStateCode|string|null $previousFleetState = null,
        public readonly ?string $fleetId = null
    ) {
        $this->currentFleetState = $currentFleetState === null || $currentFleetState instanceof FleetStateCode ? $currentFleetState : FleetStateCode::fromValue($currentFleetState);
        $this->previousFleetState = $previousFleetState === null || $previousFleetState instanceof FleetStateCode ? $previousFleetState : FleetStateCode::fromValue($previousFleetState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deleteFleetSuccessItem();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CURRENT_FLEET_STATE = $m[0];
        self::$SCHEMA_PREVIOUS_FLEET_STATE = $m[1];
        self::$SCHEMA_FLEET_ID = $m[2];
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
        if (isset($this->currentFleetState)) {
            $serializer->serializeString(self::$SCHEMA_CURRENT_FLEET_STATE, $this->currentFleetState->value, 0);
        }
        if (isset($this->previousFleetState)) {
            $serializer->serializeString(self::$SCHEMA_PREVIOUS_FLEET_STATE, $this->previousFleetState->value, 1);
        }
        if (isset($this->fleetId)) {
            $serializer->serializeString(self::$SCHEMA_FLEET_ID, $this->fleetId, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->currentFleetState,
            1 => $this->previousFleetState,
            2 => $this->fleetId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->currentFleetState,
            $this->previousFleetState,
            $this->fleetId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
