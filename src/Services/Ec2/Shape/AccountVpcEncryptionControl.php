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
 * Describes the account-level VPC Encryption Control configuration, including its mode, state, and exclusions. For more
 * information, see Enforce VPC encryption in transit in the Amazon VPC User Guide.
 */
final class AccountVpcEncryptionControl implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AccountVpcEncryptionControl';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_MODE;
    private static Schema $SCHEMA_EXCLUSIONS;
    private static Schema $SCHEMA_MANAGED_BY;
    private static Schema $SCHEMA_LAST_UPDATE_TIMESTAMP;

    public readonly ?AccountVpcEncryptionControlState $state;
    public readonly ?AccountVpcEncryptionControlMode $mode;
    public readonly ?ManagedBy $managedBy;

    /**
     * @param ?AccountVpcEncryptionControlState $state The current state of the account-level VPC Encryption Control
     *        configuration.
     * @param ?AccountVpcEncryptionControlMode $mode The encryption mode for the account-level VPC Encryption Control
     *        configuration.
     * @param ?AccountVpcEncryptionControlExclusions $exclusions Information about the traffic exclusions for the
     *        account-level VPC Encryption Control configuration.
     * @param ?ManagedBy $managedBy The entity that manages the account-level VPC Encryption Control configuration.
     * @param ?float $lastUpdateTimestamp The date and time when the account-level VPC Encryption Control configuration was
     *        last updated.
     */
    public function __construct(
        AccountVpcEncryptionControlState|string|null $state = null,
        AccountVpcEncryptionControlMode|string|null $mode = null,
        public readonly ?AccountVpcEncryptionControlExclusions $exclusions = null,
        ManagedBy|string|null $managedBy = null,
        public readonly ?float $lastUpdateTimestamp = null
    ) {
        $this->state = $state === null || $state instanceof AccountVpcEncryptionControlState ? $state : AccountVpcEncryptionControlState::fromValue($state);
        $this->mode = $mode === null || $mode instanceof AccountVpcEncryptionControlMode ? $mode : AccountVpcEncryptionControlMode::fromValue($mode);
        $this->managedBy = $managedBy === null || $managedBy instanceof ManagedBy ? $managedBy : ManagedBy::fromValue($managedBy);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::accountVpcEncryptionControl();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_STATE = $m[0];
        self::$SCHEMA_MODE = $m[1];
        self::$SCHEMA_EXCLUSIONS = $m[2];
        self::$SCHEMA_MANAGED_BY = $m[3];
        self::$SCHEMA_LAST_UPDATE_TIMESTAMP = $m[4];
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
        if (isset($this->mode)) {
            $serializer->serializeString(self::$SCHEMA_MODE, $this->mode->value, 1);
        }
        if (isset($this->exclusions)) {
            $serializer->serializeStruct(self::$SCHEMA_EXCLUSIONS, $this->exclusions, 2);
        }
        if (isset($this->managedBy)) {
            $serializer->serializeString(self::$SCHEMA_MANAGED_BY, $this->managedBy->value, 3);
        }
        if (isset($this->lastUpdateTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_UPDATE_TIMESTAMP, $this->lastUpdateTimestamp, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->state,
            1 => $this->mode,
            2 => $this->exclusions,
            3 => $this->managedBy,
            4 => $this->lastUpdateTimestamp,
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
            $this->mode,
            $this->exclusions,
            $this->managedBy,
            $this->lastUpdateTimestamp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
