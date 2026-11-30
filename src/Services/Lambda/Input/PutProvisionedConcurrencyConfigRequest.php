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

final class PutProvisionedConcurrencyConfigRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#PutProvisionedConcurrencyConfigRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_NAME;
    private static Schema $SCHEMA_QUALIFIER;
    private static Schema $SCHEMA_PROVISIONED_CONCURRENT_EXECUTIONS;

    /**
     * @param ?string $functionName The name or ARN of the Lambda function. Name formats Function name – my-function.
     *        Function ARN – arn:aws:lambda:us-west-2:123456789012:function:my-function. Partial ARN –
     *        123456789012:function:my-function. The length constraint applies only to the full ARN. If you specify only the
     *        function name, it is limited to 64 characters in length.
     * @param ?string $qualifier The version number or alias name.
     * @param ?int $provisionedConcurrentExecutions The amount of provisioned concurrency to allocate for the version or
     *        alias.
     */
    public function __construct(
        public readonly ?string $functionName = null,
        public readonly ?string $qualifier = null,
        public readonly ?int $provisionedConcurrentExecutions = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putProvisionedConcurrencyConfigRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_NAME = $m[0];
        self::$SCHEMA_QUALIFIER = $m[1];
        self::$SCHEMA_PROVISIONED_CONCURRENT_EXECUTIONS = $m[2];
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
        if (isset($this->provisionedConcurrentExecutions)) {
            $serializer->serializeInteger(self::$SCHEMA_PROVISIONED_CONCURRENT_EXECUTIONS, $this->provisionedConcurrentExecutions, 2);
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
            2 => $this->provisionedConcurrentExecutions,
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
            $this->provisionedConcurrentExecutions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
