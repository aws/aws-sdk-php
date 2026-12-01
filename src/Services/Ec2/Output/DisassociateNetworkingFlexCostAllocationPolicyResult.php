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
final class DisassociateNetworkingFlexCostAllocationPolicyResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DisassociateNetworkingFlexCostAllocationPolicyResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FCA_POLICY_DISASSOCIATIONS;
    private static Schema $SCHEMA_FCA_POLICY_DISASSOCIATION_FAILURES;

    /**
     * @param list<string>|null $fcaPolicyDisassociations
     * @param list<\Aws\Services\Ec2\Shape\FlexCostAllocationOperationFailure>|null $fcaPolicyDisassociationFailures
     */
    public function __construct(
        public readonly ?array $fcaPolicyDisassociations = null,
        public readonly ?array $fcaPolicyDisassociationFailures = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::disassociateNetworkingFlexCostAllocationPolicyResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FCA_POLICY_DISASSOCIATIONS = $m[0];
        self::$SCHEMA_FCA_POLICY_DISASSOCIATION_FAILURES = $m[1];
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
        if (isset($this->fcaPolicyDisassociations)) {
            $serializer->serializeList(self::$SCHEMA_FCA_POLICY_DISASSOCIATIONS, $this->fcaPolicyDisassociations, 0);
        }
        if (isset($this->fcaPolicyDisassociationFailures)) {
            $serializer->serializeList(self::$SCHEMA_FCA_POLICY_DISASSOCIATION_FAILURES, $this->fcaPolicyDisassociationFailures, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->fcaPolicyDisassociations,
            1 => $this->fcaPolicyDisassociationFailures,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->fcaPolicyDisassociations,
            $this->fcaPolicyDisassociationFailures
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
