<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AddressFamily;
use Aws\Services\Ec2\Shape\IpamPoolAwsService;
use Aws\Services\Ec2\Shape\IpamPoolPublicIpSource;
use Aws\Services\Ec2\Shape\IpamPoolSourceResourceRequest;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateIpamPoolRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateIpamPoolRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_SCOPE_ID;
    private static Schema $SCHEMA_ADDRESS_FAMILY;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_LOCALE;
    private static Schema $SCHEMA_SOURCE_IPAM_POOL_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_AUTO_IMPORT;
    private static Schema $SCHEMA_PUBLICLY_ADVERTISABLE;
    private static Schema $SCHEMA_ALLOCATION_MIN_NETMASK_LENGTH;
    private static Schema $SCHEMA_ALLOCATION_MAX_NETMASK_LENGTH;
    private static Schema $SCHEMA_ALLOCATION_DEFAULT_NETMASK_LENGTH;
    private static Schema $SCHEMA_ALLOCATION_RESOURCE_TAGS;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_AWS_SERVICE;
    private static Schema $SCHEMA_PUBLIC_IP_SOURCE;
    private static Schema $SCHEMA_SOURCE_RESOURCE;

    public readonly ?AddressFamily $addressFamily;
    public readonly ?IpamPoolAwsService $awsService;
    public readonly ?IpamPoolPublicIpSource $publicIpSource;

    /**
     * @param ?string $ipamScopeId The ID of the scope in which you would like to create the IPAM pool.
     * @param ?AddressFamily $addressFamily The IP protocol assigned to this IPAM pool. You must choose either IPv4 or IPv6
     *        protocol for a pool.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $locale The locale for the pool should be one of the following: An Amazon Web Services Region where
     *        you want this IPAM pool to be available for allocations. The network border group for an Amazon Web Services
     * Local
     *        Zone where you want this IPAM pool to be available for allocations (supported Local Zones). This option is
     * only
     *        available for IPAM IPv4 pools in the public scope. Possible values: Any Amazon Web Services Region or
     * supported
     *        Amazon Web Services Local Zone. Default is none and means any locale.
     * @param ?string $sourceIpamPoolId The ID of the source IPAM pool. Use this option to create a pool within an existing
     *        pool. Note that the CIDR you provision for the pool within the source pool must be available in the source
     * pool's
     *        CIDR range.
     * @param ?string $description A description for the IPAM pool.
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
     * @param ?bool $publiclyAdvertisable Determines if the pool is publicly advertisable. The request can only contain
     *        PubliclyAdvertisable if AddressFamily is ipv6 and PublicIpSource is byoip.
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
     * @param list<\Aws\Services\Ec2\Shape\RequestIpamResourceTag>|null $allocationResourceTags
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $clientToken A unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring idempotency.
     * @param ?IpamPoolAwsService $awsService Limits which service in Amazon Web Services that the pool can be used in.
     *        "ec2", for example, allows users to use space for Elastic IP addresses and VPCs.
     * @param ?IpamPoolPublicIpSource $publicIpSource The IP address source for pools in the public scope. Only used for
     *        provisioning IP address CIDRs to pools in the public scope. Default is byoip. For more information, see Create
     * IPv6
     *        pools in the Amazon VPC IPAM User Guide. By default, you can add only one Amazon-provided IPv6 CIDR block to a
     *        top-level IPv6 pool if PublicIpSource is amazon. For information on increasing the default limit, see Quotas
     * for your
     *        IPAM in the Amazon VPC IPAM User Guide.
     * @param ?IpamPoolSourceResourceRequest $sourceResource The resource used to provision CIDRs to a resource planning
     *        pool.
     */
    public function __construct(
        public readonly ?string $ipamScopeId = null,
        AddressFamily|string|null $addressFamily = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $locale = null,
        public readonly ?string $sourceIpamPoolId = null,
        public readonly ?string $description = null,
        public readonly ?bool $autoImport = null,
        public readonly ?bool $publiclyAdvertisable = null,
        public readonly ?int $allocationMinNetmaskLength = null,
        public readonly ?int $allocationMaxNetmaskLength = null,
        public readonly ?int $allocationDefaultNetmaskLength = null,
        public readonly ?array $allocationResourceTags = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $clientToken = null,
        IpamPoolAwsService|string|null $awsService = null,
        IpamPoolPublicIpSource|string|null $publicIpSource = null,
        public readonly ?IpamPoolSourceResourceRequest $sourceResource = null
    ) {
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
        $s = Schemas::createIpamPoolRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_SCOPE_ID = $m[0];
        self::$SCHEMA_ADDRESS_FAMILY = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_LOCALE = $m[3];
        self::$SCHEMA_SOURCE_IPAM_POOL_ID = $m[4];
        self::$SCHEMA_DESCRIPTION = $m[5];
        self::$SCHEMA_AUTO_IMPORT = $m[6];
        self::$SCHEMA_PUBLICLY_ADVERTISABLE = $m[7];
        self::$SCHEMA_ALLOCATION_MIN_NETMASK_LENGTH = $m[8];
        self::$SCHEMA_ALLOCATION_MAX_NETMASK_LENGTH = $m[9];
        self::$SCHEMA_ALLOCATION_DEFAULT_NETMASK_LENGTH = $m[10];
        self::$SCHEMA_ALLOCATION_RESOURCE_TAGS = $m[11];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[12];
        self::$SCHEMA_CLIENT_TOKEN = $m[13];
        self::$SCHEMA_AWS_SERVICE = $m[14];
        self::$SCHEMA_PUBLIC_IP_SOURCE = $m[15];
        self::$SCHEMA_SOURCE_RESOURCE = $m[16];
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
        if (isset($this->ipamScopeId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_SCOPE_ID, $this->ipamScopeId, 0);
        }
        if (isset($this->addressFamily)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESS_FAMILY, $this->addressFamily->value, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->locale)) {
            $serializer->serializeString(self::$SCHEMA_LOCALE, $this->locale, 3);
        }
        if (isset($this->sourceIpamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_IPAM_POOL_ID, $this->sourceIpamPoolId, 4);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 5);
        }
        if (isset($this->autoImport)) {
            $serializer->serializeBoolean(self::$SCHEMA_AUTO_IMPORT, $this->autoImport, 6);
        }
        if (isset($this->publiclyAdvertisable)) {
            $serializer->serializeBoolean(self::$SCHEMA_PUBLICLY_ADVERTISABLE, $this->publiclyAdvertisable, 7);
        }
        if (isset($this->allocationMinNetmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_ALLOCATION_MIN_NETMASK_LENGTH, $this->allocationMinNetmaskLength, 8);
        }
        if (isset($this->allocationMaxNetmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_ALLOCATION_MAX_NETMASK_LENGTH, $this->allocationMaxNetmaskLength, 9);
        }
        if (isset($this->allocationDefaultNetmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_ALLOCATION_DEFAULT_NETMASK_LENGTH, $this->allocationDefaultNetmaskLength, 10);
        }
        if (isset($this->allocationResourceTags)) {
            $serializer->serializeList(self::$SCHEMA_ALLOCATION_RESOURCE_TAGS, $this->allocationResourceTags, 11);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 12);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 13);
        }
        if (isset($this->awsService)) {
            $serializer->serializeString(self::$SCHEMA_AWS_SERVICE, $this->awsService->value, 14);
        }
        if (isset($this->publicIpSource)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IP_SOURCE, $this->publicIpSource->value, 15);
        }
        if (isset($this->sourceResource)) {
            $serializer->serializeStruct(self::$SCHEMA_SOURCE_RESOURCE, $this->sourceResource, 16);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamScopeId,
            1 => $this->addressFamily,
            2 => $this->dryRun,
            3 => $this->locale,
            4 => $this->sourceIpamPoolId,
            5 => $this->description,
            6 => $this->autoImport,
            7 => $this->publiclyAdvertisable,
            8 => $this->allocationMinNetmaskLength,
            9 => $this->allocationMaxNetmaskLength,
            10 => $this->allocationDefaultNetmaskLength,
            11 => $this->allocationResourceTags,
            12 => $this->tagSpecifications,
            13 => $this->clientToken,
            14 => $this->awsService,
            15 => $this->publicIpSource,
            16 => $this->sourceResource,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamScopeId,
            $this->addressFamily,
            $this->dryRun,
            $this->locale,
            $this->sourceIpamPoolId,
            $this->description,
            $this->autoImport,
            $this->publiclyAdvertisable,
            $this->allocationMinNetmaskLength,
            $this->allocationMaxNetmaskLength,
            $this->allocationDefaultNetmaskLength,
            $this->allocationResourceTags,
            $this->tagSpecifications,
            $this->clientToken,
            $this->awsService,
            $this->publicIpSource,
            $this->sourceResource
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
