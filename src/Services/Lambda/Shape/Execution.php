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
 * Information about a durable execution.
 */
final class Execution implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#Execution';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DURABLE_EXECUTION_ARN;
    private static Schema $SCHEMA_DURABLE_EXECUTION_NAME;
    private static Schema $SCHEMA_FUNCTION_ARN;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_START_TIMESTAMP;
    private static Schema $SCHEMA_END_TIMESTAMP;
    private static Schema $SCHEMA_KMS_KEY_ARN;

    public readonly ?ExecutionStatus $status;

    /**
     * @param ?string $durableExecutionArn The Amazon Resource Name (ARN) of the durable execution, if this execution is a
     *        durable execution.
     * @param ?string $durableExecutionName The unique name of the durable execution, if one was provided when the execution
     *        was started.
     * @param ?string $functionArn The Amazon Resource Name (ARN) of the Lambda function.
     * @param ?ExecutionStatus $status The current status of the durable execution.
     * @param ?float $startTimestamp The date and time when the durable execution started, in ISO-8601 format
     *        (YYYY-MM-DDThh:mm:ss.sTZD).
     * @param ?float $endTimestamp The date and time when the durable execution ended, in ISO-8601 format
     *        (YYYY-MM-DDThh:mm:ss.sTZD).
     * @param ?string $kMSKeyArn The ARN of the Key Management Service (KMS) customer managed key that is used to encrypt
     *        your durable execution's payload data, including input, output, and error payloads.
     */
    public function __construct(
        public readonly ?string $durableExecutionArn = null,
        public readonly ?string $durableExecutionName = null,
        public readonly ?string $functionArn = null,
        ExecutionStatus|string|null $status = null,
        public readonly ?float $startTimestamp = null,
        public readonly ?float $endTimestamp = null,
        public readonly ?string $kMSKeyArn = null
    ) {
        $this->status = $status === null || $status instanceof ExecutionStatus ? $status : ExecutionStatus::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::execution();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DURABLE_EXECUTION_ARN = $m[0];
        self::$SCHEMA_DURABLE_EXECUTION_NAME = $m[1];
        self::$SCHEMA_FUNCTION_ARN = $m[2];
        self::$SCHEMA_STATUS = $m[3];
        self::$SCHEMA_START_TIMESTAMP = $m[4];
        self::$SCHEMA_END_TIMESTAMP = $m[5];
        self::$SCHEMA_KMS_KEY_ARN = $m[6];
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
        if (isset($this->durableExecutionArn)) {
            $serializer->serializeString(self::$SCHEMA_DURABLE_EXECUTION_ARN, $this->durableExecutionArn, 0);
        }
        if (isset($this->durableExecutionName)) {
            $serializer->serializeString(self::$SCHEMA_DURABLE_EXECUTION_NAME, $this->durableExecutionName, 1);
        }
        if (isset($this->functionArn)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_ARN, $this->functionArn, 2);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 3);
        }
        if (isset($this->startTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIMESTAMP, $this->startTimestamp, 4);
        }
        if (isset($this->endTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_TIMESTAMP, $this->endTimestamp, 5);
        }
        if (isset($this->kMSKeyArn)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ARN, $this->kMSKeyArn, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->durableExecutionArn,
            1 => $this->durableExecutionName,
            2 => $this->functionArn,
            3 => $this->status,
            4 => $this->startTimestamp,
            5 => $this->endTimestamp,
            6 => $this->kMSKeyArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->durableExecutionArn,
            $this->durableExecutionName,
            $this->functionArn,
            $this->status,
            $this->startTimestamp,
            $this->endTimestamp,
            $this->kMSKeyArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
