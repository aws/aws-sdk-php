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

final class ModifyIpamPrefixListResolverRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyIpamPrefixListResolverRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_PREFIX_LIST_RESOLVER_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_RULES;

    /**
     * @param ?string $ipamPrefixListResolverId The ID of the IPAM prefix list resolver to modify.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $description A new description for the IPAM prefix list resolver.
     * @param list<\Aws\Services\Ec2\Shape\IpamPrefixListResolverRuleRequest>|null $rules
     */
    public function __construct(
        public readonly ?string $ipamPrefixListResolverId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $description = null,
        public readonly ?array $rules = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyIpamPrefixListResolverRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_RULES = $m[3];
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
        if (isset($this->ipamPrefixListResolverId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_ID, $this->ipamPrefixListResolverId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->rules)) {
            $serializer->serializeList(self::$SCHEMA_RULES, $this->rules, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamPrefixListResolverId,
            1 => $this->dryRun,
            2 => $this->description,
            3 => $this->rules,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamPrefixListResolverId,
            $this->dryRun,
            $this->description,
            $this->rules
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
