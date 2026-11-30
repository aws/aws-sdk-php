<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Details about a durable execution that resumed. The event timestamp is when the execution resumed.
 */
final class ExecutionResumedDetails implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ExecutionResumedDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESUME_REQUEST_TIMESTAMP;
    private static Schema $SCHEMA_REASON;

    /**
     * @param ?float $resumeRequestTimestamp The date and time when you requested the resume, in ISO-8601 format
     *        (YYYY-MM-DDThh:mm:ss.sTZD).
     * @param ?EventResumeReason $reason The reason that you provided when you resumed the execution.
     */
    public function __construct(
        public readonly ?float $resumeRequestTimestamp = null,
        public readonly ?EventResumeReason $reason = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::executionResumedDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESUME_REQUEST_TIMESTAMP = $m[0];
        self::$SCHEMA_REASON = $m[1];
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
        if (isset($this->resumeRequestTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_RESUME_REQUEST_TIMESTAMP, $this->resumeRequestTimestamp, 0);
        }
        if (isset($this->reason)) {
            $serializer->serializeStruct(self::$SCHEMA_REASON, $this->reason, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->resumeRequestTimestamp,
            1 => $this->reason,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->resumeRequestTimestamp,
            $this->reason
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
