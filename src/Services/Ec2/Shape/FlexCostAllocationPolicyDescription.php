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
 * Describes a flex cost allocation policy.
 */
final class FlexCostAllocationPolicyDescription implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FlexCostAllocationPolicyDescription';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FCA_POLICY_ID;
    private static Schema $SCHEMA_FCA_POLICY_ARN;
    private static Schema $SCHEMA_NETWORK_RESOURCE_TYPE;
    private static Schema $SCHEMA_NAT_FCA_POLICY_DOCUMENT;
    private static Schema $SCHEMA_INSTANCE_FCA_POLICY_DOCUMENT;
    private static Schema $SCHEMA_PCX_FCA_POLICY_DOCUMENT;
    private static Schema $SCHEMA_SHOW_BACK_ENABLED;
    private static Schema $SCHEMA_OWNER_ACCOUNT;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_LATEST_VERSION;
    private static Schema $SCHEMA_VERSION_EXPECTED_EFFECTIVE_AT;
    private static Schema $SCHEMA_POLICY_CREATED_AT;
    private static Schema $SCHEMA_UPDATED_AT;
    private static Schema $SCHEMA_MANAGED_BY;
    private static Schema $SCHEMA_TAGS;

    public readonly ?FlexCostAllocationNetworkResourceType $networkResourceType;
    public readonly ?ManagedBy $managedBy;

    /**
     * @param ?string $fcaPolicyId The ID of the policy.
     * @param ?string $fcaPolicyArn The Amazon Resource Name (ARN) of the policy.
     * @param ?FlexCostAllocationNetworkResourceType $networkResourceType The type of network resource that the policy
     *        applies to.
     * @param ?NatFlexCostAllocationPolicyDocument $natFcaPolicyDocument The policy document that defines cost allocation
     *        for NAT gateways.
     * @param ?InstanceFlexCostAllocationPolicyDocument $instanceFcaPolicyDocument The policy document that defines cost
     *        allocation for EC2 instances.
     * @param ?PcxFlexCostAllocationPolicyDocument $pcxFcaPolicyDocument The policy document that defines cost allocation
     *        for Amazon VPC peering connections.
     * @param ?bool $showBackEnabled Indicates whether showback reporting is enabled for the policy.
     * @param ?string $ownerAccount The ID of the account that owns the policy.
     * @param ?string $description The description of the policy.
     * @param ?int $latestVersion The number of the latest version of the policy.
     * @param ?float $versionExpectedEffectiveAt The date and time when the latest version of the policy is expected to
     *        apply to network traffic. The policy configuration in this response is from the latest version.
     * @param ?float $policyCreatedAt The date and time when the policy was created.
     * @param ?float $updatedAt The date and time when the policy was last updated.
     * @param ?ManagedBy $managedBy The entity that manages the policy. Valid values are: account - The account that owns
     *        the policy created it. declarative-policy - An Amazon Web Services Organizations declarative policy created
     * the
     *        policy. You can't modify or delete the policy.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $fcaPolicyId = null,
        public readonly ?string $fcaPolicyArn = null,
        FlexCostAllocationNetworkResourceType|string|null $networkResourceType = null,
        public readonly ?NatFlexCostAllocationPolicyDocument $natFcaPolicyDocument = null,
        public readonly ?InstanceFlexCostAllocationPolicyDocument $instanceFcaPolicyDocument = null,
        public readonly ?PcxFlexCostAllocationPolicyDocument $pcxFcaPolicyDocument = null,
        public readonly ?bool $showBackEnabled = null,
        public readonly ?string $ownerAccount = null,
        public readonly ?string $description = null,
        public readonly ?int $latestVersion = null,
        public readonly ?float $versionExpectedEffectiveAt = null,
        public readonly ?float $policyCreatedAt = null,
        public readonly ?float $updatedAt = null,
        ManagedBy|string|null $managedBy = null,
        public readonly ?array $tags = null
    ) {
        $this->networkResourceType = $networkResourceType === null || $networkResourceType instanceof FlexCostAllocationNetworkResourceType ? $networkResourceType : FlexCostAllocationNetworkResourceType::fromValue($networkResourceType);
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
        $s = Schemas::flexCostAllocationPolicyDescription();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FCA_POLICY_ID = $m[0];
        self::$SCHEMA_FCA_POLICY_ARN = $m[1];
        self::$SCHEMA_NETWORK_RESOURCE_TYPE = $m[2];
        self::$SCHEMA_NAT_FCA_POLICY_DOCUMENT = $m[3];
        self::$SCHEMA_INSTANCE_FCA_POLICY_DOCUMENT = $m[4];
        self::$SCHEMA_PCX_FCA_POLICY_DOCUMENT = $m[5];
        self::$SCHEMA_SHOW_BACK_ENABLED = $m[6];
        self::$SCHEMA_OWNER_ACCOUNT = $m[7];
        self::$SCHEMA_DESCRIPTION = $m[8];
        self::$SCHEMA_LATEST_VERSION = $m[9];
        self::$SCHEMA_VERSION_EXPECTED_EFFECTIVE_AT = $m[10];
        self::$SCHEMA_POLICY_CREATED_AT = $m[11];
        self::$SCHEMA_UPDATED_AT = $m[12];
        self::$SCHEMA_MANAGED_BY = $m[13];
        self::$SCHEMA_TAGS = $m[14];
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
        if (isset($this->networkResourceType)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_RESOURCE_TYPE, $this->networkResourceType->value, 2);
        }
        if (isset($this->natFcaPolicyDocument)) {
            $serializer->serializeStruct(self::$SCHEMA_NAT_FCA_POLICY_DOCUMENT, $this->natFcaPolicyDocument, 3);
        }
        if (isset($this->instanceFcaPolicyDocument)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_FCA_POLICY_DOCUMENT, $this->instanceFcaPolicyDocument, 4);
        }
        if (isset($this->pcxFcaPolicyDocument)) {
            $serializer->serializeStruct(self::$SCHEMA_PCX_FCA_POLICY_DOCUMENT, $this->pcxFcaPolicyDocument, 5);
        }
        if (isset($this->showBackEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_SHOW_BACK_ENABLED, $this->showBackEnabled, 6);
        }
        if (isset($this->ownerAccount)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ACCOUNT, $this->ownerAccount, 7);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 8);
        }
        if (isset($this->latestVersion)) {
            $serializer->serializeInteger(self::$SCHEMA_LATEST_VERSION, $this->latestVersion, 9);
        }
        if (isset($this->versionExpectedEffectiveAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_VERSION_EXPECTED_EFFECTIVE_AT, $this->versionExpectedEffectiveAt, 10);
        }
        if (isset($this->policyCreatedAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_POLICY_CREATED_AT, $this->policyCreatedAt, 11);
        }
        if (isset($this->updatedAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_UPDATED_AT, $this->updatedAt, 12);
        }
        if (isset($this->managedBy)) {
            $serializer->serializeString(self::$SCHEMA_MANAGED_BY, $this->managedBy->value, 13);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 14);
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
            2 => $this->networkResourceType,
            3 => $this->natFcaPolicyDocument,
            4 => $this->instanceFcaPolicyDocument,
            5 => $this->pcxFcaPolicyDocument,
            6 => $this->showBackEnabled,
            7 => $this->ownerAccount,
            8 => $this->description,
            9 => $this->latestVersion,
            10 => $this->versionExpectedEffectiveAt,
            11 => $this->policyCreatedAt,
            12 => $this->updatedAt,
            13 => $this->managedBy,
            14 => $this->tags,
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
            $this->networkResourceType,
            $this->natFcaPolicyDocument,
            $this->instanceFcaPolicyDocument,
            $this->pcxFcaPolicyDocument,
            $this->showBackEnabled,
            $this->ownerAccount,
            $this->description,
            $this->latestVersion,
            $this->versionExpectedEffectiveAt,
            $this->policyCreatedAt,
            $this->updatedAt,
            $this->managedBy,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
