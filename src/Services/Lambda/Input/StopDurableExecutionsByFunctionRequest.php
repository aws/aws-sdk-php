<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class StopDurableExecutionsByFunctionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#StopDurableExecutionsByFunctionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_NAME;
    private static Schema $SCHEMA_EXECUTION_STATUSES;
    private static Schema $SCHEMA_QUALIFIER;
    private static Schema $SCHEMA_STARTED_BEFORE;
    private static Schema $SCHEMA_STOP_REASON;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $functionName The name or ARN of the Lambda durable function. You can specify the function in one of
     *        the following formats: Function name, such as my-function or my-function:1 with a version. Function ARN, such
     * as
     *        arn:aws:lambda:us-west-2:123456789012:function:my-function. Partial ARN, such as
     * 123456789012:function:my-function.
     *        You can append a version number or $LATEST to any of the formats. For a function that uses Lambda Managed
     * Instances,
     *        you can also append $LATEST.PUBLISHED. You can't specify an alias. The length constraint applies only to the
     * full
     *        ARN. If you specify only the function name, it is limited to 64 characters in length.
     * @param list<\Aws\Services\Lambda\Shape\StopDurableExecutionsByFunctionStatusFilter>|null $executionStatuses
     * @param ?string $qualifier The function version whose executions to stop. Specify a version number or $LATEST. For a
     *        function that uses Lambda Managed Instances, you can also specify $LATEST.PUBLISHED. You can't specify an
     * alias. If
     *        you also specify a version in FunctionName, the two values must match. If you don't specify a version, the job
     * stops
     *        the executions of all versions.
     * @param ?float $startedBefore Stop only executions that started before this time. The default is the time when Lambda
     *        receives the request, so the job doesn't stop executions that start after you call this operation. Specify the
     * time
     *        in Unix timestamp format. To allow for clock differences, the value can be up to 15 minutes later than the
     * current
     *        time.
     * @param ?string $stopReason A description of why you're stopping the executions. GetDurableExecutionJob returns this
     *        value. Lambda doesn't add it to the stopped executions. Don't include sensitive information.
     * @param ?bool $dryRun Specifies whether to count the executions that match the filters without stopping them.
     *        GetDurableExecutionJob returns the count in ApproximateExecutionsToStopCount. A dry-run job counts toward the
     * same
     *        job limits as a job that stops executions. The default value is false. For more information, see Preview a
     * stop job
     *        with a dry run.
     */
    public function __construct(
        public readonly ?string $functionName = null,
        public readonly ?array $executionStatuses = null,
        public readonly ?string $qualifier = null,
        public readonly ?float $startedBefore = null,
        public readonly ?string $stopReason = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::stopDurableExecutionsByFunctionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_NAME = $m[0];
        self::$SCHEMA_EXECUTION_STATUSES = $m[1];
        self::$SCHEMA_QUALIFIER = $m[2];
        self::$SCHEMA_STARTED_BEFORE = $m[3];
        self::$SCHEMA_STOP_REASON = $m[4];
        self::$SCHEMA_DRY_RUN = $m[5];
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
        if (isset($this->functionName)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_NAME, $this->functionName, 0);
        }
        if (isset($this->executionStatuses)) {
            $serializer->serializeList(self::$SCHEMA_EXECUTION_STATUSES, $this->executionStatuses, 1);
        }
        if (isset($this->qualifier)) {
            $serializer->serializeString(self::$SCHEMA_QUALIFIER, $this->qualifier, 2);
        }
        if (isset($this->startedBefore)) {
            $serializer->serializeTimestamp(self::$SCHEMA_STARTED_BEFORE, $this->startedBefore, 3);
        }
        if (isset($this->stopReason)) {
            $serializer->serializeString(self::$SCHEMA_STOP_REASON, $this->stopReason, 4);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->functionName,
            1 => $this->executionStatuses,
            2 => $this->qualifier,
            3 => $this->startedBefore,
            4 => $this->stopReason,
            5 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->functionName,
            $this->executionStatuses,
            $this->qualifier,
            $this->startedBefore,
            $this->stopReason,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
