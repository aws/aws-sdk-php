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
 * In IPAM, a pool is a collection of contiguous IP addresses CIDRs. Pools enable you to organize your IP addresses
 * according to your routing and security needs. For example, if you have separate routing and security needs for
 * development and production applications, you can create a pool for each.
 */
final class IpamPool implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPool';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_IPAM_POOL_ID;
    private static Schema $SCHEMA_SOURCE_IPAM_POOL_ID;
    private static Schema $SCHEMA_IPAM_POOL_ARN;
    private static Schema $SCHEMA_IPAM_SCOPE_ARN;
    private static Schema $SCHEMA_IPAM_SCOPE_TYPE;
    private static Schema $SCHEMA_IPAM_ARN;
    private static Schema $SCHEMA_IPAM_REGION;
    private static Schema $SCHEMA_LOCALE;
    private static Schema $SCHEMA_POOL_DEPTH;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_MESSAGE;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_AUTO_IMPORT;
    private static Schema $SCHEMA_PUBLICLY_ADVERTISABLE;
    private static Schema $SCHEMA_ADDRESS_FAMILY;
    private static Schema $SCHEMA_ALLOCATION_MIN_NETMASK_LENGTH;
    private static Schema $SCHEMA_ALLOCATION_MAX_NETMASK_LENGTH;
    private static Schema $SCHEMA_ALLOCATION_DEFAULT_NETMASK_LENGTH;
    private static Schema $SCHEMA_ALLOCATION_RESOURCE_TAGS;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_AWS_SERVICE;
    private static Schema $SCHEMA_PUBLIC_IP_SOURCE;
    private static Schema $SCHEMA_SOURCE_RESOURCE;

    public readonly ?IpamScopeType $ipamScopeType;
    public readonly ?IpamPoolState $state;
    public readonly ?AddressFamily $addressFamily;
    public readonly ?IpamPoolAwsService $awsService;
    public readonly ?IpamPoolPublicIpSource $publicIpSource;

    /**
     * @param ?string $ownerId The Amazon Web Services account ID of the owner of the IPAM pool.
     * @param ?string $ipamPoolId The ID of the IPAM pool.
     * @param ?string $sourceIpamPoolId The ID of the source IPAM pool. You can use this option to create an IPAM pool
     *        within an existing source pool.
     * @param ?string $ipamPoolArn The Amazon Resource Name (ARN) of the IPAM pool.
     * @param ?string $ipamScopeArn The ARN of the scope of the IPAM pool.
     * @param ?IpamScopeType $ipamScopeType In IPAM, a scope is the highest-level container within IPAM. An IPAM contains
     *        two default scopes. Each scope represents the IP space for a single network. The private scope is intended for
     * all
     *        private IP address space. The public scope is intended for all public IP address space. Scopes enable you to
     * reuse IP
     *        addresses across multiple unconnected networks without causing IP address overlap or conflict.
     * @param ?string $ipamArn The ARN of the IPAM.
     * @param ?string $ipamRegion The Amazon Web Services Region of the IPAM pool.
     * @param ?string $locale The locale of the IPAM pool. The locale for the pool should be one of the following: An Amazon
     *        Web Services Region where you want this IPAM pool to be available for allocations. The network border group
     * for an
     *        Amazon Web Services Local Zone where you want this IPAM pool to be available for allocations (supported Local
     * Zones).
     *        This option is only available for IPAM IPv4 pools in the public scope. If you choose an Amazon Web Services
     * Region
     *        for locale that has not been configured as an operating Region for the IPAM, you'll get an error.
     * @param ?int $poolDepth The depth of pools in your IPAM pool. The pool depth quota is 10. For more information, see
     *        Quotas in IPAM in the Amazon VPC IPAM User Guide.
     * @param ?IpamPoolState $state The state of the IPAM pool.
     * @param ?string $stateMessage The state message.
     * @param ?string $description The description of the IPAM pool.
     * @param ?bool $autoImport If selected, IPAM will continuously look for resources within the CIDR range of this pool
     *        and automatically import them as allocations into your IPAM. The CIDRs that will be allocated for these
     * resources
     *        must not already be allocated to other resources in order for the import to succeed. IPAM will import a CIDR
     *        regardless of its compliance with the pool's allocation rules, so a resource might be imported and
     * subsequently
     *        marked as noncompliant. If IPAM discovers multiple CIDRs that overlap, IPAM will import the largest CIDR only.
     * If
     *        IPAM discovers multiple CIDRs with matching CIDRs, IPAM will randomly import one of them only. A locale must
     * be set
     *        on the pool for this feature to work.
     * @param ?bool $publiclyAdvertisable Determines if a pool is publicly advertisable. This option is not available for
     *        pools with AddressFamily set to ipv4.
     * @param ?AddressFamily $addressFamily The address family of the pool.
     * @param ?int $allocationMinNetmaskLength The minimum netmask length required for CIDR allocations in this IPAM pool to
     *        be compliant. The minimum netmask length must be less than the maximum netmask length. Possible netmask
     * lengths for
     *        IPv4 addresses are 0 - 32. Possible netmask lengths for IPv6 addresses are 0 - 128.
     * @param ?int $allocationMaxNetmaskLength The maximum netmask length possible for CIDR allocations in this IPAM pool to
     *        be compliant. The maximum netmask length must be greater than the minimum netmask length. Possible netmask
     * lengths
     *        for IPv4 addresses are 0 - 32. Possible netmask lengths for IPv6 addresses are 0 - 128.
     * @param ?int $allocationDefaultNetmaskLength The default netmask length for allocations added to this pool. If, for
     *        example, the CIDR assigned to this pool is 10.0.0.0/8 and you enter 16 here, new allocations will default to
     *        10.0.0.0/16.
     * @param list<\Aws\Services\Ec2\Shape\IpamResourceTag>|null $allocationResourceTags
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?IpamPoolAwsService $awsService Limits which service in Amazon Web Services that the pool can be used in.
     *        "ec2", for example, allows users to use space for Elastic IP addresses and VPCs.
     * @param ?IpamPoolPublicIpSource $publicIpSource The IP address source for pools in the public scope. Only used for
     *        provisioning IP address CIDRs to pools in the public scope. Default is BYOIP. For more information, see Create
     * IPv6
     *        pools in the Amazon VPC IPAM User Guide. By default, you can add only one Amazon-provided IPv6 CIDR block to a
     *        top-level IPv6 pool. For information on increasing the default limit, see Quotas for your IPAM in the Amazon
     * VPC IPAM
     *        User Guide.
     * @param ?IpamPoolSourceResource $sourceResource The resource used to provision CIDRs to a resource planning pool.
     */
    public function __construct(
        public readonly ?string $ownerId = null,
        public readonly ?string $ipamPoolId = null,
        public readonly ?string $sourceIpamPoolId = null,
        public readonly ?string $ipamPoolArn = null,
        public readonly ?string $ipamScopeArn = null,
        IpamScopeType|string|null $ipamScopeType = null,
        public readonly ?string $ipamArn = null,
        public readonly ?string $ipamRegion = null,
        public readonly ?string $locale = null,
        public readonly ?int $poolDepth = null,
        IpamPoolState|string|null $state = null,
        public readonly ?string $stateMessage = null,
        public readonly ?string $description = null,
        public readonly ?bool $autoImport = null,
        public readonly ?bool $publiclyAdvertisable = null,
        AddressFamily|string|null $addressFamily = null,
        public readonly ?int $allocationMinNetmaskLength = null,
        public readonly ?int $allocationMaxNetmaskLength = null,
        public readonly ?int $allocationDefaultNetmaskLength = null,
        public readonly ?array $allocationResourceTags = null,
        public readonly ?array $tags = null,
        IpamPoolAwsService|string|null $awsService = null,
        IpamPoolPublicIpSource|string|null $publicIpSource = null,
        public readonly ?IpamPoolSourceResource $sourceResource = null
    ) {
        $this->ipamScopeType = $ipamScopeType === null || $ipamScopeType instanceof IpamScopeType ? $ipamScopeType : IpamScopeType::fromValue($ipamScopeType);
        $this->state = $state === null || $state instanceof IpamPoolState ? $state : IpamPoolState::fromValue($state);
        $this->addressFamily = $addressFamily === null || $addressFamily instanceof AddressFamily ? $addressFamily : AddressFamily::fromValue($addressFamily);
        $this->awsService = $awsService === null || $awsService instanceof IpamPoolAwsService ? $awsService : IpamPoolAwsService::fromValue($awsService);
        $this->publicIpSource = $publicIpSource === null || $publicIpSource instanceof IpamPoolPublicIpSource ? $publicIpSource : IpamPoolPublicIpSource::fromValue($publicIpSource);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamPool();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OWNER_ID = $m[0];
        self::$SCHEMA_IPAM_POOL_ID = $m[1];
        self::$SCHEMA_SOURCE_IPAM_POOL_ID = $m[2];
        self::$SCHEMA_IPAM_POOL_ARN = $m[3];
        self::$SCHEMA_IPAM_SCOPE_ARN = $m[4];
        self::$SCHEMA_IPAM_SCOPE_TYPE = $m[5];
        self::$SCHEMA_IPAM_ARN = $m[6];
        self::$SCHEMA_IPAM_REGION = $m[7];
        self::$SCHEMA_LOCALE = $m[8];
        self::$SCHEMA_POOL_DEPTH = $m[9];
        self::$SCHEMA_STATE = $m[10];
        self::$SCHEMA_STATE_MESSAGE = $m[11];
        self::$SCHEMA_DESCRIPTION = $m[12];
        self::$SCHEMA_AUTO_IMPORT = $m[13];
        self::$SCHEMA_PUBLICLY_ADVERTISABLE = $m[14];
        self::$SCHEMA_ADDRESS_FAMILY = $m[15];
        self::$SCHEMA_ALLOCATION_MIN_NETMASK_LENGTH = $m[16];
        self::$SCHEMA_ALLOCATION_MAX_NETMASK_LENGTH = $m[17];
        self::$SCHEMA_ALLOCATION_DEFAULT_NETMASK_LENGTH = $m[18];
        self::$SCHEMA_ALLOCATION_RESOURCE_TAGS = $m[19];
        self::$SCHEMA_TAGS = $m[20];
        self::$SCHEMA_AWS_SERVICE = $m[21];
        self::$SCHEMA_PUBLIC_IP_SOURCE = $m[22];
        self::$SCHEMA_SOURCE_RESOURCE = $m[23];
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
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 0);
        }
        if (isset($this->ipamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POOL_ID, $this->ipamPoolId, 1);
        }
        if (isset($this->sourceIpamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_IPAM_POOL_ID, $this->sourceIpamPoolId, 2);
        }
        if (isset($this->ipamPoolArn)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POOL_ARN, $this->ipamPoolArn, 3);
        }
        if (isset($this->ipamScopeArn)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_SCOPE_ARN, $this->ipamScopeArn, 4);
        }
        if (isset($this->ipamScopeType)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_SCOPE_TYPE, $this->ipamScopeType->value, 5);
        }
        if (isset($this->ipamArn)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_ARN, $this->ipamArn, 6);
        }
        if (isset($this->ipamRegion)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_REGION, $this->ipamRegion, 7);
        }
        if (isset($this->locale)) {
            $serializer->serializeString(self::$SCHEMA_LOCALE, $this->locale, 8);
        }
        if (isset($this->poolDepth)) {
            $serializer->serializeInteger(self::$SCHEMA_POOL_DEPTH, $this->poolDepth, 9);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 10);
        }
        if (isset($this->stateMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATE_MESSAGE, $this->stateMessage, 11);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 12);
        }
        if (isset($this->autoImport)) {
            $serializer->serializeBoolean(self::$SCHEMA_AUTO_IMPORT, $this->autoImport, 13);
        }
        if (isset($this->publiclyAdvertisable)) {
            $serializer->serializeBoolean(self::$SCHEMA_PUBLICLY_ADVERTISABLE, $this->publiclyAdvertisable, 14);
        }
        if (isset($this->addressFamily)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESS_FAMILY, $this->addressFamily->value, 15);
        }
        if (isset($this->allocationMinNetmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_ALLOCATION_MIN_NETMASK_LENGTH, $this->allocationMinNetmaskLength, 16);
        }
        if (isset($this->allocationMaxNetmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_ALLOCATION_MAX_NETMASK_LENGTH, $this->allocationMaxNetmaskLength, 17);
        }
        if (isset($this->allocationDefaultNetmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_ALLOCATION_DEFAULT_NETMASK_LENGTH, $this->allocationDefaultNetmaskLength, 18);
        }
        if (isset($this->allocationResourceTags)) {
            $serializer->serializeList(self::$SCHEMA_ALLOCATION_RESOURCE_TAGS, $this->allocationResourceTags, 19);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 20);
        }
        if (isset($this->awsService)) {
            $serializer->serializeString(self::$SCHEMA_AWS_SERVICE, $this->awsService->value, 21);
        }
        if (isset($this->publicIpSource)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IP_SOURCE, $this->publicIpSource->value, 22);
        }
        if (isset($this->sourceResource)) {
            $serializer->serializeStruct(self::$SCHEMA_SOURCE_RESOURCE, $this->sourceResource, 23);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ownerId,
            1 => $this->ipamPoolId,
            2 => $this->sourceIpamPoolId,
            3 => $this->ipamPoolArn,
            4 => $this->ipamScopeArn,
            5 => $this->ipamScopeType,
            6 => $this->ipamArn,
            7 => $this->ipamRegion,
            8 => $this->locale,
            9 => $this->poolDepth,
            10 => $this->state,
            11 => $this->stateMessage,
            12 => $this->description,
            13 => $this->autoImport,
            14 => $this->publiclyAdvertisable,
            15 => $this->addressFamily,
            16 => $this->allocationMinNetmaskLength,
            17 => $this->allocationMaxNetmaskLength,
            18 => $this->allocationDefaultNetmaskLength,
            19 => $this->allocationResourceTags,
            20 => $this->tags,
            21 => $this->awsService,
            22 => $this->publicIpSource,
            23 => $this->sourceResource,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ownerId,
            $this->ipamPoolId,
            $this->sourceIpamPoolId,
            $this->ipamPoolArn,
            $this->ipamScopeArn,
            $this->ipamScopeType,
            $this->ipamArn,
            $this->ipamRegion,
            $this->locale,
            $this->poolDepth,
            $this->state,
            $this->stateMessage,
            $this->description,
            $this->autoImport,
            $this->publiclyAdvertisable,
            $this->addressFamily,
            $this->allocationMinNetmaskLength,
            $this->allocationMaxNetmaskLength,
            $this->allocationDefaultNetmaskLength,
            $this->allocationResourceTags,
            $this->tags,
            $this->awsService,
            $this->publicIpSource,
            $this->sourceResource
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
