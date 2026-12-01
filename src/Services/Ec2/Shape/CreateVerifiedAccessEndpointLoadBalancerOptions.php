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
 * Describes the load balancer options when creating an Amazon Web Services Verified Access endpoint using the
 * load-balancer type.
 */
final class CreateVerifiedAccessEndpointLoadBalancerOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVerifiedAccessEndpointLoadBalancerOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_PORT;
    private static Schema $SCHEMA_LOAD_BALANCER_ARN;
    private static Schema $SCHEMA_SUBNET_IDS;
    private static Schema $SCHEMA_PORT_RANGES;

    public readonly ?VerifiedAccessEndpointProtocol $protocol;

    /**
     * @param ?VerifiedAccessEndpointProtocol $protocol The IP protocol.
     * @param ?int $port The IP port number.
     * @param ?string $loadBalancerArn The ARN of the load balancer.
     * @param list<string>|null $subnetIds
     * @param list<\Aws\Services\Ec2\Shape\CreateVerifiedAccessEndpointPortRange>|null $portRanges
     */
    public function __construct(
        VerifiedAccessEndpointProtocol|string|null $protocol = null,
        public readonly ?int $port = null,
        public readonly ?string $loadBalancerArn = null,
        public readonly ?array $subnetIds = null,
        public readonly ?array $portRanges = null
    ) {
        $this->protocol = $protocol === null || $protocol instanceof VerifiedAccessEndpointProtocol ? $protocol : VerifiedAccessEndpointProtocol::fromValue($protocol);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createVerifiedAccessEndpointLoadBalancerOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PROTOCOL = $m[0];
        self::$SCHEMA_PORT = $m[1];
        self::$SCHEMA_LOAD_BALANCER_ARN = $m[2];
        self::$SCHEMA_SUBNET_IDS = $m[3];
        self::$SCHEMA_PORT_RANGES = $m[4];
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
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol->value, 0);
        }
        if (isset($this->port)) {
            $serializer->serializeInteger(self::$SCHEMA_PORT, $this->port, 1);
        }
        if (isset($this->loadBalancerArn)) {
            $serializer->serializeString(self::$SCHEMA_LOAD_BALANCER_ARN, $this->loadBalancerArn, 2);
        }
        if (isset($this->subnetIds)) {
            $serializer->serializeList(self::$SCHEMA_SUBNET_IDS, $this->subnetIds, 3);
        }
        if (isset($this->portRanges)) {
            $serializer->serializeList(self::$SCHEMA_PORT_RANGES, $this->portRanges, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->protocol,
            1 => $this->port,
            2 => $this->loadBalancerArn,
            3 => $this->subnetIds,
            4 => $this->portRanges,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->protocol,
            $this->port,
            $this->loadBalancerArn,
            $this->subnetIds,
            $this->portRanges
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
