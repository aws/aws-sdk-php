<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AttributeBooleanValue;
use Aws\Services\Ec2\Shape\AttributeValue;
use Aws\Services\Ec2\Shape\ConnectionTrackingSpecificationRequest;
use Aws\Services\Ec2\Shape\EnaSrdSpecification;
use Aws\Services\Ec2\Shape\NetworkInterfaceAttachmentChanges;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the parameters for ModifyNetworkInterfaceAttribute.
 */
final class ModifyNetworkInterfaceAttributeRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyNetworkInterfaceAttributeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_ENA_SRD_SPECIFICATION;
    private static Schema $SCHEMA_ENABLE_PRIMARY_IPV6;
    private static Schema $SCHEMA_CONNECTION_TRACKING_SPECIFICATION;
    private static Schema $SCHEMA_ASSOCIATE_PUBLIC_IP_ADDRESS;
    private static Schema $SCHEMA_ASSOCIATED_SUBNET_IDS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_SOURCE_DEST_CHECK;
    private static Schema $SCHEMA_GROUPS;
    private static Schema $SCHEMA_ATTACHMENT;

    /**
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param ?EnaSrdSpecification $enaSrdSpecification Updates the ENA Express configuration for the network interface
     *        that’s attached to the instance.
     * @param ?bool $enablePrimaryIpv6 If you’re modifying a network interface in a dual-stack or IPv6-only subnet, you
     *        have the option to assign a primary IPv6 IP address. A primary IPv6 address is an IPv6 GUA address associated
     * with an
     *        ENI that you have enabled to use a primary IPv6 address. Use this option if the instance that this ENI will be
     *        attached to relies on its IPv6 address not changing. Amazon Web Services will automatically assign an IPv6
     * address
     *        associated with the ENI attached to your instance to be the primary IPv6 address. Once you enable an IPv6 GUA
     * address
     *        to be a primary IPv6, you cannot disable it. When you enable an IPv6 GUA address to be a primary IPv6, the
     * first IPv6
     *        GUA will be made the primary IPv6 address until the instance is terminated or the network interface is
     * detached. If
     *        you have multiple IPv6 addresses associated with an ENI attached to your instance and you enable a primary
     * IPv6
     *        address, the first IPv6 GUA address associated with the ENI becomes the primary IPv6 address.
     * @param ?ConnectionTrackingSpecificationRequest $connectionTrackingSpecification A connection tracking specification.
     * @param ?bool $associatePublicIpAddress Indicates whether to assign a public IPv4 address to a network interface. This
     *        option can be enabled for any network interface but will only apply to the primary network interface (eth0).
     * @param list<string>|null $associatedSubnetIds
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?AttributeValue $description A description for the network interface.
     * @param ?AttributeBooleanValue $sourceDestCheck Enable or disable source/destination checks, which ensure that the
     *        instance is either the source or the destination of any traffic that it receives. If the value is true,
     *        source/destination checks are enabled; otherwise, they are disabled. The default value is true. You must
     * disable
     *        source/destination checks if the instance runs services such as network address translation, routing, or
     * firewalls.
     * @param list<string>|null $groups
     * @param ?NetworkInterfaceAttachmentChanges $attachment Information about the interface attachment. If modifying the
     *        delete on termination attribute, you must specify the ID of the interface attachment.
     */
    public function __construct(
        public readonly ?string $networkInterfaceId = null,
        public readonly ?EnaSrdSpecification $enaSrdSpecification = null,
        public readonly ?bool $enablePrimaryIpv6 = null,
        public readonly ?ConnectionTrackingSpecificationRequest $connectionTrackingSpecification = null,
        public readonly ?bool $associatePublicIpAddress = null,
        public readonly ?array $associatedSubnetIds = null,
        public readonly ?bool $dryRun = null,
        public readonly ?AttributeValue $description = null,
        public readonly ?AttributeBooleanValue $sourceDestCheck = null,
        public readonly ?array $groups = null,
        public readonly ?NetworkInterfaceAttachmentChanges $attachment = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyNetworkInterfaceAttributeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[0];
        self::$SCHEMA_ENA_SRD_SPECIFICATION = $m[1];
        self::$SCHEMA_ENABLE_PRIMARY_IPV6 = $m[2];
        self::$SCHEMA_CONNECTION_TRACKING_SPECIFICATION = $m[3];
        self::$SCHEMA_ASSOCIATE_PUBLIC_IP_ADDRESS = $m[4];
        self::$SCHEMA_ASSOCIATED_SUBNET_IDS = $m[5];
        self::$SCHEMA_DRY_RUN = $m[6];
        self::$SCHEMA_DESCRIPTION = $m[7];
        self::$SCHEMA_SOURCE_DEST_CHECK = $m[8];
        self::$SCHEMA_GROUPS = $m[9];
        self::$SCHEMA_ATTACHMENT = $m[10];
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
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 0);
        }
        if (isset($this->enaSrdSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_ENA_SRD_SPECIFICATION, $this->enaSrdSpecification, 1);
        }
        if (isset($this->enablePrimaryIpv6)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENABLE_PRIMARY_IPV6, $this->enablePrimaryIpv6, 2);
        }
        if (isset($this->connectionTrackingSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_CONNECTION_TRACKING_SPECIFICATION, $this->connectionTrackingSpecification, 3);
        }
        if (isset($this->associatePublicIpAddress)) {
            $serializer->serializeBoolean(self::$SCHEMA_ASSOCIATE_PUBLIC_IP_ADDRESS, $this->associatePublicIpAddress, 4);
        }
        if (isset($this->associatedSubnetIds)) {
            $serializer->serializeList(self::$SCHEMA_ASSOCIATED_SUBNET_IDS, $this->associatedSubnetIds, 5);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 6);
        }
        if (isset($this->description)) {
            $serializer->serializeStruct(self::$SCHEMA_DESCRIPTION, $this->description, 7);
        }
        if (isset($this->sourceDestCheck)) {
            $serializer->serializeStruct(self::$SCHEMA_SOURCE_DEST_CHECK, $this->sourceDestCheck, 8);
        }
        if (isset($this->groups)) {
            $serializer->serializeList(self::$SCHEMA_GROUPS, $this->groups, 9);
        }
        if (isset($this->attachment)) {
            $serializer->serializeStruct(self::$SCHEMA_ATTACHMENT, $this->attachment, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInterfaceId,
            1 => $this->enaSrdSpecification,
            2 => $this->enablePrimaryIpv6,
            3 => $this->connectionTrackingSpecification,
            4 => $this->associatePublicIpAddress,
            5 => $this->associatedSubnetIds,
            6 => $this->dryRun,
            7 => $this->description,
            8 => $this->sourceDestCheck,
            9 => $this->groups,
            10 => $this->attachment,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkInterfaceId,
            $this->enaSrdSpecification,
            $this->enablePrimaryIpv6,
            $this->connectionTrackingSpecification,
            $this->associatePublicIpAddress,
            $this->associatedSubnetIds,
            $this->dryRun,
            $this->description,
            $this->sourceDestCheck,
            $this->groups,
            $this->attachment
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
