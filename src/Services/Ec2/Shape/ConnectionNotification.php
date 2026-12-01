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
 * Describes a connection notification for a VPC endpoint or VPC endpoint service.
 */
final class ConnectionNotification implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ConnectionNotification';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONNECTION_NOTIFICATION_ID;
    private static Schema $SCHEMA_SERVICE_ID;
    private static Schema $SCHEMA_VPC_ENDPOINT_ID;
    private static Schema $SCHEMA_CONNECTION_NOTIFICATION_TYPE;
    private static Schema $SCHEMA_CONNECTION_NOTIFICATION_ARN;
    private static Schema $SCHEMA_CONNECTION_EVENTS;
    private static Schema $SCHEMA_CONNECTION_NOTIFICATION_STATE;
    private static Schema $SCHEMA_SERVICE_REGION;

    public readonly ?ConnectionNotificationType $connectionNotificationType;
    public readonly ?ConnectionNotificationState $connectionNotificationState;

    /**
     * @param ?string $connectionNotificationId The ID of the notification.
     * @param ?string $serviceId The ID of the endpoint service.
     * @param ?string $vpcEndpointId The ID of the VPC endpoint.
     * @param ?ConnectionNotificationType $connectionNotificationType The type of notification.
     * @param ?string $connectionNotificationArn The ARN of the SNS topic for the notification.
     * @param list<string>|null $connectionEvents
     * @param ?ConnectionNotificationState $connectionNotificationState The state of the notification.
     * @param ?string $serviceRegion The Region for the endpoint service.
     */
    public function __construct(
        public readonly ?string $connectionNotificationId = null,
        public readonly ?string $serviceId = null,
        public readonly ?string $vpcEndpointId = null,
        ConnectionNotificationType|string|null $connectionNotificationType = null,
        public readonly ?string $connectionNotificationArn = null,
        public readonly ?array $connectionEvents = null,
        ConnectionNotificationState|string|null $connectionNotificationState = null,
        public readonly ?string $serviceRegion = null
    ) {
        $this->connectionNotificationType = $connectionNotificationType === null || $connectionNotificationType instanceof ConnectionNotificationType ? $connectionNotificationType : ConnectionNotificationType::fromValue($connectionNotificationType);
        $this->connectionNotificationState = $connectionNotificationState === null || $connectionNotificationState instanceof ConnectionNotificationState ? $connectionNotificationState : ConnectionNotificationState::fromValue($connectionNotificationState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::connectionNotification();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONNECTION_NOTIFICATION_ID = $m[0];
        self::$SCHEMA_SERVICE_ID = $m[1];
        self::$SCHEMA_VPC_ENDPOINT_ID = $m[2];
        self::$SCHEMA_CONNECTION_NOTIFICATION_TYPE = $m[3];
        self::$SCHEMA_CONNECTION_NOTIFICATION_ARN = $m[4];
        self::$SCHEMA_CONNECTION_EVENTS = $m[5];
        self::$SCHEMA_CONNECTION_NOTIFICATION_STATE = $m[6];
        self::$SCHEMA_SERVICE_REGION = $m[7];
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
        if (isset($this->connectionNotificationId)) {
            $serializer->serializeString(self::$SCHEMA_CONNECTION_NOTIFICATION_ID, $this->connectionNotificationId, 0);
        }
        if (isset($this->serviceId)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_ID, $this->serviceId, 1);
        }
        if (isset($this->vpcEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ENDPOINT_ID, $this->vpcEndpointId, 2);
        }
        if (isset($this->connectionNotificationType)) {
            $serializer->serializeString(self::$SCHEMA_CONNECTION_NOTIFICATION_TYPE, $this->connectionNotificationType->value, 3);
        }
        if (isset($this->connectionNotificationArn)) {
            $serializer->serializeString(self::$SCHEMA_CONNECTION_NOTIFICATION_ARN, $this->connectionNotificationArn, 4);
        }
        if (isset($this->connectionEvents)) {
            $serializer->serializeList(self::$SCHEMA_CONNECTION_EVENTS, $this->connectionEvents, 5);
        }
        if (isset($this->connectionNotificationState)) {
            $serializer->serializeString(self::$SCHEMA_CONNECTION_NOTIFICATION_STATE, $this->connectionNotificationState->value, 6);
        }
        if (isset($this->serviceRegion)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_REGION, $this->serviceRegion, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->connectionNotificationId,
            1 => $this->serviceId,
            2 => $this->vpcEndpointId,
            3 => $this->connectionNotificationType,
            4 => $this->connectionNotificationArn,
            5 => $this->connectionEvents,
            6 => $this->connectionNotificationState,
            7 => $this->serviceRegion,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->connectionNotificationId,
            $this->serviceId,
            $this->vpcEndpointId,
            $this->connectionNotificationType,
            $this->connectionNotificationArn,
            $this->connectionEvents,
            $this->connectionNotificationState,
            $this->serviceRegion
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
