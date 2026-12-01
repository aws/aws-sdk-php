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
final class AssociateNetworkingFlexCostAllocationPolicyResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AssociateNetworkingFlexCostAllocationPolicyResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FCA_POLICY_ASSOCIATIONS;
    private static Schema $SCHEMA_FCA_POLICY_ASSOCIATION_FAILURES;

    /**
     * @param list<\Aws\Services\Ec2\Shape\FlexCostAllocationPolicyAssociationDescription>|null $fcaPolicyAssociations
     * @param list<\Aws\Services\Ec2\Shape\FlexCostAllocationOperationFailure>|null $fcaPolicyAssociationFailures
     */
    public function __construct(
        public readonly ?array $fcaPolicyAssociations = null,
        public readonly ?array $fcaPolicyAssociationFailures = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::associateNetworkingFlexCostAllocationPolicyResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FCA_POLICY_ASSOCIATIONS = $m[0];
        self::$SCHEMA_FCA_POLICY_ASSOCIATION_FAILURES = $m[1];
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
        if (isset($this->fcaPolicyAssociations)) {
            $serializer->serializeList(self::$SCHEMA_FCA_POLICY_ASSOCIATIONS, $this->fcaPolicyAssociations, 0);
        }
        if (isset($this->fcaPolicyAssociationFailures)) {
            $serializer->serializeList(self::$SCHEMA_FCA_POLICY_ASSOCIATION_FAILURES, $this->fcaPolicyAssociationFailures, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->fcaPolicyAssociations,
            1 => $this->fcaPolicyAssociationFailures,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->fcaPolicyAssociations,
            $this->fcaPolicyAssociationFailures
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
