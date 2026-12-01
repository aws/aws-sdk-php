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
final class ModifyNetworkingFlexCostAllocationPolicyResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyNetworkingFlexCostAllocationPolicyResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FCA_POLICY_ID;
    private static Schema $SCHEMA_UPDATED_AT;
    private static Schema $SCHEMA_VERSION;
    private static Schema $SCHEMA_VERSION_EXPECTED_EFFECTIVE_AT;

    /**
     * @param ?string $fcaPolicyId The ID of the flex cost allocation policy.
     * @param ?float $updatedAt The date and time when the policy was updated.
     * @param ?int $version The version number of the policy that this modification created.
     * @param ?float $versionExpectedEffectiveAt The date and time when the new version of the policy is expected to apply
     *        to network traffic.
     */
    public function __construct(
        public readonly ?string $fcaPolicyId = null,
        public readonly ?float $updatedAt = null,
        public readonly ?int $version = null,
        public readonly ?float $versionExpectedEffectiveAt = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyNetworkingFlexCostAllocationPolicyResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FCA_POLICY_ID = $m[0];
        self::$SCHEMA_UPDATED_AT = $m[1];
        self::$SCHEMA_VERSION = $m[2];
        self::$SCHEMA_VERSION_EXPECTED_EFFECTIVE_AT = $m[3];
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
        if (isset($this->fcaPolicyId)) {
            $serializer->serializeString(self::$SCHEMA_FCA_POLICY_ID, $this->fcaPolicyId, 0);
        }
        if (isset($this->updatedAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_UPDATED_AT, $this->updatedAt, 1);
        }
        if (isset($this->version)) {
            $serializer->serializeInteger(self::$SCHEMA_VERSION, $this->version, 2);
        }
        if (isset($this->versionExpectedEffectiveAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_VERSION_EXPECTED_EFFECTIVE_AT, $this->versionExpectedEffectiveAt, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->fcaPolicyId,
            1 => $this->updatedAt,
            2 => $this->version,
            3 => $this->versionExpectedEffectiveAt,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->fcaPolicyId,
            $this->updatedAt,
            $this->version,
            $this->versionExpectedEffectiveAt
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
