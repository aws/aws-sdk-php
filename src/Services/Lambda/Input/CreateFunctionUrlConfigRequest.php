<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\Cors;
use Aws\Services\Lambda\Shape\FunctionUrlAuthType;
use Aws\Services\Lambda\Shape\InvokeMode;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateFunctionUrlConfigRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#CreateFunctionUrlConfigRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_NAME;
    private static Schema $SCHEMA_AUTH_TYPE;
    private static Schema $SCHEMA_QUALIFIER;
    private static Schema $SCHEMA_CORS;
    private static Schema $SCHEMA_INVOKE_MODE;

    public readonly ?FunctionUrlAuthType $authType;
    public readonly ?InvokeMode $invokeMode;

    /**
     * @param ?string $functionName The name or ARN of the Lambda function. Name formats Function name – my-function.
     *        Function ARN – arn:aws:lambda:us-west-2:123456789012:function:my-function. Partial ARN –
     *        123456789012:function:my-function. The length constraint applies only to the full ARN. If you specify only the
     *        function name, it is limited to 64 characters in length.
     * @param ?FunctionUrlAuthType $authType The type of authentication that your function URL uses. Set to AWS_IAM if you
     *        want to restrict access to authenticated users only. Set to NONE if you want to bypass IAM authentication to
     * create a
     *        public endpoint. For more information, see Control access to Lambda function URLs.
     * @param ?string $qualifier The alias name.
     * @param ?Cors $cors The cross-origin resource sharing (CORS) settings for your function URL.
     * @param ?InvokeMode $invokeMode Use one of the following options: BUFFERED – This is the default option. Lambda
     *        invokes your function using the Invoke API operation. Invocation results are available when the payload is
     * complete.
     *        The maximum payload size is 6 MB. RESPONSE_STREAM – Your function streams payload results as they become
     * available.
     *        Lambda invokes your function using the InvokeWithResponseStream API operation. The maximum response payload
     * size is
     *        200 MB.
     */
    public function __construct(
        public readonly ?string $functionName = null,
        FunctionUrlAuthType|string|null $authType = null,
        public readonly ?string $qualifier = null,
        public readonly ?Cors $cors = null,
        InvokeMode|string|null $invokeMode = null
    ) {
        $this->authType = $authType === null || $authType instanceof FunctionUrlAuthType ? $authType : FunctionUrlAuthType::fromValue($authType);
        $this->invokeMode = $invokeMode === null || $invokeMode instanceof InvokeMode ? $invokeMode : InvokeMode::fromValue($invokeMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createFunctionUrlConfigRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_NAME = $m[0];
        self::$SCHEMA_AUTH_TYPE = $m[1];
        self::$SCHEMA_QUALIFIER = $m[2];
        self::$SCHEMA_CORS = $m[3];
        self::$SCHEMA_INVOKE_MODE = $m[4];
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
        if (isset($this->authType)) {
            $serializer->serializeString(self::$SCHEMA_AUTH_TYPE, $this->authType->value, 1);
        }
        if (isset($this->qualifier)) {
            $serializer->serializeString(self::$SCHEMA_QUALIFIER, $this->qualifier, 2);
        }
        if (isset($this->cors)) {
            $serializer->serializeStruct(self::$SCHEMA_CORS, $this->cors, 3);
        }
        if (isset($this->invokeMode)) {
            $serializer->serializeString(self::$SCHEMA_INVOKE_MODE, $this->invokeMode->value, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->functionName,
            1 => $this->authType,
            2 => $this->qualifier,
            3 => $this->cors,
            4 => $this->invokeMode,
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
            $this->authType,
            $this->qualifier,
            $this->cors,
            $this->invokeMode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
