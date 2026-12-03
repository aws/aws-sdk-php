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
 * An object that defines the dimension configuration to use when you send email events to Amazon CloudWatch.
 */
final class CloudWatchDimensionConfiguration implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#CloudWatchDimensionConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DIMENSION_NAME;
    private static Schema $SCHEMA_DIMENSION_VALUE_SOURCE;
    private static Schema $SCHEMA_DEFAULT_DIMENSION_VALUE;

    public readonly ?DimensionValueSource $dimensionValueSource;

    /**
     * @param ?string $dimensionName The name of an Amazon CloudWatch dimension associated with an email sending metric. The
     *        name has to meet the following criteria: It can only contain ASCII letters (a–z, A–Z), numbers (0–9),
     *        underscores (_), or dashes (-). It can contain no more than 255 characters.
     * @param ?DimensionValueSource $dimensionValueSource The location where the Amazon SES API v2 finds the value of a
     *        dimension to publish to Amazon CloudWatch. To use the message tags that you specify using an
     * X-SES-MESSAGE-TAGS
     *        header or a parameter to the SendEmail or SendBulkEmail operation, choose MESSAGE_TAG. To use your own email
     * headers,
     *        choose EMAIL_HEADER. To use link tags, choose LINK_TAG.
     * @param ?string $defaultDimensionValue The default value of the dimension that is published to Amazon CloudWatch if
     *        you don't provide the value of the dimension when you send an email. This value has to meet the following
     * criteria:
     *        Can only contain ASCII letters (a–z, A–Z), numbers (0–9), underscores (_), or dashes (-), at signs (@),
     * and
     *        periods (.). It can contain no more than 255 characters.
     */
    public function __construct(
        public readonly ?string $dimensionName = null,
        DimensionValueSource|string|null $dimensionValueSource = null,
        public readonly ?string $defaultDimensionValue = null
    ) {
        $this->dimensionValueSource = $dimensionValueSource === null || $dimensionValueSource instanceof DimensionValueSource ? $dimensionValueSource : DimensionValueSource::fromValue($dimensionValueSource);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::cloudWatchDimensionConfiguration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DIMENSION_NAME = $m[0];
        self::$SCHEMA_DIMENSION_VALUE_SOURCE = $m[1];
        self::$SCHEMA_DEFAULT_DIMENSION_VALUE = $m[2];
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
        if (isset($this->dimensionName)) {
            $serializer->serializeString(self::$SCHEMA_DIMENSION_NAME, $this->dimensionName, 0);
        }
        if (isset($this->dimensionValueSource)) {
            $serializer->serializeString(self::$SCHEMA_DIMENSION_VALUE_SOURCE, $this->dimensionValueSource->value, 1);
        }
        if (isset($this->defaultDimensionValue)) {
            $serializer->serializeString(self::$SCHEMA_DEFAULT_DIMENSION_VALUE, $this->defaultDimensionValue, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dimensionName,
            1 => $this->dimensionValueSource,
            2 => $this->defaultDimensionValue,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dimensionName,
            $this->dimensionValueSource,
            $this->defaultDimensionValue
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
