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
 * An object that defines the tags that are associated with a resource. A tag is a label that you optionally define
 * and associate with a resource. Tags can help you categorize and manage resources in different ways, such as by
 * purpose, owner, environment, or other criteria. A resource can have as many as 50 tags. Each tag consists of a
 * required tag key and an associated tag value, both of which you define. A tag key is a general label that acts as
 * a category for a more specific tag value. A tag value acts as a descriptor within a tag key. A tag key can contain as
 * many as 128 characters. A tag value can contain as many as 256 characters. The characters can be Unicode letters,
 * digits, white space, or one of the following symbols: _ . : / = + -. The following additional restrictions apply to
 * tags: Tag keys and values are case sensitive. For each associated resource, each tag key must be unique and it can
 * have only one value. The aws: prefix is reserved for use by Amazon Web Services; you can’t use it in any tag keys
 * or values that you define. In addition, you can't edit or remove tag keys or values that use this prefix. Tags that
 * use this prefix don’t count against the limit of 50 tags per resource. You can associate tags with public or shared
 * resources, but the tags are available only for your Amazon Web Services account, not any other accounts that share
 * the resource. In addition, the tags are available only for resources that are located in the specified Amazon Web
 * Services Region for your Amazon Web Services account.
 */
final class Tag implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#Tag';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_KEY;
    private static Schema $SCHEMA_VALUE;

    /**
     * @param ?string $key One part of a key-value pair that defines a tag. The maximum length of a tag key is 128
     *        characters. The minimum length is 1 character.
     * @param ?string $value The optional part of a key-value pair that defines a tag. The maximum length of a tag value is
     *        256 characters. The minimum length is 0 characters. If you don't want a resource to have a specific tag value,
     * don't
     *        specify a value for this parameter. If you don't specify a value, Amazon SES sets the value to an empty
     * string.
     */
    public function __construct(
        public readonly ?string $key = null,
        public readonly ?string $value = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::tag();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_KEY = $m[0];
        self::$SCHEMA_VALUE = $m[1];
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
        if (isset($this->key)) {
            $serializer->serializeString(self::$SCHEMA_KEY, $this->key, 0);
        }
        if (isset($this->value)) {
            $serializer->serializeString(self::$SCHEMA_VALUE, $this->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->key,
            1 => $this->value,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->key,
            $this->value
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
