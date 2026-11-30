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

final class RemovePermissionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#RemovePermissionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_NAME;
    private static Schema $SCHEMA_STATEMENT_ID;
    private static Schema $SCHEMA_QUALIFIER;
    private static Schema $SCHEMA_REVISION_ID;

    /**
     * @param ?string $functionName The name or ARN of the Lambda function, version, or alias. Name formats Function name
     *        – my-function (name-only), my-function:v1 (with alias). Function ARN –
     *        arn:aws:lambda:us-west-2:123456789012:function:my-function. Partial ARN – 123456789012:function:my-function.
     * You
     *        can append a version number or alias to any of the formats. The length constraint applies only to the full
     * ARN. If
     *        you specify only the function name, it is limited to 64 characters in length.
     * @param ?string $statementId Statement ID of the permission to remove.
     * @param ?string $qualifier Specify a version or alias to remove permissions from a published version of the function.
     * @param ?string $revisionId Update the policy only if the revision ID matches the ID that's specified. Use this option
     *        to avoid modifying a policy that has changed since you last read it.
     */
    public function __construct(
        public readonly ?string $functionName = null,
        public readonly ?string $statementId = null,
        public readonly ?string $qualifier = null,
        public readonly ?string $revisionId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::removePermissionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_NAME = $m[0];
        self::$SCHEMA_STATEMENT_ID = $m[1];
        self::$SCHEMA_QUALIFIER = $m[2];
        self::$SCHEMA_REVISION_ID = $m[3];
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
        if (isset($this->statementId)) {
            $serializer->serializeString(self::$SCHEMA_STATEMENT_ID, $this->statementId, 1);
        }
        if (isset($this->qualifier)) {
            $serializer->serializeString(self::$SCHEMA_QUALIFIER, $this->qualifier, 2);
        }
        if (isset($this->revisionId)) {
            $serializer->serializeString(self::$SCHEMA_REVISION_ID, $this->revisionId, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->functionName,
            1 => $this->statementId,
            2 => $this->qualifier,
            3 => $this->revisionId,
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
            $this->statementId,
            $this->qualifier,
            $this->revisionId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
