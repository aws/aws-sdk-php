<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * An error corresponding to the unsuccessful processing of a single metric data query.
 */
final class MetricDataError implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#MetricDataError';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ID;
    private static Schema $SCHEMA_CODE;
    private static Schema $SCHEMA_MESSAGE;

    public readonly ?QueryErrorCode $code;

    /**
     * @param ?string $id The query identifier.
     * @param ?QueryErrorCode $code The query error code. Can be one of: INTERNAL_FAILURE – Amazon SES has failed to
     *        process one of the queries. ACCESS_DENIED – You have insufficient access to retrieve metrics based on the
     * given
     *        query.
     * @param ?string $message The error message associated with the current query error.
     */
    public function __construct(
        public readonly ?string $id = null,
        QueryErrorCode|string|null $code = null,
        public readonly ?string $message = null
    ) {
        $this->code = $code === null || $code instanceof QueryErrorCode ? $code : QueryErrorCode::fromValue($code);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::metricDataError();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ID = $m[0];
        self::$SCHEMA_CODE = $m[1];
        self::$SCHEMA_MESSAGE = $m[2];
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
        if (isset($this->id)) {
            $serializer->serializeString(self::$SCHEMA_ID, $this->id, 0);
        }
        if (isset($this->code)) {
            $serializer->serializeString(self::$SCHEMA_CODE, $this->code->value, 1);
        }
        if (isset($this->message)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE, $this->message, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->id,
            1 => $this->code,
            2 => $this->message,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->id,
            $this->code,
            $this->message
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
