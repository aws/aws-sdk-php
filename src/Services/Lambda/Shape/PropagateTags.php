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
 * Configuration for tag propagation to managed resources launched by the capacity provider.
 */
final class PropagateTags implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#PropagateTags';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MODE;
    private static Schema $SCHEMA_EXPLICIT_TAGS;

    public readonly ?PropagateTagsMode $mode;

    /**
     * @param ?PropagateTagsMode $mode The tag propagation mode. Set to Explicit to propagate the tags specified in
     *        ExplicitTags to managed resources. Set to None to disable tag propagation.
     * @param array<string, string>|null $explicitTags
     */
    public function __construct(
        PropagateTagsMode|string|null $mode = null,
        public readonly ?array $explicitTags = null
    ) {
        $this->mode = $mode === null || $mode instanceof PropagateTagsMode ? $mode : PropagateTagsMode::fromValue($mode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::propagateTags();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MODE = $m[0];
        self::$SCHEMA_EXPLICIT_TAGS = $m[1];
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
        if (isset($this->mode)) {
            $serializer->serializeString(self::$SCHEMA_MODE, $this->mode->value, 0);
        }
        if (isset($this->explicitTags)) {
            $serializer->serializeMap(self::$SCHEMA_EXPLICIT_TAGS, $this->explicitTags, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->mode,
            1 => $this->explicitTags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->mode,
            $this->explicitTags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
