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
 * A response confirming that the event stream is complete.
 */
final class InvokeWithResponseStreamCompleteEvent implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#InvokeWithResponseStreamCompleteEvent';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ERROR_CODE;
    private static Schema $SCHEMA_ERROR_DETAILS;
    private static Schema $SCHEMA_LOG_RESULT;

    /**
     * @param ?string $errorCode An error code.
     * @param ?string $errorDetails The details of any returned error.
     * @param ?string $logResult The last 4 KB of the execution log, which is base64-encoded.
     */
    public function __construct(
        public readonly ?string $errorCode = null,
        public readonly ?string $errorDetails = null,
        public readonly ?string $logResult = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::invokeWithResponseStreamCompleteEvent();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ERROR_CODE = $m[0];
        self::$SCHEMA_ERROR_DETAILS = $m[1];
        self::$SCHEMA_LOG_RESULT = $m[2];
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
        if (isset($this->errorCode)) {
            $serializer->serializeString(self::$SCHEMA_ERROR_CODE, $this->errorCode, 0);
        }
        if (isset($this->errorDetails)) {
            $serializer->serializeString(self::$SCHEMA_ERROR_DETAILS, $this->errorDetails, 1);
        }
        if (isset($this->logResult)) {
            $serializer->serializeString(self::$SCHEMA_LOG_RESULT, $this->logResult, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->errorCode,
            1 => $this->errorDetails,
            2 => $this->logResult,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->errorCode,
            $this->errorDetails,
            $this->logResult
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
