<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\InstanceFlexCostAllocationPolicyDocument;
use Aws\Services\Ec2\Shape\NatFlexCostAllocationPolicyDocument;
use Aws\Services\Ec2\Shape\PcxFlexCostAllocationPolicyDocument;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyNetworkingFlexCostAllocationPolicyRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyNetworkingFlexCostAllocationPolicyRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FCA_POLICY_ID;
    private static Schema $SCHEMA_NAT_FCA_POLICY_DOCUMENT;
    private static Schema $SCHEMA_INSTANCE_FCA_POLICY_DOCUMENT;
    private static Schema $SCHEMA_PCX_FCA_POLICY_DOCUMENT;
    private static Schema $SCHEMA_SHOW_BACK_ENABLED;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $fcaPolicyId The ID of the flex cost allocation policy to modify. This parameter is required.
     * @param ?NatFlexCostAllocationPolicyDocument $natFcaPolicyDocument The updated policy document that defines cost
     *        allocation for NAT gateways.
     * @param ?InstanceFlexCostAllocationPolicyDocument $instanceFcaPolicyDocument The updated policy document that defines
     *        cost allocation for EC2 instances.
     * @param ?PcxFlexCostAllocationPolicyDocument $pcxFcaPolicyDocument The updated policy document that defines cost
     *        allocation for Amazon VPC peering connections.
     * @param ?bool $showBackEnabled Specifies whether showback reporting is enabled for the policy. If you omit this
     *        parameter, the current setting is unchanged.
     * @param ?string $description A description for the policy. The description can be up to 1024 characters long.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring idempotency.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $fcaPolicyId = null,
        public readonly ?NatFlexCostAllocationPolicyDocument $natFcaPolicyDocument = null,
        public readonly ?InstanceFlexCostAllocationPolicyDocument $instanceFcaPolicyDocument = null,
        public readonly ?PcxFlexCostAllocationPolicyDocument $pcxFcaPolicyDocument = null,
        public readonly ?bool $showBackEnabled = null,
        public readonly ?string $description = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyNetworkingFlexCostAllocationPolicyRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FCA_POLICY_ID = $m[0];
        self::$SCHEMA_NAT_FCA_POLICY_DOCUMENT = $m[1];
        self::$SCHEMA_INSTANCE_FCA_POLICY_DOCUMENT = $m[2];
        self::$SCHEMA_PCX_FCA_POLICY_DOCUMENT = $m[3];
        self::$SCHEMA_SHOW_BACK_ENABLED = $m[4];
        self::$SCHEMA_DESCRIPTION = $m[5];
        self::$SCHEMA_CLIENT_TOKEN = $m[6];
        self::$SCHEMA_DRY_RUN = $m[7];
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
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 6);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->fcaPolicyId,
            1 => $this->natFcaPolicyDocument,
            2 => $this->instanceFcaPolicyDocument,
            3 => $this->pcxFcaPolicyDocument,
            4 => $this->showBackEnabled,
            5 => $this->description,
            6 => $this->clientToken,
            7 => $this->dryRun,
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
            $this->natFcaPolicyDocument,
            $this->instanceFcaPolicyDocument,
            $this->pcxFcaPolicyDocument,
            $this->showBackEnabled,
            $this->description,
            $this->clientToken,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
