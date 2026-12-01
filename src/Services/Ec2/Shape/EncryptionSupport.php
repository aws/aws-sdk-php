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
 * Describes the encryption support status for a transit gateway.
 */
final class EncryptionSupport implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#EncryptionSupport';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENCRYPTION_STATE;
    private static Schema $SCHEMA_STATE_MESSAGE;

    public readonly ?EncryptionStateValue $encryptionState;

    /**
     * @param ?EncryptionStateValue $encryptionState The current encryption state of the resource.
     * @param ?string $stateMessage A message describing the encryption state.
     */
    public function __construct(
        EncryptionStateValue|string|null $encryptionState = null,
        public readonly ?string $stateMessage = null
    ) {
        $this->encryptionState = $encryptionState === null || $encryptionState instanceof EncryptionStateValue ? $encryptionState : EncryptionStateValue::fromValue($encryptionState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::encryptionSupport();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENCRYPTION_STATE = $m[0];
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
        if (isset($this->encryptionState)) {
            $serializer->serializeString(self::$SCHEMA_ENCRYPTION_STATE, $this->encryptionState->value, 0);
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
            0 => $this->encryptionState,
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
            $this->encryptionState,
            $this->stateMessage
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
