<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A request to enable or disable the automatic IP address warm-up feature.
 */
final class PutAccountDedicatedIpWarmupAttributesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#PutAccountDedicatedIpWarmupAttributesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AUTO_WARMUP_ENABLED;

    /**
     * @param ?bool $autoWarmupEnabled Enables or disables the automatic warm-up feature for dedicated IP addresses that are
     *        associated with your Amazon SES account in the current Amazon Web Services Region. Set to true to enable the
     *        automatic warm-up feature, or set to false to disable it.
     */
    public function __construct(
        public readonly ?bool $autoWarmupEnabled = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putAccountDedicatedIpWarmupAttributesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AUTO_WARMUP_ENABLED = $m[0];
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
        if (isset($this->autoWarmupEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_AUTO_WARMUP_ENABLED, $this->autoWarmupEnabled, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->autoWarmupEnabled,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->autoWarmupEnabled
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
