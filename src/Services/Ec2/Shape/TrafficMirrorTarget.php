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
 * Describes a Traffic Mirror target.
 */
final class TrafficMirrorTarget implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TrafficMirrorTarget';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRAFFIC_MIRROR_TARGET_ID;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_NETWORK_LOAD_BALANCER_ARN;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_GATEWAY_LOAD_BALANCER_ENDPOINT_ID;

    public readonly ?TrafficMirrorTargetType $type;

    /**
     * @param ?string $trafficMirrorTargetId The ID of the Traffic Mirror target.
     * @param ?string $networkInterfaceId The network interface ID that is attached to the target.
     * @param ?string $networkLoadBalancerArn The Amazon Resource Name (ARN) of the Network Load Balancer.
     * @param ?TrafficMirrorTargetType $type The type of Traffic Mirror target.
     * @param ?string $description Information about the Traffic Mirror target.
     * @param ?string $ownerId The ID of the account that owns the Traffic Mirror target.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $gatewayLoadBalancerEndpointId The ID of the Gateway Load Balancer endpoint.
     */
    public function __construct(
        public readonly ?string $trafficMirrorTargetId = null,
        public readonly ?string $networkInterfaceId = null,
        public readonly ?string $networkLoadBalancerArn = null,
        TrafficMirrorTargetType|string|null $type = null,
        public readonly ?string $description = null,
        public readonly ?string $ownerId = null,
        public readonly ?array $tags = null,
        public readonly ?string $gatewayLoadBalancerEndpointId = null
    ) {
        $this->type = $type === null || $type instanceof TrafficMirrorTargetType ? $type : TrafficMirrorTargetType::fromValue($type);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::trafficMirrorTarget();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRAFFIC_MIRROR_TARGET_ID = $m[0];
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[1];
        self::$SCHEMA_NETWORK_LOAD_BALANCER_ARN = $m[2];
        self::$SCHEMA_TYPE = $m[3];
        self::$SCHEMA_DESCRIPTION = $m[4];
        self::$SCHEMA_OWNER_ID = $m[5];
        self::$SCHEMA_TAGS = $m[6];
        self::$SCHEMA_GATEWAY_LOAD_BALANCER_ENDPOINT_ID = $m[7];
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
        if (isset($this->trafficMirrorTargetId)) {
            $serializer->serializeString(self::$SCHEMA_TRAFFIC_MIRROR_TARGET_ID, $this->trafficMirrorTargetId, 0);
        }
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 1);
        }
        if (isset($this->networkLoadBalancerArn)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_LOAD_BALANCER_ARN, $this->networkLoadBalancerArn, 2);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 3);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 4);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
        if (isset($this->gatewayLoadBalancerEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_GATEWAY_LOAD_BALANCER_ENDPOINT_ID, $this->gatewayLoadBalancerEndpointId, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->trafficMirrorTargetId,
            1 => $this->networkInterfaceId,
            2 => $this->networkLoadBalancerArn,
            3 => $this->type,
            4 => $this->description,
            5 => $this->ownerId,
            6 => $this->tags,
            7 => $this->gatewayLoadBalancerEndpointId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->trafficMirrorTargetId,
            $this->networkInterfaceId,
            $this->networkLoadBalancerArn,
            $this->type,
            $this->description,
            $this->ownerId,
            $this->tags,
            $this->gatewayLoadBalancerEndpointId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
