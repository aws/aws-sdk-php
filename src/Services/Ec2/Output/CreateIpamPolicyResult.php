<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\IpamPolicy;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class CreateIpamPolicyResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateIpamPolicyResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_POLICY;

    /**
     * @param ?IpamPolicy $ipamPolicy Information about the created IPAM policy. An IPAM policy is a set of rules that
     *        define how public IPv4 addresses from IPAM pools are allocated to Amazon Web Services resources. Each rule
     * maps an
     *        Amazon Web Services service to IPAM pools that the service will use to get IP addresses. A single policy can
     * have
     *        multiple rules and be applied to multiple Amazon Web Services Regions. If the IPAM pool run out of addresses
     * then the
     *        services fallback to Amazon-provided IP addresses. A policy can be applied to an individual Amazon Web
     * Services
     *        account or an entity within Amazon Web Services Organizations.
     */
    public function __construct(
        public readonly ?IpamPolicy $ipamPolicy = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createIpamPolicyResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_POLICY = $m[0];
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
        if (isset($this->ipamPolicy)) {
            $serializer->serializeStruct(self::$SCHEMA_IPAM_POLICY, $this->ipamPolicy, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamPolicy,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamPolicy
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
