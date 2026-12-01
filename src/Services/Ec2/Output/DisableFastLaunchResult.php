<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\FastLaunchLaunchTemplateSpecificationResponse;
use Aws\Services\Ec2\Shape\FastLaunchResourceType;
use Aws\Services\Ec2\Shape\FastLaunchSnapshotConfigurationResponse;
use Aws\Services\Ec2\Shape\FastLaunchStateCode;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class DisableFastLaunchResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DisableFastLaunchResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_SNAPSHOT_CONFIGURATION;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE;
    private static Schema $SCHEMA_MAX_PARALLEL_LAUNCHES;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_TRANSITION_REASON;
    private static Schema $SCHEMA_STATE_TRANSITION_TIME;

    public readonly ?FastLaunchResourceType $resourceType;
    public readonly ?FastLaunchStateCode $state;

    /**
     * @param ?string $imageId The ID of the image for which Windows fast launch was disabled.
     * @param ?FastLaunchResourceType $resourceType The pre-provisioning resource type that must be cleaned after turning
     *        off Windows fast launch for the Windows AMI. Supported values include: snapshot.
     * @param ?FastLaunchSnapshotConfigurationResponse $snapshotConfiguration Parameters that were used for Windows fast
     *        launch for the Windows AMI before Windows fast launch was disabled. This informs the clean-up process.
     * @param ?FastLaunchLaunchTemplateSpecificationResponse $launchTemplate The launch template that was used to launch
     *        Windows instances from pre-provisioned snapshots.
     * @param ?int $maxParallelLaunches The maximum number of instances that Amazon EC2 can launch at the same time to
     *        create pre-provisioned snapshots for Windows fast launch.
     * @param ?string $ownerId The owner of the Windows AMI for which Windows fast launch was disabled.
     * @param ?FastLaunchStateCode $state The current state of Windows fast launch for the specified Windows AMI.
     * @param ?string $stateTransitionReason The reason that the state changed for Windows fast launch for the Windows AMI.
     * @param ?float $stateTransitionTime The time that the state changed for Windows fast launch for the Windows AMI.
     */
    public function __construct(
        public readonly ?string $imageId = null,
        FastLaunchResourceType|string|null $resourceType = null,
        public readonly ?FastLaunchSnapshotConfigurationResponse $snapshotConfiguration = null,
        public readonly ?FastLaunchLaunchTemplateSpecificationResponse $launchTemplate = null,
        public readonly ?int $maxParallelLaunches = null,
        public readonly ?string $ownerId = null,
        FastLaunchStateCode|string|null $state = null,
        public readonly ?string $stateTransitionReason = null,
        public readonly ?float $stateTransitionTime = null
    ) {
        $this->resourceType = $resourceType === null || $resourceType instanceof FastLaunchResourceType ? $resourceType : FastLaunchResourceType::fromValue($resourceType);
        $this->state = $state === null || $state instanceof FastLaunchStateCode ? $state : FastLaunchStateCode::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::disableFastLaunchResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IMAGE_ID = $m[0];
        self::$SCHEMA_RESOURCE_TYPE = $m[1];
        self::$SCHEMA_SNAPSHOT_CONFIGURATION = $m[2];
        self::$SCHEMA_LAUNCH_TEMPLATE = $m[3];
        self::$SCHEMA_MAX_PARALLEL_LAUNCHES = $m[4];
        self::$SCHEMA_OWNER_ID = $m[5];
        self::$SCHEMA_STATE = $m[6];
        self::$SCHEMA_STATE_TRANSITION_REASON = $m[7];
        self::$SCHEMA_STATE_TRANSITION_TIME = $m[8];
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
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 0);
        }
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType->value, 1);
        }
        if (isset($this->snapshotConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_SNAPSHOT_CONFIGURATION, $this->snapshotConfiguration, 2);
        }
        if (isset($this->launchTemplate)) {
            $serializer->serializeStruct(self::$SCHEMA_LAUNCH_TEMPLATE, $this->launchTemplate, 3);
        }
        if (isset($this->maxParallelLaunches)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_PARALLEL_LAUNCHES, $this->maxParallelLaunches, 4);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 5);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 6);
        }
        if (isset($this->stateTransitionReason)) {
            $serializer->serializeString(self::$SCHEMA_STATE_TRANSITION_REASON, $this->stateTransitionReason, 7);
        }
        if (isset($this->stateTransitionTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_STATE_TRANSITION_TIME, $this->stateTransitionTime, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->imageId,
            1 => $this->resourceType,
            2 => $this->snapshotConfiguration,
            3 => $this->launchTemplate,
            4 => $this->maxParallelLaunches,
            5 => $this->ownerId,
            6 => $this->state,
            7 => $this->stateTransitionReason,
            8 => $this->stateTransitionTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->imageId,
            $this->resourceType,
            $this->snapshotConfiguration,
            $this->launchTemplate,
            $this->maxParallelLaunches,
            $this->ownerId,
            $this->state,
            $this->stateTransitionReason,
            $this->stateTransitionTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
