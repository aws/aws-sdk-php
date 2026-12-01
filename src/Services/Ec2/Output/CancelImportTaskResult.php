<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class CancelImportTaskResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CancelImportTaskResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IMPORT_TASK_ID;
    private static Schema $SCHEMA_PREVIOUS_STATE;
    private static Schema $SCHEMA_STATE;

    /**
     * @param ?string $importTaskId The ID of the task being canceled.
     * @param ?string $previousState The current state of the task being canceled.
     * @param ?string $state The current state of the task being canceled.
     */
    public function __construct(
        public readonly ?string $importTaskId = null,
        public readonly ?string $previousState = null,
        public readonly ?string $state = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::cancelImportTaskResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IMPORT_TASK_ID = $m[0];
        self::$SCHEMA_PREVIOUS_STATE = $m[1];
        self::$SCHEMA_STATE = $m[2];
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
        if (isset($this->importTaskId)) {
            $serializer->serializeString(self::$SCHEMA_IMPORT_TASK_ID, $this->importTaskId, 0);
        }
        if (isset($this->previousState)) {
            $serializer->serializeString(self::$SCHEMA_PREVIOUS_STATE, $this->previousState, 1);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->importTaskId,
            1 => $this->previousState,
            2 => $this->state,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->importTaskId,
            $this->previousState,
            $this->state
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
