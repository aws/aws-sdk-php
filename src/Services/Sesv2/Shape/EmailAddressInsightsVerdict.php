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
 * Contains the overall validation verdict for an email address.
 */
final class EmailAddressInsightsVerdict implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#EmailAddressInsightsVerdict';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONFIDENCE_VERDICT;

    public readonly ?EmailAddressInsightsConfidenceVerdict $confidenceVerdict;

    /**
     * @param ?EmailAddressInsightsConfidenceVerdict $confidenceVerdict The confidence level of the validation verdict.
     */
    public function __construct(
        EmailAddressInsightsConfidenceVerdict|string|null $confidenceVerdict = null
    ) {
        $this->confidenceVerdict = $confidenceVerdict === null || $confidenceVerdict instanceof EmailAddressInsightsConfidenceVerdict ? $confidenceVerdict : EmailAddressInsightsConfidenceVerdict::fromValue($confidenceVerdict);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::emailAddressInsightsVerdict();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONFIDENCE_VERDICT = $m[0];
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
        if (isset($this->confidenceVerdict)) {
            $serializer->serializeString(self::$SCHEMA_CONFIDENCE_VERDICT, $this->confidenceVerdict->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->confidenceVerdict,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->confidenceVerdict
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
