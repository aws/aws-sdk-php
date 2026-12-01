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
 * Information about a System Integrity Protection (SIP) modification task or volume ownership delegation task for an
 * Amazon EC2 Mac instance.
 */
final class MacModificationTask implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#MacModificationTask';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_MAC_MODIFICATION_TASK_ID;
    private static Schema $SCHEMA_MAC_SYSTEM_INTEGRITY_PROTECTION_CONFIG;
    private static Schema $SCHEMA_START_TIME;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_TASK_STATE;
    private static Schema $SCHEMA_TASK_TYPE;

    public readonly ?MacModificationTaskState $taskState;
    public readonly ?MacModificationTaskType $taskType;

    /**
     * @param ?string $instanceId The ID of the Amazon EC2 Mac instance.
     * @param ?string $macModificationTaskId The ID of task.
     * @param ?MacSystemIntegrityProtectionConfiguration $macSystemIntegrityProtectionConfig [SIP modification tasks only]
     *        Information about the SIP configuration.
     * @param ?float $startTime The date and time the task was created, in the UTC timezone (YYYY-MM-DDThh:mm:ss.sssZ).
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?MacModificationTaskState $taskState The state of the task.
     * @param ?MacModificationTaskType $taskType The type of task.
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        public readonly ?string $macModificationTaskId = null,
        public readonly ?MacSystemIntegrityProtectionConfiguration $macSystemIntegrityProtectionConfig = null,
        public readonly ?float $startTime = null,
        public readonly ?array $tags = null,
        MacModificationTaskState|string|null $taskState = null,
        MacModificationTaskType|string|null $taskType = null
    ) {
        $this->taskState = $taskState === null || $taskState instanceof MacModificationTaskState ? $taskState : MacModificationTaskState::fromValue($taskState);
        $this->taskType = $taskType === null || $taskType instanceof MacModificationTaskType ? $taskType : MacModificationTaskType::fromValue($taskType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::macModificationTask();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_MAC_MODIFICATION_TASK_ID = $m[1];
        self::$SCHEMA_MAC_SYSTEM_INTEGRITY_PROTECTION_CONFIG = $m[2];
        self::$SCHEMA_START_TIME = $m[3];
        self::$SCHEMA_TAGS = $m[4];
        self::$SCHEMA_TASK_STATE = $m[5];
        self::$SCHEMA_TASK_TYPE = $m[6];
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
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 0);
        }
        if (isset($this->macModificationTaskId)) {
            $serializer->serializeString(self::$SCHEMA_MAC_MODIFICATION_TASK_ID, $this->macModificationTaskId, 1);
        }
        if (isset($this->macSystemIntegrityProtectionConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_MAC_SYSTEM_INTEGRITY_PROTECTION_CONFIG, $this->macSystemIntegrityProtectionConfig, 2);
        }
        if (isset($this->startTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIME, $this->startTime, 3);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 4);
        }
        if (isset($this->taskState)) {
            $serializer->serializeString(self::$SCHEMA_TASK_STATE, $this->taskState->value, 5);
        }
        if (isset($this->taskType)) {
            $serializer->serializeString(self::$SCHEMA_TASK_TYPE, $this->taskType->value, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->macModificationTaskId,
            2 => $this->macSystemIntegrityProtectionConfig,
            3 => $this->startTime,
            4 => $this->tags,
            5 => $this->taskState,
            6 => $this->taskType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceId,
            $this->macModificationTaskId,
            $this->macSystemIntegrityProtectionConfig,
            $this->startTime,
            $this->tags,
            $this->taskState,
            $this->taskType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
