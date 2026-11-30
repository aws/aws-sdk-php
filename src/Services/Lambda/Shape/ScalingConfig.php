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
 * (Amazon SQS only) The scaling configuration for the event source. To remove the configuration, pass an empty value.
 */
final class ScalingConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ScalingConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MAXIMUM_CONCURRENCY;

    /**
     * @param ?int $maximumConcurrency Limits the number of concurrent instances that the Amazon SQS event source can
     *        invoke.
     */
    public function __construct(
        public readonly ?int $maximumConcurrency = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::scalingConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MAXIMUM_CONCURRENCY = $m[0];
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
        if (isset($this->maximumConcurrency)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_CONCURRENCY, $this->maximumConcurrency, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->maximumConcurrency,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->maximumConcurrency
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
