<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateInstanceEventWindowRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateInstanceEventWindowRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_TIME_RANGES;
    private static Schema $SCHEMA_CRON_EXPRESSION;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    /**
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $name The name of the event window.
     * @param list<\Aws\Services\Ec2\Shape\InstanceEventWindowTimeRangeRequest>|null $timeRanges
     * @param ?string $cronExpression The cron expression for the event window, for example, * 0-4,20-23 * * 1,5. If you
     *        specify a cron expression, you can't specify a time range. Constraints: Only hour and day of the week values
     * are
     *        supported. For day of the week values, you can specify either integers 0 through 6, or alternative single
     * values SUN
     *        through SAT. The minute, month, and year must be specified by *. The hour value must be one or a multiple
     * range, for
     *        example, 0-4 or 0-4,20-23. Each hour range must be >= 2 hours, for example, 0-2 or 20-23. The event window
     * must be >=
     *        4 hours. The combined total time ranges in the event window must be >= 4 hours. For more information about
     * cron
     *        expressions, see cron on the Wikipedia website.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?bool $dryRun = null,
        public readonly ?string $name = null,
        public readonly ?array $timeRanges = null,
        public readonly ?string $cronExpression = null,
        public readonly ?array $tagSpecifications = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createInstanceEventWindowRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DRY_RUN = $m[0];
        self::$SCHEMA_NAME = $m[1];
        self::$SCHEMA_TIME_RANGES = $m[2];
        self::$SCHEMA_CRON_EXPRESSION = $m[3];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[4];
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 0);
        }
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 1);
        }
        if (isset($this->timeRanges)) {
            $serializer->serializeList(self::$SCHEMA_TIME_RANGES, $this->timeRanges, 2);
        }
        if (isset($this->cronExpression)) {
            $serializer->serializeString(self::$SCHEMA_CRON_EXPRESSION, $this->cronExpression, 3);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dryRun,
            1 => $this->name,
            2 => $this->timeRanges,
            3 => $this->cronExpression,
            4 => $this->tagSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dryRun,
            $this->name,
            $this->timeRanges,
            $this->cronExpression,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
