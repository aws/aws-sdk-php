<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\DestinationConfig;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class FunctionEventInvokeConfig implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#FunctionEventInvokeConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAST_MODIFIED;
    private static Schema $SCHEMA_FUNCTION_ARN;
    private static Schema $SCHEMA_MAXIMUM_RETRY_ATTEMPTS;
    private static Schema $SCHEMA_MAXIMUM_EVENT_AGE_IN_SECONDS;
    private static Schema $SCHEMA_DESTINATION_CONFIG;

    /**
     * @param ?float $lastModified The date and time that the configuration was last updated.
     * @param ?string $functionArn The Amazon Resource Name (ARN) of the function.
     * @param ?int $maximumRetryAttempts The maximum number of times to retry when the function returns an error.
     * @param ?int $maximumEventAgeInSeconds The maximum age of a request that Lambda sends to a function for processing.
     * @param ?DestinationConfig $destinationConfig A destination for events after they have been sent to a function for
     *        processing. Destinations Function - The Amazon Resource Name (ARN) of a Lambda function. Queue - The ARN of a
     *        standard SQS queue. Bucket - The ARN of an Amazon S3 bucket. Topic - The ARN of a standard SNS topic. Event
     * Bus - The
     *        ARN of an Amazon EventBridge event bus. S3 buckets are supported only for on-failure destinations. To retain
     * records
     *        of successful invocations, use another destination type.
     */
    public function __construct(
        public readonly ?float $lastModified = null,
        public readonly ?string $functionArn = null,
        public readonly ?int $maximumRetryAttempts = null,
        public readonly ?int $maximumEventAgeInSeconds = null,
        public readonly ?DestinationConfig $destinationConfig = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::functionEventInvokeConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAST_MODIFIED = $m[0];
        self::$SCHEMA_FUNCTION_ARN = $m[1];
        self::$SCHEMA_MAXIMUM_RETRY_ATTEMPTS = $m[2];
        self::$SCHEMA_MAXIMUM_EVENT_AGE_IN_SECONDS = $m[3];
        self::$SCHEMA_DESTINATION_CONFIG = $m[4];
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
        if (isset($this->lastModified)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_MODIFIED, $this->lastModified, 0);
        }
        if (isset($this->functionArn)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_ARN, $this->functionArn, 1);
        }
        if (isset($this->maximumRetryAttempts)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_RETRY_ATTEMPTS, $this->maximumRetryAttempts, 2);
        }
        if (isset($this->maximumEventAgeInSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_EVENT_AGE_IN_SECONDS, $this->maximumEventAgeInSeconds, 3);
        }
        if (isset($this->destinationConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_DESTINATION_CONFIG, $this->destinationConfig, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->lastModified,
            1 => $this->functionArn,
            2 => $this->maximumRetryAttempts,
            3 => $this->maximumEventAgeInSeconds,
            4 => $this->destinationConfig,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->lastModified,
            $this->functionArn,
            $this->maximumRetryAttempts,
            $this->maximumEventAgeInSeconds,
            $this->destinationConfig
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
