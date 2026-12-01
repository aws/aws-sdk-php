<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Describes a conversion task.
 */
final class ConversionTask implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ConversionTask';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONVERSION_TASK_ID;
    private static Schema $SCHEMA_EXPIRATION_TIME;
    private static Schema $SCHEMA_IMPORT_INSTANCE;
    private static Schema $SCHEMA_IMPORT_VOLUME;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATUS_MESSAGE;
    private static Schema $SCHEMA_TAGS;

    public readonly ?ConversionTaskState $state;

    /**
     * @param ?string $conversionTaskId The ID of the conversion task.
     * @param ?string $expirationTime The time when the task expires. If the upload isn't complete before the expiration
     *        time, we automatically cancel the task.
     * @param ?ImportInstanceTaskDetails $importInstance If the task is for importing an instance, this contains information
     *        about the import instance task.
     * @param ?ImportVolumeTaskDetails $importVolume If the task is for importing a volume, this contains information about
     *        the import volume task.
     * @param ?ConversionTaskState $state The state of the conversion task.
     * @param ?string $statusMessage The status message related to the conversion task.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $conversionTaskId = null,
        public readonly ?string $expirationTime = null,
        public readonly ?ImportInstanceTaskDetails $importInstance = null,
        public readonly ?ImportVolumeTaskDetails $importVolume = null,
        ConversionTaskState|string|null $state = null,
        public readonly ?string $statusMessage = null,
        public readonly ?array $tags = null
    ) {
        $this->state = $state === null || $state instanceof ConversionTaskState ? $state : ConversionTaskState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::conversionTask();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONVERSION_TASK_ID = $m[0];
        self::$SCHEMA_EXPIRATION_TIME = $m[1];
        self::$SCHEMA_IMPORT_INSTANCE = $m[2];
        self::$SCHEMA_IMPORT_VOLUME = $m[3];
        self::$SCHEMA_STATE = $m[4];
        self::$SCHEMA_STATUS_MESSAGE = $m[5];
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
        if (isset($this->conversionTaskId)) {
            $serializer->serializeString(self::$SCHEMA_CONVERSION_TASK_ID, $this->conversionTaskId, 0);
        }
        if (isset($this->expirationTime)) {
            $serializer->serializeString(self::$SCHEMA_EXPIRATION_TIME, $this->expirationTime, 1);
        }
        if (isset($this->importInstance)) {
            $serializer->serializeStruct(self::$SCHEMA_IMPORT_INSTANCE, $this->importInstance, 2);
        }
        if (isset($this->importVolume)) {
            $serializer->serializeStruct(self::$SCHEMA_IMPORT_VOLUME, $this->importVolume, 3);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 4);
        }
        if (isset($this->statusMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATUS_MESSAGE, $this->statusMessage, 5);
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
            0 => $this->conversionTaskId,
            1 => $this->expirationTime,
            2 => $this->importInstance,
            3 => $this->importVolume,
            4 => $this->state,
            5 => $this->statusMessage,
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
            $this->conversionTaskId,
            $this->expirationTime,
            $this->importInstance,
            $this->importVolume,
            $this->state,
            $this->statusMessage,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
