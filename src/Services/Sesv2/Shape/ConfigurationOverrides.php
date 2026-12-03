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
 * An object that overrides settings for a single email sending request. An override applies only to the message or
 * messages in the request that contains it. It doesn't change your account-level settings, and it doesn't change the
 * configuration set that the request uses. A setting that you don't override keeps the value that would otherwise apply
 * to the message. Depending on the setting, that value comes from the configuration set that the message uses, from
 * your account-level settings, or from the Amazon SES default.
 */
final class ConfigurationOverrides implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ConfigurationOverrides';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRACKING;

    /**
     * @param ?TrackingConfigurationOverrides $tracking An object that overrides the open and click tracking settings that
     *        would otherwise apply to the message.
     */
    public function __construct(
        public readonly ?TrackingConfigurationOverrides $tracking = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::configurationOverrides();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRACKING = $m[0];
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
        if (isset($this->tracking)) {
            $serializer->serializeStruct(self::$SCHEMA_TRACKING, $this->tracking, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->tracking,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->tracking
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
