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
 * An object containing additional settings for your VDM configuration as applicable to the Guardian.
 */
final class GuardianOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#GuardianOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OPTIMIZED_SHARED_DELIVERY;

    public readonly ?FeatureStatus $optimizedSharedDelivery;

    /**
     * @param ?FeatureStatus $optimizedSharedDelivery Specifies the status of your VDM optimized shared delivery. Can be one
     *        of the following: ENABLED – Amazon SES enables optimized shared delivery for the configuration set. DISABLED
     * –
     *        Amazon SES disables optimized shared delivery for the configuration set.
     */
    public function __construct(
        FeatureStatus|string|null $optimizedSharedDelivery = null
    ) {
        $this->optimizedSharedDelivery = $optimizedSharedDelivery === null || $optimizedSharedDelivery instanceof FeatureStatus ? $optimizedSharedDelivery : FeatureStatus::fromValue($optimizedSharedDelivery);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::guardianOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OPTIMIZED_SHARED_DELIVERY = $m[0];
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
        if (isset($this->optimizedSharedDelivery)) {
            $serializer->serializeString(self::$SCHEMA_OPTIMIZED_SHARED_DELIVERY, $this->optimizedSharedDelivery->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->optimizedSharedDelivery,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->optimizedSharedDelivery
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
