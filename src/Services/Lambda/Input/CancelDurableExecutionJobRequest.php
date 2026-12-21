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

final class CancelDurableExecutionJobRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#CancelDurableExecutionJobRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_NAME;
    private static Schema $SCHEMA_JOB_ID;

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
     *        ARN. If you specify only the function name, it is limited to 64 characters in length. You don't need to
     * specify a
     *        version. If you do, and the job wasn't started for that version or covers all versions, this operation returns
     * a
     *        ResourceNotFoundException.
     * @param ?string $jobId The ID of the job. StopDurableExecutionsByFunction returns this ID when it starts the job.
     */
    public function __construct(
        public readonly ?string $functionName = null,
        public readonly ?string $jobId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::cancelDurableExecutionJobRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_NAME = $m[0];
        self::$SCHEMA_JOB_ID = $m[1];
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
        if (isset($this->jobId)) {
            $serializer->serializeString(self::$SCHEMA_JOB_ID, $this->jobId, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->functionName,
            1 => $this->jobId,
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
            $this->jobId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
