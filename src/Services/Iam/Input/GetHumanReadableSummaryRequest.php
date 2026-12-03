<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class GetHumanReadableSummaryRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GetHumanReadableSummaryRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENTITY_ARN;
    private static Schema $SCHEMA_LOCALE;

    /**
     * @param ?string $entityArn Arn of the entity to be summarized. At this time, the only supported entity type is
     *        delegation-request
     * @param ?string $locale A string representing the locale to use for the summary generation. The supported locale
     *        strings are based on the Supported languages of the Amazon Web Services Management Console .
     */
    public function __construct(
        public readonly ?string $entityArn = null,
        public readonly ?string $locale = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getHumanReadableSummaryRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENTITY_ARN = $m[0];
        self::$SCHEMA_LOCALE = $m[1];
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
        if (isset($this->entityArn)) {
            $serializer->serializeString(self::$SCHEMA_ENTITY_ARN, $this->entityArn, 0);
        }
        if (isset($this->locale)) {
            $serializer->serializeString(self::$SCHEMA_LOCALE, $this->locale, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->entityArn,
            1 => $this->locale,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->entityArn,
            $this->locale
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
