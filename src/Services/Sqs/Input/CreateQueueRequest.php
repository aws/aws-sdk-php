<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs\Input;

use Aws\Services\Sqs\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 *
 */
final class CreateQueueRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sqs#CreateQueueRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_QUEUE_NAME;
    private static Schema $SCHEMA_ATTRIBUTES;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $queueName The name of the new queue. The following limits apply to this name: A queue name can have
     *        up to 80 characters. Valid values: alphanumeric characters, hyphens (-), and underscores (_). A FIFO queue
     * name must
     *        end with the .fifo suffix. Queue URLs and names are case-sensitive.
     * @param array<\Aws\Services\Sqs\Shape\QueueAttributeName, string>|null $attributes
     * @param array<string, string>|null $tags
     */
    public function __construct(
        public readonly ?string $queueName = null,
        public readonly ?array $attributes = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createQueueRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_QUEUE_NAME = $m[0];
        self::$SCHEMA_ATTRIBUTES = $m[1];
        self::$SCHEMA_TAGS = $m[2];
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
        if (isset($this->queueName)) {
            $serializer->serializeString(self::$SCHEMA_QUEUE_NAME, $this->queueName, 0);
        }
        if (isset($this->attributes)) {
            $serializer->serializeMap(self::$SCHEMA_ATTRIBUTES, $this->attributes, 1);
        }
        if (isset($this->tags)) {
            $serializer->serializeMap(self::$SCHEMA_TAGS, $this->tags, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->queueName,
            1 => $this->attributes,
            2 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->queueName,
            $this->attributes,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
