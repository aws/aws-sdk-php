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

final class ProvisionPublicIpv4PoolCidrRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ProvisionPublicIpv4PoolCidrRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_POOL_ID;
    private static Schema $SCHEMA_POOL_ID;
    private static Schema $SCHEMA_NETMASK_LENGTH;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_NETWORK_BORDER_GROUP;

    /**
     * @param ?string $ipamPoolId The ID of the IPAM pool you would like to use to allocate this CIDR.
     * @param ?string $poolId The ID of the public IPv4 pool you would like to use for this CIDR.
     * @param ?int $netmaskLength The netmask length of the CIDR you would like to allocate to the public IPv4 pool. The
     *        least specific netmask length you can define is 24.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $networkBorderGroup The Availability Zone (AZ) or Local Zone (LZ) network border group that the
     *        resource that the IP address is assigned to is in. Defaults to an AZ network border group. For more
     * information on
     *        available Local Zones, see Local Zone availability in the Amazon EC2 User Guide.
     */
    public function __construct(
        public readonly ?string $ipamPoolId = null,
        public readonly ?string $poolId = null,
        public readonly ?int $netmaskLength = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $networkBorderGroup = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::provisionPublicIpv4PoolCidrRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_POOL_ID = $m[0];
        self::$SCHEMA_POOL_ID = $m[1];
        self::$SCHEMA_NETMASK_LENGTH = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_NETWORK_BORDER_GROUP = $m[4];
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
        if (isset($this->ipamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POOL_ID, $this->ipamPoolId, 0);
        }
        if (isset($this->poolId)) {
            $serializer->serializeString(self::$SCHEMA_POOL_ID, $this->poolId, 1);
        }
        if (isset($this->netmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_NETMASK_LENGTH, $this->netmaskLength, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->networkBorderGroup)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_BORDER_GROUP, $this->networkBorderGroup, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamPoolId,
            1 => $this->poolId,
            2 => $this->netmaskLength,
            3 => $this->dryRun,
            4 => $this->networkBorderGroup,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamPoolId,
            $this->poolId,
            $this->netmaskLength,
            $this->dryRun,
            $this->networkBorderGroup
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
