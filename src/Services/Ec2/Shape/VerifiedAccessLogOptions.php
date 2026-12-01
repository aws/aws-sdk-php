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
 * Options for Verified Access logs.
 */
final class VerifiedAccessLogOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VerifiedAccessLogOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_S3;
    private static Schema $SCHEMA_CLOUD_WATCH_LOGS;
    private static Schema $SCHEMA_KINESIS_DATA_FIREHOSE;
    private static Schema $SCHEMA_LOG_VERSION;
    private static Schema $SCHEMA_INCLUDE_TRUST_CONTEXT;

    /**
     * @param ?VerifiedAccessLogS3DestinationOptions $s3 Sends Verified Access logs to Amazon S3.
     * @param ?VerifiedAccessLogCloudWatchLogsDestinationOptions $cloudWatchLogs Sends Verified Access logs to CloudWatch
     *        Logs.
     * @param ?VerifiedAccessLogKinesisDataFirehoseDestinationOptions $kinesisDataFirehose Sends Verified Access logs to
     *        Kinesis.
     * @param ?string $logVersion The logging version. Valid values: ocsf-0.1 | ocsf-1.0.0-rc.2
     * @param ?bool $includeTrustContext Indicates whether to include trust data sent by trust providers in the logs.
     */
    public function __construct(
        public readonly ?VerifiedAccessLogS3DestinationOptions $s3 = null,
        public readonly ?VerifiedAccessLogCloudWatchLogsDestinationOptions $cloudWatchLogs = null,
        public readonly ?VerifiedAccessLogKinesisDataFirehoseDestinationOptions $kinesisDataFirehose = null,
        public readonly ?string $logVersion = null,
        public readonly ?bool $includeTrustContext = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::verifiedAccessLogOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_S3 = $m[0];
        self::$SCHEMA_CLOUD_WATCH_LOGS = $m[1];
        self::$SCHEMA_KINESIS_DATA_FIREHOSE = $m[2];
        self::$SCHEMA_LOG_VERSION = $m[3];
        self::$SCHEMA_INCLUDE_TRUST_CONTEXT = $m[4];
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
        if (isset($this->s3)) {
            $serializer->serializeStruct(self::$SCHEMA_S3, $this->s3, 0);
        }
        if (isset($this->cloudWatchLogs)) {
            $serializer->serializeStruct(self::$SCHEMA_CLOUD_WATCH_LOGS, $this->cloudWatchLogs, 1);
        }
        if (isset($this->kinesisDataFirehose)) {
            $serializer->serializeStruct(self::$SCHEMA_KINESIS_DATA_FIREHOSE, $this->kinesisDataFirehose, 2);
        }
        if (isset($this->logVersion)) {
            $serializer->serializeString(self::$SCHEMA_LOG_VERSION, $this->logVersion, 3);
        }
        if (isset($this->includeTrustContext)) {
            $serializer->serializeBoolean(self::$SCHEMA_INCLUDE_TRUST_CONTEXT, $this->includeTrustContext, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->s3,
            1 => $this->cloudWatchLogs,
            2 => $this->kinesisDataFirehose,
            3 => $this->logVersion,
            4 => $this->includeTrustContext,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->s3,
            $this->cloudWatchLogs,
            $this->kinesisDataFirehose,
            $this->logVersion,
            $this->includeTrustContext
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
