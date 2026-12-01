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
 * Options for sending VPN tunnel logs to CloudWatch.
 */
final class CloudWatchLogOptionsSpecification implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CloudWatchLogOptionsSpecification';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LOG_ENABLED;
    private static Schema $SCHEMA_LOG_GROUP_ARN;
    private static Schema $SCHEMA_LOG_OUTPUT_FORMAT;
    private static Schema $SCHEMA_BGP_LOG_ENABLED;
    private static Schema $SCHEMA_BGP_LOG_GROUP_ARN;
    private static Schema $SCHEMA_BGP_LOG_OUTPUT_FORMAT;

    /**
     * @param ?bool $logEnabled Enable or disable VPN tunnel logging feature. Default value is False. Valid values: True |
     *        False
     * @param ?string $logGroupArn The Amazon Resource Name (ARN) of the CloudWatch log group to send logs to.
     * @param ?string $logOutputFormat Set log format. Default format is json. Valid values: json | text
     * @param ?bool $bgpLogEnabled Specifies whether to enable BGP logging for the VPN connection. Default value is False.
     *        Valid values: True | False
     * @param ?string $bgpLogGroupArn The Amazon Resource Name (ARN) of the CloudWatch log group where BGP logs will be
     *        sent.
     * @param ?string $bgpLogOutputFormat The desired output format for BGP logs to be sent to CloudWatch. Default format is
     *        json. Valid values: json | text
     */
    public function __construct(
        public readonly ?bool $logEnabled = null,
        public readonly ?string $logGroupArn = null,
        public readonly ?string $logOutputFormat = null,
        public readonly ?bool $bgpLogEnabled = null,
        public readonly ?string $bgpLogGroupArn = null,
        public readonly ?string $bgpLogOutputFormat = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::cloudWatchLogOptionsSpecification();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LOG_ENABLED = $m[0];
        self::$SCHEMA_LOG_GROUP_ARN = $m[1];
        self::$SCHEMA_LOG_OUTPUT_FORMAT = $m[2];
        self::$SCHEMA_BGP_LOG_ENABLED = $m[3];
        self::$SCHEMA_BGP_LOG_GROUP_ARN = $m[4];
        self::$SCHEMA_BGP_LOG_OUTPUT_FORMAT = $m[5];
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
        if (isset($this->logEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_LOG_ENABLED, $this->logEnabled, 0);
        }
        if (isset($this->logGroupArn)) {
            $serializer->serializeString(self::$SCHEMA_LOG_GROUP_ARN, $this->logGroupArn, 1);
        }
        if (isset($this->logOutputFormat)) {
            $serializer->serializeString(self::$SCHEMA_LOG_OUTPUT_FORMAT, $this->logOutputFormat, 2);
        }
        if (isset($this->bgpLogEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_BGP_LOG_ENABLED, $this->bgpLogEnabled, 3);
        }
        if (isset($this->bgpLogGroupArn)) {
            $serializer->serializeString(self::$SCHEMA_BGP_LOG_GROUP_ARN, $this->bgpLogGroupArn, 4);
        }
        if (isset($this->bgpLogOutputFormat)) {
            $serializer->serializeString(self::$SCHEMA_BGP_LOG_OUTPUT_FORMAT, $this->bgpLogOutputFormat, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->logEnabled,
            1 => $this->logGroupArn,
            2 => $this->logOutputFormat,
            3 => $this->bgpLogEnabled,
            4 => $this->bgpLogGroupArn,
            5 => $this->bgpLogOutputFormat,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->logEnabled,
            $this->logGroupArn,
            $this->logOutputFormat,
            $this->bgpLogEnabled,
            $this->bgpLogGroupArn,
            $this->bgpLogOutputFormat
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
