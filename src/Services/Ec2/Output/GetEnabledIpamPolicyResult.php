<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\IpamPolicyManagedBy;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetEnabledIpamPolicyResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetEnabledIpamPolicyResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_POLICY_ENABLED;
    private static Schema $SCHEMA_IPAM_POLICY_ID;
    private static Schema $SCHEMA_MANAGED_BY;

    public readonly ?IpamPolicyManagedBy $managedBy;

    /**
     * @param ?bool $ipamPolicyEnabled Indicates whether the IPAM policy is enabled.
     * @param ?string $ipamPolicyId The ID of the enabled IPAM policy.
     * @param ?IpamPolicyManagedBy $managedBy The entity that manages the IPAM policy.
     */
    public function __construct(
        public readonly ?bool $ipamPolicyEnabled = null,
        public readonly ?string $ipamPolicyId = null,
        IpamPolicyManagedBy|string|null $managedBy = null
    ) {
        $this->managedBy = $managedBy === null || $managedBy instanceof IpamPolicyManagedBy ? $managedBy : IpamPolicyManagedBy::fromValue($managedBy);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getEnabledIpamPolicyResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_POLICY_ENABLED = $m[0];
        self::$SCHEMA_IPAM_POLICY_ID = $m[1];
        self::$SCHEMA_MANAGED_BY = $m[2];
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
        if (isset($this->ipamPolicyEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_IPAM_POLICY_ENABLED, $this->ipamPolicyEnabled, 0);
        }
        if (isset($this->ipamPolicyId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POLICY_ID, $this->ipamPolicyId, 1);
        }
        if (isset($this->managedBy)) {
            $serializer->serializeString(self::$SCHEMA_MANAGED_BY, $this->managedBy->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamPolicyEnabled,
            1 => $this->ipamPolicyId,
            2 => $this->managedBy,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamPolicyEnabled,
            $this->ipamPolicyId,
            $this->managedBy
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
