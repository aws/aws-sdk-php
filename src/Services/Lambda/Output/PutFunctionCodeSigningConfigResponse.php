<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class PutFunctionCodeSigningConfigResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#PutFunctionCodeSigningConfigResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CODE_SIGNING_CONFIG_ARN;
    private static Schema $SCHEMA_FUNCTION_NAME;

    /**
     * @param ?string $codeSigningConfigArn The The Amazon Resource Name (ARN) of the code signing configuration.
     * @param ?string $functionName The name or ARN of the Lambda function. Name formats Function name - MyFunction.
     *        Function ARN - arn:aws:lambda:us-west-2:123456789012:function:MyFunction. Partial ARN -
     *        123456789012:function:MyFunction. The length constraint applies only to the full ARN. If you specify only the
     *        function name, it is limited to 64 characters in length.
     */
    public function __construct(
        public readonly ?string $codeSigningConfigArn = null,
        public readonly ?string $functionName = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putFunctionCodeSigningConfigResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CODE_SIGNING_CONFIG_ARN = $m[0];
        self::$SCHEMA_FUNCTION_NAME = $m[1];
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
        if (isset($this->codeSigningConfigArn)) {
            $serializer->serializeString(self::$SCHEMA_CODE_SIGNING_CONFIG_ARN, $this->codeSigningConfigArn, 0);
        }
        if (isset($this->functionName)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_NAME, $this->functionName, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->codeSigningConfigArn,
            1 => $this->functionName,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->codeSigningConfigArn,
            $this->functionName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
