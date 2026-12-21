<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\VirtualEdgeNetworkGatewayRouteTableAssociationBgpOptionsRequest;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateVirtualEdgeNetworkGatewayRouteTableAssociationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVirtualEdgeNetworkGatewayRouteTableAssociationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_SECONDARY_SUBNET_ID;
    private static Schema $SCHEMA_BGP_OPTIONS;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    /**
     * @param ?string $virtualEdgeNetworkGatewayRouteTableId The ID of the virtual edge network gateway route table.
     * @param ?string $secondarySubnetId The ID of the secondary subnet.
     * @param ?VirtualEdgeNetworkGatewayRouteTableAssociationBgpOptionsRequest $bgpOptions The BGP options for routes
     *        advertised by route server peers in the secondary subnet.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensure Idempotency.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?string $virtualEdgeNetworkGatewayRouteTableId = null,
        public readonly ?string $secondarySubnetId = null,
        public readonly ?VirtualEdgeNetworkGatewayRouteTableAssociationBgpOptionsRequest $bgpOptions = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $tagSpecifications = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createVirtualEdgeNetworkGatewayRouteTableAssociationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ROUTE_TABLE_ID = $m[0];
        self::$SCHEMA_SECONDARY_SUBNET_ID = $m[1];
        self::$SCHEMA_BGP_OPTIONS = $m[2];
        self::$SCHEMA_CLIENT_TOKEN = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[5];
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
        if (isset($this->secondarySubnetId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_SUBNET_ID, $this->secondarySubnetId, 1);
        }
        if (isset($this->bgpOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_BGP_OPTIONS, $this->bgpOptions, 2);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->virtualEdgeNetworkGatewayRouteTableId,
            1 => $this->secondarySubnetId,
            2 => $this->bgpOptions,
            3 => $this->clientToken,
            4 => $this->dryRun,
            5 => $this->tagSpecifications,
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
            $this->secondarySubnetId,
            $this->bgpOptions,
            $this->clientToken,
            $this->dryRun,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
