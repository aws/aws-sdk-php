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

final class CreateClientVpnRouteRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateClientVpnRouteRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CLIENT_VPN_ENDPOINT_ID;
    private static Schema $SCHEMA_DESTINATION_CIDR_BLOCK;
    private static Schema $SCHEMA_TARGET_VPC_SUBNET_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $clientVpnEndpointId The ID of the Client VPN endpoint to which to add the route.
     * @param ?string $destinationCidrBlock The IPv4 address range, in CIDR notation, of the route destination. For example:
     *        To add a route for Internet access, enter 0.0.0.0/0 To add a route for a peered VPC, enter the peered VPC's
     * IPv4 CIDR
     *        range To add a route for an on-premises network, enter the Amazon Web Services Site-to-Site VPN connection's
     * IPv4
     *        CIDR range To add a route for the local network, enter the client CIDR range
     * @param ?string $targetVpcSubnetId The ID of the subnet through which you want to route traffic. The specified subnet
     *        must be an existing target network of the Client VPN endpoint. Alternatively, if you're adding a route for the
     * local
     *        network, specify local. This parameter is required for VPC-based Client VPN endpoints. For Transit
     * Gateway-based
     *        endpoints, this parameter is not required.
     * @param ?string $description A brief description of the route.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring idempotency.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $clientVpnEndpointId = null,
        public readonly ?string $destinationCidrBlock = null,
        public readonly ?string $targetVpcSubnetId = null,
        public readonly ?string $description = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createClientVpnRouteRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CLIENT_VPN_ENDPOINT_ID = $m[0];
        self::$SCHEMA_DESTINATION_CIDR_BLOCK = $m[1];
        self::$SCHEMA_TARGET_VPC_SUBNET_ID = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
        self::$SCHEMA_CLIENT_TOKEN = $m[4];
        self::$SCHEMA_DRY_RUN = $m[5];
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
        if (isset($this->clientVpnEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_VPN_ENDPOINT_ID, $this->clientVpnEndpointId, 0);
        }
        if (isset($this->destinationCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_CIDR_BLOCK, $this->destinationCidrBlock, 1);
        }
        if (isset($this->targetVpcSubnetId)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_VPC_SUBNET_ID, $this->targetVpcSubnetId, 2);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 3);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 4);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->clientVpnEndpointId,
            1 => $this->destinationCidrBlock,
            2 => $this->targetVpcSubnetId,
            3 => $this->description,
            4 => $this->clientToken,
            5 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->clientVpnEndpointId,
            $this->destinationCidrBlock,
            $this->targetVpcSubnetId,
            $this->description,
            $this->clientToken,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
