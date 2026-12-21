<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\LayerVersionContentInput;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class PublishLayerVersionRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#PublishLayerVersionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAYER_NAME;
    private static Schema $SCHEMA_CONTENT;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_COMPATIBLE_ARCHITECTURES;
    private static Schema $SCHEMA_COMPATIBLE_RUNTIMES;
    private static Schema $SCHEMA_LICENSE_INFO;

    /**
     * @param ?string $layerName The name or Amazon Resource Name (ARN) of the layer. If you specify only the layer name, it
     *        is limited to 140 characters in length.
     * @param ?LayerVersionContentInput $content The function layer archive.
     * @param ?string $description The description of the version.
     * @param list<\Aws\Services\Lambda\Shape\Architecture>|null $compatibleArchitectures
     * @param list<\Aws\Services\Lambda\Shape\Runtime>|null $compatibleRuntimes
     * @param ?string $licenseInfo The layer's software license. It can be any of the following: An SPDX license identifier.
     *        For example, MIT. The URL of a license hosted on the internet. For example,
     * https://opensource.org/licenses/MIT. The
     *        full text of the license.
     */
    public function __construct(
        public readonly ?string $layerName = null,
        public readonly ?LayerVersionContentInput $content = null,
        public readonly ?string $description = null,
        public readonly ?array $compatibleArchitectures = null,
        public readonly ?array $compatibleRuntimes = null,
        public readonly ?string $licenseInfo = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::publishLayerVersionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAYER_NAME = $m[0];
        self::$SCHEMA_CONTENT = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_COMPATIBLE_ARCHITECTURES = $m[3];
        self::$SCHEMA_COMPATIBLE_RUNTIMES = $m[4];
        self::$SCHEMA_LICENSE_INFO = $m[5];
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
        if (isset($this->content)) {
            $serializer->serializeStruct(self::$SCHEMA_CONTENT, $this->content, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->compatibleArchitectures)) {
            $serializer->serializeList(self::$SCHEMA_COMPATIBLE_ARCHITECTURES, $this->compatibleArchitectures, 3);
        }
        if (isset($this->compatibleRuntimes)) {
            $serializer->serializeList(self::$SCHEMA_COMPATIBLE_RUNTIMES, $this->compatibleRuntimes, 4);
        }
        if (isset($this->licenseInfo)) {
            $serializer->serializeString(self::$SCHEMA_LICENSE_INFO, $this->licenseInfo, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->layerName,
            1 => $this->content,
            2 => $this->description,
            3 => $this->compatibleArchitectures,
            4 => $this->compatibleRuntimes,
            5 => $this->licenseInfo,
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
            $this->content,
            $this->description,
            $this->compatibleArchitectures,
            $this->compatibleRuntimes,
            $this->licenseInfo
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
