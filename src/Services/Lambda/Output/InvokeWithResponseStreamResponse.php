<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\InvokeWithResponseStreamResponseEvent;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class InvokeWithResponseStreamResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#InvokeWithResponseStreamResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_STATUS_CODE;
    private static Schema $SCHEMA_EXECUTED_VERSION;
    private static Schema $SCHEMA_EVENT_STREAM;
    private static Schema $SCHEMA_RESPONSE_STREAM_CONTENT_TYPE;

    public readonly int $statusCode;

    /**
     * @param ?int $statusCode For a successful request, the HTTP status code is in the 200 range. For the RequestResponse
     *        invocation type, this status code is 200. For the DryRun invocation type, this status code is 204.
     * @param ?string $executedVersion The version of the function that executed. When you invoke a function with an alias,
     *        this indicates which version the alias resolved to.
     * @param ?InvokeWithResponseStreamResponseEvent $eventStream The stream of response payloads.
     * @param ?string $responseStreamContentType The type of data the stream is returning.
     */
    public function __construct(
        ?int $statusCode = null,
        public readonly ?string $executedVersion = null,
        public readonly ?InvokeWithResponseStreamResponseEvent $eventStream = null,
        public readonly ?string $responseStreamContentType = null
    ) {
        $this->statusCode = $statusCode ?? 0;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::invokeWithResponseStreamResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_STATUS_CODE = $m[0];
        self::$SCHEMA_EXECUTED_VERSION = $m[1];
        self::$SCHEMA_EVENT_STREAM = $m[2];
        self::$SCHEMA_RESPONSE_STREAM_CONTENT_TYPE = $m[3];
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
        $serializer->serializeInteger(self::$SCHEMA_STATUS_CODE, $this->statusCode, 0);
        if (isset($this->executedVersion)) {
            $serializer->serializeString(self::$SCHEMA_EXECUTED_VERSION, $this->executedVersion, 1);
        }
        if (isset($this->eventStream)) {
            $serializer->serializeUnion(self::$SCHEMA_EVENT_STREAM, $this->eventStream, 2);
        }
        if (isset($this->responseStreamContentType)) {
            $serializer->serializeString(self::$SCHEMA_RESPONSE_STREAM_CONTENT_TYPE, $this->responseStreamContentType, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->statusCode,
            1 => $this->executedVersion,
            2 => $this->eventStream,
            3 => $this->responseStreamContentType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->statusCode,
            $this->executedVersion,
            $this->eventStream,
            $this->responseStreamContentType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
