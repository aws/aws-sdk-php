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
 * A summary report for the attribute for a Region.
 */
final class RegionalSummary implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RegionalSummary';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REGION_NAME;
    private static Schema $SCHEMA_NUMBER_OF_MATCHED_ACCOUNTS;
    private static Schema $SCHEMA_NUMBER_OF_UNMATCHED_ACCOUNTS;

    /**
     * @param ?string $regionName The Amazon Web Services Region.
     * @param ?int $numberOfMatchedAccounts The number of accounts in the Region with the same configuration value for the
     *        attribute that is most frequently observed.
     * @param ?int $numberOfUnmatchedAccounts The number of accounts in the Region with a configuration value different from
     *        the most frequently observed value for the attribute.
     */
    public function __construct(
        public readonly ?string $regionName = null,
        public readonly ?int $numberOfMatchedAccounts = null,
        public readonly ?int $numberOfUnmatchedAccounts = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::regionalSummary();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REGION_NAME = $m[0];
        self::$SCHEMA_NUMBER_OF_MATCHED_ACCOUNTS = $m[1];
        self::$SCHEMA_NUMBER_OF_UNMATCHED_ACCOUNTS = $m[2];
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
        if (isset($this->regionName)) {
            $serializer->serializeString(self::$SCHEMA_REGION_NAME, $this->regionName, 0);
        }
        if (isset($this->numberOfMatchedAccounts)) {
            $serializer->serializeInteger(self::$SCHEMA_NUMBER_OF_MATCHED_ACCOUNTS, $this->numberOfMatchedAccounts, 1);
        }
        if (isset($this->numberOfUnmatchedAccounts)) {
            $serializer->serializeInteger(self::$SCHEMA_NUMBER_OF_UNMATCHED_ACCOUNTS, $this->numberOfUnmatchedAccounts, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->regionName,
            1 => $this->numberOfMatchedAccounts,
            2 => $this->numberOfUnmatchedAccounts,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->regionName,
            $this->numberOfMatchedAccounts,
            $this->numberOfUnmatchedAccounts
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
