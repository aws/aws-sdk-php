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
 * The public DNS names of the endpoint, including IPv4-only and dualstack DNS names.
 */
final class InstanceConnectEndpointPublicDnsNames implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceConnectEndpointPublicDnsNames';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPV4;
    private static Schema $SCHEMA_DUALSTACK;

    /**
     * @param ?InstanceConnectEndpointDnsNames $ipv4 The IPv4-only DNS name of the EC2 Instance Connect Endpoint.
     * @param ?InstanceConnectEndpointDnsNames $dualstack The dualstack DNS name of the EC2 Instance Connect Endpoint. A
     *        dualstack DNS name supports connections from both IPv4 and IPv6 clients.
     */
    public function __construct(
        public readonly ?InstanceConnectEndpointDnsNames $ipv4 = null,
        public readonly ?InstanceConnectEndpointDnsNames $dualstack = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceConnectEndpointPublicDnsNames();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPV4 = $m[0];
        self::$SCHEMA_DUALSTACK = $m[1];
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
        if (isset($this->ipv4)) {
            $serializer->serializeStruct(self::$SCHEMA_IPV4, $this->ipv4, 0);
        }
        if (isset($this->dualstack)) {
            $serializer->serializeStruct(self::$SCHEMA_DUALSTACK, $this->dualstack, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipv4,
            1 => $this->dualstack,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipv4,
            $this->dualstack
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
