<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Output;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Represents the result of processing your metric data batch request
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class BatchGetMetricDataResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#BatchGetMetricDataResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESULTS;
    private static Schema $SCHEMA_ERRORS;

    /**
     * @param list<\Aws\Services\Sesv2\Shape\MetricDataResult>|null $results
     * @param list<\Aws\Services\Sesv2\Shape\MetricDataError>|null $errors
     */
    public function __construct(
        public readonly ?array $results = null,
        public readonly ?array $errors = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::batchGetMetricDataResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESULTS = $m[0];
        self::$SCHEMA_ERRORS = $m[1];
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
        if (isset($this->results)) {
            $serializer->serializeList(self::$SCHEMA_RESULTS, $this->results, 0);
        }
        if (isset($this->errors)) {
            $serializer->serializeList(self::$SCHEMA_ERRORS, $this->errors, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->results,
            1 => $this->errors,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->results,
            $this->errors
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
