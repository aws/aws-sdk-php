<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A summary report for the attribute across all Regions.
 */
final class AttributeSummary implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AttributeSummary';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ATTRIBUTE_NAME;
    private static Schema $SCHEMA_MOST_FREQUENT_VALUE;
    private static Schema $SCHEMA_NUMBER_OF_MATCHED_ACCOUNTS;
    private static Schema $SCHEMA_NUMBER_OF_UNMATCHED_ACCOUNTS;
    private static Schema $SCHEMA_REGIONAL_SUMMARIES;

    /**
     * @param ?string $attributeName The name of the attribute.
     * @param ?string $mostFrequentValue The configuration value that is most frequently observed for the attribute.
     * @param ?int $numberOfMatchedAccounts The number of accounts with the same configuration value for the attribute that
     *        is most frequently observed.
     * @param ?int $numberOfUnmatchedAccounts The number of accounts with a configuration value different from the most
     *        frequently observed value for the attribute.
     * @param list<\Aws\Services\Ec2\Shape\RegionalSummary>|null $regionalSummaries
     */
    public function __construct(
        public readonly ?string $attributeName = null,
        public readonly ?string $mostFrequentValue = null,
        public readonly ?int $numberOfMatchedAccounts = null,
        public readonly ?int $numberOfUnmatchedAccounts = null,
        public readonly ?array $regionalSummaries = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::attributeSummary();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ATTRIBUTE_NAME = $m[0];
        self::$SCHEMA_MOST_FREQUENT_VALUE = $m[1];
        self::$SCHEMA_NUMBER_OF_MATCHED_ACCOUNTS = $m[2];
        self::$SCHEMA_NUMBER_OF_UNMATCHED_ACCOUNTS = $m[3];
        self::$SCHEMA_REGIONAL_SUMMARIES = $m[4];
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
        if (isset($this->attributeName)) {
            $serializer->serializeString(self::$SCHEMA_ATTRIBUTE_NAME, $this->attributeName, 0);
        }
        if (isset($this->mostFrequentValue)) {
            $serializer->serializeString(self::$SCHEMA_MOST_FREQUENT_VALUE, $this->mostFrequentValue, 1);
        }
        if (isset($this->numberOfMatchedAccounts)) {
            $serializer->serializeInteger(self::$SCHEMA_NUMBER_OF_MATCHED_ACCOUNTS, $this->numberOfMatchedAccounts, 2);
        }
        if (isset($this->numberOfUnmatchedAccounts)) {
            $serializer->serializeInteger(self::$SCHEMA_NUMBER_OF_UNMATCHED_ACCOUNTS, $this->numberOfUnmatchedAccounts, 3);
        }
        if (isset($this->regionalSummaries)) {
            $serializer->serializeList(self::$SCHEMA_REGIONAL_SUMMARIES, $this->regionalSummaries, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->attributeName,
            1 => $this->mostFrequentValue,
            2 => $this->numberOfMatchedAccounts,
            3 => $this->numberOfUnmatchedAccounts,
            4 => $this->regionalSummaries,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->attributeName,
            $this->mostFrequentValue,
            $this->numberOfMatchedAccounts,
            $this->numberOfUnmatchedAccounts,
            $this->regionalSummaries
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
