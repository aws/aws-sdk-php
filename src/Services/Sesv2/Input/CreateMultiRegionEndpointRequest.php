<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\Details;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Represents a request to create a multi-region endpoint (global-endpoint).
 */
final class CreateMultiRegionEndpointRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#CreateMultiRegionEndpointRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENDPOINT_NAME;
    private static Schema $SCHEMA_DETAILS;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $endpointName The name of the multi-region endpoint (global-endpoint).
     * @param ?Details $details Contains details of a multi-region endpoint (global-endpoint) being created.
     * @param list<\Aws\Services\Sesv2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $endpointName = null,
        public readonly ?Details $details = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createMultiRegionEndpointRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENDPOINT_NAME = $m[0];
        self::$SCHEMA_DETAILS = $m[1];
        self::$SCHEMA_TAGS = $m[2];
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
        if (isset($this->endpointName)) {
            $serializer->serializeString(self::$SCHEMA_ENDPOINT_NAME, $this->endpointName, 0);
        }
        if (isset($this->details)) {
            $serializer->serializeStruct(self::$SCHEMA_DETAILS, $this->details, 1);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->endpointName,
            1 => $this->details,
            2 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->endpointName,
            $this->details,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
