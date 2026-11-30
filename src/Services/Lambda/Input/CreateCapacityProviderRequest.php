<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\CapacityProviderPermissionsConfig;
use Aws\Services\Lambda\Shape\CapacityProviderScalingConfig;
use Aws\Services\Lambda\Shape\CapacityProviderTelemetryConfig;
use Aws\Services\Lambda\Shape\CapacityProviderVpcConfig;
use Aws\Services\Lambda\Shape\InstanceRequirements;
use Aws\Services\Lambda\Shape\PropagateTags;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateCapacityProviderRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#CreateCapacityProviderRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_PROVIDER_NAME;
    private static Schema $SCHEMA_VPC_CONFIG;
    private static Schema $SCHEMA_PERMISSIONS_CONFIG;
    private static Schema $SCHEMA_INSTANCE_REQUIREMENTS;
    private static Schema $SCHEMA_CAPACITY_PROVIDER_SCALING_CONFIG;
    private static Schema $SCHEMA_KMS_KEY_ARN;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_PROPAGATE_TAGS;
    private static Schema $SCHEMA_TELEMETRY_CONFIG;

    /**
     * @param ?string $capacityProviderName The name of the capacity provider.
     * @param ?CapacityProviderVpcConfig $vpcConfig The VPC configuration for the capacity provider, including subnet IDs
     *        and security group IDs where compute instances will be launched.
     * @param ?CapacityProviderPermissionsConfig $permissionsConfig The permissions configuration that specifies the IAM
     *        role ARN used by the capacity provider to manage compute resources.
     * @param ?InstanceRequirements $instanceRequirements The instance requirements that specify the compute instance
     *        characteristics, including architectures and allowed or excluded instance types.
     * @param ?CapacityProviderScalingConfig $capacityProviderScalingConfig The scaling configuration that defines how the
     *        capacity provider scales compute instances, including maximum vCPU count and scaling policies.
     * @param ?string $kmsKeyArn The ARN of the KMS key used to encrypt data associated with the capacity provider.
     * @param array<string, string>|null $tags
     * @param ?PropagateTags $propagateTags The tag propagation configuration for the capacity provider. Specifies tags to
     *        apply to managed resources at launch.
     * @param ?CapacityProviderTelemetryConfig $telemetryConfig The telemetry configuration for the capacity provider.
     *        Specifies logging settings for managed resources.
     */
    public function __construct(
        public readonly ?string $capacityProviderName = null,
        public readonly ?CapacityProviderVpcConfig $vpcConfig = null,
        public readonly ?CapacityProviderPermissionsConfig $permissionsConfig = null,
        public readonly ?InstanceRequirements $instanceRequirements = null,
        public readonly ?CapacityProviderScalingConfig $capacityProviderScalingConfig = null,
        public readonly ?string $kmsKeyArn = null,
        public readonly ?array $tags = null,
        public readonly ?PropagateTags $propagateTags = null,
        public readonly ?CapacityProviderTelemetryConfig $telemetryConfig = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createCapacityProviderRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_PROVIDER_NAME = $m[0];
        self::$SCHEMA_VPC_CONFIG = $m[1];
        self::$SCHEMA_PERMISSIONS_CONFIG = $m[2];
        self::$SCHEMA_INSTANCE_REQUIREMENTS = $m[3];
        self::$SCHEMA_CAPACITY_PROVIDER_SCALING_CONFIG = $m[4];
        self::$SCHEMA_KMS_KEY_ARN = $m[5];
        self::$SCHEMA_TAGS = $m[6];
        self::$SCHEMA_PROPAGATE_TAGS = $m[7];
        self::$SCHEMA_TELEMETRY_CONFIG = $m[8];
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
        if (isset($this->capacityProviderName)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_PROVIDER_NAME, $this->capacityProviderName, 0);
        }
        if (isset($this->vpcConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_VPC_CONFIG, $this->vpcConfig, 1);
        }
        if (isset($this->permissionsConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_PERMISSIONS_CONFIG, $this->permissionsConfig, 2);
        }
        if (isset($this->instanceRequirements)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_REQUIREMENTS, $this->instanceRequirements, 3);
        }
        if (isset($this->capacityProviderScalingConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_CAPACITY_PROVIDER_SCALING_CONFIG, $this->capacityProviderScalingConfig, 4);
        }
        if (isset($this->kmsKeyArn)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ARN, $this->kmsKeyArn, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeMap(self::$SCHEMA_TAGS, $this->tags, 6);
        }
        if (isset($this->propagateTags)) {
            $serializer->serializeStruct(self::$SCHEMA_PROPAGATE_TAGS, $this->propagateTags, 7);
        }
        if (isset($this->telemetryConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_TELEMETRY_CONFIG, $this->telemetryConfig, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityProviderName,
            1 => $this->vpcConfig,
            2 => $this->permissionsConfig,
            3 => $this->instanceRequirements,
            4 => $this->capacityProviderScalingConfig,
            5 => $this->kmsKeyArn,
            6 => $this->tags,
            7 => $this->propagateTags,
            8 => $this->telemetryConfig,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityProviderName,
            $this->vpcConfig,
            $this->permissionsConfig,
            $this->instanceRequirements,
            $this->capacityProviderScalingConfig,
            $this->kmsKeyArn,
            $this->tags,
            $this->propagateTags,
            $this->telemetryConfig
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
