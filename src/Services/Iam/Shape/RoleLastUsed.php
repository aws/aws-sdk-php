<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains information about the last time that an IAM role was used. This includes the date and time and the Region in
 * which the role was last used. Activity is only reported for the trailing 400 days. This period can be shorter if your
 * Region began supporting these features within the last year. The role might have been used more than 400 days ago.
 * For more information, see Regions where data is tracked in the IAM user Guide. This data type is returned as a
 * response element in the GetRole and GetAccountAuthorizationDetails operations.
 */
final class RoleLastUsed implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#RoleLastUsed';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAST_USED_DATE;
    private static Schema $SCHEMA_REGION;

    /**
     * @param ?float $lastUsedDate The date and time, in ISO 8601 date-time format that the role was last used. This field
     *        is null if the role has not been used within the IAM tracking period. For more information about the tracking
     * period,
     *        see Regions where data is tracked in the IAM User Guide.
     * @param ?string $region The name of the Amazon Web Services Region in which the role was last used.
     */
    public function __construct(
        public readonly ?float $lastUsedDate = null,
        public readonly ?string $region = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::roleLastUsed();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAST_USED_DATE = $m[0];
        self::$SCHEMA_REGION = $m[1];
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
        if (isset($this->lastUsedDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_USED_DATE, $this->lastUsedDate, 0);
        }
        if (isset($this->region)) {
            $serializer->serializeString(self::$SCHEMA_REGION, $this->region, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->lastUsedDate,
            1 => $this->region,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->lastUsedDate,
            $this->region
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
