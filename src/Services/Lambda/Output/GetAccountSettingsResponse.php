<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\AccountLimit;
use Aws\Services\Lambda\Shape\AccountUsage;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetAccountSettingsResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#GetAccountSettingsResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ACCOUNT_LIMIT;
    private static Schema $SCHEMA_ACCOUNT_USAGE;

    /**
     * @param ?AccountLimit $accountLimit Limits that are related to concurrency and code storage.
     * @param ?AccountUsage $accountUsage The number of functions and amount of storage in use.
     */
    public function __construct(
        public readonly ?AccountLimit $accountLimit = null,
        public readonly ?AccountUsage $accountUsage = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getAccountSettingsResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ACCOUNT_LIMIT = $m[0];
        self::$SCHEMA_ACCOUNT_USAGE = $m[1];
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
        if (isset($this->accountLimit)) {
            $serializer->serializeStruct(self::$SCHEMA_ACCOUNT_LIMIT, $this->accountLimit, 0);
        }
        if (isset($this->accountUsage)) {
            $serializer->serializeStruct(self::$SCHEMA_ACCOUNT_USAGE, $this->accountUsage, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->accountLimit,
            1 => $this->accountUsage,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->accountLimit,
            $this->accountUsage
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
