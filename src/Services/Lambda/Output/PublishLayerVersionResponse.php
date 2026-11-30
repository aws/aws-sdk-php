<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\LayerVersionContentOutput;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class PublishLayerVersionResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#PublishLayerVersionResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VERSION;
    private static Schema $SCHEMA_CONTENT;
    private static Schema $SCHEMA_LAYER_ARN;
    private static Schema $SCHEMA_LAYER_VERSION_ARN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_CREATED_DATE;
    private static Schema $SCHEMA_COMPATIBLE_ARCHITECTURES;
    private static Schema $SCHEMA_COMPATIBLE_RUNTIMES;
    private static Schema $SCHEMA_LICENSE_INFO;

    public readonly int $version;

    /**
     * @param ?int $version The version number.
     * @param ?LayerVersionContentOutput $content Details about the layer version.
     * @param ?string $layerArn The ARN of the layer.
     * @param ?string $layerVersionArn The ARN of the layer version.
     * @param ?string $description The description of the version.
     * @param ?string $createdDate The date that the layer version was created, in ISO-8601 format
     *        (YYYY-MM-DDThh:mm:ss.sTZD).
     * @param list<\Aws\Services\Lambda\Shape\Architecture>|null $compatibleArchitectures
     * @param list<\Aws\Services\Lambda\Shape\Runtime>|null $compatibleRuntimes
     * @param ?string $licenseInfo The layer's software license.
     */
    public function __construct(
        ?int $version = null,
        public readonly ?LayerVersionContentOutput $content = null,
        public readonly ?string $layerArn = null,
        public readonly ?string $layerVersionArn = null,
        public readonly ?string $description = null,
        public readonly ?string $createdDate = null,
        public readonly ?array $compatibleArchitectures = null,
        public readonly ?array $compatibleRuntimes = null,
        public readonly ?string $licenseInfo = null
    ) {
        $this->version = $version ?? 0;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::publishLayerVersionResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VERSION = $m[0];
        self::$SCHEMA_CONTENT = $m[1];
        self::$SCHEMA_LAYER_ARN = $m[2];
        self::$SCHEMA_LAYER_VERSION_ARN = $m[3];
        self::$SCHEMA_DESCRIPTION = $m[4];
        self::$SCHEMA_CREATED_DATE = $m[5];
        self::$SCHEMA_COMPATIBLE_ARCHITECTURES = $m[6];
        self::$SCHEMA_COMPATIBLE_RUNTIMES = $m[7];
        self::$SCHEMA_LICENSE_INFO = $m[8];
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
        $serializer->serializeInteger(self::$SCHEMA_VERSION, $this->version, 0);
        if (isset($this->content)) {
            $serializer->serializeStruct(self::$SCHEMA_CONTENT, $this->content, 1);
        }
        if (isset($this->layerArn)) {
            $serializer->serializeString(self::$SCHEMA_LAYER_ARN, $this->layerArn, 2);
        }
        if (isset($this->layerVersionArn)) {
            $serializer->serializeString(self::$SCHEMA_LAYER_VERSION_ARN, $this->layerVersionArn, 3);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 4);
        }
        if (isset($this->createdDate)) {
            $serializer->serializeString(self::$SCHEMA_CREATED_DATE, $this->createdDate, 5);
        }
        if (isset($this->compatibleArchitectures)) {
            $serializer->serializeList(self::$SCHEMA_COMPATIBLE_ARCHITECTURES, $this->compatibleArchitectures, 6);
        }
        if (isset($this->compatibleRuntimes)) {
            $serializer->serializeList(self::$SCHEMA_COMPATIBLE_RUNTIMES, $this->compatibleRuntimes, 7);
        }
        if (isset($this->licenseInfo)) {
            $serializer->serializeString(self::$SCHEMA_LICENSE_INFO, $this->licenseInfo, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->version,
            1 => $this->content,
            2 => $this->layerArn,
            3 => $this->layerVersionArn,
            4 => $this->description,
            5 => $this->createdDate,
            6 => $this->compatibleArchitectures,
            7 => $this->compatibleRuntimes,
            8 => $this->licenseInfo,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->version,
            $this->content,
            $this->layerArn,
            $this->layerVersionArn,
            $this->description,
            $this->createdDate,
            $this->compatibleArchitectures,
            $this->compatibleRuntimes,
            $this->licenseInfo
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
