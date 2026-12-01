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

final class AllocateIpamPoolCidrRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AllocateIpamPoolCidrRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_POOL_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_NETMASK_LENGTH;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_PREVIEW_NEXT_CIDR;
    private static Schema $SCHEMA_ALLOWED_CIDRS;
    private static Schema $SCHEMA_DISALLOWED_CIDRS;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    /**
     * @param ?string $ipamPoolId The ID of the IPAM pool from which you would like to allocate a CIDR.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $cidr The CIDR you would like to allocate from the IPAM pool. Note the following: If there is no
     *        DefaultNetmaskLength allocation rule set on the pool, you must specify either the NetmaskLength or the CIDR.
     * If the
     *        DefaultNetmaskLength allocation rule is set on the pool, you can specify either the NetmaskLength or the CIDR
     * and the
     *        DefaultNetmaskLength allocation rule will be ignored. Possible values: Any available IPv4 or IPv6 CIDR.
     * @param ?int $netmaskLength The netmask length of the CIDR you would like to allocate from the IPAM pool. Note the
     *        following: If there is no DefaultNetmaskLength allocation rule set on the pool, you must specify either the
     *        NetmaskLength or the CIDR. If the DefaultNetmaskLength allocation rule is set on the pool, you can specify
     * either the
     *        NetmaskLength or the CIDR and the DefaultNetmaskLength allocation rule will be ignored. Possible netmask
     * lengths for
     *        IPv4 addresses are 0 - 32. Possible netmask lengths for IPv6 addresses are 0 - 128.
     * @param ?string $clientToken A unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring idempotency.
     * @param ?string $description A description for the allocation.
     * @param ?bool $previewNextCidr A preview of the next available CIDR in a pool.
     * @param list<string>|null $allowedCidrs
     * @param list<string>|null $disallowedCidrs
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?string $ipamPoolId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $cidr = null,
        public readonly ?int $netmaskLength = null,
        public readonly ?string $clientToken = null,
        public readonly ?string $description = null,
        public readonly ?bool $previewNextCidr = null,
        public readonly ?array $allowedCidrs = null,
        public readonly ?array $disallowedCidrs = null,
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
        $s = Schemas::allocateIpamPoolCidrRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_POOL_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_CIDR = $m[2];
        self::$SCHEMA_NETMASK_LENGTH = $m[3];
        self::$SCHEMA_CLIENT_TOKEN = $m[4];
        self::$SCHEMA_DESCRIPTION = $m[5];
        self::$SCHEMA_PREVIEW_NEXT_CIDR = $m[6];
        self::$SCHEMA_ALLOWED_CIDRS = $m[7];
        self::$SCHEMA_DISALLOWED_CIDRS = $m[8];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[9];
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
        if (isset($this->cidr)) {
            $serializer->serializeString(self::$SCHEMA_CIDR, $this->cidr, 2);
        }
        if (isset($this->netmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_NETMASK_LENGTH, $this->netmaskLength, 3);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 4);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 5);
        }
        if (isset($this->previewNextCidr)) {
            $serializer->serializeBoolean(self::$SCHEMA_PREVIEW_NEXT_CIDR, $this->previewNextCidr, 6);
        }
        if (isset($this->allowedCidrs)) {
            $serializer->serializeList(self::$SCHEMA_ALLOWED_CIDRS, $this->allowedCidrs, 7);
        }
        if (isset($this->disallowedCidrs)) {
            $serializer->serializeList(self::$SCHEMA_DISALLOWED_CIDRS, $this->disallowedCidrs, 8);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 9);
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
            2 => $this->cidr,
            3 => $this->netmaskLength,
            4 => $this->clientToken,
            5 => $this->description,
            6 => $this->previewNextCidr,
            7 => $this->allowedCidrs,
            8 => $this->disallowedCidrs,
            9 => $this->tagSpecifications,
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
            $this->cidr,
            $this->netmaskLength,
            $this->clientToken,
            $this->description,
            $this->previewNextCidr,
            $this->allowedCidrs,
            $this->disallowedCidrs,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
