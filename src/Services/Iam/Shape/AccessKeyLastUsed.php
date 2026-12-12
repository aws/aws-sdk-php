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
 * Contains information about the last time an Amazon Web Services access key was used since IAM began tracking this
 * information on April 22, 2015. This data type is used as a response element in the GetAccessKeyLastUsed operation.
 */
final class AccessKeyLastUsed implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#AccessKeyLastUsed';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERVICE_NAME;
    private static Schema $SCHEMA_REGION;
    private static Schema $SCHEMA_LAST_USED_DATE;

    /**
     * @param ?string $serviceName The name of the Amazon Web Services service with which this access key was most recently
     *        used. The value of this field is &quot;N/A&quot; in the following situations: The user does not have an access
     * key. An access
     *        key exists but has not been used since IAM started tracking this information. There is no sign-in data
     * associated
     *        with the user.
     * @param ?string $region The Amazon Web Services Region where this access key was most recently used. The value for
     *        this field is &quot;N/A&quot; in the following situations: The user does not have an access key. An access key
     * exists but has
     *        not been used since IAM began tracking this information. There is no sign-in data associated with the user.
     * For more
     *        information about Amazon Web Services Regions, see Regions and endpoints in the Amazon Web Services General
     *        Reference.
     * @param ?float $lastUsedDate The date and time, in ISO 8601 date-time format, when the access key was most recently
     *        used. This field is null in the following situations: The user does not have an access key. An access key
     * exists but
     *        has not been used since IAM began tracking this information. There is no sign-in data associated with the
     * user.
     */
    public function __construct(
        public readonly ?string $serviceName = null,
        public readonly ?string $region = null,
        public readonly ?float $lastUsedDate = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::accessKeyLastUsed();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERVICE_NAME = $m[0];
        self::$SCHEMA_REGION = $m[1];
        self::$SCHEMA_LAST_USED_DATE = $m[2];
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
        if (isset($this->serviceName)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_NAME, $this->serviceName, 0);
        }
        if (isset($this->region)) {
            $serializer->serializeString(self::$SCHEMA_REGION, $this->region, 1);
        }
        if (isset($this->lastUsedDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_USED_DATE, $this->lastUsedDate, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serviceName,
            1 => $this->region,
            2 => $this->lastUsedDate,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->serviceName,
            $this->region,
            $this->lastUsedDate
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
