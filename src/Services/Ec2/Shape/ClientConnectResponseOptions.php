<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * The options for managing connection authorization for new client connections.
 */
final class ClientConnectResponseOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ClientConnectResponseOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENABLED;
    private static Schema $SCHEMA_LAMBDA_FUNCTION_ARN;
    private static Schema $SCHEMA_STATUS;

    /**
     * @param ?bool $enabled Indicates whether client connect options are enabled.
     * @param ?string $lambdaFunctionArn The Amazon Resource Name (ARN) of the Lambda function used for connection
     *        authorization.
     * @param ?ClientVpnEndpointAttributeStatus $status The status of any updates to the client connect options.
     */
    public function __construct(
        public readonly ?bool $enabled = null,
        public readonly ?string $lambdaFunctionArn = null,
        public readonly ?ClientVpnEndpointAttributeStatus $status = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::clientConnectResponseOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENABLED = $m[0];
        self::$SCHEMA_LAMBDA_FUNCTION_ARN = $m[1];
        self::$SCHEMA_STATUS = $m[2];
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
        if (isset($this->enabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENABLED, $this->enabled, 0);
        }
        if (isset($this->lambdaFunctionArn)) {
            $serializer->serializeString(self::$SCHEMA_LAMBDA_FUNCTION_ARN, $this->lambdaFunctionArn, 1);
        }
        if (isset($this->status)) {
            $serializer->serializeStruct(self::$SCHEMA_STATUS, $this->status, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->enabled,
            1 => $this->lambdaFunctionArn,
            2 => $this->status,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->enabled,
            $this->lambdaFunctionArn,
            $this->status
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
