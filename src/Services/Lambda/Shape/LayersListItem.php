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
 * Details about an Lambda layer.
 */
final class LayersListItem implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#LayersListItem';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAYER_NAME;
    private static Schema $SCHEMA_LAYER_ARN;
    private static Schema $SCHEMA_LATEST_MATCHING_VERSION;

    /**
     * @param ?string $layerName The name of the layer.
     * @param ?string $layerArn The Amazon Resource Name (ARN) of the function layer.
     * @param ?LayerVersionsListItem $latestMatchingVersion The newest version of the layer.
     */
    public function __construct(
        public readonly ?string $layerName = null,
        public readonly ?string $layerArn = null,
        public readonly ?LayerVersionsListItem $latestMatchingVersion = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::layersListItem();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAYER_NAME = $m[0];
        self::$SCHEMA_LAYER_ARN = $m[1];
        self::$SCHEMA_LATEST_MATCHING_VERSION = $m[2];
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
        if (isset($this->layerName)) {
            $serializer->serializeString(self::$SCHEMA_LAYER_NAME, $this->layerName, 0);
        }
        if (isset($this->layerArn)) {
            $serializer->serializeString(self::$SCHEMA_LAYER_ARN, $this->layerArn, 1);
        }
        if (isset($this->latestMatchingVersion)) {
            $serializer->serializeStruct(self::$SCHEMA_LATEST_MATCHING_VERSION, $this->latestMatchingVersion, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->layerName,
            1 => $this->layerArn,
            2 => $this->latestMatchingVersion,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->layerName,
            $this->layerArn,
            $this->latestMatchingVersion
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
