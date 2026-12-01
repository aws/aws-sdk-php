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

final class ReleaseIpamPoolAllocationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ReleaseIpamPoolAllocationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_POOL_ID;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_IPAM_POOL_ALLOCATION_ID;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $ipamPoolId The ID of the IPAM pool which contains the allocation you want to release.
     * @param ?string $cidr The CIDR of the allocation you want to release.
     * @param ?string $ipamPoolAllocationId The ID of the allocation.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $ipamPoolId = null,
        public readonly ?string $cidr = null,
        public readonly ?string $ipamPoolAllocationId = null,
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
        $s = Schemas::releaseIpamPoolAllocationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_POOL_ID = $m[0];
        self::$SCHEMA_CIDR = $m[1];
        self::$SCHEMA_IPAM_POOL_ALLOCATION_ID = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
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
        if (isset($this->cidr)) {
            $serializer->serializeString(self::$SCHEMA_CIDR, $this->cidr, 1);
        }
        if (isset($this->ipamPoolAllocationId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POOL_ALLOCATION_ID, $this->ipamPoolAllocationId, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamPoolId,
            1 => $this->cidr,
            2 => $this->ipamPoolAllocationId,
            3 => $this->dryRun,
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
            $this->cidr,
            $this->ipamPoolAllocationId,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
