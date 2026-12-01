<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\DomainType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class AllocateAddressRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AllocateAddressRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DOMAIN;
    private static Schema $SCHEMA_ADDRESS;
    private static Schema $SCHEMA_PUBLIC_IPV4_POOL;
    private static Schema $SCHEMA_NETWORK_BORDER_GROUP;
    private static Schema $SCHEMA_CUSTOMER_OWNED_IPV4_POOL;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_IPAM_POOL_ID;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?DomainType $domain;

    /**
     * @param ?DomainType $domain The network (vpc).
     * @param ?string $address The Elastic IP address to recover or an IPv4 address from an address pool.
     * @param ?string $publicIpv4Pool The ID of an address pool that you own. Use this parameter to let Amazon EC2 select an
     *        address from the address pool. To specify a specific address from the address pool, use the Address parameter
     *        instead.
     * @param ?string $networkBorderGroup A unique set of Availability Zones, Local Zones, or Wavelength Zones from which
     *        Amazon Web Services advertises IP addresses. Use this parameter to limit the IP address to this location. IP
     *        addresses cannot move between network border groups.
     * @param ?string $customerOwnedIpv4Pool The ID of a customer-owned address pool. Use this parameter to let Amazon EC2
     *        select an address from the address pool. Alternatively, specify a specific address from the address pool.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $ipamPoolId The ID of an IPAM pool which has an Amazon-provided or BYOIP public IPv4 CIDR provisioned
     *        to it. For more information, see Allocate sequential Elastic IP addresses from an IPAM pool in the Amazon VPC
     * IPAM
     *        User Guide.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        DomainType|string|null $domain = null,
        public readonly ?string $address = null,
        public readonly ?string $publicIpv4Pool = null,
        public readonly ?string $networkBorderGroup = null,
        public readonly ?string $customerOwnedIpv4Pool = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $ipamPoolId = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->domain = $domain === null || $domain instanceof DomainType ? $domain : DomainType::fromValue($domain);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::allocateAddressRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DOMAIN = $m[0];
        self::$SCHEMA_ADDRESS = $m[1];
        self::$SCHEMA_PUBLIC_IPV4_POOL = $m[2];
        self::$SCHEMA_NETWORK_BORDER_GROUP = $m[3];
        self::$SCHEMA_CUSTOMER_OWNED_IPV4_POOL = $m[4];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[5];
        self::$SCHEMA_IPAM_POOL_ID = $m[6];
        self::$SCHEMA_DRY_RUN = $m[7];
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
        if (isset($this->domain)) {
            $serializer->serializeString(self::$SCHEMA_DOMAIN, $this->domain->value, 0);
        }
        if (isset($this->address)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESS, $this->address, 1);
        }
        if (isset($this->publicIpv4Pool)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IPV4_POOL, $this->publicIpv4Pool, 2);
        }
        if (isset($this->networkBorderGroup)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_BORDER_GROUP, $this->networkBorderGroup, 3);
        }
        if (isset($this->customerOwnedIpv4Pool)) {
            $serializer->serializeString(self::$SCHEMA_CUSTOMER_OWNED_IPV4_POOL, $this->customerOwnedIpv4Pool, 4);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 5);
        }
        if (isset($this->ipamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POOL_ID, $this->ipamPoolId, 6);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->domain,
            1 => $this->address,
            2 => $this->publicIpv4Pool,
            3 => $this->networkBorderGroup,
            4 => $this->customerOwnedIpv4Pool,
            5 => $this->tagSpecifications,
            6 => $this->ipamPoolId,
            7 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->domain,
            $this->address,
            $this->publicIpv4Pool,
            $this->networkBorderGroup,
            $this->customerOwnedIpv4Pool,
            $this->tagSpecifications,
            $this->ipamPoolId,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
