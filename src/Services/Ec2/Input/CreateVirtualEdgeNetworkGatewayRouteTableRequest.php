<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\VirtualEdgeNetworkGatewayRouteTableAddressType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateVirtualEdgeNetworkGatewayRouteTableRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVirtualEdgeNetworkGatewayRouteTableRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ID;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_ADDRESS_TYPE;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    public readonly ?VirtualEdgeNetworkGatewayRouteTableAddressType $addressType;

    /**
     * @param ?string $virtualEdgeNetworkGatewayId The ID of the virtual edge network gateway in which to create the route
     *        table.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensure Idempotency.
     * @param ?VirtualEdgeNetworkGatewayRouteTableAddressType $addressType The address family of the route table.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?string $virtualEdgeNetworkGatewayId = null,
        public readonly ?string $clientToken = null,
        VirtualEdgeNetworkGatewayRouteTableAddressType|string|null $addressType = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $tagSpecifications = null
    ) {
        $this->addressType = $addressType === null || $addressType instanceof VirtualEdgeNetworkGatewayRouteTableAddressType ? $addressType : VirtualEdgeNetworkGatewayRouteTableAddressType::fromValue($addressType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createVirtualEdgeNetworkGatewayRouteTableRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ID = $m[0];
        self::$SCHEMA_CLIENT_TOKEN = $m[1];
        self::$SCHEMA_ADDRESS_TYPE = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[4];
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
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 1);
        }
        if (isset($this->addressType)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESS_TYPE, $this->addressType->value, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->virtualEdgeNetworkGatewayId,
            1 => $this->clientToken,
            2 => $this->addressType,
            3 => $this->dryRun,
            4 => $this->tagSpecifications,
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
            $this->clientToken,
            $this->addressType,
            $this->dryRun,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
