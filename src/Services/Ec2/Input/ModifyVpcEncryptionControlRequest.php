<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\VpcEncryptionControlExclusionStateInput;
use Aws\Services\Ec2\Shape\VpcEncryptionControlMode;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyVpcEncryptionControlRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVpcEncryptionControlRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VPC_ENCRYPTION_CONTROL_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_MODE;
    private static Schema $SCHEMA_INTERNET_GATEWAY_EXCLUSION;
    private static Schema $SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY_EXCLUSION;
    private static Schema $SCHEMA_NAT_GATEWAY_EXCLUSION;
    private static Schema $SCHEMA_VIRTUAL_PRIVATE_GATEWAY_EXCLUSION;
    private static Schema $SCHEMA_VPC_PEERING_EXCLUSION;
    private static Schema $SCHEMA_LAMBDA_EXCLUSION;
    private static Schema $SCHEMA_VPC_LATTICE_EXCLUSION;
    private static Schema $SCHEMA_ELASTIC_FILE_SYSTEM_EXCLUSION;
    private static Schema $SCHEMA_GLOBAL_ACCELERATOR_EXCLUSION;
    private static Schema $SCHEMA_API_GATEWAY_V2_EXCLUSION;

    public readonly ?VpcEncryptionControlMode $mode;
    public readonly ?VpcEncryptionControlExclusionStateInput $internetGatewayExclusion;
    public readonly ?VpcEncryptionControlExclusionStateInput $egressOnlyInternetGatewayExclusion;
    public readonly ?VpcEncryptionControlExclusionStateInput $natGatewayExclusion;
    public readonly ?VpcEncryptionControlExclusionStateInput $virtualPrivateGatewayExclusion;
    public readonly ?VpcEncryptionControlExclusionStateInput $vpcPeeringExclusion;
    public readonly ?VpcEncryptionControlExclusionStateInput $lambdaExclusion;
    public readonly ?VpcEncryptionControlExclusionStateInput $vpcLatticeExclusion;
    public readonly ?VpcEncryptionControlExclusionStateInput $elasticFileSystemExclusion;
    public readonly ?VpcEncryptionControlExclusionStateInput $globalAcceleratorExclusion;
    public readonly ?VpcEncryptionControlExclusionStateInput $apiGatewayV2Exclusion;

    /**
     * @param ?string $vpcEncryptionControlId The ID of the VPC Encryption Control resource to modify.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?VpcEncryptionControlMode $mode The encryption mode for the VPC Encryption Control configuration.
     * @param ?VpcEncryptionControlExclusionStateInput $internetGatewayExclusion Specifies whether to exclude internet
     *        gateway traffic from encryption enforcement.
     * @param ?VpcEncryptionControlExclusionStateInput $egressOnlyInternetGatewayExclusion Specifies whether to exclude
     *        egress-only internet gateway traffic from encryption enforcement.
     * @param ?VpcEncryptionControlExclusionStateInput $natGatewayExclusion Specifies whether to exclude NAT gateway traffic
     *        from encryption enforcement.
     * @param ?VpcEncryptionControlExclusionStateInput $virtualPrivateGatewayExclusion Specifies whether to exclude virtual
     *        private gateway traffic from encryption enforcement.
     * @param ?VpcEncryptionControlExclusionStateInput $vpcPeeringExclusion Specifies whether to exclude VPC peering
     *        connection traffic from encryption enforcement.
     * @param ?VpcEncryptionControlExclusionStateInput $lambdaExclusion Specifies whether to exclude Lambda function traffic
     *        from encryption enforcement.
     * @param ?VpcEncryptionControlExclusionStateInput $vpcLatticeExclusion Specifies whether to exclude VPC Lattice traffic
     *        from encryption enforcement.
     * @param ?VpcEncryptionControlExclusionStateInput $elasticFileSystemExclusion Specifies whether to exclude Elastic File
     *        System traffic from encryption enforcement.
     * @param ?VpcEncryptionControlExclusionStateInput $globalAcceleratorExclusion Specifies whether to exclude Amazon Web
     *        Services Global Accelerator traffic from encryption enforcement.
     * @param ?VpcEncryptionControlExclusionStateInput $apiGatewayV2Exclusion Specifies whether to exclude Amazon API
     *        Gateway V2 traffic from encryption enforcement.
     */
    public function __construct(
        public readonly ?string $vpcEncryptionControlId = null,
        public readonly ?bool $dryRun = null,
        VpcEncryptionControlMode|string|null $mode = null,
        VpcEncryptionControlExclusionStateInput|string|null $internetGatewayExclusion = null,
        VpcEncryptionControlExclusionStateInput|string|null $egressOnlyInternetGatewayExclusion = null,
        VpcEncryptionControlExclusionStateInput|string|null $natGatewayExclusion = null,
        VpcEncryptionControlExclusionStateInput|string|null $virtualPrivateGatewayExclusion = null,
        VpcEncryptionControlExclusionStateInput|string|null $vpcPeeringExclusion = null,
        VpcEncryptionControlExclusionStateInput|string|null $lambdaExclusion = null,
        VpcEncryptionControlExclusionStateInput|string|null $vpcLatticeExclusion = null,
        VpcEncryptionControlExclusionStateInput|string|null $elasticFileSystemExclusion = null,
        VpcEncryptionControlExclusionStateInput|string|null $globalAcceleratorExclusion = null,
        VpcEncryptionControlExclusionStateInput|string|null $apiGatewayV2Exclusion = null
    ) {
        $this->mode = $mode === null || $mode instanceof VpcEncryptionControlMode ? $mode : VpcEncryptionControlMode::fromValue($mode);
        $this->internetGatewayExclusion = $internetGatewayExclusion === null || $internetGatewayExclusion instanceof VpcEncryptionControlExclusionStateInput ? $internetGatewayExclusion : VpcEncryptionControlExclusionStateInput::fromValue($internetGatewayExclusion);
        $this->egressOnlyInternetGatewayExclusion = $egressOnlyInternetGatewayExclusion === null || $egressOnlyInternetGatewayExclusion instanceof VpcEncryptionControlExclusionStateInput ? $egressOnlyInternetGatewayExclusion : VpcEncryptionControlExclusionStateInput::fromValue($egressOnlyInternetGatewayExclusion);
        $this->natGatewayExclusion = $natGatewayExclusion === null || $natGatewayExclusion instanceof VpcEncryptionControlExclusionStateInput ? $natGatewayExclusion : VpcEncryptionControlExclusionStateInput::fromValue($natGatewayExclusion);
        $this->virtualPrivateGatewayExclusion = $virtualPrivateGatewayExclusion === null || $virtualPrivateGatewayExclusion instanceof VpcEncryptionControlExclusionStateInput ? $virtualPrivateGatewayExclusion : VpcEncryptionControlExclusionStateInput::fromValue($virtualPrivateGatewayExclusion);
        $this->vpcPeeringExclusion = $vpcPeeringExclusion === null || $vpcPeeringExclusion instanceof VpcEncryptionControlExclusionStateInput ? $vpcPeeringExclusion : VpcEncryptionControlExclusionStateInput::fromValue($vpcPeeringExclusion);
        $this->lambdaExclusion = $lambdaExclusion === null || $lambdaExclusion instanceof VpcEncryptionControlExclusionStateInput ? $lambdaExclusion : VpcEncryptionControlExclusionStateInput::fromValue($lambdaExclusion);
        $this->vpcLatticeExclusion = $vpcLatticeExclusion === null || $vpcLatticeExclusion instanceof VpcEncryptionControlExclusionStateInput ? $vpcLatticeExclusion : VpcEncryptionControlExclusionStateInput::fromValue($vpcLatticeExclusion);
        $this->elasticFileSystemExclusion = $elasticFileSystemExclusion === null || $elasticFileSystemExclusion instanceof VpcEncryptionControlExclusionStateInput ? $elasticFileSystemExclusion : VpcEncryptionControlExclusionStateInput::fromValue($elasticFileSystemExclusion);
        $this->globalAcceleratorExclusion = $globalAcceleratorExclusion === null || $globalAcceleratorExclusion instanceof VpcEncryptionControlExclusionStateInput ? $globalAcceleratorExclusion : VpcEncryptionControlExclusionStateInput::fromValue($globalAcceleratorExclusion);
        $this->apiGatewayV2Exclusion = $apiGatewayV2Exclusion === null || $apiGatewayV2Exclusion instanceof VpcEncryptionControlExclusionStateInput ? $apiGatewayV2Exclusion : VpcEncryptionControlExclusionStateInput::fromValue($apiGatewayV2Exclusion);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyVpcEncryptionControlRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VPC_ENCRYPTION_CONTROL_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_MODE = $m[2];
        self::$SCHEMA_INTERNET_GATEWAY_EXCLUSION = $m[3];
        self::$SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY_EXCLUSION = $m[4];
        self::$SCHEMA_NAT_GATEWAY_EXCLUSION = $m[5];
        self::$SCHEMA_VIRTUAL_PRIVATE_GATEWAY_EXCLUSION = $m[6];
        self::$SCHEMA_VPC_PEERING_EXCLUSION = $m[7];
        self::$SCHEMA_LAMBDA_EXCLUSION = $m[8];
        self::$SCHEMA_VPC_LATTICE_EXCLUSION = $m[9];
        self::$SCHEMA_ELASTIC_FILE_SYSTEM_EXCLUSION = $m[10];
        self::$SCHEMA_GLOBAL_ACCELERATOR_EXCLUSION = $m[11];
        self::$SCHEMA_API_GATEWAY_V2_EXCLUSION = $m[12];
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
        if (isset($this->vpcEncryptionControlId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ENCRYPTION_CONTROL_ID, $this->vpcEncryptionControlId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->mode)) {
            $serializer->serializeString(self::$SCHEMA_MODE, $this->mode->value, 2);
        }
        if (isset($this->internetGatewayExclusion)) {
            $serializer->serializeString(self::$SCHEMA_INTERNET_GATEWAY_EXCLUSION, $this->internetGatewayExclusion->value, 3);
        }
        if (isset($this->egressOnlyInternetGatewayExclusion)) {
            $serializer->serializeString(self::$SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY_EXCLUSION, $this->egressOnlyInternetGatewayExclusion->value, 4);
        }
        if (isset($this->natGatewayExclusion)) {
            $serializer->serializeString(self::$SCHEMA_NAT_GATEWAY_EXCLUSION, $this->natGatewayExclusion->value, 5);
        }
        if (isset($this->virtualPrivateGatewayExclusion)) {
            $serializer->serializeString(self::$SCHEMA_VIRTUAL_PRIVATE_GATEWAY_EXCLUSION, $this->virtualPrivateGatewayExclusion->value, 6);
        }
        if (isset($this->vpcPeeringExclusion)) {
            $serializer->serializeString(self::$SCHEMA_VPC_PEERING_EXCLUSION, $this->vpcPeeringExclusion->value, 7);
        }
        if (isset($this->lambdaExclusion)) {
            $serializer->serializeString(self::$SCHEMA_LAMBDA_EXCLUSION, $this->lambdaExclusion->value, 8);
        }
        if (isset($this->vpcLatticeExclusion)) {
            $serializer->serializeString(self::$SCHEMA_VPC_LATTICE_EXCLUSION, $this->vpcLatticeExclusion->value, 9);
        }
        if (isset($this->elasticFileSystemExclusion)) {
            $serializer->serializeString(self::$SCHEMA_ELASTIC_FILE_SYSTEM_EXCLUSION, $this->elasticFileSystemExclusion->value, 10);
        }
        if (isset($this->globalAcceleratorExclusion)) {
            $serializer->serializeString(self::$SCHEMA_GLOBAL_ACCELERATOR_EXCLUSION, $this->globalAcceleratorExclusion->value, 11);
        }
        if (isset($this->apiGatewayV2Exclusion)) {
            $serializer->serializeString(self::$SCHEMA_API_GATEWAY_V2_EXCLUSION, $this->apiGatewayV2Exclusion->value, 12);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vpcEncryptionControlId,
            1 => $this->dryRun,
            2 => $this->mode,
            3 => $this->internetGatewayExclusion,
            4 => $this->egressOnlyInternetGatewayExclusion,
            5 => $this->natGatewayExclusion,
            6 => $this->virtualPrivateGatewayExclusion,
            7 => $this->vpcPeeringExclusion,
            8 => $this->lambdaExclusion,
            9 => $this->vpcLatticeExclusion,
            10 => $this->elasticFileSystemExclusion,
            11 => $this->globalAcceleratorExclusion,
            12 => $this->apiGatewayV2Exclusion,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->vpcEncryptionControlId,
            $this->dryRun,
            $this->mode,
            $this->internetGatewayExclusion,
            $this->egressOnlyInternetGatewayExclusion,
            $this->natGatewayExclusion,
            $this->virtualPrivateGatewayExclusion,
            $this->vpcPeeringExclusion,
            $this->lambdaExclusion,
            $this->vpcLatticeExclusion,
            $this->elasticFileSystemExclusion,
            $this->globalAcceleratorExclusion,
            $this->apiGatewayV2Exclusion
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
