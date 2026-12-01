<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Describes a Spot Fleet request.
 */
final class SpotFleetRequestConfig implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SpotFleetRequestConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ACTIVITY_STATUS;
    private static Schema $SCHEMA_CREATE_TIME;
    private static Schema $SCHEMA_SPOT_FLEET_REQUEST_CONFIG;
    private static Schema $SCHEMA_SPOT_FLEET_REQUEST_ID;
    private static Schema $SCHEMA_SPOT_FLEET_REQUEST_STATE;
    private static Schema $SCHEMA_TAGS;

    public readonly ?ActivityStatus $activityStatus;
    public readonly ?BatchState $spotFleetRequestState;

    /**
     * @param ?ActivityStatus $activityStatus The progress of the Spot Fleet request. If there is an error, the status is
     *        error. After all requests are placed, the status is pending_fulfillment. If the size of the fleet is equal to
     * or
     *        greater than its target capacity, the status is fulfilled. If the size of the fleet is decreased, the status
     * is
     *        pending_termination while Spot Instances are terminating.
     * @param ?float $createTime The creation date and time of the request.
     * @param ?SpotFleetRequestConfigData $spotFleetRequestConfig The configuration of the Spot Fleet request.
     * @param ?string $spotFleetRequestId The ID of the Spot Fleet request.
     * @param ?BatchState $spotFleetRequestState The state of the Spot Fleet request.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        ActivityStatus|string|null $activityStatus = null,
        public readonly ?float $createTime = null,
        public readonly ?SpotFleetRequestConfigData $spotFleetRequestConfig = null,
        public readonly ?string $spotFleetRequestId = null,
        BatchState|string|null $spotFleetRequestState = null,
        public readonly ?array $tags = null
    ) {
        $this->activityStatus = $activityStatus === null || $activityStatus instanceof ActivityStatus ? $activityStatus : ActivityStatus::fromValue($activityStatus);
        $this->spotFleetRequestState = $spotFleetRequestState === null || $spotFleetRequestState instanceof BatchState ? $spotFleetRequestState : BatchState::fromValue($spotFleetRequestState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::spotFleetRequestConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ACTIVITY_STATUS = $m[0];
        self::$SCHEMA_CREATE_TIME = $m[1];
        self::$SCHEMA_SPOT_FLEET_REQUEST_CONFIG = $m[2];
        self::$SCHEMA_SPOT_FLEET_REQUEST_ID = $m[3];
        self::$SCHEMA_SPOT_FLEET_REQUEST_STATE = $m[4];
        self::$SCHEMA_TAGS = $m[5];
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
        if (isset($this->activityStatus)) {
            $serializer->serializeString(self::$SCHEMA_ACTIVITY_STATUS, $this->activityStatus->value, 0);
        }
        if (isset($this->createTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_TIME, $this->createTime, 1);
        }
        if (isset($this->spotFleetRequestConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_SPOT_FLEET_REQUEST_CONFIG, $this->spotFleetRequestConfig, 2);
        }
        if (isset($this->spotFleetRequestId)) {
            $serializer->serializeString(self::$SCHEMA_SPOT_FLEET_REQUEST_ID, $this->spotFleetRequestId, 3);
        }
        if (isset($this->spotFleetRequestState)) {
            $serializer->serializeString(self::$SCHEMA_SPOT_FLEET_REQUEST_STATE, $this->spotFleetRequestState->value, 4);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->activityStatus,
            1 => $this->createTime,
            2 => $this->spotFleetRequestConfig,
            3 => $this->spotFleetRequestId,
            4 => $this->spotFleetRequestState,
            5 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->activityStatus,
            $this->createTime,
            $this->spotFleetRequestConfig,
            $this->spotFleetRequestId,
            $this->spotFleetRequestState,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
