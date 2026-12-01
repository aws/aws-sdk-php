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
 * Describes the options for a transit gateway.
 */
final class TransitGatewayRequestOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayRequestOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AMAZON_SIDE_ASN;
    private static Schema $SCHEMA_AUTO_ACCEPT_SHARED_ATTACHMENTS;
    private static Schema $SCHEMA_DEFAULT_ROUTE_TABLE_ASSOCIATION;
    private static Schema $SCHEMA_DEFAULT_ROUTE_TABLE_PROPAGATION;
    private static Schema $SCHEMA_VPN_ECMP_SUPPORT;
    private static Schema $SCHEMA_DNS_SUPPORT;
    private static Schema $SCHEMA_SECURITY_GROUP_REFERENCING_SUPPORT;
    private static Schema $SCHEMA_MULTICAST_SUPPORT;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_CIDR_BLOCKS;

    public readonly ?AutoAcceptSharedAttachmentsValue $autoAcceptSharedAttachments;
    public readonly ?DefaultRouteTableAssociationValue $defaultRouteTableAssociation;
    public readonly ?DefaultRouteTablePropagationValue $defaultRouteTablePropagation;
    public readonly ?VpnEcmpSupportValue $vpnEcmpSupport;
    public readonly ?DnsSupportValue $dnsSupport;
    public readonly ?SecurityGroupReferencingSupportValue $securityGroupReferencingSupport;
    public readonly ?MulticastSupportValue $multicastSupport;

    /**
     * @param ?int $amazonSideAsn A private Autonomous System Number (ASN) for the Amazon side of a BGP session. The range
     *        is 64512 to 65534 for 16-bit ASNs and 4200000000 to 4294967294 for 32-bit ASNs. The default is 64512.
     * @param ?AutoAcceptSharedAttachmentsValue $autoAcceptSharedAttachments Enable or disable automatic acceptance of
     *        attachment requests. Disabled by default.
     * @param ?DefaultRouteTableAssociationValue $defaultRouteTableAssociation Enable or disable automatic association with
     *        the default association route table. Enabled by default.
     * @param ?DefaultRouteTablePropagationValue $defaultRouteTablePropagation Enable or disable automatic propagation of
     *        routes to the default propagation route table. Enabled by default.
     * @param ?VpnEcmpSupportValue $vpnEcmpSupport Enable or disable Equal Cost Multipath Protocol support. Enabled by
     *        default.
     * @param ?DnsSupportValue $dnsSupport Enable or disable DNS support. Enabled by default.
     * @param ?SecurityGroupReferencingSupportValue $securityGroupReferencingSupport Enables you to reference a security
     *        group across VPCs attached to a transit gateway to simplify security group management. This option is disabled
     * by
     *        default. For more information about security group referencing, see Security group referencing in the Amazon
     * Web
     *        Services Transit Gateways Guide.
     * @param ?MulticastSupportValue $multicastSupport Indicates whether multicast is enabled on the transit gateway
     * @param list<string>|null $transitGatewayCidrBlocks
     */
    public function __construct(
        public readonly ?int $amazonSideAsn = null,
        AutoAcceptSharedAttachmentsValue|string|null $autoAcceptSharedAttachments = null,
        DefaultRouteTableAssociationValue|string|null $defaultRouteTableAssociation = null,
        DefaultRouteTablePropagationValue|string|null $defaultRouteTablePropagation = null,
        VpnEcmpSupportValue|string|null $vpnEcmpSupport = null,
        DnsSupportValue|string|null $dnsSupport = null,
        SecurityGroupReferencingSupportValue|string|null $securityGroupReferencingSupport = null,
        MulticastSupportValue|string|null $multicastSupport = null,
        public readonly ?array $transitGatewayCidrBlocks = null
    ) {
        $this->autoAcceptSharedAttachments = $autoAcceptSharedAttachments === null || $autoAcceptSharedAttachments instanceof AutoAcceptSharedAttachmentsValue ? $autoAcceptSharedAttachments : AutoAcceptSharedAttachmentsValue::fromValue($autoAcceptSharedAttachments);
        $this->defaultRouteTableAssociation = $defaultRouteTableAssociation === null || $defaultRouteTableAssociation instanceof DefaultRouteTableAssociationValue ? $defaultRouteTableAssociation : DefaultRouteTableAssociationValue::fromValue($defaultRouteTableAssociation);
        $this->defaultRouteTablePropagation = $defaultRouteTablePropagation === null || $defaultRouteTablePropagation instanceof DefaultRouteTablePropagationValue ? $defaultRouteTablePropagation : DefaultRouteTablePropagationValue::fromValue($defaultRouteTablePropagation);
        $this->vpnEcmpSupport = $vpnEcmpSupport === null || $vpnEcmpSupport instanceof VpnEcmpSupportValue ? $vpnEcmpSupport : VpnEcmpSupportValue::fromValue($vpnEcmpSupport);
        $this->dnsSupport = $dnsSupport === null || $dnsSupport instanceof DnsSupportValue ? $dnsSupport : DnsSupportValue::fromValue($dnsSupport);
        $this->securityGroupReferencingSupport = $securityGroupReferencingSupport === null || $securityGroupReferencingSupport instanceof SecurityGroupReferencingSupportValue ? $securityGroupReferencingSupport : SecurityGroupReferencingSupportValue::fromValue($securityGroupReferencingSupport);
        $this->multicastSupport = $multicastSupport === null || $multicastSupport instanceof MulticastSupportValue ? $multicastSupport : MulticastSupportValue::fromValue($multicastSupport);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayRequestOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AMAZON_SIDE_ASN = $m[0];
        self::$SCHEMA_AUTO_ACCEPT_SHARED_ATTACHMENTS = $m[1];
        self::$SCHEMA_DEFAULT_ROUTE_TABLE_ASSOCIATION = $m[2];
        self::$SCHEMA_DEFAULT_ROUTE_TABLE_PROPAGATION = $m[3];
        self::$SCHEMA_VPN_ECMP_SUPPORT = $m[4];
        self::$SCHEMA_DNS_SUPPORT = $m[5];
        self::$SCHEMA_SECURITY_GROUP_REFERENCING_SUPPORT = $m[6];
        self::$SCHEMA_MULTICAST_SUPPORT = $m[7];
        self::$SCHEMA_TRANSIT_GATEWAY_CIDR_BLOCKS = $m[8];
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
        if (isset($this->amazonSideAsn)) {
            $serializer->serializeInteger(self::$SCHEMA_AMAZON_SIDE_ASN, $this->amazonSideAsn, 0);
        }
        if (isset($this->autoAcceptSharedAttachments)) {
            $serializer->serializeString(self::$SCHEMA_AUTO_ACCEPT_SHARED_ATTACHMENTS, $this->autoAcceptSharedAttachments->value, 1);
        }
        if (isset($this->defaultRouteTableAssociation)) {
            $serializer->serializeString(self::$SCHEMA_DEFAULT_ROUTE_TABLE_ASSOCIATION, $this->defaultRouteTableAssociation->value, 2);
        }
        if (isset($this->defaultRouteTablePropagation)) {
            $serializer->serializeString(self::$SCHEMA_DEFAULT_ROUTE_TABLE_PROPAGATION, $this->defaultRouteTablePropagation->value, 3);
        }
        if (isset($this->vpnEcmpSupport)) {
            $serializer->serializeString(self::$SCHEMA_VPN_ECMP_SUPPORT, $this->vpnEcmpSupport->value, 4);
        }
        if (isset($this->dnsSupport)) {
            $serializer->serializeString(self::$SCHEMA_DNS_SUPPORT, $this->dnsSupport->value, 5);
        }
        if (isset($this->securityGroupReferencingSupport)) {
            $serializer->serializeString(self::$SCHEMA_SECURITY_GROUP_REFERENCING_SUPPORT, $this->securityGroupReferencingSupport->value, 6);
        }
        if (isset($this->multicastSupport)) {
            $serializer->serializeString(self::$SCHEMA_MULTICAST_SUPPORT, $this->multicastSupport->value, 7);
        }
        if (isset($this->transitGatewayCidrBlocks)) {
            $serializer->serializeList(self::$SCHEMA_TRANSIT_GATEWAY_CIDR_BLOCKS, $this->transitGatewayCidrBlocks, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->amazonSideAsn,
            1 => $this->autoAcceptSharedAttachments,
            2 => $this->defaultRouteTableAssociation,
            3 => $this->defaultRouteTablePropagation,
            4 => $this->vpnEcmpSupport,
            5 => $this->dnsSupport,
            6 => $this->securityGroupReferencingSupport,
            7 => $this->multicastSupport,
            8 => $this->transitGatewayCidrBlocks,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->amazonSideAsn,
            $this->autoAcceptSharedAttachments,
            $this->defaultRouteTableAssociation,
            $this->defaultRouteTablePropagation,
            $this->vpnEcmpSupport,
            $this->dnsSupport,
            $this->securityGroupReferencingSupport,
            $this->multicastSupport,
            $this->transitGatewayCidrBlocks
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
