<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes an association between a flex cost allocation policy and a network resource.
 */
final class FlexCostAllocationPolicyAssociationDescription implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FlexCostAllocationPolicyAssociationDescription';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FCA_POLICY_ASSOCIATION_ID;
    private static Schema $SCHEMA_FCA_POLICY_ID;
    private static Schema $SCHEMA_NETWORK_RESOURCE_ID;
    private static Schema $SCHEMA_OWNER_ACCOUNT;
    private static Schema $SCHEMA_ASSOCIATED_AT;
    private static Schema $SCHEMA_EXPECTED_EFFECTIVE_AT;
    private static Schema $SCHEMA_ASSOCIATION_MODE;
    private static Schema $SCHEMA_MANAGED_BY;

    public readonly ?FlexCostAllocationAssociationMode $associationMode;
    public readonly ?ManagedBy $managedBy;

    /**
     * @param ?string $fcaPolicyAssociationId The ID of the policy association.
     * @param ?string $fcaPolicyId The ID of the policy.
     * @param ?string $networkResourceId The ID of the associated network resource.
     * @param ?string $ownerAccount The ID of the account that owns the association.
     * @param ?float $associatedAt The date and time when the association was created.
     * @param ?float $expectedEffectiveAt The date and time when the association is expected to apply to network traffic.
     * @param ?FlexCostAllocationAssociationMode $associationMode The mode of the association. Valid values: direct - The
     *        policy is associated with specific resources by resource ID. scope - The policy is associated with a scope of
     *        resources in an account, Amazon VPC, or subnet.
     * @param ?ManagedBy $managedBy The entity that manages the association. Valid values are: account - The account that
     *        owns the association created it. declarative-policy - An Amazon Web Services Organizations declarative policy
     * created
     *        the association. You can't remove the association.
     */
    public function __construct(
        public readonly ?string $fcaPolicyAssociationId = null,
        public readonly ?string $fcaPolicyId = null,
        public readonly ?string $networkResourceId = null,
        public readonly ?string $ownerAccount = null,
        public readonly ?float $associatedAt = null,
        public readonly ?float $expectedEffectiveAt = null,
        FlexCostAllocationAssociationMode|string|null $associationMode = null,
        ManagedBy|string|null $managedBy = null
    ) {
        $this->associationMode = $associationMode === null || $associationMode instanceof FlexCostAllocationAssociationMode ? $associationMode : FlexCostAllocationAssociationMode::fromValue($associationMode);
        $this->managedBy = $managedBy === null || $managedBy instanceof ManagedBy ? $managedBy : ManagedBy::fromValue($managedBy);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::flexCostAllocationPolicyAssociationDescription();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FCA_POLICY_ASSOCIATION_ID = $m[0];
        self::$SCHEMA_FCA_POLICY_ID = $m[1];
        self::$SCHEMA_NETWORK_RESOURCE_ID = $m[2];
        self::$SCHEMA_OWNER_ACCOUNT = $m[3];
        self::$SCHEMA_ASSOCIATED_AT = $m[4];
        self::$SCHEMA_EXPECTED_EFFECTIVE_AT = $m[5];
        self::$SCHEMA_ASSOCIATION_MODE = $m[6];
        self::$SCHEMA_MANAGED_BY = $m[7];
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
        if (isset($this->fcaPolicyAssociationId)) {
            $serializer->serializeString(self::$SCHEMA_FCA_POLICY_ASSOCIATION_ID, $this->fcaPolicyAssociationId, 0);
        }
        if (isset($this->fcaPolicyId)) {
            $serializer->serializeString(self::$SCHEMA_FCA_POLICY_ID, $this->fcaPolicyId, 1);
        }
        if (isset($this->networkResourceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_RESOURCE_ID, $this->networkResourceId, 2);
        }
        if (isset($this->ownerAccount)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ACCOUNT, $this->ownerAccount, 3);
        }
        if (isset($this->associatedAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_ASSOCIATED_AT, $this->associatedAt, 4);
        }
        if (isset($this->expectedEffectiveAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EXPECTED_EFFECTIVE_AT, $this->expectedEffectiveAt, 5);
        }
        if (isset($this->associationMode)) {
            $serializer->serializeString(self::$SCHEMA_ASSOCIATION_MODE, $this->associationMode->value, 6);
        }
        if (isset($this->managedBy)) {
            $serializer->serializeString(self::$SCHEMA_MANAGED_BY, $this->managedBy->value, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->fcaPolicyAssociationId,
            1 => $this->fcaPolicyId,
            2 => $this->networkResourceId,
            3 => $this->ownerAccount,
            4 => $this->associatedAt,
            5 => $this->expectedEffectiveAt,
            6 => $this->associationMode,
            7 => $this->managedBy,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->fcaPolicyAssociationId,
            $this->fcaPolicyId,
            $this->networkResourceId,
            $this->ownerAccount,
            $this->associatedAt,
            $this->expectedEffectiveAt,
            $this->associationMode,
            $this->managedBy
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
