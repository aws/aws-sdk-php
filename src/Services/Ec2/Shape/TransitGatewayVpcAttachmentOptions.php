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
 * Describes the VPC attachment options.
 */
final class TransitGatewayVpcAttachmentOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayVpcAttachmentOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DNS_SUPPORT;
    private static Schema $SCHEMA_SECURITY_GROUP_REFERENCING_SUPPORT;
    private static Schema $SCHEMA_IPV6_SUPPORT;
    private static Schema $SCHEMA_APPLIANCE_MODE_SUPPORT;

    public readonly ?DnsSupportValue $dnsSupport;
    public readonly ?SecurityGroupReferencingSupportValue $securityGroupReferencingSupport;
    public readonly ?Ipv6SupportValue $ipv6Support;
    public readonly ?ApplianceModeSupportValue $applianceModeSupport;

    /**
     * @param ?DnsSupportValue $dnsSupport Indicates whether DNS support is enabled.
     * @param ?SecurityGroupReferencingSupportValue $securityGroupReferencingSupport Enables you to reference a security
     *        group across VPCs attached to a transit gateway to simplify security group management. This option is enabled
     * by
     *        default. For more information about security group referencing, see Security group referencing in the Amazon
     * Web
     *        Services Transit Gateways Guide.
     * @param ?Ipv6SupportValue $ipv6Support Indicates whether IPv6 support is disabled.
     * @param ?ApplianceModeSupportValue $applianceModeSupport Indicates whether appliance mode support is enabled.
     */
    public function __construct(
        DnsSupportValue|string|null $dnsSupport = null,
        SecurityGroupReferencingSupportValue|string|null $securityGroupReferencingSupport = null,
        Ipv6SupportValue|string|null $ipv6Support = null,
        ApplianceModeSupportValue|string|null $applianceModeSupport = null
    ) {
        $this->dnsSupport = $dnsSupport === null || $dnsSupport instanceof DnsSupportValue ? $dnsSupport : DnsSupportValue::fromValue($dnsSupport);
        $this->securityGroupReferencingSupport = $securityGroupReferencingSupport === null || $securityGroupReferencingSupport instanceof SecurityGroupReferencingSupportValue ? $securityGroupReferencingSupport : SecurityGroupReferencingSupportValue::fromValue($securityGroupReferencingSupport);
        $this->ipv6Support = $ipv6Support === null || $ipv6Support instanceof Ipv6SupportValue ? $ipv6Support : Ipv6SupportValue::fromValue($ipv6Support);
        $this->applianceModeSupport = $applianceModeSupport === null || $applianceModeSupport instanceof ApplianceModeSupportValue ? $applianceModeSupport : ApplianceModeSupportValue::fromValue($applianceModeSupport);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayVpcAttachmentOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DNS_SUPPORT = $m[0];
        self::$SCHEMA_SECURITY_GROUP_REFERENCING_SUPPORT = $m[1];
        self::$SCHEMA_IPV6_SUPPORT = $m[2];
        self::$SCHEMA_APPLIANCE_MODE_SUPPORT = $m[3];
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
        if (isset($this->dnsSupport)) {
            $serializer->serializeString(self::$SCHEMA_DNS_SUPPORT, $this->dnsSupport->value, 0);
        }
        if (isset($this->securityGroupReferencingSupport)) {
            $serializer->serializeString(self::$SCHEMA_SECURITY_GROUP_REFERENCING_SUPPORT, $this->securityGroupReferencingSupport->value, 1);
        }
        if (isset($this->ipv6Support)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_SUPPORT, $this->ipv6Support->value, 2);
        }
        if (isset($this->applianceModeSupport)) {
            $serializer->serializeString(self::$SCHEMA_APPLIANCE_MODE_SUPPORT, $this->applianceModeSupport->value, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dnsSupport,
            1 => $this->securityGroupReferencingSupport,
            2 => $this->ipv6Support,
            3 => $this->applianceModeSupport,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dnsSupport,
            $this->securityGroupReferencingSupport,
            $this->ipv6Support,
            $this->applianceModeSupport
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
