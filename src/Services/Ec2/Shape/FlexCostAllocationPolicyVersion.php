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
 * Describes a version of a flex cost allocation policy.
 */
final class FlexCostAllocationPolicyVersion implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FlexCostAllocationPolicyVersion';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FCA_POLICY_ID;
    private static Schema $SCHEMA_VERSION;
    private static Schema $SCHEMA_NETWORK_RESOURCE_TYPE;
    private static Schema $SCHEMA_NAT_FCA_POLICY_DOCUMENT;
    private static Schema $SCHEMA_INSTANCE_FCA_POLICY_DOCUMENT;
    private static Schema $SCHEMA_PCX_FCA_POLICY_DOCUMENT;
    private static Schema $SCHEMA_SHOW_BACK_ENABLED;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_EXPECTED_EFFECTIVE_AT;
    private static Schema $SCHEMA_CREATED_AT;

    public readonly ?FlexCostAllocationNetworkResourceType $networkResourceType;

    /**
     * @param ?string $fcaPolicyId The ID of the policy.
     * @param ?int $version The version number.
     * @param ?FlexCostAllocationNetworkResourceType $networkResourceType The type of network resource that the policy
     *        applies to.
     * @param ?NatFlexCostAllocationPolicyDocument $natFcaPolicyDocument The policy document that defines cost allocation
     *        for NAT gateways.
     * @param ?InstanceFlexCostAllocationPolicyDocument $instanceFcaPolicyDocument The policy document that defines cost
     *        allocation for EC2 instances.
     * @param ?PcxFlexCostAllocationPolicyDocument $pcxFcaPolicyDocument The policy document that defines cost allocation
     *        for Amazon VPC peering connections.
     * @param ?bool $showBackEnabled Indicates whether showback reporting is enabled for this version of the policy.
     * @param ?string $description The description of this version of the policy.
     * @param ?float $expectedEffectiveAt The date and time when this version of the policy is expected to apply to network
     *        traffic.
     * @param ?float $createdAt The date and time when this version of the policy was created.
     */
    public function __construct(
        public readonly ?string $fcaPolicyId = null,
        public readonly ?int $version = null,
        FlexCostAllocationNetworkResourceType|string|null $networkResourceType = null,
        public readonly ?NatFlexCostAllocationPolicyDocument $natFcaPolicyDocument = null,
        public readonly ?InstanceFlexCostAllocationPolicyDocument $instanceFcaPolicyDocument = null,
        public readonly ?PcxFlexCostAllocationPolicyDocument $pcxFcaPolicyDocument = null,
        public readonly ?bool $showBackEnabled = null,
        public readonly ?string $description = null,
        public readonly ?float $expectedEffectiveAt = null,
        public readonly ?float $createdAt = null
    ) {
        $this->networkResourceType = $networkResourceType === null || $networkResourceType instanceof FlexCostAllocationNetworkResourceType ? $networkResourceType : FlexCostAllocationNetworkResourceType::fromValue($networkResourceType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::flexCostAllocationPolicyVersion();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FCA_POLICY_ID = $m[0];
        self::$SCHEMA_VERSION = $m[1];
        self::$SCHEMA_NETWORK_RESOURCE_TYPE = $m[2];
        self::$SCHEMA_NAT_FCA_POLICY_DOCUMENT = $m[3];
        self::$SCHEMA_INSTANCE_FCA_POLICY_DOCUMENT = $m[4];
        self::$SCHEMA_PCX_FCA_POLICY_DOCUMENT = $m[5];
        self::$SCHEMA_SHOW_BACK_ENABLED = $m[6];
        self::$SCHEMA_DESCRIPTION = $m[7];
        self::$SCHEMA_EXPECTED_EFFECTIVE_AT = $m[8];
        self::$SCHEMA_CREATED_AT = $m[9];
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
        if (isset($this->version)) {
            $serializer->serializeInteger(self::$SCHEMA_VERSION, $this->version, 1);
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
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 7);
        }
        if (isset($this->expectedEffectiveAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EXPECTED_EFFECTIVE_AT, $this->expectedEffectiveAt, 8);
        }
        if (isset($this->createdAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATED_AT, $this->createdAt, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->fcaPolicyId,
            1 => $this->version,
            2 => $this->networkResourceType,
            3 => $this->natFcaPolicyDocument,
            4 => $this->instanceFcaPolicyDocument,
            5 => $this->pcxFcaPolicyDocument,
            6 => $this->showBackEnabled,
            7 => $this->description,
            8 => $this->expectedEffectiveAt,
            9 => $this->createdAt,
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
            $this->version,
            $this->networkResourceType,
            $this->natFcaPolicyDocument,
            $this->instanceFcaPolicyDocument,
            $this->pcxFcaPolicyDocument,
            $this->showBackEnabled,
            $this->description,
            $this->expectedEffectiveAt,
            $this->createdAt
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
