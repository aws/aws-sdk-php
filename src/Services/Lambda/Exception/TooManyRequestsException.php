<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Exception;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\ThrottleReason;
use Smithy\Core\Exception\ErrorFault;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * The request throughput limit was exceeded. For more information, see Lambda quotas.
 */
final class TooManyRequestsException extends LambdaException implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#TooManyRequestsException';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RETRY_AFTER_SECONDS;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_MESSAGE;
    private static Schema $SCHEMA_REASON;

    private readonly ?string $modeledMessage;
    public readonly ?ThrottleReason $reason;

    /**
     * @param ?string $retryAfterSeconds The number of seconds the caller should wait before retrying.
     */
    public function __construct(
        public readonly ?string $retryAfterSeconds = null,
        public readonly ?string $type = null,
        ?string $message = null,
        ThrottleReason|string|null $reason = null
    ) {
        parent::__construct($message ?? '', ErrorFault::Client);
        $this->modeledMessage = $message;
        $this->reason = $reason === null || $reason instanceof ThrottleReason ? $reason : ThrottleReason::fromValue($reason);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::tooManyRequestsException();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RETRY_AFTER_SECONDS = $m[0];
        self::$SCHEMA_TYPE = $m[1];
        self::$SCHEMA_MESSAGE = $m[2];
        self::$SCHEMA_REASON = $m[3];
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
        if (isset($this->retryAfterSeconds)) {
            $serializer->serializeString(self::$SCHEMA_RETRY_AFTER_SECONDS, $this->retryAfterSeconds, 0);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type, 1);
        }
        if (isset($this->modeledMessage)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE, $this->modeledMessage, 2);
        }
        if (isset($this->reason)) {
            $serializer->serializeString(self::$SCHEMA_REASON, $this->reason->value, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->retryAfterSeconds,
            1 => $this->type,
            2 => $this->modeledMessage,
            3 => $this->reason,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->retryAfterSeconds,
            $this->type,
            $this->modeledMessage,
            $this->reason
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
