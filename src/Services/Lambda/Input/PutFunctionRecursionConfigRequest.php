<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\RecursiveLoop;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class PutFunctionRecursionConfigRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#PutFunctionRecursionConfigRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_NAME;
    private static Schema $SCHEMA_RECURSIVE_LOOP;

    public readonly ?RecursiveLoop $recursiveLoop;

    /**
     * @param ?string $functionName The name or ARN of the Lambda function. Name formats Function name – my-function.
     *        Function ARN – arn:aws:lambda:us-west-2:123456789012:function:my-function. Partial ARN –
     *        123456789012:function:my-function. The length constraint applies only to the full ARN. If you specify only the
     *        function name, it is limited to 64 characters in length.
     * @param ?RecursiveLoop $recursiveLoop If you set your function's recursive loop detection configuration to Allow,
     *        Lambda doesn't take any action when it detects your function being invoked as part of a recursive loop. We
     * recommend
     *        that you only use this setting if your design intentionally uses a Lambda function to write data back to the
     * same
     *        Amazon Web Services resource that invokes it. If you set your function's recursive loop detection
     * configuration to
     *        Terminate, Lambda stops your function being invoked and notifies you when it detects your function being
     * invoked as
     *        part of a recursive loop. By default, Lambda sets your function's configuration to Terminate. If your design
     *        intentionally uses a Lambda function to write data back to the same Amazon Web Services resource that invokes
     * the
     *        function, then use caution and implement suitable guard rails to prevent unexpected charges being billed to
     * your
     *        Amazon Web Services account. To learn more about best practices for using recursive invocation patterns, see
     *        Recursive patterns that cause run-away Lambda functions in Serverless Land.
     */
    public function __construct(
        public readonly ?string $functionName = null,
        RecursiveLoop|string|null $recursiveLoop = null
    ) {
        $this->recursiveLoop = $recursiveLoop === null || $recursiveLoop instanceof RecursiveLoop ? $recursiveLoop : RecursiveLoop::fromValue($recursiveLoop);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putFunctionRecursionConfigRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_NAME = $m[0];
        self::$SCHEMA_RECURSIVE_LOOP = $m[1];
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
        if (isset($this->recursiveLoop)) {
            $serializer->serializeString(self::$SCHEMA_RECURSIVE_LOOP, $this->recursiveLoop->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->functionName,
            1 => $this->recursiveLoop,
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
            $this->recursiveLoop
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
