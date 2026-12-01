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
 * Describes the exclusion configurations for various resource types in VPC Encryption Control. For more information,
 * see Enforce VPC encryption in transit in the Amazon VPC User Guide.
 */
final class VpcEncryptionControlExclusions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpcEncryptionControlExclusions';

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

    /**
     * @param ?VpcEncryptionControlExclusion $internetGateway The exclusion configuration for internet gateway traffic.
     * @param ?VpcEncryptionControlExclusion $egressOnlyInternetGateway The exclusion configuration for egress-only internet
     *        gateway traffic.
     * @param ?VpcEncryptionControlExclusion $natGateway The exclusion configuration for NAT gateway traffic.
     * @param ?VpcEncryptionControlExclusion $virtualPrivateGateway The exclusion configuration for virtual private gateway
     *        traffic.
     * @param ?VpcEncryptionControlExclusion $vpcPeering The exclusion configuration for VPC peering connection traffic.
     * @param ?VpcEncryptionControlExclusion $lambda The exclusion configuration for Lambda function traffic.
     * @param ?VpcEncryptionControlExclusion $vpcLattice The exclusion configuration for VPC Lattice traffic.
     * @param ?VpcEncryptionControlExclusion $elasticFileSystem The exclusion configuration for Elastic File System traffic.
     * @param ?VpcEncryptionControlExclusion $globalAccelerator The exclusion configuration for Amazon Web Services Global
     *        Accelerator traffic.
     * @param ?VpcEncryptionControlExclusion $apiGatewayV2 The exclusion configuration for Amazon API Gateway V2 traffic.
     */
    public function __construct(
        public readonly ?VpcEncryptionControlExclusion $internetGateway = null,
        public readonly ?VpcEncryptionControlExclusion $egressOnlyInternetGateway = null,
        public readonly ?VpcEncryptionControlExclusion $natGateway = null,
        public readonly ?VpcEncryptionControlExclusion $virtualPrivateGateway = null,
        public readonly ?VpcEncryptionControlExclusion $vpcPeering = null,
        public readonly ?VpcEncryptionControlExclusion $lambda = null,
        public readonly ?VpcEncryptionControlExclusion $vpcLattice = null,
        public readonly ?VpcEncryptionControlExclusion $elasticFileSystem = null,
        public readonly ?VpcEncryptionControlExclusion $globalAccelerator = null,
        public readonly ?VpcEncryptionControlExclusion $apiGatewayV2 = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vpcEncryptionControlExclusions();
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
            $serializer->serializeStruct(self::$SCHEMA_INTERNET_GATEWAY, $this->internetGateway, 0);
        }
        if (isset($this->egressOnlyInternetGateway)) {
            $serializer->serializeStruct(self::$SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY, $this->egressOnlyInternetGateway, 1);
        }
        if (isset($this->natGateway)) {
            $serializer->serializeStruct(self::$SCHEMA_NAT_GATEWAY, $this->natGateway, 2);
        }
        if (isset($this->virtualPrivateGateway)) {
            $serializer->serializeStruct(self::$SCHEMA_VIRTUAL_PRIVATE_GATEWAY, $this->virtualPrivateGateway, 3);
        }
        if (isset($this->vpcPeering)) {
            $serializer->serializeStruct(self::$SCHEMA_VPC_PEERING, $this->vpcPeering, 4);
        }
        if (isset($this->lambda)) {
            $serializer->serializeStruct(self::$SCHEMA_LAMBDA, $this->lambda, 5);
        }
        if (isset($this->vpcLattice)) {
            $serializer->serializeStruct(self::$SCHEMA_VPC_LATTICE, $this->vpcLattice, 6);
        }
        if (isset($this->elasticFileSystem)) {
            $serializer->serializeStruct(self::$SCHEMA_ELASTIC_FILE_SYSTEM, $this->elasticFileSystem, 7);
        }
        if (isset($this->globalAccelerator)) {
            $serializer->serializeStruct(self::$SCHEMA_GLOBAL_ACCELERATOR, $this->globalAccelerator, 8);
        }
        if (isset($this->apiGatewayV2)) {
            $serializer->serializeStruct(self::$SCHEMA_API_GATEWAY_V2, $this->apiGatewayV2, 9);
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
