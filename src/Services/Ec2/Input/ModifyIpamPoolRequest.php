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

final class ModifyIpamPoolRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyIpamPoolRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_POOL_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_AUTO_IMPORT;
    private static Schema $SCHEMA_ALLOCATION_MIN_NETMASK_LENGTH;
    private static Schema $SCHEMA_ALLOCATION_MAX_NETMASK_LENGTH;
    private static Schema $SCHEMA_ALLOCATION_DEFAULT_NETMASK_LENGTH;
    private static Schema $SCHEMA_CLEAR_ALLOCATION_DEFAULT_NETMASK_LENGTH;
    private static Schema $SCHEMA_ADD_ALLOCATION_RESOURCE_TAGS;
    private static Schema $SCHEMA_REMOVE_ALLOCATION_RESOURCE_TAGS;

    /**
     * @param ?string $ipamPoolId The ID of the IPAM pool you want to modify.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $description The description of the IPAM pool you want to modify.
     * @param ?bool $autoImport If true, IPAM will continuously look for resources within the CIDR range of this pool and
     *        automatically import them as allocations into your IPAM. The CIDRs that will be allocated for these resources
     * must
     *        not already be allocated to other resources in order for the import to succeed. IPAM will import a CIDR
     * regardless of
     *        its compliance with the pool's allocation rules, so a resource might be imported and subsequently marked as
     *        noncompliant. If IPAM discovers multiple CIDRs that overlap, IPAM will import the largest CIDR only. If IPAM
     *        discovers multiple CIDRs with matching CIDRs, IPAM will randomly import one of them only. A locale must be set
     * on the
     *        pool for this feature to work.
     * @param ?int $allocationMinNetmaskLength The minimum netmask length required for CIDR allocations in this IPAM pool to
     *        be compliant. Possible netmask lengths for IPv4 addresses are 0 - 32. Possible netmask lengths for IPv6
     * addresses are
     *        0 - 128. The minimum netmask length must be less than the maximum netmask length.
     * @param ?int $allocationMaxNetmaskLength The maximum netmask length possible for CIDR allocations in this IPAM pool to
     *        be compliant. Possible netmask lengths for IPv4 addresses are 0 - 32. Possible netmask lengths for IPv6
     * addresses are
     *        0 - 128.The maximum netmask length must be greater than the minimum netmask length.
     * @param ?int $allocationDefaultNetmaskLength The default netmask length for allocations added to this pool. If, for
     *        example, the CIDR assigned to this pool is 10.0.0.0/8 and you enter 16 here, new allocations will default to
     *        10.0.0.0/16.
     * @param ?bool $clearAllocationDefaultNetmaskLength Clear the default netmask length allocation rule for this pool.
     * @param list<\Aws\Services\Ec2\Shape\RequestIpamResourceTag>|null $addAllocationResourceTags
     * @param list<\Aws\Services\Ec2\Shape\RequestIpamResourceTag>|null $removeAllocationResourceTags
     */
    public function __construct(
        public readonly ?string $ipamPoolId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $description = null,
        public readonly ?bool $autoImport = null,
        public readonly ?int $allocationMinNetmaskLength = null,
        public readonly ?int $allocationMaxNetmaskLength = null,
        public readonly ?int $allocationDefaultNetmaskLength = null,
        public readonly ?bool $clearAllocationDefaultNetmaskLength = null,
        public readonly ?array $addAllocationResourceTags = null,
        public readonly ?array $removeAllocationResourceTags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyIpamPoolRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_POOL_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_AUTO_IMPORT = $m[3];
        self::$SCHEMA_ALLOCATION_MIN_NETMASK_LENGTH = $m[4];
        self::$SCHEMA_ALLOCATION_MAX_NETMASK_LENGTH = $m[5];
        self::$SCHEMA_ALLOCATION_DEFAULT_NETMASK_LENGTH = $m[6];
        self::$SCHEMA_CLEAR_ALLOCATION_DEFAULT_NETMASK_LENGTH = $m[7];
        self::$SCHEMA_ADD_ALLOCATION_RESOURCE_TAGS = $m[8];
        self::$SCHEMA_REMOVE_ALLOCATION_RESOURCE_TAGS = $m[9];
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->autoImport)) {
            $serializer->serializeBoolean(self::$SCHEMA_AUTO_IMPORT, $this->autoImport, 3);
        }
        if (isset($this->allocationMinNetmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_ALLOCATION_MIN_NETMASK_LENGTH, $this->allocationMinNetmaskLength, 4);
        }
        if (isset($this->allocationMaxNetmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_ALLOCATION_MAX_NETMASK_LENGTH, $this->allocationMaxNetmaskLength, 5);
        }
        if (isset($this->allocationDefaultNetmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_ALLOCATION_DEFAULT_NETMASK_LENGTH, $this->allocationDefaultNetmaskLength, 6);
        }
        if (isset($this->clearAllocationDefaultNetmaskLength)) {
            $serializer->serializeBoolean(self::$SCHEMA_CLEAR_ALLOCATION_DEFAULT_NETMASK_LENGTH, $this->clearAllocationDefaultNetmaskLength, 7);
        }
        if (isset($this->addAllocationResourceTags)) {
            $serializer->serializeList(self::$SCHEMA_ADD_ALLOCATION_RESOURCE_TAGS, $this->addAllocationResourceTags, 8);
        }
        if (isset($this->removeAllocationResourceTags)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE_ALLOCATION_RESOURCE_TAGS, $this->removeAllocationResourceTags, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamPoolId,
            1 => $this->dryRun,
            2 => $this->description,
            3 => $this->autoImport,
            4 => $this->allocationMinNetmaskLength,
            5 => $this->allocationMaxNetmaskLength,
            6 => $this->allocationDefaultNetmaskLength,
            7 => $this->clearAllocationDefaultNetmaskLength,
            8 => $this->addAllocationResourceTags,
            9 => $this->removeAllocationResourceTags,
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
            $this->dryRun,
            $this->description,
            $this->autoImport,
            $this->allocationMinNetmaskLength,
            $this->allocationMaxNetmaskLength,
            $this->allocationDefaultNetmaskLength,
            $this->clearAllocationDefaultNetmaskLength,
            $this->addAllocationResourceTags,
            $this->removeAllocationResourceTags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
