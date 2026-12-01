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
 * Describes a route server and its configuration. Amazon VPC Route Server simplifies routing for traffic between
 * workloads that are deployed within a VPC and its internet gateways. With this feature, VPC Route Server dynamically
 * updates VPC and internet gateway route tables with your preferred IPv4 or IPv6 routes to achieve routing fault
 * tolerance for those workloads. This enables you to automatically reroute traffic within a VPC, which increases the
 * manageability of VPC routing and interoperability with third-party workloads. Route server supports the follow route
 * table types: VPC route tables not associated with subnets Subnet route tables Internet gateway route tables Route
 * server does not support route tables associated with virtual private gateways. To propagate routes into a transit
 * gateway route table, use Transit Gateway Connect.
 */
final class RouteServer implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RouteServer';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROUTE_SERVER_ID;
    private static Schema $SCHEMA_AMAZON_SIDE_ASN;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_PERSIST_ROUTES_STATE;
    private static Schema $SCHEMA_PERSIST_ROUTES_DURATION;
    private static Schema $SCHEMA_SNS_NOTIFICATIONS_ENABLED;
    private static Schema $SCHEMA_SNS_TOPIC_ARN;

    public readonly ?RouteServerState $state;
    public readonly ?RouteServerPersistRoutesState $persistRoutesState;

    /**
     * @param ?string $routeServerId The unique identifier of the route server.
     * @param ?int $amazonSideAsn The Border Gateway Protocol (BGP) Autonomous System Number (ASN) for the appliance. Valid
     *        values are from 1 to 4294967295. We recommend using a private ASN in the 64512–65534 (16-bit ASN) or
     *        4200000000–4294967294 (32-bit ASN) range.
     * @param ?RouteServerState $state The current state of the route server.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?RouteServerPersistRoutesState $persistRoutesState The current state of route persistence for the route
     *        server.
     * @param ?int $persistRoutesDuration The number of minutes a route server will wait after BGP is re-established to
     *        unpersist the routes in the FIB and RIB. Value must be in the range of 1-5. The default value is 1. Only valid
     * if
     *        persistRoutesState is 'enabled'. If you set the duration to 1 minute, then when your network appliance
     * re-establishes
     *        BGP with route server, it has 1 minute to relearn it's adjacent network and advertise those routes to route
     * server
     *        before route server resumes normal functionality. In most cases, 1 minute is probably sufficient. If, however,
     * you
     *        have concerns that your BGP network may not be capable of fully re-establishing and re-learning everything in
     * 1
     *        minute, you can increase the duration up to 5 minutes.
     * @param ?bool $snsNotificationsEnabled Indicates whether SNS notifications are enabled for the route server. Enabling
     *        SNS notifications persists BGP status changes to an SNS topic provisioned by Amazon Web Services.
     * @param ?string $snsTopicArn The ARN of the SNS topic where notifications are published.
     */
    public function __construct(
        public readonly ?string $routeServerId = null,
        public readonly ?int $amazonSideAsn = null,
        RouteServerState|string|null $state = null,
        public readonly ?array $tags = null,
        RouteServerPersistRoutesState|string|null $persistRoutesState = null,
        public readonly ?int $persistRoutesDuration = null,
        public readonly ?bool $snsNotificationsEnabled = null,
        public readonly ?string $snsTopicArn = null
    ) {
        $this->state = $state === null || $state instanceof RouteServerState ? $state : RouteServerState::fromValue($state);
        $this->persistRoutesState = $persistRoutesState === null || $persistRoutesState instanceof RouteServerPersistRoutesState ? $persistRoutesState : RouteServerPersistRoutesState::fromValue($persistRoutesState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::routeServer();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROUTE_SERVER_ID = $m[0];
        self::$SCHEMA_AMAZON_SIDE_ASN = $m[1];
        self::$SCHEMA_STATE = $m[2];
        self::$SCHEMA_TAGS = $m[3];
        self::$SCHEMA_PERSIST_ROUTES_STATE = $m[4];
        self::$SCHEMA_PERSIST_ROUTES_DURATION = $m[5];
        self::$SCHEMA_SNS_NOTIFICATIONS_ENABLED = $m[6];
        self::$SCHEMA_SNS_TOPIC_ARN = $m[7];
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
        if (isset($this->routeServerId)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_SERVER_ID, $this->routeServerId, 0);
        }
        if (isset($this->amazonSideAsn)) {
            $serializer->serializeInteger(self::$SCHEMA_AMAZON_SIDE_ASN, $this->amazonSideAsn, 1);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 2);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 3);
        }
        if (isset($this->persistRoutesState)) {
            $serializer->serializeString(self::$SCHEMA_PERSIST_ROUTES_STATE, $this->persistRoutesState->value, 4);
        }
        if (isset($this->persistRoutesDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_PERSIST_ROUTES_DURATION, $this->persistRoutesDuration, 5);
        }
        if (isset($this->snsNotificationsEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_SNS_NOTIFICATIONS_ENABLED, $this->snsNotificationsEnabled, 6);
        }
        if (isset($this->snsTopicArn)) {
            $serializer->serializeString(self::$SCHEMA_SNS_TOPIC_ARN, $this->snsTopicArn, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->routeServerId,
            1 => $this->amazonSideAsn,
            2 => $this->state,
            3 => $this->tags,
            4 => $this->persistRoutesState,
            5 => $this->persistRoutesDuration,
            6 => $this->snsNotificationsEnabled,
            7 => $this->snsTopicArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->routeServerId,
            $this->amazonSideAsn,
            $this->state,
            $this->tags,
            $this->persistRoutesState,
            $this->persistRoutesDuration,
            $this->snsNotificationsEnabled,
            $this->snsTopicArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
