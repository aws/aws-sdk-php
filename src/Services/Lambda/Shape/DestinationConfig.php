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
 * A configuration object that specifies the destination of an event after Lambda processes it. For more information,
 * see Adding a destination.
 */
final class DestinationConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#DestinationConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ON_SUCCESS;
    private static Schema $SCHEMA_ON_FAILURE;

    /**
     * @param ?OnSuccess $onSuccess The destination configuration for successful invocations. Not supported in
     *        CreateEventSourceMapping or UpdateEventSourceMapping.
     * @param ?OnFailure $onFailure The destination configuration for failed invocations.
     */
    public function __construct(
        public readonly ?OnSuccess $onSuccess = null,
        public readonly ?OnFailure $onFailure = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::destinationConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ON_SUCCESS = $m[0];
        self::$SCHEMA_ON_FAILURE = $m[1];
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
        if (isset($this->onSuccess)) {
            $serializer->serializeStruct(self::$SCHEMA_ON_SUCCESS, $this->onSuccess, 0);
        }
        if (isset($this->onFailure)) {
            $serializer->serializeStruct(self::$SCHEMA_ON_FAILURE, $this->onFailure, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->onSuccess,
            1 => $this->onFailure,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->onSuccess,
            $this->onFailure
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
