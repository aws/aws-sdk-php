<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Describes a VPN connection.
 */
final class VpnConnection implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpnConnection';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CATEGORY;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_VPN_CONCENTRATOR_ID;
    private static Schema $SCHEMA_CORE_NETWORK_ARN;
    private static Schema $SCHEMA_CORE_NETWORK_ATTACHMENT_ARN;
    private static Schema $SCHEMA_GATEWAY_ASSOCIATION_STATE;
    private static Schema $SCHEMA_OPTIONS;
    private static Schema $SCHEMA_ROUTES;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_VGW_TELEMETRY;
    private static Schema $SCHEMA_PRE_SHARED_KEY_ARN;
    private static Schema $SCHEMA_VPN_CONNECTION_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_CUSTOMER_GATEWAY_CONFIGURATION;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_CUSTOMER_GATEWAY_ID;
    private static Schema $SCHEMA_VPN_GATEWAY_ID;

    public readonly ?GatewayAssociationState $gatewayAssociationState;
    public readonly ?VpnState $state;
    public readonly ?GatewayType $type;

    /**
     * @param ?string $category The category of the VPN connection. A value of VPN indicates an Amazon Web Services VPN
     *        connection. A value of VPN-Classic indicates an Amazon Web Services Classic VPN connection.
     * @param ?string $transitGatewayId The ID of the transit gateway associated with the VPN connection.
     * @param ?string $vpnConcentratorId The ID of the VPN concentrator associated with the VPN connection.
     * @param ?string $coreNetworkArn The ARN of the core network.
     * @param ?string $coreNetworkAttachmentArn The ARN of the core network attachment.
     * @param ?GatewayAssociationState $gatewayAssociationState The current state of the gateway association.
     * @param ?VpnConnectionOptions $options The VPN connection options.
     * @param list<\Aws\Services\Ec2\Shape\VpnStaticRoute>|null $routes
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param list<\Aws\Services\Ec2\Shape\VgwTelemetry>|null $vgwTelemetry
     * @param ?string $preSharedKeyArn The Amazon Resource Name (ARN) of the Secrets Manager secret storing the pre-shared
     *        key(s) for the VPN connection.
     * @param ?string $vpnConnectionId The ID of the VPN connection.
     * @param ?VpnState $state The current state of the VPN connection.
     * @param ?string $customerGatewayConfiguration The configuration information for the VPN connection's customer gateway
     *        (in the native XML format). This element is always present in the CreateVpnConnection response; however, it's
     * present
     *        in the DescribeVpnConnections response only if the VPN connection is in the pending or available state.
     * @param ?GatewayType $type The type of VPN connection.
     * @param ?string $customerGatewayId The ID of the customer gateway at your end of the VPN connection.
     * @param ?string $vpnGatewayId The ID of the virtual private gateway at the Amazon Web Services side of the VPN
     *        connection.
     */
    public function __construct(
        public readonly ?string $category = null,
        public readonly ?string $transitGatewayId = null,
        public readonly ?string $vpnConcentratorId = null,
        public readonly ?string $coreNetworkArn = null,
        public readonly ?string $coreNetworkAttachmentArn = null,
        GatewayAssociationState|string|null $gatewayAssociationState = null,
        public readonly ?VpnConnectionOptions $options = null,
        public readonly ?array $routes = null,
        public readonly ?array $tags = null,
        public readonly ?array $vgwTelemetry = null,
        public readonly ?string $preSharedKeyArn = null,
        public readonly ?string $vpnConnectionId = null,
        VpnState|string|null $state = null,
        /** @sensitive */
        public readonly ?string $customerGatewayConfiguration = null,
        GatewayType|string|null $type = null,
        public readonly ?string $customerGatewayId = null,
        public readonly ?string $vpnGatewayId = null
    ) {
        $this->gatewayAssociationState = $gatewayAssociationState === null || $gatewayAssociationState instanceof GatewayAssociationState ? $gatewayAssociationState : GatewayAssociationState::fromValue($gatewayAssociationState);
        $this->state = $state === null || $state instanceof VpnState ? $state : VpnState::fromValue($state);
        $this->type = $type === null || $type instanceof GatewayType ? $type : GatewayType::fromValue($type);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vpnConnection();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CATEGORY = $m[0];
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[1];
        self::$SCHEMA_VPN_CONCENTRATOR_ID = $m[2];
        self::$SCHEMA_CORE_NETWORK_ARN = $m[3];
        self::$SCHEMA_CORE_NETWORK_ATTACHMENT_ARN = $m[4];
        self::$SCHEMA_GATEWAY_ASSOCIATION_STATE = $m[5];
        self::$SCHEMA_OPTIONS = $m[6];
        self::$SCHEMA_ROUTES = $m[7];
        self::$SCHEMA_TAGS = $m[8];
        self::$SCHEMA_VGW_TELEMETRY = $m[9];
        self::$SCHEMA_PRE_SHARED_KEY_ARN = $m[10];
        self::$SCHEMA_VPN_CONNECTION_ID = $m[11];
        self::$SCHEMA_STATE = $m[12];
        self::$SCHEMA_CUSTOMER_GATEWAY_CONFIGURATION = $m[13];
        self::$SCHEMA_TYPE = $m[14];
        self::$SCHEMA_CUSTOMER_GATEWAY_ID = $m[15];
        self::$SCHEMA_VPN_GATEWAY_ID = $m[16];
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
        if (isset($this->category)) {
            $serializer->serializeString(self::$SCHEMA_CATEGORY, $this->category, 0);
        }
        if (isset($this->transitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ID, $this->transitGatewayId, 1);
        }
        if (isset($this->vpnConcentratorId)) {
            $serializer->serializeString(self::$SCHEMA_VPN_CONCENTRATOR_ID, $this->vpnConcentratorId, 2);
        }
        if (isset($this->coreNetworkArn)) {
            $serializer->serializeString(self::$SCHEMA_CORE_NETWORK_ARN, $this->coreNetworkArn, 3);
        }
        if (isset($this->coreNetworkAttachmentArn)) {
            $serializer->serializeString(self::$SCHEMA_CORE_NETWORK_ATTACHMENT_ARN, $this->coreNetworkAttachmentArn, 4);
        }
        if (isset($this->gatewayAssociationState)) {
            $serializer->serializeString(self::$SCHEMA_GATEWAY_ASSOCIATION_STATE, $this->gatewayAssociationState->value, 5);
        }
        if (isset($this->options)) {
            $serializer->serializeStruct(self::$SCHEMA_OPTIONS, $this->options, 6);
        }
        if (isset($this->routes)) {
            $serializer->serializeList(self::$SCHEMA_ROUTES, $this->routes, 7);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 8);
        }
        if (isset($this->vgwTelemetry)) {
            $serializer->serializeList(self::$SCHEMA_VGW_TELEMETRY, $this->vgwTelemetry, 9);
        }
        if (isset($this->preSharedKeyArn)) {
            $serializer->serializeString(self::$SCHEMA_PRE_SHARED_KEY_ARN, $this->preSharedKeyArn, 10);
        }
        if (isset($this->vpnConnectionId)) {
            $serializer->serializeString(self::$SCHEMA_VPN_CONNECTION_ID, $this->vpnConnectionId, 11);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 12);
        }
        if (isset($this->customerGatewayConfiguration)) {
            $serializer->serializeString(self::$SCHEMA_CUSTOMER_GATEWAY_CONFIGURATION, $this->customerGatewayConfiguration, 13);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 14);
        }
        if (isset($this->customerGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_CUSTOMER_GATEWAY_ID, $this->customerGatewayId, 15);
        }
        if (isset($this->vpnGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_VPN_GATEWAY_ID, $this->vpnGatewayId, 16);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->category,
            1 => $this->transitGatewayId,
            2 => $this->vpnConcentratorId,
            3 => $this->coreNetworkArn,
            4 => $this->coreNetworkAttachmentArn,
            5 => $this->gatewayAssociationState,
            6 => $this->options,
            7 => $this->routes,
            8 => $this->tags,
            9 => $this->vgwTelemetry,
            10 => $this->preSharedKeyArn,
            11 => $this->vpnConnectionId,
            12 => $this->state,
            13 => $this->customerGatewayConfiguration,
            14 => $this->type,
            15 => $this->customerGatewayId,
            16 => $this->vpnGatewayId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->category,
            $this->transitGatewayId,
            $this->vpnConcentratorId,
            $this->coreNetworkArn,
            $this->coreNetworkAttachmentArn,
            $this->gatewayAssociationState,
            $this->options,
            $this->routes,
            $this->tags,
            $this->vgwTelemetry,
            $this->preSharedKeyArn,
            $this->vpnConnectionId,
            $this->state,
            $this->customerGatewayConfiguration,
            $this->type,
            $this->customerGatewayId,
            $this->vpnGatewayId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
