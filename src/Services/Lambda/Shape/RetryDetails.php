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
 * Information about retry attempts for an operation.
 */
final class RetryDetails implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#RetryDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CURRENT_ATTEMPT;
    private static Schema $SCHEMA_NEXT_ATTEMPT_DELAY_SECONDS;

    public readonly int $currentAttempt;

    /**
     * @param ?int $currentAttempt The current attempt number for this operation.
     * @param ?int $nextAttemptDelaySeconds The delay before the next retry attempt, in seconds.
     */
    public function __construct(
        ?int $currentAttempt = null,
        public readonly ?int $nextAttemptDelaySeconds = null
    ) {
        $this->currentAttempt = $currentAttempt ?? 0;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::retryDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CURRENT_ATTEMPT = $m[0];
        self::$SCHEMA_NEXT_ATTEMPT_DELAY_SECONDS = $m[1];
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
        $serializer->serializeInteger(self::$SCHEMA_CURRENT_ATTEMPT, $this->currentAttempt, 0);
        if (isset($this->nextAttemptDelaySeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_NEXT_ATTEMPT_DELAY_SECONDS, $this->nextAttemptDelaySeconds, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->currentAttempt,
            1 => $this->nextAttemptDelaySeconds,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->currentAttempt,
            $this->nextAttemptDelaySeconds
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
