<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\FunctionVersionLatestPublished;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class PublishVersionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#PublishVersionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_NAME;
    private static Schema $SCHEMA_CODE_SHA256;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_REVISION_ID;
    private static Schema $SCHEMA_PUBLISH_TO;

    public readonly ?FunctionVersionLatestPublished $publishTo;

    /**
     * @param ?string $functionName The name or ARN of the Lambda function. Name formats Function name - MyFunction.
     *        Function ARN - arn:aws:lambda:us-west-2:123456789012:function:MyFunction. Partial ARN -
     *        123456789012:function:MyFunction. The length constraint applies only to the full ARN. If you specify only the
     *        function name, it is limited to 64 characters in length.
     * @param ?string $codeSha256 Only publish a version if the hash value matches the value that's specified. Use this
     *        option to avoid publishing a version if the function code has changed since you last updated it. You can get
     * the hash
     *        for the version that you uploaded from the output of UpdateFunctionCode.
     * @param ?string $description A description for the version to override the description in the function configuration.
     * @param ?string $revisionId Only update the function if the revision ID matches the ID that's specified. Use this
     *        option to avoid publishing a version if the function configuration has changed since you last updated it.
     * @param ?FunctionVersionLatestPublished $publishTo Specifies where to publish the function version or configuration.
     */
    public function __construct(
        public readonly ?string $functionName = null,
        public readonly ?string $codeSha256 = null,
        public readonly ?string $description = null,
        public readonly ?string $revisionId = null,
        FunctionVersionLatestPublished|string|null $publishTo = null
    ) {
        $this->publishTo = $publishTo === null || $publishTo instanceof FunctionVersionLatestPublished ? $publishTo : FunctionVersionLatestPublished::fromValue($publishTo);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::publishVersionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_NAME = $m[0];
        self::$SCHEMA_CODE_SHA256 = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_REVISION_ID = $m[3];
        self::$SCHEMA_PUBLISH_TO = $m[4];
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
        if (isset($this->codeSha256)) {
            $serializer->serializeString(self::$SCHEMA_CODE_SHA256, $this->codeSha256, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->revisionId)) {
            $serializer->serializeString(self::$SCHEMA_REVISION_ID, $this->revisionId, 3);
        }
        if (isset($this->publishTo)) {
            $serializer->serializeString(self::$SCHEMA_PUBLISH_TO, $this->publishTo->value, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->functionName,
            1 => $this->codeSha256,
            2 => $this->description,
            3 => $this->revisionId,
            4 => $this->publishTo,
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
            $this->codeSha256,
            $this->description,
            $this->revisionId,
            $this->publishTo
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
