<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes additional settings for a stateful rule.
 */
final class RuleOption implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RuleOption';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_KEYWORD;
    private static Schema $SCHEMA_SETTINGS;

    /**
     * @param ?string $keyword The Suricata keyword.
     * @param list<string>|null $settings
     */
    public function __construct(
        public readonly ?string $keyword = null,
        public readonly ?array $settings = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ruleOption();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_KEYWORD = $m[0];
        self::$SCHEMA_SETTINGS = $m[1];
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
        if (isset($this->keyword)) {
            $serializer->serializeString(self::$SCHEMA_KEYWORD, $this->keyword, 0);
        }
        if (isset($this->settings)) {
            $serializer->serializeList(self::$SCHEMA_SETTINGS, $this->settings, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->keyword,
            1 => $this->settings,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->keyword,
            $this->settings
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
