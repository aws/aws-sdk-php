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
 * The transit gateway options.
 */
final class ModifyTransitGatewayOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyTransitGatewayOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ADD_TRANSIT_GATEWAY_CIDR_BLOCKS;
    private static Schema $SCHEMA_REMOVE_TRANSIT_GATEWAY_CIDR_BLOCKS;
    private static Schema $SCHEMA_VPN_ECMP_SUPPORT;
    private static Schema $SCHEMA_DNS_SUPPORT;
    private static Schema $SCHEMA_SECURITY_GROUP_REFERENCING_SUPPORT;
    private static Schema $SCHEMA_AUTO_ACCEPT_SHARED_ATTACHMENTS;
    private static Schema $SCHEMA_DEFAULT_ROUTE_TABLE_ASSOCIATION;
    private static Schema $SCHEMA_ASSOCIATION_DEFAULT_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_DEFAULT_ROUTE_TABLE_PROPAGATION;
    private static Schema $SCHEMA_PROPAGATION_DEFAULT_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_AMAZON_SIDE_ASN;
    private static Schema $SCHEMA_ENCRYPTION_SUPPORT;

    public readonly ?VpnEcmpSupportValue $vpnEcmpSupport;
    public readonly ?DnsSupportValue $dnsSupport;
    public readonly ?SecurityGroupReferencingSupportValue $securityGroupReferencingSupport;
    public readonly ?AutoAcceptSharedAttachmentsValue $autoAcceptSharedAttachments;
    public readonly ?DefaultRouteTableAssociationValue $defaultRouteTableAssociation;
    public readonly ?DefaultRouteTablePropagationValue $defaultRouteTablePropagation;
    public readonly ?EncryptionSupportOptionValue $encryptionSupport;

    /**
     * @param list<string>|null $addTransitGatewayCidrBlocks
     * @param list<string>|null $removeTransitGatewayCidrBlocks
     * @param ?VpnEcmpSupportValue $vpnEcmpSupport Enable or disable Equal Cost Multipath Protocol support.
     * @param ?DnsSupportValue $dnsSupport Enable or disable DNS support.
     * @param ?SecurityGroupReferencingSupportValue $securityGroupReferencingSupport Enables you to reference a security
     *        group across VPCs attached to a transit gateway to simplify security group management. This option is disabled
     * by
     *        default. For more information about security group referencing, see Security group referencing in the Amazon
     * Web
     *        Services Transit Gateways Guide.
     * @param ?AutoAcceptSharedAttachmentsValue $autoAcceptSharedAttachments Enable or disable automatic acceptance of
     *        attachment requests.
     * @param ?DefaultRouteTableAssociationValue $defaultRouteTableAssociation Enable or disable automatic association with
     *        the default association route table.
     * @param ?string $associationDefaultRouteTableId The ID of the default association route table.
     * @param ?DefaultRouteTablePropagationValue $defaultRouteTablePropagation Indicates whether resource attachments
     *        automatically propagate routes to the default propagation route table. Enabled by default. If
     *        defaultRouteTablePropagation is set to enable, Amazon Web Services Transit Gateway will create the default
     * transit
     *        gateway route table.
     * @param ?string $propagationDefaultRouteTableId The ID of the default propagation route table.
     * @param ?int $amazonSideAsn A private Autonomous System Number (ASN) for the Amazon side of a BGP session. The range
     *        is 64512 to 65534 for 16-bit ASNs and 4200000000 to 4294967294 for 32-bit ASNs. The modify ASN operation is
     * not
     *        allowed on a transit gateway if it has the following attachments: Dynamic VPN Static VPN Direct Connect
     * Gateway
     *        Connect VPN Concentrator Client VPN You must first delete all transit gateway attachments configured prior to
     *        modifying the ASN on the transit gateway.
     * @param ?EncryptionSupportOptionValue $encryptionSupport Enable or disable encryption support for VPC Encryption
     *        Control.
     */
    public function __construct(
        public readonly ?array $addTransitGatewayCidrBlocks = null,
        public readonly ?array $removeTransitGatewayCidrBlocks = null,
        VpnEcmpSupportValue|string|null $vpnEcmpSupport = null,
        DnsSupportValue|string|null $dnsSupport = null,
        SecurityGroupReferencingSupportValue|string|null $securityGroupReferencingSupport = null,
        AutoAcceptSharedAttachmentsValue|string|null $autoAcceptSharedAttachments = null,
        DefaultRouteTableAssociationValue|string|null $defaultRouteTableAssociation = null,
        public readonly ?string $associationDefaultRouteTableId = null,
        DefaultRouteTablePropagationValue|string|null $defaultRouteTablePropagation = null,
        public readonly ?string $propagationDefaultRouteTableId = null,
        public readonly ?int $amazonSideAsn = null,
        EncryptionSupportOptionValue|string|null $encryptionSupport = null
    ) {
        $this->vpnEcmpSupport = $vpnEcmpSupport === null || $vpnEcmpSupport instanceof VpnEcmpSupportValue ? $vpnEcmpSupport : VpnEcmpSupportValue::fromValue($vpnEcmpSupport);
        $this->dnsSupport = $dnsSupport === null || $dnsSupport instanceof DnsSupportValue ? $dnsSupport : DnsSupportValue::fromValue($dnsSupport);
        $this->securityGroupReferencingSupport = $securityGroupReferencingSupport === null || $securityGroupReferencingSupport instanceof SecurityGroupReferencingSupportValue ? $securityGroupReferencingSupport : SecurityGroupReferencingSupportValue::fromValue($securityGroupReferencingSupport);
        $this->autoAcceptSharedAttachments = $autoAcceptSharedAttachments === null || $autoAcceptSharedAttachments instanceof AutoAcceptSharedAttachmentsValue ? $autoAcceptSharedAttachments : AutoAcceptSharedAttachmentsValue::fromValue($autoAcceptSharedAttachments);
        $this->defaultRouteTableAssociation = $defaultRouteTableAssociation === null || $defaultRouteTableAssociation instanceof DefaultRouteTableAssociationValue ? $defaultRouteTableAssociation : DefaultRouteTableAssociationValue::fromValue($defaultRouteTableAssociation);
        $this->defaultRouteTablePropagation = $defaultRouteTablePropagation === null || $defaultRouteTablePropagation instanceof DefaultRouteTablePropagationValue ? $defaultRouteTablePropagation : DefaultRouteTablePropagationValue::fromValue($defaultRouteTablePropagation);
        $this->encryptionSupport = $encryptionSupport === null || $encryptionSupport instanceof EncryptionSupportOptionValue ? $encryptionSupport : EncryptionSupportOptionValue::fromValue($encryptionSupport);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyTransitGatewayOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ADD_TRANSIT_GATEWAY_CIDR_BLOCKS = $m[0];
        self::$SCHEMA_REMOVE_TRANSIT_GATEWAY_CIDR_BLOCKS = $m[1];
        self::$SCHEMA_VPN_ECMP_SUPPORT = $m[2];
        self::$SCHEMA_DNS_SUPPORT = $m[3];
        self::$SCHEMA_SECURITY_GROUP_REFERENCING_SUPPORT = $m[4];
        self::$SCHEMA_AUTO_ACCEPT_SHARED_ATTACHMENTS = $m[5];
        self::$SCHEMA_DEFAULT_ROUTE_TABLE_ASSOCIATION = $m[6];
        self::$SCHEMA_ASSOCIATION_DEFAULT_ROUTE_TABLE_ID = $m[7];
        self::$SCHEMA_DEFAULT_ROUTE_TABLE_PROPAGATION = $m[8];
        self::$SCHEMA_PROPAGATION_DEFAULT_ROUTE_TABLE_ID = $m[9];
        self::$SCHEMA_AMAZON_SIDE_ASN = $m[10];
        self::$SCHEMA_ENCRYPTION_SUPPORT = $m[11];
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
        if (isset($this->addTransitGatewayCidrBlocks)) {
            $serializer->serializeList(self::$SCHEMA_ADD_TRANSIT_GATEWAY_CIDR_BLOCKS, $this->addTransitGatewayCidrBlocks, 0);
        }
        if (isset($this->removeTransitGatewayCidrBlocks)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE_TRANSIT_GATEWAY_CIDR_BLOCKS, $this->removeTransitGatewayCidrBlocks, 1);
        }
        if (isset($this->vpnEcmpSupport)) {
            $serializer->serializeString(self::$SCHEMA_VPN_ECMP_SUPPORT, $this->vpnEcmpSupport->value, 2);
        }
        if (isset($this->dnsSupport)) {
            $serializer->serializeString(self::$SCHEMA_DNS_SUPPORT, $this->dnsSupport->value, 3);
        }
        if (isset($this->securityGroupReferencingSupport)) {
            $serializer->serializeString(self::$SCHEMA_SECURITY_GROUP_REFERENCING_SUPPORT, $this->securityGroupReferencingSupport->value, 4);
        }
        if (isset($this->autoAcceptSharedAttachments)) {
            $serializer->serializeString(self::$SCHEMA_AUTO_ACCEPT_SHARED_ATTACHMENTS, $this->autoAcceptSharedAttachments->value, 5);
        }
        if (isset($this->defaultRouteTableAssociation)) {
            $serializer->serializeString(self::$SCHEMA_DEFAULT_ROUTE_TABLE_ASSOCIATION, $this->defaultRouteTableAssociation->value, 6);
        }
        if (isset($this->associationDefaultRouteTableId)) {
            $serializer->serializeString(self::$SCHEMA_ASSOCIATION_DEFAULT_ROUTE_TABLE_ID, $this->associationDefaultRouteTableId, 7);
        }
        if (isset($this->defaultRouteTablePropagation)) {
            $serializer->serializeString(self::$SCHEMA_DEFAULT_ROUTE_TABLE_PROPAGATION, $this->defaultRouteTablePropagation->value, 8);
        }
        if (isset($this->propagationDefaultRouteTableId)) {
            $serializer->serializeString(self::$SCHEMA_PROPAGATION_DEFAULT_ROUTE_TABLE_ID, $this->propagationDefaultRouteTableId, 9);
        }
        if (isset($this->amazonSideAsn)) {
            $serializer->serializeInteger(self::$SCHEMA_AMAZON_SIDE_ASN, $this->amazonSideAsn, 10);
        }
        if (isset($this->encryptionSupport)) {
            $serializer->serializeString(self::$SCHEMA_ENCRYPTION_SUPPORT, $this->encryptionSupport->value, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->addTransitGatewayCidrBlocks,
            1 => $this->removeTransitGatewayCidrBlocks,
            2 => $this->vpnEcmpSupport,
            3 => $this->dnsSupport,
            4 => $this->securityGroupReferencingSupport,
            5 => $this->autoAcceptSharedAttachments,
            6 => $this->defaultRouteTableAssociation,
            7 => $this->associationDefaultRouteTableId,
            8 => $this->defaultRouteTablePropagation,
            9 => $this->propagationDefaultRouteTableId,
            10 => $this->amazonSideAsn,
            11 => $this->encryptionSupport,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->addTransitGatewayCidrBlocks,
            $this->removeTransitGatewayCidrBlocks,
            $this->vpnEcmpSupport,
            $this->dnsSupport,
            $this->securityGroupReferencingSupport,
            $this->autoAcceptSharedAttachments,
            $this->defaultRouteTableAssociation,
            $this->associationDefaultRouteTableId,
            $this->defaultRouteTablePropagation,
            $this->propagationDefaultRouteTableId,
            $this->amazonSideAsn,
            $this->encryptionSupport
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
