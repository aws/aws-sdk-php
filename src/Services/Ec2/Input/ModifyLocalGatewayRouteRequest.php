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

final class ModifyLocalGatewayRouteRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyLocalGatewayRouteRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_DESTINATION_CIDR_BLOCK;
    private static Schema $SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ID;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_DESTINATION_PREFIX_LIST_ID;

    /**
     * @param ?string $localGatewayRouteTableId The ID of the local gateway route table.
     * @param ?string $destinationCidrBlock The CIDR block used for destination matches. The value that you provide must
     *        match the CIDR of an existing route in the table.
     * @param ?string $localGatewayVirtualInterfaceGroupId The ID of the virtual interface group.
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $destinationPrefixListId The ID of the prefix list. Use a prefix list in place of
     *        DestinationCidrBlock. You cannot use DestinationPrefixListId and DestinationCidrBlock in the same request.
     */
    public function __construct(
        public readonly ?string $localGatewayRouteTableId = null,
        public readonly ?string $destinationCidrBlock = null,
        public readonly ?string $localGatewayVirtualInterfaceGroupId = null,
        public readonly ?string $networkInterfaceId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $destinationPrefixListId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyLocalGatewayRouteRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID = $m[0];
        self::$SCHEMA_DESTINATION_CIDR_BLOCK = $m[1];
        self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ID = $m[2];
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
        self::$SCHEMA_DESTINATION_PREFIX_LIST_ID = $m[5];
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
        if (isset($this->localGatewayRouteTableId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID, $this->localGatewayRouteTableId, 0);
        }
        if (isset($this->destinationCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_CIDR_BLOCK, $this->destinationCidrBlock, 1);
        }
        if (isset($this->localGatewayVirtualInterfaceGroupId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ID, $this->localGatewayVirtualInterfaceGroupId, 2);
        }
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
        if (isset($this->destinationPrefixListId)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_PREFIX_LIST_ID, $this->destinationPrefixListId, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->localGatewayRouteTableId,
            1 => $this->destinationCidrBlock,
            2 => $this->localGatewayVirtualInterfaceGroupId,
            3 => $this->networkInterfaceId,
            4 => $this->dryRun,
            5 => $this->destinationPrefixListId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->localGatewayRouteTableId,
            $this->destinationCidrBlock,
            $this->localGatewayVirtualInterfaceGroupId,
            $this->networkInterfaceId,
            $this->dryRun,
            $this->destinationPrefixListId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
