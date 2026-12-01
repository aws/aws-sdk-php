<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ReportStatusType;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class ReportInstanceStatusRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ReportInstanceStatusRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCES;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_REASON_CODES;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_START_TIME;
    private static Schema $SCHEMA_END_TIME;
    private static Schema $SCHEMA_DESCRIPTION;

    public readonly ?ReportStatusType $status;

    /**
     * @param list<string>|null $instances
     * @param ?ReportStatusType $status The status of all instances listed.
     * @param list<\Aws\Services\Ec2\Shape\ReportInstanceReasonCodes>|null $reasonCodes
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?float $startTime The time at which the reported instance health state began.
     * @param ?float $endTime The time at which the reported instance health state ended.
     * @param ?string $description Descriptive text about the health state of your instance.
     */
    public function __construct(
        public readonly ?array $instances = null,
        ReportStatusType|string|null $status = null,
        public readonly ?array $reasonCodes = null,
        public readonly ?bool $dryRun = null,
        public readonly ?float $startTime = null,
        public readonly ?float $endTime = null,
        /** @deprecated @sensitive */
        public readonly ?string $description = null
    ) {
        $this->status = $status === null || $status instanceof ReportStatusType ? $status : ReportStatusType::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::reportInstanceStatusRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCES = $m[0];
        self::$SCHEMA_STATUS = $m[1];
        self::$SCHEMA_REASON_CODES = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_START_TIME = $m[4];
        self::$SCHEMA_END_TIME = $m[5];
        self::$SCHEMA_DESCRIPTION = $m[6];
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
        if (isset($this->instances)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCES, $this->instances, 0);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 1);
        }
        if (isset($this->reasonCodes)) {
            $serializer->serializeList(self::$SCHEMA_REASON_CODES, $this->reasonCodes, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->startTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIME, $this->startTime, 4);
        }
        if (isset($this->endTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_TIME, $this->endTime, 5);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instances,
            1 => $this->status,
            2 => $this->reasonCodes,
            3 => $this->dryRun,
            4 => $this->startTime,
            5 => $this->endTime,
            6 => $this->description,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instances,
            $this->status,
            $this->reasonCodes,
            $this->dryRun,
            $this->startTime,
            $this->endTime,
            $this->description
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
