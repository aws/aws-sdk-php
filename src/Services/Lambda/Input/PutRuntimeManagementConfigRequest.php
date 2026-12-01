<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\UpdateRuntimeOn;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class PutRuntimeManagementConfigRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#PutRuntimeManagementConfigRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_NAME;
    private static Schema $SCHEMA_UPDATE_RUNTIME_ON;
    private static Schema $SCHEMA_QUALIFIER;
    private static Schema $SCHEMA_RUNTIME_VERSION_ARN;

    public readonly ?UpdateRuntimeOn $updateRuntimeOn;

    /**
     * @param ?string $functionName The name or ARN of the Lambda function. Name formats Function name – my-function.
     *        Function ARN – arn:aws:lambda:us-west-2:123456789012:function:my-function. Partial ARN –
     *        123456789012:function:my-function. The length constraint applies only to the full ARN. If you specify only the
     *        function name, it is limited to 64 characters in length.
     * @param ?UpdateRuntimeOn $updateRuntimeOn Specify the runtime update mode. Auto (default) - Automatically update to
     *        the most recent and secure runtime version using a Two-phase runtime version rollout. This is the best choice
     * for
     *        most customers to ensure they always benefit from runtime updates. Function update - Lambda updates the
     * runtime of
     *        your function to the most recent and secure runtime version when you update your function. This approach
     * synchronizes
     *        runtime updates with function deployments, giving you control over when runtime updates are applied and
     * allowing you
     *        to detect and mitigate rare runtime update incompatibilities early. When using this setting, you need to
     * regularly
     *        update your functions to keep their runtime up-to-date. Manual - You specify a runtime version in your
     * function
     *        configuration. The function will use this runtime version indefinitely. In the rare case where a new runtime
     * version
     *        is incompatible with an existing function, this allows you to roll back your function to an earlier runtime
     * version.
     *        For more information, see Roll back a runtime version.
     * @param ?string $qualifier Specify a version of the function. This can be $LATEST or a published version number. If no
     *        value is specified, the configuration for the $LATEST version is returned.
     * @param ?string $runtimeVersionArn The ARN of the runtime version you want the function to use. This is only required
     *        if you're using the Manual runtime update mode.
     */
    public function __construct(
        public readonly ?string $functionName = null,
        UpdateRuntimeOn|string|null $updateRuntimeOn = null,
        public readonly ?string $qualifier = null,
        public readonly ?string $runtimeVersionArn = null
    ) {
        $this->updateRuntimeOn = $updateRuntimeOn === null || $updateRuntimeOn instanceof UpdateRuntimeOn ? $updateRuntimeOn : UpdateRuntimeOn::fromValue($updateRuntimeOn);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putRuntimeManagementConfigRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_NAME = $m[0];
        self::$SCHEMA_UPDATE_RUNTIME_ON = $m[1];
        self::$SCHEMA_QUALIFIER = $m[2];
        self::$SCHEMA_RUNTIME_VERSION_ARN = $m[3];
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
        if (isset($this->updateRuntimeOn)) {
            $serializer->serializeString(self::$SCHEMA_UPDATE_RUNTIME_ON, $this->updateRuntimeOn->value, 1);
        }
        if (isset($this->qualifier)) {
            $serializer->serializeString(self::$SCHEMA_QUALIFIER, $this->qualifier, 2);
        }
        if (isset($this->runtimeVersionArn)) {
            $serializer->serializeString(self::$SCHEMA_RUNTIME_VERSION_ARN, $this->runtimeVersionArn, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->functionName,
            1 => $this->updateRuntimeOn,
            2 => $this->qualifier,
            3 => $this->runtimeVersionArn,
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
            $this->updateRuntimeOn,
            $this->qualifier,
            $this->runtimeVersionArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
