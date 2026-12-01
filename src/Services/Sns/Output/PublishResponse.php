<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Output;

use Aws\Services\Sns\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Response for Publish action.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class PublishResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#PublishResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MESSAGE_ID;
    private static Schema $SCHEMA_SEQUENCE_NUMBER;

    /**
     * @param ?string $messageId Unique identifier assigned to the published message. Length Constraint: Maximum 100
     *        characters
     * @param ?string $sequenceNumber This response element applies only to FIFO (first-in-first-out) topics. The sequence
     *        number is a large, non-consecutive number that Amazon SNS assigns to each message. The length of
     * SequenceNumber is
     *        128 bits. SequenceNumber continues to increase for each MessageGroupId.
     */
    public function __construct(
        public readonly ?string $messageId = null,
        public readonly ?string $sequenceNumber = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::publishResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MESSAGE_ID = $m[0];
        self::$SCHEMA_SEQUENCE_NUMBER = $m[1];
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
        if (isset($this->messageId)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE_ID, $this->messageId, 0);
        }
        if (isset($this->sequenceNumber)) {
            $serializer->serializeString(self::$SCHEMA_SEQUENCE_NUMBER, $this->sequenceNumber, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->messageId,
            1 => $this->sequenceNumber,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->messageId,
            $this->sequenceNumber
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
