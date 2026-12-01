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
 * Describes the status of an instance, including system status, instance status, attached EBS status, application
 * status, and performance status.
 */
final class InstanceStatus implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceStatus';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_OPERATOR;
    private static Schema $SCHEMA_EVENTS;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_INSTANCE_STATE;
    private static Schema $SCHEMA_INSTANCE_STATUS;
    private static Schema $SCHEMA_SYSTEM_STATUS;
    private static Schema $SCHEMA_ATTACHED_EBS_STATUS;
    private static Schema $SCHEMA_APPLICATION_STATUS;
    private static Schema $SCHEMA_PERFORMANCE_STATUS;

    /**
     * @param ?string $availabilityZone The Availability Zone of the instance.
     * @param ?string $availabilityZoneId The ID of the Availability Zone of the instance.
     * @param ?string $outpostArn The Amazon Resource Name (ARN) of the Outpost.
     * @param ?OperatorResponse $operator The service provider that manages the instance.
     * @param list<\Aws\Services\Ec2\Shape\InstanceStatusEvent>|null $events
     * @param ?string $instanceId The ID of the instance.
     * @param ?InstanceState $instanceState The intended state of the instance. DescribeInstanceStatus requires that an
     *        instance be in the running state.
     * @param ?InstanceStatusSummary $instanceStatus Reports impaired functionality that stems from issues internal to the
     *        instance, such as impaired reachability.
     * @param ?InstanceStatusSummary $systemStatus Reports impaired functionality that stems from issues related to the
     *        systems that support an instance, such as hardware failures and network connectivity problems.
     * @param ?EbsStatusSummary $attachedEbsStatus Reports impaired functionality that stems from an attached Amazon EBS
     *        volume that is unreachable and unable to complete I/O operations.
     * @param ?ApplicationStatusSummary $applicationStatus Reports the application-level health status for the instance.
     * @param ?PerformanceStatusSummary $performanceStatus Reports the performance-related health status for the instance.
     *        This information is returned only when performance status checks are enabled for the instance.
     */
    public function __construct(
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?string $outpostArn = null,
        public readonly ?OperatorResponse $operator = null,
        public readonly ?array $events = null,
        public readonly ?string $instanceId = null,
        public readonly ?InstanceState $instanceState = null,
        public readonly ?InstanceStatusSummary $instanceStatus = null,
        public readonly ?InstanceStatusSummary $systemStatus = null,
        public readonly ?EbsStatusSummary $attachedEbsStatus = null,
        public readonly ?ApplicationStatusSummary $applicationStatus = null,
        public readonly ?PerformanceStatusSummary $performanceStatus = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceStatus();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABILITY_ZONE = $m[0];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[1];
        self::$SCHEMA_OUTPOST_ARN = $m[2];
        self::$SCHEMA_OPERATOR = $m[3];
        self::$SCHEMA_EVENTS = $m[4];
        self::$SCHEMA_INSTANCE_ID = $m[5];
        self::$SCHEMA_INSTANCE_STATE = $m[6];
        self::$SCHEMA_INSTANCE_STATUS = $m[7];
        self::$SCHEMA_SYSTEM_STATUS = $m[8];
        self::$SCHEMA_ATTACHED_EBS_STATUS = $m[9];
        self::$SCHEMA_APPLICATION_STATUS = $m[10];
        self::$SCHEMA_PERFORMANCE_STATUS = $m[11];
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
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 0);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 1);
        }
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 2);
        }
        if (isset($this->operator)) {
            $serializer->serializeStruct(self::$SCHEMA_OPERATOR, $this->operator, 3);
        }
        if (isset($this->events)) {
            $serializer->serializeList(self::$SCHEMA_EVENTS, $this->events, 4);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 5);
        }
        if (isset($this->instanceState)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_STATE, $this->instanceState, 6);
        }
        if (isset($this->instanceStatus)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_STATUS, $this->instanceStatus, 7);
        }
        if (isset($this->systemStatus)) {
            $serializer->serializeStruct(self::$SCHEMA_SYSTEM_STATUS, $this->systemStatus, 8);
        }
        if (isset($this->attachedEbsStatus)) {
            $serializer->serializeStruct(self::$SCHEMA_ATTACHED_EBS_STATUS, $this->attachedEbsStatus, 9);
        }
        if (isset($this->applicationStatus)) {
            $serializer->serializeStruct(self::$SCHEMA_APPLICATION_STATUS, $this->applicationStatus, 10);
        }
        if (isset($this->performanceStatus)) {
            $serializer->serializeStruct(self::$SCHEMA_PERFORMANCE_STATUS, $this->performanceStatus, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->availabilityZone,
            1 => $this->availabilityZoneId,
            2 => $this->outpostArn,
            3 => $this->operator,
            4 => $this->events,
            5 => $this->instanceId,
            6 => $this->instanceState,
            7 => $this->instanceStatus,
            8 => $this->systemStatus,
            9 => $this->attachedEbsStatus,
            10 => $this->applicationStatus,
            11 => $this->performanceStatus,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->outpostArn,
            $this->operator,
            $this->events,
            $this->instanceId,
            $this->instanceState,
            $this->instanceStatus,
            $this->systemStatus,
            $this->attachedEbsStatus,
            $this->applicationStatus,
            $this->performanceStatus
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
