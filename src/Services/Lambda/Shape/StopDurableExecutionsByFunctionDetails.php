<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * The filters and progress of a job that StopDurableExecutionsByFunction started. For more information, see Stop job
 * progress.
 */
final class StopDurableExecutionsByFunctionDetails implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#StopDurableExecutionsByFunctionDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_APPROXIMATE_EXECUTIONS_TO_STOP_COUNT;
    private static Schema $SCHEMA_STOPPED_EXECUTION_COUNT;
    private static Schema $SCHEMA_QUALIFIER;
    private static Schema $SCHEMA_EXECUTION_STATUSES;
    private static Schema $SCHEMA_STARTED_BEFORE;
    private static Schema $SCHEMA_STOP_REASON;

    public readonly bool $dryRun;
    public readonly int $approximateExecutionsToStopCount;
    public readonly int $stoppedExecutionCount;

    /**
     * @param ?bool $dryRun Specifies whether the job is a dry run, which counts the matching executions without stopping
     *        them.
     * @param ?int $approximateExecutionsToStopCount The approximate number of executions that matched the filters when the
     *        job counted them, before it started stopping executions. While the job is counting, this value increases.
     * Because
     *        executions can start, finish, or change status while the job runs, the number of executions that the job stops
     * can
     *        differ from this count.
     * @param ?int $stoppedExecutionCount The number of executions that the job has stopped. This count also includes
     *        executions that had already finished when the job reached them, so it can be higher than the number of
     * executions
     *        that the job changed to STOPPED. For a dry run, this value is 0.
     * @param ?string $qualifier The function version whose executions the job stops. This field isn't present for a job
     *        that covers all versions.
     * @param list<\Aws\Services\Lambda\Shape\StopDurableExecutionsByFunctionStatusFilter>|null $executionStatuses
     * @param ?float $startedBefore The job stops only executions that started before this time. If you didn't specify
     *        StartedBefore in the request, this is the time when Lambda received the request.
     * @param ?string $stopReason The reason that you specified when you started the job.
     */
    public function __construct(
        ?bool $dryRun = null,
        ?int $approximateExecutionsToStopCount = null,
        ?int $stoppedExecutionCount = null,
        public readonly ?string $qualifier = null,
        public readonly ?array $executionStatuses = null,
        public readonly ?float $startedBefore = null,
        public readonly ?string $stopReason = null
    ) {
        $this->dryRun = $dryRun ?? false;
        $this->approximateExecutionsToStopCount = $approximateExecutionsToStopCount ?? 0;
        $this->stoppedExecutionCount = $stoppedExecutionCount ?? 0;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::stopDurableExecutionsByFunctionDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DRY_RUN = $m[0];
        self::$SCHEMA_APPROXIMATE_EXECUTIONS_TO_STOP_COUNT = $m[1];
        self::$SCHEMA_STOPPED_EXECUTION_COUNT = $m[2];
        self::$SCHEMA_QUALIFIER = $m[3];
        self::$SCHEMA_EXECUTION_STATUSES = $m[4];
        self::$SCHEMA_STARTED_BEFORE = $m[5];
        self::$SCHEMA_STOP_REASON = $m[6];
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
        $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 0);
        $serializer->serializeInteger(self::$SCHEMA_APPROXIMATE_EXECUTIONS_TO_STOP_COUNT, $this->approximateExecutionsToStopCount, 1);
        $serializer->serializeInteger(self::$SCHEMA_STOPPED_EXECUTION_COUNT, $this->stoppedExecutionCount, 2);
        if (isset($this->qualifier)) {
            $serializer->serializeString(self::$SCHEMA_QUALIFIER, $this->qualifier, 3);
        }
        if (isset($this->executionStatuses)) {
            $serializer->serializeList(self::$SCHEMA_EXECUTION_STATUSES, $this->executionStatuses, 4);
        }
        if (isset($this->startedBefore)) {
            $serializer->serializeTimestamp(self::$SCHEMA_STARTED_BEFORE, $this->startedBefore, 5);
        }
        if (isset($this->stopReason)) {
            $serializer->serializeString(self::$SCHEMA_STOP_REASON, $this->stopReason, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dryRun,
            1 => $this->approximateExecutionsToStopCount,
            2 => $this->stoppedExecutionCount,
            3 => $this->qualifier,
            4 => $this->executionStatuses,
            5 => $this->startedBefore,
            6 => $this->stopReason,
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
            $this->approximateExecutionsToStopCount,
            $this->stoppedExecutionCount,
            $this->qualifier,
            $this->executionStatuses,
            $this->startedBefore,
            $this->stopReason
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
