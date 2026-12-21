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

final class DeleteVirtualEdgeNetworkGatewayRoutesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DeleteVirtualEdgeNetworkGatewayRoutesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_IPV4_DESTINATION_CIDR_BLOCKS;
    private static Schema $SCHEMA_IPV6_DESTINATION_CIDR_BLOCKS;

    /**
     * @param ?string $virtualEdgeNetworkGatewayRouteTableId The ID of the virtual edge network gateway route table.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<string>|null $ipv4DestinationCidrBlocks
     * @param list<string>|null $ipv6DestinationCidrBlocks
     */
    public function __construct(
        public readonly ?string $virtualEdgeNetworkGatewayRouteTableId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $ipv4DestinationCidrBlocks = null,
        public readonly ?array $ipv6DestinationCidrBlocks = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deleteVirtualEdgeNetworkGatewayRoutesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ROUTE_TABLE_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_IPV4_DESTINATION_CIDR_BLOCKS = $m[2];
        self::$SCHEMA_IPV6_DESTINATION_CIDR_BLOCKS = $m[3];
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
        if (isset($this->virtualEdgeNetworkGatewayRouteTableId)) {
            $serializer->serializeString(self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ROUTE_TABLE_ID, $this->virtualEdgeNetworkGatewayRouteTableId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->ipv4DestinationCidrBlocks)) {
            $serializer->serializeList(self::$SCHEMA_IPV4_DESTINATION_CIDR_BLOCKS, $this->ipv4DestinationCidrBlocks, 2);
        }
        if (isset($this->ipv6DestinationCidrBlocks)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_DESTINATION_CIDR_BLOCKS, $this->ipv6DestinationCidrBlocks, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->virtualEdgeNetworkGatewayRouteTableId,
            1 => $this->dryRun,
            2 => $this->ipv4DestinationCidrBlocks,
            3 => $this->ipv6DestinationCidrBlocks,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->virtualEdgeNetworkGatewayRouteTableId,
            $this->dryRun,
            $this->ipv4DestinationCidrBlocks,
            $this->ipv6DestinationCidrBlocks
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
