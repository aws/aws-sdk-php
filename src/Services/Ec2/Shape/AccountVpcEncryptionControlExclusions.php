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
 * Describes the exclusion configurations for the various resource types in the account-level VPC Encryption Control
 * configuration. For more information, see Enforce VPC encryption in transit in the Amazon VPC User Guide.
 */
final class AccountVpcEncryptionControlExclusions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AccountVpcEncryptionControlExclusions';

    private static Schema $SCHEMA;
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

    public readonly ?VpcEncryptionControlExclusionState $internetGateway;
    public readonly ?VpcEncryptionControlExclusionState $egressOnlyInternetGateway;
    public readonly ?VpcEncryptionControlExclusionState $natGateway;
    public readonly ?VpcEncryptionControlExclusionState $virtualPrivateGateway;
    public readonly ?VpcEncryptionControlExclusionState $vpcPeering;
    public readonly ?VpcEncryptionControlExclusionState $lambda;
    public readonly ?VpcEncryptionControlExclusionState $vpcLattice;
    public readonly ?VpcEncryptionControlExclusionState $elasticFileSystem;
    public readonly ?VpcEncryptionControlExclusionState $globalAccelerator;
    public readonly ?VpcEncryptionControlExclusionState $apiGatewayV2;

    /**
     * @param ?VpcEncryptionControlExclusionState $internetGateway The exclusion configuration for internet gateway
     *        resource.
     * @param ?VpcEncryptionControlExclusionState $egressOnlyInternetGateway The exclusion configuration for egress-only
     *        internet gateway resource.
     * @param ?VpcEncryptionControlExclusionState $natGateway The exclusion configuration for NAT gateway resource.
     * @param ?VpcEncryptionControlExclusionState $virtualPrivateGateway The exclusion configuration for virtual private
     *        gateway resource.
     * @param ?VpcEncryptionControlExclusionState $vpcPeering The exclusion configuration for VPC peering connection
     *        resource.
     * @param ?VpcEncryptionControlExclusionState $lambda The exclusion configuration for Lambda service.
     * @param ?VpcEncryptionControlExclusionState $vpcLattice The exclusion configuration for VPC Lattice service.
     * @param ?VpcEncryptionControlExclusionState $elasticFileSystem The exclusion configuration for Elastic File System
     *        service.
     * @param ?VpcEncryptionControlExclusionState $globalAccelerator The exclusion configuration for Amazon Web Services
     *        Global Accelerator.
     * @param ?VpcEncryptionControlExclusionState $apiGatewayV2 The exclusion configuration for Amazon API Gateway V2.
     */
    public function __construct(
        VpcEncryptionControlExclusionState|string|null $internetGateway = null,
        VpcEncryptionControlExclusionState|string|null $egressOnlyInternetGateway = null,
        VpcEncryptionControlExclusionState|string|null $natGateway = null,
        VpcEncryptionControlExclusionState|string|null $virtualPrivateGateway = null,
        VpcEncryptionControlExclusionState|string|null $vpcPeering = null,
        VpcEncryptionControlExclusionState|string|null $lambda = null,
        VpcEncryptionControlExclusionState|string|null $vpcLattice = null,
        VpcEncryptionControlExclusionState|string|null $elasticFileSystem = null,
        VpcEncryptionControlExclusionState|string|null $globalAccelerator = null,
        VpcEncryptionControlExclusionState|string|null $apiGatewayV2 = null
    ) {
        $this->internetGateway = $internetGateway === null || $internetGateway instanceof VpcEncryptionControlExclusionState ? $internetGateway : VpcEncryptionControlExclusionState::fromValue($internetGateway);
        $this->egressOnlyInternetGateway = $egressOnlyInternetGateway === null || $egressOnlyInternetGateway instanceof VpcEncryptionControlExclusionState ? $egressOnlyInternetGateway : VpcEncryptionControlExclusionState::fromValue($egressOnlyInternetGateway);
        $this->natGateway = $natGateway === null || $natGateway instanceof VpcEncryptionControlExclusionState ? $natGateway : VpcEncryptionControlExclusionState::fromValue($natGateway);
        $this->virtualPrivateGateway = $virtualPrivateGateway === null || $virtualPrivateGateway instanceof VpcEncryptionControlExclusionState ? $virtualPrivateGateway : VpcEncryptionControlExclusionState::fromValue($virtualPrivateGateway);
        $this->vpcPeering = $vpcPeering === null || $vpcPeering instanceof VpcEncryptionControlExclusionState ? $vpcPeering : VpcEncryptionControlExclusionState::fromValue($vpcPeering);
        $this->lambda = $lambda === null || $lambda instanceof VpcEncryptionControlExclusionState ? $lambda : VpcEncryptionControlExclusionState::fromValue($lambda);
        $this->vpcLattice = $vpcLattice === null || $vpcLattice instanceof VpcEncryptionControlExclusionState ? $vpcLattice : VpcEncryptionControlExclusionState::fromValue($vpcLattice);
        $this->elasticFileSystem = $elasticFileSystem === null || $elasticFileSystem instanceof VpcEncryptionControlExclusionState ? $elasticFileSystem : VpcEncryptionControlExclusionState::fromValue($elasticFileSystem);
        $this->globalAccelerator = $globalAccelerator === null || $globalAccelerator instanceof VpcEncryptionControlExclusionState ? $globalAccelerator : VpcEncryptionControlExclusionState::fromValue($globalAccelerator);
        $this->apiGatewayV2 = $apiGatewayV2 === null || $apiGatewayV2 instanceof VpcEncryptionControlExclusionState ? $apiGatewayV2 : VpcEncryptionControlExclusionState::fromValue($apiGatewayV2);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::accountVpcEncryptionControlExclusions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INTERNET_GATEWAY = $m[0];
        self::$SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY = $m[1];
        self::$SCHEMA_NAT_GATEWAY = $m[2];
        self::$SCHEMA_VIRTUAL_PRIVATE_GATEWAY = $m[3];
        self::$SCHEMA_VPC_PEERING = $m[4];
        self::$SCHEMA_LAMBDA = $m[5];
        self::$SCHEMA_VPC_LATTICE = $m[6];
        self::$SCHEMA_ELASTIC_FILE_SYSTEM = $m[7];
        self::$SCHEMA_GLOBAL_ACCELERATOR = $m[8];
        self::$SCHEMA_API_GATEWAY_V2 = $m[9];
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
        if (isset($this->internetGateway)) {
            $serializer->serializeString(self::$SCHEMA_INTERNET_GATEWAY, $this->internetGateway->value, 0);
        }
        if (isset($this->egressOnlyInternetGateway)) {
            $serializer->serializeString(self::$SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY, $this->egressOnlyInternetGateway->value, 1);
        }
        if (isset($this->natGateway)) {
            $serializer->serializeString(self::$SCHEMA_NAT_GATEWAY, $this->natGateway->value, 2);
        }
        if (isset($this->virtualPrivateGateway)) {
            $serializer->serializeString(self::$SCHEMA_VIRTUAL_PRIVATE_GATEWAY, $this->virtualPrivateGateway->value, 3);
        }
        if (isset($this->vpcPeering)) {
            $serializer->serializeString(self::$SCHEMA_VPC_PEERING, $this->vpcPeering->value, 4);
        }
        if (isset($this->lambda)) {
            $serializer->serializeString(self::$SCHEMA_LAMBDA, $this->lambda->value, 5);
        }
        if (isset($this->vpcLattice)) {
            $serializer->serializeString(self::$SCHEMA_VPC_LATTICE, $this->vpcLattice->value, 6);
        }
        if (isset($this->elasticFileSystem)) {
            $serializer->serializeString(self::$SCHEMA_ELASTIC_FILE_SYSTEM, $this->elasticFileSystem->value, 7);
        }
        if (isset($this->globalAccelerator)) {
            $serializer->serializeString(self::$SCHEMA_GLOBAL_ACCELERATOR, $this->globalAccelerator->value, 8);
        }
        if (isset($this->apiGatewayV2)) {
            $serializer->serializeString(self::$SCHEMA_API_GATEWAY_V2, $this->apiGatewayV2->value, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->internetGateway,
            1 => $this->egressOnlyInternetGateway,
            2 => $this->natGateway,
            3 => $this->virtualPrivateGateway,
            4 => $this->vpcPeering,
            5 => $this->lambda,
            6 => $this->vpcLattice,
            7 => $this->elasticFileSystem,
            8 => $this->globalAccelerator,
            9 => $this->apiGatewayV2,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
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
