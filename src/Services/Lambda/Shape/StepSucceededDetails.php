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
 * Details about a step that succeeded.
 */
final class StepSucceededDetails implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#StepSucceededDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESULT;
    private static Schema $SCHEMA_RETRY_DETAILS;

    /**
     * @param ?EventResult $result The response payload from the successful operation.
     * @param ?RetryDetails $retryDetails Information about retry attempts for this step operation.
     */
    public function __construct(
        public readonly ?EventResult $result = null,
        public readonly ?RetryDetails $retryDetails = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::stepSucceededDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESULT = $m[0];
        self::$SCHEMA_RETRY_DETAILS = $m[1];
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
        if (isset($this->result)) {
            $serializer->serializeStruct(self::$SCHEMA_RESULT, $this->result, 0);
        }
        if (isset($this->retryDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_RETRY_DETAILS, $this->retryDetails, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->result,
            1 => $this->retryDetails,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->result,
            $this->retryDetails
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
