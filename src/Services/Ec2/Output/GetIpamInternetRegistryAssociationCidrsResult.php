<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetIpamInternetRegistryAssociationCidrsResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetIpamInternetRegistryAssociationCidrsResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_CIDRS;

    /**
     * @param ?string $nextToken The token to use to retrieve the next page of results.
     * @param list<\Aws\Services\Ec2\Shape\IpamInternetRegistryAssociationCidr>|null $ipamInternetRegistryAssociationCidrs
     */
    public function __construct(
        public readonly ?string $nextToken = null,
        public readonly ?array $ipamInternetRegistryAssociationCidrs = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getIpamInternetRegistryAssociationCidrsResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NEXT_TOKEN = $m[0];
        self::$SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_CIDRS = $m[1];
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
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 0);
        }
        if (isset($this->ipamInternetRegistryAssociationCidrs)) {
            $serializer->serializeList(self::$SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_CIDRS, $this->ipamInternetRegistryAssociationCidrs, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->nextToken,
            1 => $this->ipamInternetRegistryAssociationCidrs,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->nextToken,
            $this->ipamInternetRegistryAssociationCidrs
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
