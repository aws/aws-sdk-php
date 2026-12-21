<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class DeleteVirtualEdgeNetworkGatewayAllowedAdvertisementRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DeleteVirtualEdgeNetworkGatewayAllowedAdvertisementRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_IPV4_CIDR_BLOCK;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK;

    /**
     * @param ?string $virtualEdgeNetworkGatewayId The ID of the virtual edge network gateway.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $ipv4CidrBlock The IPv4 CIDR block of the allowed advertisement. You must specify either Ipv4CidrBlock
     *        or Ipv6CidrBlock, but not both.
     * @param ?string $ipv6CidrBlock The IPv6 CIDR block of the allowed advertisement. You must specify either Ipv4CidrBlock
     *        or Ipv6CidrBlock, but not both.
     */
    public function __construct(
        public readonly ?string $virtualEdgeNetworkGatewayId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $ipv4CidrBlock = null,
        public readonly ?string $ipv6CidrBlock = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deleteVirtualEdgeNetworkGatewayAllowedAdvertisementRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_IPV4_CIDR_BLOCK = $m[2];
        self::$SCHEMA_IPV6_CIDR_BLOCK = $m[3];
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
        if (isset($this->virtualEdgeNetworkGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ID, $this->virtualEdgeNetworkGatewayId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->ipv4CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV4_CIDR_BLOCK, $this->ipv4CidrBlock, 2);
        }
        if (isset($this->ipv6CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_CIDR_BLOCK, $this->ipv6CidrBlock, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->virtualEdgeNetworkGatewayId,
            1 => $this->dryRun,
            2 => $this->ipv4CidrBlock,
            3 => $this->ipv6CidrBlock,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->virtualEdgeNetworkGatewayId,
            $this->dryRun,
            $this->ipv4CidrBlock,
            $this->ipv6CidrBlock
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
