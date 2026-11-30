<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\FunctionCodeLocation;
use Aws\Services\Lambda\Shape\TagsError;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetFunctionResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#GetFunctionResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONFIGURATION;
    private static Schema $SCHEMA_CODE;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_TAGS_ERROR;
    private static Schema $SCHEMA_CONCURRENCY;

    /**
     * @param ?FunctionConfiguration $configuration The configuration of the function or version.
     * @param ?FunctionCodeLocation $code The deployment package of the function or version.
     * @param array<string, string>|null $tags
     * @param ?TagsError $tagsError An object that contains details about an error related to retrieving tags.
     * @param ?Concurrency $concurrency The function's reserved concurrency.
     */
    public function __construct(
        public readonly ?FunctionConfiguration $configuration = null,
        public readonly ?FunctionCodeLocation $code = null,
        public readonly ?array $tags = null,
        public readonly ?TagsError $tagsError = null,
        public readonly ?Concurrency $concurrency = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getFunctionResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONFIGURATION = $m[0];
        self::$SCHEMA_CODE = $m[1];
        self::$SCHEMA_TAGS = $m[2];
        self::$SCHEMA_TAGS_ERROR = $m[3];
        self::$SCHEMA_CONCURRENCY = $m[4];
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
        if (isset($this->configuration)) {
            $serializer->serializeStruct(self::$SCHEMA_CONFIGURATION, $this->configuration, 0);
        }
        if (isset($this->code)) {
            $serializer->serializeStruct(self::$SCHEMA_CODE, $this->code, 1);
        }
        if (isset($this->tags)) {
            $serializer->serializeMap(self::$SCHEMA_TAGS, $this->tags, 2);
        }
        if (isset($this->tagsError)) {
            $serializer->serializeStruct(self::$SCHEMA_TAGS_ERROR, $this->tagsError, 3);
        }
        if (isset($this->concurrency)) {
            $serializer->serializeStruct(self::$SCHEMA_CONCURRENCY, $this->concurrency, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->configuration,
            1 => $this->code,
            2 => $this->tags,
            3 => $this->tagsError,
            4 => $this->concurrency,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->configuration,
            $this->code,
            $this->tags,
            $this->tagsError,
            $this->concurrency
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
