<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AccountVpcEncryptionControlMode;
use Aws\Services\Ec2\Shape\VpcEncryptionControlExclusionStateInput;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyAccountVpcEncryptionControlRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyAccountVpcEncryptionControlRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_MODE;
    private static Schema $SCHEMA_INTERNET_GATEWAY;
    private static Schema $SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY;
    private static Schema $SCHEMA_NAT_GATEWAY;
    private static Schema $SCHEMA_VIRTUAL_PRIVATE_GATEWAY;
    private static Schema $SCHEMA_VPC_PEERING;
    private static Schema $SCHEMA_LAMBDA;
    private static Schema $SCHEMA_VPC_LATTICE;
    private static Schema $SCHEMA_ELASTIC_FILE_SYSTEM;
    private static Schema $SCHEMA_GLOBAL_ACCELERATOR;
    private static Schema $SCHEMA_API_GATEWAY_V2;

    public readonly ?AccountVpcEncryptionControlMode $mode;
    public readonly ?VpcEncryptionControlExclusionStateInput $internetGateway;
    public readonly ?VpcEncryptionControlExclusionStateInput $egressOnlyInternetGateway;
    public readonly ?VpcEncryptionControlExclusionStateInput $natGateway;
    public readonly ?VpcEncryptionControlExclusionStateInput $virtualPrivateGateway;
    public readonly ?VpcEncryptionControlExclusionStateInput $vpcPeering;
    public readonly ?VpcEncryptionControlExclusionStateInput $lambda;
    public readonly ?VpcEncryptionControlExclusionStateInput $vpcLattice;
    public readonly ?VpcEncryptionControlExclusionStateInput $elasticFileSystem;
    public readonly ?VpcEncryptionControlExclusionStateInput $globalAccelerator;
    public readonly ?VpcEncryptionControlExclusionStateInput $apiGatewayV2;

    /**
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?AccountVpcEncryptionControlMode $mode The encryption mode for the account encryption control configuration.
     * @param ?VpcEncryptionControlExclusionStateInput $internetGateway Specifies whether to exclude internet gateway
     *        resource from account-level encryption enforcement.
     * @param ?VpcEncryptionControlExclusionStateInput $egressOnlyInternetGateway Specifies whether to exclude egress-only
     *        internet gateway resource from account-level encryption enforcement.
     * @param ?VpcEncryptionControlExclusionStateInput $natGateway Specifies whether to exclude NAT gateway resource from
     *        account-level encryption enforcement.
     * @param ?VpcEncryptionControlExclusionStateInput $virtualPrivateGateway Specifies whether to exclude virtual private
     *        gateway resource from account-level encryption enforcement.
     * @param ?VpcEncryptionControlExclusionStateInput $vpcPeering Specifies whether to exclude VPC peering connection
     *        resource from account-level encryption enforcement.
     * @param ?VpcEncryptionControlExclusionStateInput $lambda Specifies whether to exclude Lambda service from
     *        account-level encryption enforcement.
     * @param ?VpcEncryptionControlExclusionStateInput $vpcLattice Specifies whether to exclude VPC Lattice service from
     *        account-level encryption enforcement.
     * @param ?VpcEncryptionControlExclusionStateInput $elasticFileSystem Specifies whether to exclude Elastic File System
     *        service from account-level encryption enforcement.
     * @param ?VpcEncryptionControlExclusionStateInput $globalAccelerator Specifies whether to exclude Amazon Web Services
     *        Global Accelerator from account-level encryption enforcement.
     * @param ?VpcEncryptionControlExclusionStateInput $apiGatewayV2 Specifies whether to exclude Amazon API Gateway V2 from
     *        account-level encryption enforcement.
     */
    public function __construct(
        public readonly ?bool $dryRun = null,
        AccountVpcEncryptionControlMode|string|null $mode = null,
        VpcEncryptionControlExclusionStateInput|string|null $internetGateway = null,
        VpcEncryptionControlExclusionStateInput|string|null $egressOnlyInternetGateway = null,
        VpcEncryptionControlExclusionStateInput|string|null $natGateway = null,
        VpcEncryptionControlExclusionStateInput|string|null $virtualPrivateGateway = null,
        VpcEncryptionControlExclusionStateInput|string|null $vpcPeering = null,
        VpcEncryptionControlExclusionStateInput|string|null $lambda = null,
        VpcEncryptionControlExclusionStateInput|string|null $vpcLattice = null,
        VpcEncryptionControlExclusionStateInput|string|null $elasticFileSystem = null,
        VpcEncryptionControlExclusionStateInput|string|null $globalAccelerator = null,
        VpcEncryptionControlExclusionStateInput|string|null $apiGatewayV2 = null
    ) {
        $this->mode = $mode === null || $mode instanceof AccountVpcEncryptionControlMode ? $mode : AccountVpcEncryptionControlMode::fromValue($mode);
        $this->internetGateway = $internetGateway === null || $internetGateway instanceof VpcEncryptionControlExclusionStateInput ? $internetGateway : VpcEncryptionControlExclusionStateInput::fromValue($internetGateway);
        $this->egressOnlyInternetGateway = $egressOnlyInternetGateway === null || $egressOnlyInternetGateway instanceof VpcEncryptionControlExclusionStateInput ? $egressOnlyInternetGateway : VpcEncryptionControlExclusionStateInput::fromValue($egressOnlyInternetGateway);
        $this->natGateway = $natGateway === null || $natGateway instanceof VpcEncryptionControlExclusionStateInput ? $natGateway : VpcEncryptionControlExclusionStateInput::fromValue($natGateway);
        $this->virtualPrivateGateway = $virtualPrivateGateway === null || $virtualPrivateGateway instanceof VpcEncryptionControlExclusionStateInput ? $virtualPrivateGateway : VpcEncryptionControlExclusionStateInput::fromValue($virtualPrivateGateway);
        $this->vpcPeering = $vpcPeering === null || $vpcPeering instanceof VpcEncryptionControlExclusionStateInput ? $vpcPeering : VpcEncryptionControlExclusionStateInput::fromValue($vpcPeering);
        $this->lambda = $lambda === null || $lambda instanceof VpcEncryptionControlExclusionStateInput ? $lambda : VpcEncryptionControlExclusionStateInput::fromValue($lambda);
        $this->vpcLattice = $vpcLattice === null || $vpcLattice instanceof VpcEncryptionControlExclusionStateInput ? $vpcLattice : VpcEncryptionControlExclusionStateInput::fromValue($vpcLattice);
        $this->elasticFileSystem = $elasticFileSystem === null || $elasticFileSystem instanceof VpcEncryptionControlExclusionStateInput ? $elasticFileSystem : VpcEncryptionControlExclusionStateInput::fromValue($elasticFileSystem);
        $this->globalAccelerator = $globalAccelerator === null || $globalAccelerator instanceof VpcEncryptionControlExclusionStateInput ? $globalAccelerator : VpcEncryptionControlExclusionStateInput::fromValue($globalAccelerator);
        $this->apiGatewayV2 = $apiGatewayV2 === null || $apiGatewayV2 instanceof VpcEncryptionControlExclusionStateInput ? $apiGatewayV2 : VpcEncryptionControlExclusionStateInput::fromValue($apiGatewayV2);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyAccountVpcEncryptionControlRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DRY_RUN = $m[0];
        self::$SCHEMA_MODE = $m[1];
        self::$SCHEMA_INTERNET_GATEWAY = $m[2];
        self::$SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY = $m[3];
        self::$SCHEMA_NAT_GATEWAY = $m[4];
        self::$SCHEMA_VIRTUAL_PRIVATE_GATEWAY = $m[5];
        self::$SCHEMA_VPC_PEERING = $m[6];
        self::$SCHEMA_LAMBDA = $m[7];
        self::$SCHEMA_VPC_LATTICE = $m[8];
        self::$SCHEMA_ELASTIC_FILE_SYSTEM = $m[9];
        self::$SCHEMA_GLOBAL_ACCELERATOR = $m[10];
        self::$SCHEMA_API_GATEWAY_V2 = $m[11];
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 0);
        }
        if (isset($this->mode)) {
            $serializer->serializeString(self::$SCHEMA_MODE, $this->mode->value, 1);
        }
        if (isset($this->internetGateway)) {
            $serializer->serializeString(self::$SCHEMA_INTERNET_GATEWAY, $this->internetGateway->value, 2);
        }
        if (isset($this->egressOnlyInternetGateway)) {
            $serializer->serializeString(self::$SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY, $this->egressOnlyInternetGateway->value, 3);
        }
        if (isset($this->natGateway)) {
            $serializer->serializeString(self::$SCHEMA_NAT_GATEWAY, $this->natGateway->value, 4);
        }
        if (isset($this->virtualPrivateGateway)) {
            $serializer->serializeString(self::$SCHEMA_VIRTUAL_PRIVATE_GATEWAY, $this->virtualPrivateGateway->value, 5);
        }
        if (isset($this->vpcPeering)) {
            $serializer->serializeString(self::$SCHEMA_VPC_PEERING, $this->vpcPeering->value, 6);
        }
        if (isset($this->lambda)) {
            $serializer->serializeString(self::$SCHEMA_LAMBDA, $this->lambda->value, 7);
        }
        if (isset($this->vpcLattice)) {
            $serializer->serializeString(self::$SCHEMA_VPC_LATTICE, $this->vpcLattice->value, 8);
        }
        if (isset($this->elasticFileSystem)) {
            $serializer->serializeString(self::$SCHEMA_ELASTIC_FILE_SYSTEM, $this->elasticFileSystem->value, 9);
        }
        if (isset($this->globalAccelerator)) {
            $serializer->serializeString(self::$SCHEMA_GLOBAL_ACCELERATOR, $this->globalAccelerator->value, 10);
        }
        if (isset($this->apiGatewayV2)) {
            $serializer->serializeString(self::$SCHEMA_API_GATEWAY_V2, $this->apiGatewayV2->value, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dryRun,
            1 => $this->mode,
            2 => $this->internetGateway,
            3 => $this->egressOnlyInternetGateway,
            4 => $this->natGateway,
            5 => $this->virtualPrivateGateway,
            6 => $this->vpcPeering,
            7 => $this->lambda,
            8 => $this->vpcLattice,
            9 => $this->elasticFileSystem,
            10 => $this->globalAccelerator,
            11 => $this->apiGatewayV2,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dryRun,
            $this->mode,
            $this->internetGateway,
            $this->egressOnlyInternetGateway,
            $this->natGateway,
            $this->virtualPrivateGateway,
            $this->vpcPeering,
            $this->lambda,
            $this->vpcLattice,
            $this->elasticFileSystem,
            $this->globalAccelerator,
            $this->apiGatewayV2
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
