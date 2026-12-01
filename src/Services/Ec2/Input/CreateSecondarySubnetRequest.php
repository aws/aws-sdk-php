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
    private static Schema $SCHEMA_IPV4_CIDR_BLOCK;
    private static Schema $SCHEMA_SECONDARY_NETWORK_ID;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    /**
     * @param ?string $ipv4CidrBlock The IPv4 CIDR block for the secondary subnet. The CIDR block size must be between /12
     *        and /28.
     * @param ?string $secondaryNetworkId The ID of the secondary network in which to create the secondary subnet.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensure Idempotency.
     * @param ?string $availabilityZone The Availability Zone for the secondary subnet. You cannot specify both
     *        AvailabilityZone and AvailabilityZoneId in the same request.
     * @param ?string $availabilityZoneId The ID of the Availability Zone for the secondary subnet. This option is preferred
     *        over AvailabilityZone as it provides a consistent identifier across Amazon Web Services accounts. You cannot
     * specify
     *        both AvailabilityZone and AvailabilityZoneId in the same request.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?string $ipv4CidrBlock = null,
        public readonly ?string $secondaryNetworkId = null,
        public readonly ?string $clientToken = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $tagSpecifications = null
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
        self::$SCHEMA_IPV4_CIDR_BLOCK = $m[0];
        self::$SCHEMA_SECONDARY_NETWORK_ID = $m[1];
        self::$SCHEMA_CLIENT_TOKEN = $m[2];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[3];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[4];
        self::$SCHEMA_DRY_RUN = $m[5];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[6];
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
        if (isset($this->ipv4CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV4_CIDR_BLOCK, $this->ipv4CidrBlock, 0);
        }
        if (isset($this->secondaryNetworkId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_NETWORK_ID, $this->secondaryNetworkId, 1);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 2);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 3);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 4);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 5);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipv4CidrBlock,
            1 => $this->secondaryNetworkId,
            2 => $this->clientToken,
            3 => $this->availabilityZone,
            4 => $this->availabilityZoneId,
            5 => $this->dryRun,
            6 => $this->tagSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipv4CidrBlock,
            $this->secondaryNetworkId,
            $this->clientToken,
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->dryRun,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
