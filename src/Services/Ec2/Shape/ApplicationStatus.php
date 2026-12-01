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
 * Describes the application-level health status for an instance.
 */
final class ApplicationStatus implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ApplicationStatus';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_STATUS_TIME_STAMP;
    private static Schema $SCHEMA_STATUS_SINCE;
    private static Schema $SCHEMA_RESUME_AT;
    private static Schema $SCHEMA_DETAILS;

    public readonly ?ApplicationStatusEnum $status;

    /**
     * @param ?ApplicationStatusEnum $status The current instance-level application status. This status is derived from
     *        application status checks with Aggregation set to included. Possible values: ok – All included checks
     * passed.
     *        impaired – At least one included check failed. initializing – At least one included check is initializing,
     * and no
     *        included check is impaired. insufficient-data – At least one included check has insufficient data, and no
     * included
     *        check is impaired or initializing. not-applicable – No checks with Aggregation set to included apply to the
     *        instance. suppressed – Application status reporting is suppressed for the instance. Checks with Aggregation
     * set to
     *        excluded do not affect this value.
     * @param ?float $statusTimeStamp The date and time of the last status update.
     * @param ?float $statusSince The date and time when the current status started.
     * @param ?float $resumeAt The date and time when application status reporting resumes after suppression.
     * @param list<\Aws\Services\Ec2\Shape\ApplicationStatusDetail>|null $details
     */
    public function __construct(
        ApplicationStatusEnum|string|null $status = null,
        public readonly ?float $statusTimeStamp = null,
        public readonly ?float $statusSince = null,
        public readonly ?float $resumeAt = null,
        public readonly ?array $details = null
    ) {
        $this->status = $status === null || $status instanceof ApplicationStatusEnum ? $status : ApplicationStatusEnum::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::applicationStatus();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_STATUS = $m[0];
        self::$SCHEMA_STATUS_TIME_STAMP = $m[1];
        self::$SCHEMA_STATUS_SINCE = $m[2];
        self::$SCHEMA_RESUME_AT = $m[3];
        self::$SCHEMA_DETAILS = $m[4];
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
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 0);
        }
        if (isset($this->statusTimeStamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_STATUS_TIME_STAMP, $this->statusTimeStamp, 1);
        }
        if (isset($this->statusSince)) {
            $serializer->serializeTimestamp(self::$SCHEMA_STATUS_SINCE, $this->statusSince, 2);
        }
        if (isset($this->resumeAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_RESUME_AT, $this->resumeAt, 3);
        }
        if (isset($this->details)) {
            $serializer->serializeList(self::$SCHEMA_DETAILS, $this->details, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->status,
            1 => $this->statusTimeStamp,
            2 => $this->statusSince,
            3 => $this->resumeAt,
            4 => $this->details,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->status,
            $this->statusTimeStamp,
            $this->statusSince,
            $this->resumeAt,
            $this->details
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
