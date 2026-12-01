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
final class CreateNetworkingFlexCostAllocationPolicyResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateNetworkingFlexCostAllocationPolicyResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FCA_POLICY_ID;
    private static Schema $SCHEMA_FCA_POLICY_ARN;
    private static Schema $SCHEMA_CREATED_AT;
    private static Schema $SCHEMA_EXPECTED_EFFECTIVE_AT;

    /**
     * @param ?string $fcaPolicyId The ID of the flex cost allocation policy.
     * @param ?string $fcaPolicyArn The Amazon Resource Name (ARN) of the flex cost allocation policy.
     * @param ?float $createdAt The date and time when the policy was created.
     * @param ?float $expectedEffectiveAt The date and time when the policy is expected to apply to network traffic.
     */
    public function __construct(
        public readonly ?string $fcaPolicyId = null,
        public readonly ?string $fcaPolicyArn = null,
        public readonly ?float $createdAt = null,
        public readonly ?float $expectedEffectiveAt = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createNetworkingFlexCostAllocationPolicyResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FCA_POLICY_ID = $m[0];
        self::$SCHEMA_FCA_POLICY_ARN = $m[1];
        self::$SCHEMA_CREATED_AT = $m[2];
        self::$SCHEMA_EXPECTED_EFFECTIVE_AT = $m[3];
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
        if (isset($this->fcaPolicyArn)) {
            $serializer->serializeString(self::$SCHEMA_FCA_POLICY_ARN, $this->fcaPolicyArn, 1);
        }
        if (isset($this->createdAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATED_AT, $this->createdAt, 2);
        }
        if (isset($this->expectedEffectiveAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EXPECTED_EFFECTIVE_AT, $this->expectedEffectiveAt, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->fcaPolicyId,
            1 => $this->fcaPolicyArn,
            2 => $this->createdAt,
            3 => $this->expectedEffectiveAt,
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
            $this->fcaPolicyArn,
            $this->createdAt,
            $this->expectedEffectiveAt
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
