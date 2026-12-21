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
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_LATEST_MATCHING_VERSION;

    public readonly ?LayerState $state;

    /**
     * @param ?string $layerName The name of the layer.
     * @param ?string $layerArn The Amazon Resource Name (ARN) of the function layer.
     * @param ?string $description The description of the layer. Not returned for layer versions that have no parent layer.
     * @param ?LayerState $state The current state of the layer. Possible values are Pending, Active, Failed, and Deleting.
     *        Not returned for layer versions that have no parent layer.
     * @param ?LayerVersionsListItem $latestMatchingVersion The newest version of the layer. Not returned when the layer has
     *        no versions or is in the Deleting state.
     */
    public function __construct(
        public readonly ?string $layerName = null,
        public readonly ?string $layerArn = null,
        public readonly ?string $description = null,
        LayerState|string|null $state = null,
        public readonly ?LayerVersionsListItem $latestMatchingVersion = null
    ) {
        $this->state = $state === null || $state instanceof LayerState ? $state : LayerState::fromValue($state);
    }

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
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_STATE = $m[3];
        self::$SCHEMA_LATEST_MATCHING_VERSION = $m[4];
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
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 3);
        }
        if (isset($this->latestMatchingVersion)) {
            $serializer->serializeStruct(self::$SCHEMA_LATEST_MATCHING_VERSION, $this->latestMatchingVersion, 4);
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
            2 => $this->description,
            3 => $this->state,
            4 => $this->latestMatchingVersion,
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
            $this->description,
            $this->state,
            $this->latestMatchingVersion
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
