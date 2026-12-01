<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Response to a GetFunctionConfiguration request.
 */
final class ImageConfigResponse implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ImageConfigResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IMAGE_CONFIG;
    private static Schema $SCHEMA_ERROR;

    /**
     * @param ?ImageConfig $imageConfig Configuration values that override the container image Dockerfile.
     * @param ?ImageConfigError $error Error response to GetFunctionConfiguration.
     */
    public function __construct(
        public readonly ?ImageConfig $imageConfig = null,
        public readonly ?ImageConfigError $error = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::imageConfigResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IMAGE_CONFIG = $m[0];
        self::$SCHEMA_ERROR = $m[1];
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
        if (isset($this->imageConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_IMAGE_CONFIG, $this->imageConfig, 0);
        }
        if (isset($this->error)) {
            $serializer->serializeStruct(self::$SCHEMA_ERROR, $this->error, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->imageConfig,
            1 => $this->error,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->imageConfig,
            $this->error
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
