<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\SuppressionValidationAttributes;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A request to change your account's suppression preferences.
 */
final class PutAccountSuppressionAttributesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#PutAccountSuppressionAttributesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUPPRESSED_REASONS;
    private static Schema $SCHEMA_VALIDATION_ATTRIBUTES;

    /**
     * @param list<\Aws\Services\Sesv2\Shape\SuppressionListReason>|null $suppressedReasons
     * @param ?SuppressionValidationAttributes $validationAttributes An object that contains additional suppression
     *        attributes for your account.
     */
    public function __construct(
        public readonly ?array $suppressedReasons = null,
        public readonly ?SuppressionValidationAttributes $validationAttributes = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putAccountSuppressionAttributesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUPPRESSED_REASONS = $m[0];
        self::$SCHEMA_VALIDATION_ATTRIBUTES = $m[1];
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
        if (isset($this->suppressedReasons)) {
            $serializer->serializeList(self::$SCHEMA_SUPPRESSED_REASONS, $this->suppressedReasons, 0);
        }
        if (isset($this->validationAttributes)) {
            $serializer->serializeStruct(self::$SCHEMA_VALIDATION_ATTRIBUTES, $this->validationAttributes, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->suppressedReasons,
            1 => $this->validationAttributes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->suppressedReasons,
            $this->validationAttributes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
