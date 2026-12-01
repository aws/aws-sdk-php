<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AddressFamily;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateIpamPrefixListResolverRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateIpamPrefixListResolverRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_ID;
    private static Schema $SCHEMA_ADDRESS_FAMILY;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_RULES;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_CLIENT_TOKEN;

    public readonly ?AddressFamily $addressFamily;

    /**
     * @param ?string $ipamId The ID of the IPAM that will serve as the source of the IP address database for CIDR
     *        selection. The IPAM must be in the Advanced tier to use this feature.
     * @param ?AddressFamily $addressFamily The address family for the IPAM prefix list resolver. Valid values are ipv4 and
     *        ipv6. You must create separate resolvers for IPv4 and IPv6 CIDRs as they cannot be mixed in the same resolver.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $description A description for the IPAM prefix list resolver to help you identify its purpose and
     *        configuration.
     * @param list<\Aws\Services\Ec2\Shape\IpamPrefixListResolverRuleRequest>|null $rules
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $clientToken A unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring idempotency.
     */
    public function __construct(
        public readonly ?string $ipamId = null,
        AddressFamily|string|null $addressFamily = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $description = null,
        public readonly ?array $rules = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $clientToken = null
    ) {
        $this->addressFamily = $addressFamily === null || $addressFamily instanceof AddressFamily ? $addressFamily : AddressFamily::fromValue($addressFamily);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createIpamPrefixListResolverRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_ID = $m[0];
        self::$SCHEMA_ADDRESS_FAMILY = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
        self::$SCHEMA_RULES = $m[4];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[5];
        self::$SCHEMA_CLIENT_TOKEN = $m[6];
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
        if (isset($this->ipamId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_ID, $this->ipamId, 0);
        }
        if (isset($this->addressFamily)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESS_FAMILY, $this->addressFamily->value, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 3);
        }
        if (isset($this->rules)) {
            $serializer->serializeList(self::$SCHEMA_RULES, $this->rules, 4);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 5);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamId,
            1 => $this->addressFamily,
            2 => $this->dryRun,
            3 => $this->description,
            4 => $this->rules,
            5 => $this->tagSpecifications,
            6 => $this->clientToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamId,
            $this->addressFamily,
            $this->dryRun,
            $this->description,
            $this->rules,
            $this->tagSpecifications,
            $this->clientToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
