<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Input;

use Aws\Services\Sns\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Input for CreateTopic action.
 */
final class CreateTopicInput implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#CreateTopicInput';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_ATTRIBUTES;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_DATA_PROTECTION_POLICY;

    /**
     * @param ?string $name The name of the topic you want to create. Constraints: Topic names must be made up of only
     *        uppercase and lowercase ASCII letters, numbers, underscores, and hyphens, and must be between 1 and 256
     * characters
     *        long. For a FIFO (first-in-first-out) topic, the name must end with the .fifo suffix.
     * @param array<string, string>|null $attributes
     * @param list<\Aws\Services\Sns\Shape\Tag>|null $tags
     * @param ?string $dataProtectionPolicy Amazon SNS message data protection is no longer available to new customers. For
     *        more information and guidance on alternatives, see Amazon SNS message data protection availability change. The
     * body
     *        of the policy document you want to use for this topic. You can only add one policy per topic. The policy must
     * be in
     *        JSON string format. Length Constraints: Maximum length of 30,720.
     */
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?array $attributes = null,
        public readonly ?array $tags = null,
        public readonly ?string $dataProtectionPolicy = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createTopicInput();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NAME = $m[0];
        self::$SCHEMA_ATTRIBUTES = $m[1];
        self::$SCHEMA_TAGS = $m[2];
        self::$SCHEMA_DATA_PROTECTION_POLICY = $m[3];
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
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 0);
        }
        if (isset($this->attributes)) {
            $serializer->serializeMap(self::$SCHEMA_ATTRIBUTES, $this->attributes, 1);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 2);
        }
        if (isset($this->dataProtectionPolicy)) {
            $serializer->serializeString(self::$SCHEMA_DATA_PROTECTION_POLICY, $this->dataProtectionPolicy, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->name,
            1 => $this->attributes,
            2 => $this->tags,
            3 => $this->dataProtectionPolicy,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->name,
            $this->attributes,
            $this->tags,
            $this->dataProtectionPolicy
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
