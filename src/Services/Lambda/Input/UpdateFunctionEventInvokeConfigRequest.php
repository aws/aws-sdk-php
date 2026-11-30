<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\DestinationConfig;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class UpdateFunctionEventInvokeConfigRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#UpdateFunctionEventInvokeConfigRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_NAME;
    private static Schema $SCHEMA_QUALIFIER;
    private static Schema $SCHEMA_MAXIMUM_RETRY_ATTEMPTS;
    private static Schema $SCHEMA_MAXIMUM_EVENT_AGE_IN_SECONDS;
    private static Schema $SCHEMA_DESTINATION_CONFIG;

    /**
     * @param ?string $functionName The name or ARN of the Lambda function, version, or alias. Name formats Function name -
     *        my-function (name-only), my-function:v1 (with alias). Function ARN -
     *        arn:aws:lambda:us-west-2:123456789012:function:my-function. Partial ARN - 123456789012:function:my-function.
     * You can
     *        append a version number or alias to any of the formats. The length constraint applies only to the full ARN. If
     * you
     *        specify only the function name, it is limited to 64 characters in length.
     * @param ?string $qualifier A version number or alias name.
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
        public readonly ?string $functionName = null,
        public readonly ?string $qualifier = null,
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
        $s = Schemas::updateFunctionEventInvokeConfigRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_NAME = $m[0];
        self::$SCHEMA_QUALIFIER = $m[1];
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
        if (isset($this->functionName)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_NAME, $this->functionName, 0);
        }
        if (isset($this->qualifier)) {
            $serializer->serializeString(self::$SCHEMA_QUALIFIER, $this->qualifier, 1);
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
            0 => $this->functionName,
            1 => $this->qualifier,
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
            $this->functionName,
            $this->qualifier,
            $this->maximumRetryAttempts,
            $this->maximumEventAgeInSeconds,
            $this->destinationConfig
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
