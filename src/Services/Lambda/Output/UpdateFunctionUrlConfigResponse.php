<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\Cors;
use Aws\Services\Lambda\Shape\FunctionUrlAuthType;
use Aws\Services\Lambda\Shape\InvokeMode;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class UpdateFunctionUrlConfigResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#UpdateFunctionUrlConfigResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_URL;
    private static Schema $SCHEMA_FUNCTION_ARN;
    private static Schema $SCHEMA_AUTH_TYPE;
    private static Schema $SCHEMA_CREATION_TIME;
    private static Schema $SCHEMA_LAST_MODIFIED_TIME;
    private static Schema $SCHEMA_CORS;
    private static Schema $SCHEMA_INVOKE_MODE;

    public readonly ?FunctionUrlAuthType $authType;
    public readonly ?InvokeMode $invokeMode;

    /**
     * @param ?string $functionUrl The HTTP URL endpoint for your function.
     * @param ?string $functionArn The Amazon Resource Name (ARN) of your function.
     * @param ?FunctionUrlAuthType $authType The type of authentication that your function URL uses. Set to AWS_IAM if you
     *        want to restrict access to authenticated users only. Set to NONE if you want to bypass IAM authentication to
     * create a
     *        public endpoint. For more information, see Control access to Lambda function URLs.
     * @param ?string $creationTime When the function URL was created, in ISO-8601 format (YYYY-MM-DDThh:mm:ss.sTZD).
     * @param ?string $lastModifiedTime When the function URL configuration was last updated, in ISO-8601 format
     *        (YYYY-MM-DDThh:mm:ss.sTZD).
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
        public readonly ?string $functionUrl = null,
        public readonly ?string $functionArn = null,
        FunctionUrlAuthType|string|null $authType = null,
        public readonly ?string $creationTime = null,
        public readonly ?string $lastModifiedTime = null,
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
        $s = Schemas::updateFunctionUrlConfigResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_URL = $m[0];
        self::$SCHEMA_FUNCTION_ARN = $m[1];
        self::$SCHEMA_AUTH_TYPE = $m[2];
        self::$SCHEMA_CREATION_TIME = $m[3];
        self::$SCHEMA_LAST_MODIFIED_TIME = $m[4];
        self::$SCHEMA_CORS = $m[5];
        self::$SCHEMA_INVOKE_MODE = $m[6];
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
        if (isset($this->functionUrl)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_URL, $this->functionUrl, 0);
        }
        if (isset($this->functionArn)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_ARN, $this->functionArn, 1);
        }
        if (isset($this->authType)) {
            $serializer->serializeString(self::$SCHEMA_AUTH_TYPE, $this->authType->value, 2);
        }
        if (isset($this->creationTime)) {
            $serializer->serializeString(self::$SCHEMA_CREATION_TIME, $this->creationTime, 3);
        }
        if (isset($this->lastModifiedTime)) {
            $serializer->serializeString(self::$SCHEMA_LAST_MODIFIED_TIME, $this->lastModifiedTime, 4);
        }
        if (isset($this->cors)) {
            $serializer->serializeStruct(self::$SCHEMA_CORS, $this->cors, 5);
        }
        if (isset($this->invokeMode)) {
            $serializer->serializeString(self::$SCHEMA_INVOKE_MODE, $this->invokeMode->value, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->functionUrl,
            1 => $this->functionArn,
            2 => $this->authType,
            3 => $this->creationTime,
            4 => $this->lastModifiedTime,
            5 => $this->cors,
            6 => $this->invokeMode,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->functionUrl,
            $this->functionArn,
            $this->authType,
            $this->creationTime,
            $this->lastModifiedTime,
            $this->cors,
            $this->invokeMode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
