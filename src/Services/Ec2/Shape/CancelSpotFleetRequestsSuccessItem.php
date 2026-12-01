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
 * Describes a Spot Fleet request that was successfully canceled.
 */
final class CancelSpotFleetRequestsSuccessItem implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CancelSpotFleetRequestsSuccessItem';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CURRENT_SPOT_FLEET_REQUEST_STATE;
    private static Schema $SCHEMA_PREVIOUS_SPOT_FLEET_REQUEST_STATE;
    private static Schema $SCHEMA_SPOT_FLEET_REQUEST_ID;

    public readonly ?BatchState $currentSpotFleetRequestState;
    public readonly ?BatchState $previousSpotFleetRequestState;

    /**
     * @param ?BatchState $currentSpotFleetRequestState The current state of the Spot Fleet request.
     * @param ?BatchState $previousSpotFleetRequestState The previous state of the Spot Fleet request.
     * @param ?string $spotFleetRequestId The ID of the Spot Fleet request.
     */
    public function __construct(
        BatchState|string|null $currentSpotFleetRequestState = null,
        BatchState|string|null $previousSpotFleetRequestState = null,
        public readonly ?string $spotFleetRequestId = null
    ) {
        $this->currentSpotFleetRequestState = $currentSpotFleetRequestState === null || $currentSpotFleetRequestState instanceof BatchState ? $currentSpotFleetRequestState : BatchState::fromValue($currentSpotFleetRequestState);
        $this->previousSpotFleetRequestState = $previousSpotFleetRequestState === null || $previousSpotFleetRequestState instanceof BatchState ? $previousSpotFleetRequestState : BatchState::fromValue($previousSpotFleetRequestState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::cancelSpotFleetRequestsSuccessItem();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CURRENT_SPOT_FLEET_REQUEST_STATE = $m[0];
        self::$SCHEMA_PREVIOUS_SPOT_FLEET_REQUEST_STATE = $m[1];
        self::$SCHEMA_SPOT_FLEET_REQUEST_ID = $m[2];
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
        if (isset($this->currentSpotFleetRequestState)) {
            $serializer->serializeString(self::$SCHEMA_CURRENT_SPOT_FLEET_REQUEST_STATE, $this->currentSpotFleetRequestState->value, 0);
        }
        if (isset($this->previousSpotFleetRequestState)) {
            $serializer->serializeString(self::$SCHEMA_PREVIOUS_SPOT_FLEET_REQUEST_STATE, $this->previousSpotFleetRequestState->value, 1);
        }
        if (isset($this->spotFleetRequestId)) {
            $serializer->serializeString(self::$SCHEMA_SPOT_FLEET_REQUEST_ID, $this->spotFleetRequestId, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->currentSpotFleetRequestState,
            1 => $this->previousSpotFleetRequestState,
            2 => $this->spotFleetRequestId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->currentSpotFleetRequestState,
            $this->previousSpotFleetRequestState,
            $this->spotFleetRequestId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
