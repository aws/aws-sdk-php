<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\FlexCostAllocationNetworkResourceType;
use Aws\Services\Ec2\Shape\InstanceFlexCostAllocationPolicyDocument;
use Aws\Services\Ec2\Shape\NatFlexCostAllocationPolicyDocument;
use Aws\Services\Ec2\Shape\PcxFlexCostAllocationPolicyDocument;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateNetworkingFlexCostAllocationPolicyRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateNetworkingFlexCostAllocationPolicyRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_RESOURCE_TYPE;
    private static Schema $SCHEMA_NAT_FCA_POLICY_DOCUMENT;
    private static Schema $SCHEMA_INSTANCE_FCA_POLICY_DOCUMENT;
    private static Schema $SCHEMA_PCX_FCA_POLICY_DOCUMENT;
    private static Schema $SCHEMA_SHOW_BACK_ENABLED;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?FlexCostAllocationNetworkResourceType $networkResourceType;

    /**
     * @param ?FlexCostAllocationNetworkResourceType $networkResourceType The type of network resource that the policy
     *        applies to. This parameter is required. Valid values are natgw (NAT gateway), pcx (Amazon VPC peering
     * connection),
     *        and ec2 (EC2 instance). Specify the policy document that matches the resource type: NatFcaPolicyDocument for
     * natgw,
     *        InstanceFcaPolicyDocument for ec2, or PcxFcaPolicyDocument for pcx. Don't specify a policy document for a
     * different
     *        resource type.
     * @param ?NatFlexCostAllocationPolicyDocument $natFcaPolicyDocument The policy document that defines cost allocation
     *        for NAT gateways. Provide this document when NetworkResourceType is natgw.
     * @param ?InstanceFlexCostAllocationPolicyDocument $instanceFcaPolicyDocument The policy document that defines cost
     *        allocation for EC2 instances. Provide this document when NetworkResourceType is ec2.
     * @param ?PcxFlexCostAllocationPolicyDocument $pcxFcaPolicyDocument The policy document that defines cost allocation
     *        for Amazon VPC peering connections. Provide this document when NetworkResourceType is pcx.
     * @param ?bool $showBackEnabled Specifies whether showback reporting is enabled for the policy. Default: true
     * @param ?string $description A description for the policy. The description can be up to 1024 characters long.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring idempotency.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        FlexCostAllocationNetworkResourceType|string|null $networkResourceType = null,
        public readonly ?NatFlexCostAllocationPolicyDocument $natFcaPolicyDocument = null,
        public readonly ?InstanceFlexCostAllocationPolicyDocument $instanceFcaPolicyDocument = null,
        public readonly ?PcxFlexCostAllocationPolicyDocument $pcxFcaPolicyDocument = null,
        public readonly ?bool $showBackEnabled = null,
        public readonly ?string $description = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $dryRun = null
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
        $s = Schemas::createNetworkingFlexCostAllocationPolicyRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_RESOURCE_TYPE = $m[0];
        self::$SCHEMA_NAT_FCA_POLICY_DOCUMENT = $m[1];
        self::$SCHEMA_INSTANCE_FCA_POLICY_DOCUMENT = $m[2];
        self::$SCHEMA_PCX_FCA_POLICY_DOCUMENT = $m[3];
        self::$SCHEMA_SHOW_BACK_ENABLED = $m[4];
        self::$SCHEMA_DESCRIPTION = $m[5];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[6];
        self::$SCHEMA_CLIENT_TOKEN = $m[7];
        self::$SCHEMA_DRY_RUN = $m[8];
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
        if (isset($this->networkResourceType)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_RESOURCE_TYPE, $this->networkResourceType->value, 0);
        }
        if (isset($this->natFcaPolicyDocument)) {
            $serializer->serializeStruct(self::$SCHEMA_NAT_FCA_POLICY_DOCUMENT, $this->natFcaPolicyDocument, 1);
        }
        if (isset($this->instanceFcaPolicyDocument)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_FCA_POLICY_DOCUMENT, $this->instanceFcaPolicyDocument, 2);
        }
        if (isset($this->pcxFcaPolicyDocument)) {
            $serializer->serializeStruct(self::$SCHEMA_PCX_FCA_POLICY_DOCUMENT, $this->pcxFcaPolicyDocument, 3);
        }
        if (isset($this->showBackEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_SHOW_BACK_ENABLED, $this->showBackEnabled, 4);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 5);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 6);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 7);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkResourceType,
            1 => $this->natFcaPolicyDocument,
            2 => $this->instanceFcaPolicyDocument,
            3 => $this->pcxFcaPolicyDocument,
            4 => $this->showBackEnabled,
            5 => $this->description,
            6 => $this->tagSpecifications,
            7 => $this->clientToken,
            8 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkResourceType,
            $this->natFcaPolicyDocument,
            $this->instanceFcaPolicyDocument,
            $this->pcxFcaPolicyDocument,
            $this->showBackEnabled,
            $this->description,
            $this->tagSpecifications,
            $this->clientToken,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
