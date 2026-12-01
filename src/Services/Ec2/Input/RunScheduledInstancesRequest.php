<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ScheduledInstancesLaunchSpecification;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Contains the parameters for RunScheduledInstances.
 */
final class RunScheduledInstancesRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RunScheduledInstancesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAUNCH_SPECIFICATION;
    private static Schema $SCHEMA_SCHEDULED_INSTANCE_ID;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_INSTANCE_COUNT;

    /**
     * @param ?ScheduledInstancesLaunchSpecification $launchSpecification The launch specification. You must match the
     *        instance type, Availability Zone, network, and platform of the schedule that you purchased.
     * @param ?string $scheduledInstanceId The Scheduled Instance ID.
     * @param ?string $clientToken Unique, case-sensitive identifier that ensures the idempotency of the request. For more
     *        information, see Ensuring Idempotency.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?int $instanceCount The number of instances. Default: 1
     */
    public function __construct(
        /** @sensitive */
        public readonly ?ScheduledInstancesLaunchSpecification $launchSpecification = null,
        public readonly ?string $scheduledInstanceId = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $dryRun = null,
        public readonly ?int $instanceCount = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::runScheduledInstancesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAUNCH_SPECIFICATION = $m[0];
        self::$SCHEMA_SCHEDULED_INSTANCE_ID = $m[1];
        self::$SCHEMA_CLIENT_TOKEN = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_INSTANCE_COUNT = $m[4];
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
        if (isset($this->launchSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_LAUNCH_SPECIFICATION, $this->launchSpecification, 0);
        }
        if (isset($this->scheduledInstanceId)) {
            $serializer->serializeString(self::$SCHEMA_SCHEDULED_INSTANCE_ID, $this->scheduledInstanceId, 1);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->instanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INSTANCE_COUNT, $this->instanceCount, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->launchSpecification,
            1 => $this->scheduledInstanceId,
            2 => $this->clientToken,
            3 => $this->dryRun,
            4 => $this->instanceCount,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->launchSpecification,
            $this->scheduledInstanceId,
            $this->clientToken,
            $this->dryRun,
            $this->instanceCount
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
