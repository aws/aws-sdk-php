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
 * Information about the client connection logging options for a Client VPN endpoint.
 */
final class ConnectionLogResponseOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ConnectionLogResponseOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENABLED;
    private static Schema $SCHEMA_CLOUDWATCH_LOG_GROUP;
    private static Schema $SCHEMA_CLOUDWATCH_LOG_STREAM;
    private static Schema $SCHEMA_INCLUDE_AUTHORIZATION_POLICY_CONTEXT;

    /**
     * @param ?bool $enabled Indicates whether client connection logging is enabled for the Client VPN endpoint.
     * @param ?string $cloudwatchLogGroup The name of the Amazon CloudWatch Logs log group to which connection logging data
     *        is published.
     * @param ?string $cloudwatchLogStream The name of the Amazon CloudWatch Logs log stream to which connection logging
     *        data is published.
     * @param ?bool $includeAuthorizationPolicyContext Specifies whether the authorization policy evaluation context is
     *        included in the connection logs for the Client VPN endpoint.
     */
    public function __construct(
        public readonly ?bool $enabled = null,
        public readonly ?string $cloudwatchLogGroup = null,
        public readonly ?string $cloudwatchLogStream = null,
        public readonly ?bool $includeAuthorizationPolicyContext = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::connectionLogResponseOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENABLED = $m[0];
        self::$SCHEMA_CLOUDWATCH_LOG_GROUP = $m[1];
        self::$SCHEMA_CLOUDWATCH_LOG_STREAM = $m[2];
        self::$SCHEMA_INCLUDE_AUTHORIZATION_POLICY_CONTEXT = $m[3];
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
        if (isset($this->cloudwatchLogGroup)) {
            $serializer->serializeString(self::$SCHEMA_CLOUDWATCH_LOG_GROUP, $this->cloudwatchLogGroup, 1);
        }
        if (isset($this->cloudwatchLogStream)) {
            $serializer->serializeString(self::$SCHEMA_CLOUDWATCH_LOG_STREAM, $this->cloudwatchLogStream, 2);
        }
        if (isset($this->includeAuthorizationPolicyContext)) {
            $serializer->serializeBoolean(self::$SCHEMA_INCLUDE_AUTHORIZATION_POLICY_CONTEXT, $this->includeAuthorizationPolicyContext, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->enabled,
            1 => $this->cloudwatchLogGroup,
            2 => $this->cloudwatchLogStream,
            3 => $this->includeAuthorizationPolicyContext,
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
            $this->cloudwatchLogGroup,
            $this->cloudwatchLogStream,
            $this->includeAuthorizationPolicyContext
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
