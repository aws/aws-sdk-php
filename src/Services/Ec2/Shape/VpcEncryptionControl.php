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
 * Describes the configuration and state of VPC encryption controls. For more information, see Enforce VPC encryption in
 * transit in the Amazon VPC User Guide.
 */
final class VpcEncryptionControl implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpcEncryptionControl';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_VPC_ENCRYPTION_CONTROL_ID;
    private static Schema $SCHEMA_MODE;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_MESSAGE;
    private static Schema $SCHEMA_RESOURCE_EXCLUSIONS;
    private static Schema $SCHEMA_TAGS;

    public readonly ?VpcEncryptionControlMode $mode;
    public readonly ?VpcEncryptionControlState $state;

    /**
     * @param ?string $vpcId The ID of the VPC associated with the encryption control configuration.
     * @param ?string $vpcEncryptionControlId The ID of the VPC Encryption Control configuration.
     * @param ?VpcEncryptionControlMode $mode The encryption mode for the VPC Encryption Control configuration.
     * @param ?VpcEncryptionControlState $state The current state of the VPC Encryption Control configuration.
     * @param ?string $stateMessage A message providing additional information about the encryption control state.
     * @param ?VpcEncryptionControlExclusions $resourceExclusions Information about resource exclusions for the VPC
     *        Encryption Control configuration.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $vpcId = null,
        public readonly ?string $vpcEncryptionControlId = null,
        VpcEncryptionControlMode|string|null $mode = null,
        VpcEncryptionControlState|string|null $state = null,
        public readonly ?string $stateMessage = null,
        public readonly ?VpcEncryptionControlExclusions $resourceExclusions = null,
        public readonly ?array $tags = null
    ) {
        $this->mode = $mode === null || $mode instanceof VpcEncryptionControlMode ? $mode : VpcEncryptionControlMode::fromValue($mode);
        $this->state = $state === null || $state instanceof VpcEncryptionControlState ? $state : VpcEncryptionControlState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vpcEncryptionControl();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VPC_ID = $m[0];
        self::$SCHEMA_VPC_ENCRYPTION_CONTROL_ID = $m[1];
        self::$SCHEMA_MODE = $m[2];
        self::$SCHEMA_STATE = $m[3];
        self::$SCHEMA_STATE_MESSAGE = $m[4];
        self::$SCHEMA_RESOURCE_EXCLUSIONS = $m[5];
        self::$SCHEMA_TAGS = $m[6];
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
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 0);
        }
        if (isset($this->vpcEncryptionControlId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ENCRYPTION_CONTROL_ID, $this->vpcEncryptionControlId, 1);
        }
        if (isset($this->mode)) {
            $serializer->serializeString(self::$SCHEMA_MODE, $this->mode->value, 2);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 3);
        }
        if (isset($this->stateMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATE_MESSAGE, $this->stateMessage, 4);
        }
        if (isset($this->resourceExclusions)) {
            $serializer->serializeStruct(self::$SCHEMA_RESOURCE_EXCLUSIONS, $this->resourceExclusions, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vpcId,
            1 => $this->vpcEncryptionControlId,
            2 => $this->mode,
            3 => $this->state,
            4 => $this->stateMessage,
            5 => $this->resourceExclusions,
            6 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->vpcId,
            $this->vpcEncryptionControlId,
            $this->mode,
            $this->state,
            $this->stateMessage,
            $this->resourceExclusions,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
