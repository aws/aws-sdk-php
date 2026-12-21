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

final class CreateSecondarySubnetRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateSecondarySubnetRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SECONDARY_NETWORK_ID;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_IPV4_CIDR_BLOCK;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK;

    /**
     * @param ?string $secondaryNetworkId The ID of the secondary network in which to create the secondary subnet.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensure Idempotency.
     * @param ?string $availabilityZone The Availability Zone for the secondary subnet. You must specify either
     *        AvailabilityZone or AvailabilityZoneId, but not both. For a secondary subnet in a virtual-edge secondary
     * network,
     *        specify the Availability Zone that you specified when you created the secondary network.
     * @param ?string $availabilityZoneId The ID of the Availability Zone for the secondary subnet. You must specify either
     *        AvailabilityZone or AvailabilityZoneId, but not both. For a secondary subnet in a virtual-edge secondary
     * network,
     *        specify the Availability Zone that you specified when you created the secondary network. This option is
     * preferred
     *        over AvailabilityZone because it provides a consistent identifier across Amazon Web Services accounts.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $ipv4CidrBlock The IPv4 CIDR block for the secondary subnet. The allowed size for the CIDR block is
     *        between /28 netmask and /12 netmask.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $ipv6CidrBlock The IPv6 CIDR block for the secondary subnet. The CIDR block size must be between /44
     *        and /64. Supported only for virtual-edge secondary networks.
     */
    public function __construct(
        public readonly ?string $secondaryNetworkId = null,
        public readonly ?string $clientToken = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $ipv4CidrBlock = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $ipv6CidrBlock = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createSecondarySubnetRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SECONDARY_NETWORK_ID = $m[0];
        self::$SCHEMA_CLIENT_TOKEN = $m[1];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[2];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
        self::$SCHEMA_IPV4_CIDR_BLOCK = $m[5];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[6];
        self::$SCHEMA_IPV6_CIDR_BLOCK = $m[7];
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
        if (isset($this->secondaryNetworkId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_NETWORK_ID, $this->secondaryNetworkId, 0);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 1);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 2);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
        if (isset($this->ipv4CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV4_CIDR_BLOCK, $this->ipv4CidrBlock, 5);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 6);
        }
        if (isset($this->ipv6CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_CIDR_BLOCK, $this->ipv6CidrBlock, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->secondaryNetworkId,
            1 => $this->clientToken,
            2 => $this->availabilityZone,
            3 => $this->availabilityZoneId,
            4 => $this->dryRun,
            5 => $this->ipv4CidrBlock,
            6 => $this->tagSpecifications,
            7 => $this->ipv6CidrBlock,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->secondaryNetworkId,
            $this->clientToken,
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->dryRun,
            $this->ipv4CidrBlock,
            $this->tagSpecifications,
            $this->ipv6CidrBlock
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
