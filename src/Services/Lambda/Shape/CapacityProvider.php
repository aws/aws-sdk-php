<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A capacity provider manages compute resources for Lambda functions.
 */
final class CapacityProvider implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#CapacityProvider';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_PROVIDER_ARN;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_VPC_CONFIG;
    private static Schema $SCHEMA_PERMISSIONS_CONFIG;
    private static Schema $SCHEMA_INSTANCE_REQUIREMENTS;
    private static Schema $SCHEMA_CAPACITY_PROVIDER_SCALING_CONFIG;
    private static Schema $SCHEMA_KMS_KEY_ARN;
    private static Schema $SCHEMA_LAST_MODIFIED;
    private static Schema $SCHEMA_PROPAGATE_TAGS;
    private static Schema $SCHEMA_TELEMETRY_CONFIG;

    public readonly ?CapacityProviderState $state;

    /**
     * @param ?string $capacityProviderArn The Amazon Resource Name (ARN) of the capacity provider.
     * @param ?CapacityProviderState $state The current state of the capacity provider.
     * @param ?CapacityProviderVpcConfig $vpcConfig The VPC configuration for the capacity provider.
     * @param ?CapacityProviderPermissionsConfig $permissionsConfig The permissions configuration for the capacity provider.
     * @param ?InstanceRequirements $instanceRequirements The instance requirements for compute resources managed by the
     *        capacity provider.
     * @param ?CapacityProviderScalingConfig $capacityProviderScalingConfig The scaling configuration for the capacity
     *        provider.
     * @param ?string $kmsKeyArn The ARN of the KMS key used to encrypt the capacity provider's resources.
     * @param ?string $lastModified The date and time when the capacity provider was last modified.
     * @param ?CapacityProviderTelemetryConfig $telemetryConfig The telemetry configuration for the capacity provider,
     *        including logging settings.
     */
    public function __construct(
        public readonly ?string $capacityProviderArn = null,
        CapacityProviderState|string|null $state = null,
        public readonly ?CapacityProviderVpcConfig $vpcConfig = null,
        public readonly ?CapacityProviderPermissionsConfig $permissionsConfig = null,
        public readonly ?InstanceRequirements $instanceRequirements = null,
        public readonly ?CapacityProviderScalingConfig $capacityProviderScalingConfig = null,
        public readonly ?string $kmsKeyArn = null,
        public readonly ?string $lastModified = null,
        public readonly ?PropagateTags $propagateTags = null,
        public readonly ?CapacityProviderTelemetryConfig $telemetryConfig = null
    ) {
        $this->state = $state === null || $state instanceof CapacityProviderState ? $state : CapacityProviderState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityProvider();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_PROVIDER_ARN = $m[0];
        self::$SCHEMA_STATE = $m[1];
        self::$SCHEMA_VPC_CONFIG = $m[2];
        self::$SCHEMA_PERMISSIONS_CONFIG = $m[3];
        self::$SCHEMA_INSTANCE_REQUIREMENTS = $m[4];
        self::$SCHEMA_CAPACITY_PROVIDER_SCALING_CONFIG = $m[5];
        self::$SCHEMA_KMS_KEY_ARN = $m[6];
        self::$SCHEMA_LAST_MODIFIED = $m[7];
        self::$SCHEMA_PROPAGATE_TAGS = $m[8];
        self::$SCHEMA_TELEMETRY_CONFIG = $m[9];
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
        if (isset($this->capacityProviderArn)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_PROVIDER_ARN, $this->capacityProviderArn, 0);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 1);
        }
        if (isset($this->vpcConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_VPC_CONFIG, $this->vpcConfig, 2);
        }
        if (isset($this->permissionsConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_PERMISSIONS_CONFIG, $this->permissionsConfig, 3);
        }
        if (isset($this->instanceRequirements)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_REQUIREMENTS, $this->instanceRequirements, 4);
        }
        if (isset($this->capacityProviderScalingConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_CAPACITY_PROVIDER_SCALING_CONFIG, $this->capacityProviderScalingConfig, 5);
        }
        if (isset($this->kmsKeyArn)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ARN, $this->kmsKeyArn, 6);
        }
        if (isset($this->lastModified)) {
            $serializer->serializeString(self::$SCHEMA_LAST_MODIFIED, $this->lastModified, 7);
        }
        if (isset($this->propagateTags)) {
            $serializer->serializeStruct(self::$SCHEMA_PROPAGATE_TAGS, $this->propagateTags, 8);
        }
        if (isset($this->telemetryConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_TELEMETRY_CONFIG, $this->telemetryConfig, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityProviderArn,
            1 => $this->state,
            2 => $this->vpcConfig,
            3 => $this->permissionsConfig,
            4 => $this->instanceRequirements,
            5 => $this->capacityProviderScalingConfig,
            6 => $this->kmsKeyArn,
            7 => $this->lastModified,
            8 => $this->propagateTags,
            9 => $this->telemetryConfig,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityProviderArn,
            $this->state,
            $this->vpcConfig,
            $this->permissionsConfig,
            $this->instanceRequirements,
            $this->capacityProviderScalingConfig,
            $this->kmsKeyArn,
            $this->lastModified,
            $this->propagateTags,
            $this->telemetryConfig
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
