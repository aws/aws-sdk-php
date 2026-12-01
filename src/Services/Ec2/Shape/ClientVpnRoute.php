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
 * Information about a Client VPN endpoint route.
 */
final class ClientVpnRoute implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ClientVpnRoute';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CLIENT_VPN_ENDPOINT_ID;
    private static Schema $SCHEMA_DESTINATION_CIDR;
    private static Schema $SCHEMA_TARGET_SUBNET;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_ORIGIN;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;

    /**
     * @param ?string $clientVpnEndpointId The ID of the Client VPN endpoint with which the route is associated.
     * @param ?string $destinationCidr The IPv4 address range, in CIDR notation, of the route destination.
     * @param ?string $targetSubnet The ID of the subnet through which traffic is routed.
     * @param ?string $type The route type.
     * @param ?string $origin Indicates how the route was associated with the Client VPN endpoint. associate indicates that
     *        the route was automatically added when the target network was associated with the Client VPN endpoint.
     * add-route
     *        indicates that the route was manually added using the CreateClientVpnRoute action.
     * @param ?ClientVpnRouteStatus $status The current state of the route.
     * @param ?string $description A brief description of the route.
     * @param ?string $transitGatewayAttachmentId The ID of the Transit Gateway attachment, if the route targets a Transit
     *        Gateway.
     */
    public function __construct(
        public readonly ?string $clientVpnEndpointId = null,
        public readonly ?string $destinationCidr = null,
        public readonly ?string $targetSubnet = null,
        public readonly ?string $type = null,
        public readonly ?string $origin = null,
        public readonly ?ClientVpnRouteStatus $status = null,
        public readonly ?string $description = null,
        public readonly ?string $transitGatewayAttachmentId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::clientVpnRoute();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CLIENT_VPN_ENDPOINT_ID = $m[0];
        self::$SCHEMA_DESTINATION_CIDR = $m[1];
        self::$SCHEMA_TARGET_SUBNET = $m[2];
        self::$SCHEMA_TYPE = $m[3];
        self::$SCHEMA_ORIGIN = $m[4];
        self::$SCHEMA_STATUS = $m[5];
        self::$SCHEMA_DESCRIPTION = $m[6];
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[7];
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
        if (isset($this->destinationCidr)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_CIDR, $this->destinationCidr, 1);
        }
        if (isset($this->targetSubnet)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_SUBNET, $this->targetSubnet, 2);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type, 3);
        }
        if (isset($this->origin)) {
            $serializer->serializeString(self::$SCHEMA_ORIGIN, $this->origin, 4);
        }
        if (isset($this->status)) {
            $serializer->serializeStruct(self::$SCHEMA_STATUS, $this->status, 5);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 6);
        }
        if (isset($this->transitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->transitGatewayAttachmentId, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->clientVpnEndpointId,
            1 => $this->destinationCidr,
            2 => $this->targetSubnet,
            3 => $this->type,
            4 => $this->origin,
            5 => $this->status,
            6 => $this->description,
            7 => $this->transitGatewayAttachmentId,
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
            $this->destinationCidr,
            $this->targetSubnet,
            $this->type,
            $this->origin,
            $this->status,
            $this->description,
            $this->transitGatewayAttachmentId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
