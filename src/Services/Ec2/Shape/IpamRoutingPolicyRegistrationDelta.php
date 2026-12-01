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
 * Contains information about a routing policy registration change, including the changes applied and their publication
 * state.
 */
final class IpamRoutingPolicyRegistrationDelta implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamRoutingPolicyRegistrationDelta';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DELTA_ID;
    private static Schema $SCHEMA_DELTA_JSON;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_MESSAGE;

    public readonly ?IpamRoutingPolicyRegistrationDeltaState $state;

    /**
     * @param ?string $deltaId The unique identifier of the delta.
     * @param ?string $deltaJson The JSON specification describing the changes applied in this delta.
     * @param ?IpamRoutingPolicyRegistrationDeltaState $state The state of the delta. Valid values: pending | published |
     *        failed.
     * @param ?string $stateMessage A message describing the current state, including error information if the delta failed.
     */
    public function __construct(
        public readonly ?string $deltaId = null,
        public readonly ?string $deltaJson = null,
        IpamRoutingPolicyRegistrationDeltaState|string|null $state = null,
        public readonly ?string $stateMessage = null
    ) {
        $this->state = $state === null || $state instanceof IpamRoutingPolicyRegistrationDeltaState ? $state : IpamRoutingPolicyRegistrationDeltaState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamRoutingPolicyRegistrationDelta();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DELTA_ID = $m[0];
        self::$SCHEMA_DELTA_JSON = $m[1];
        self::$SCHEMA_STATE = $m[2];
        self::$SCHEMA_STATE_MESSAGE = $m[3];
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
        if (isset($this->deltaId)) {
            $serializer->serializeString(self::$SCHEMA_DELTA_ID, $this->deltaId, 0);
        }
        if (isset($this->deltaJson)) {
            $serializer->serializeString(self::$SCHEMA_DELTA_JSON, $this->deltaJson, 1);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 2);
        }
        if (isset($this->stateMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATE_MESSAGE, $this->stateMessage, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->deltaId,
            1 => $this->deltaJson,
            2 => $this->state,
            3 => $this->stateMessage,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->deltaId,
            $this->deltaJson,
            $this->state,
            $this->stateMessage
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
