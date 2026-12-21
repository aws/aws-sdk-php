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
final class GuardianAttributes implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#GuardianAttributes';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OPTIMIZED_SHARED_DELIVERY;
    private static Schema $SCHEMA_ACTION_MODE;

    public readonly ?FeatureStatus $optimizedSharedDelivery;
    public readonly ?RecommendationActionMode $actionMode;

    /**
     * @param ?FeatureStatus $optimizedSharedDelivery Specifies the status of your VDM optimized shared delivery. Can be one
     *        of the following: ENABLED – Amazon SES enables optimized shared delivery for your account. DISABLED –
     * Amazon SES
     *        disables optimized shared delivery for your account.
     * @param ?RecommendationActionMode $actionMode Eligible accounts can set the action mode for recommendations. MANUAL
     *        – Every change waits for you to accept it. AUTO – Amazon SES applies eligible changes itself. The default
     * for
     *        eligible accounts is MANUAL.
     */
    public function __construct(
        FeatureStatus|string|null $optimizedSharedDelivery = null,
        RecommendationActionMode|string|null $actionMode = null
    ) {
        $this->optimizedSharedDelivery = $optimizedSharedDelivery === null || $optimizedSharedDelivery instanceof FeatureStatus ? $optimizedSharedDelivery : FeatureStatus::fromValue($optimizedSharedDelivery);
        $this->actionMode = $actionMode === null || $actionMode instanceof RecommendationActionMode ? $actionMode : RecommendationActionMode::fromValue($actionMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::guardianAttributes();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OPTIMIZED_SHARED_DELIVERY = $m[0];
        self::$SCHEMA_ACTION_MODE = $m[1];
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
        if (isset($this->actionMode)) {
            $serializer->serializeString(self::$SCHEMA_ACTION_MODE, $this->actionMode->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->optimizedSharedDelivery,
            1 => $this->actionMode,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->optimizedSharedDelivery,
            $this->actionMode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
