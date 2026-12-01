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
 * Describes an exclusion configuration for VPC Encryption Control. For more information, see Enforce VPC encryption in
 * transit in the Amazon VPC User Guide.
 */
final class VpcEncryptionControlExclusion implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpcEncryptionControlExclusion';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_MESSAGE;

    public readonly ?VpcEncryptionControlExclusionState $state;

    /**
     * @param ?VpcEncryptionControlExclusionState $state The current state of the exclusion configuration.
     * @param ?string $stateMessage A message providing additional information about the exclusion state.
     */
    public function __construct(
        VpcEncryptionControlExclusionState|string|null $state = null,
        public readonly ?string $stateMessage = null
    ) {
        $this->state = $state === null || $state instanceof VpcEncryptionControlExclusionState ? $state : VpcEncryptionControlExclusionState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vpcEncryptionControlExclusion();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_STATE = $m[0];
        self::$SCHEMA_STATE_MESSAGE = $m[1];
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
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 0);
        }
        if (isset($this->stateMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATE_MESSAGE, $this->stateMessage, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->state,
            1 => $this->stateMessage,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->state,
            $this->stateMessage
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
