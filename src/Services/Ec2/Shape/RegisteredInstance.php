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
 * Describes an Amazon EC2 instance that is enabled for SQL Server High Availability standby detection monitoring.
 */
final class RegisteredInstance implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RegisteredInstance';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_SQL_SERVER_LICENSE_USAGE;
    private static Schema $SCHEMA_HA_STATUS;
    private static Schema $SCHEMA_PROCESSING_STATUS;
    private static Schema $SCHEMA_LAST_UPDATED_TIME;
    private static Schema $SCHEMA_SQL_SERVER_CREDENTIALS;
    private static Schema $SCHEMA_TAGS;

    public readonly ?SqlServerLicenseUsage $sqlServerLicenseUsage;
    public readonly ?HaStatus $haStatus;

    /**
     * @param ?string $instanceId The ID of the SQL Server High Availability instance.
     * @param ?SqlServerLicenseUsage $sqlServerLicenseUsage The license type for the SQL Server license. Valid values
     *        include: full - The SQL Server High Availability instance is using a full SQL Server license. waived - The SQL
     * Server
     *        High Availability instance is waived from the SQL Server license.
     * @param ?HaStatus $haStatus The SQL Server High Availability status of the instance. Valid values are: processing -
     *        The SQL Server High Availability status for the SQL Server High Availability instance is being updated. active
     * - The
     *        SQL Server High Availability instance is an active node in an SQL Server High Availability cluster. standby -
     * The SQL
     *        Server High Availability instance is a standby failover node in an SQL Server High Availability cluster.
     * invalid - An
     *        error occurred due to misconfigured permissions, or unable to dertemine SQL Server High Availability status
     * for the
     *        SQL Server High Availability instance.
     * @param ?string $processingStatus A brief description of the SQL Server High Availability status. If the instance is
     *        in the invalid High Availability status, this parameter includes the error message.
     * @param ?float $lastUpdatedTime The date and time when the instance's SQL Server High Availability status was last
     *        updated, in the ISO 8601 format in the UTC time zone (YYYY-MM-DDThh:mm:ss.sssZ).
     * @param ?string $sqlServerCredentials The ARN of the Secrets Manager secret containing the SQL Server access
     *        credentials for the SQL Server High Availability instance. If not specified, deafult local user credentials
     * will be
     *        used by the Amazon Web Services Systems Manager agent.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        SqlServerLicenseUsage|string|null $sqlServerLicenseUsage = null,
        HaStatus|string|null $haStatus = null,
        public readonly ?string $processingStatus = null,
        public readonly ?float $lastUpdatedTime = null,
        public readonly ?string $sqlServerCredentials = null,
        public readonly ?array $tags = null
    ) {
        $this->sqlServerLicenseUsage = $sqlServerLicenseUsage === null || $sqlServerLicenseUsage instanceof SqlServerLicenseUsage ? $sqlServerLicenseUsage : SqlServerLicenseUsage::fromValue($sqlServerLicenseUsage);
        $this->haStatus = $haStatus === null || $haStatus instanceof HaStatus ? $haStatus : HaStatus::fromValue($haStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::registeredInstance();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_SQL_SERVER_LICENSE_USAGE = $m[1];
        self::$SCHEMA_HA_STATUS = $m[2];
        self::$SCHEMA_PROCESSING_STATUS = $m[3];
        self::$SCHEMA_LAST_UPDATED_TIME = $m[4];
        self::$SCHEMA_SQL_SERVER_CREDENTIALS = $m[5];
        self::$SCHEMA_TAGS = $m[6];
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
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 0);
        }
        if (isset($this->sqlServerLicenseUsage)) {
            $serializer->serializeString(self::$SCHEMA_SQL_SERVER_LICENSE_USAGE, $this->sqlServerLicenseUsage->value, 1);
        }
        if (isset($this->haStatus)) {
            $serializer->serializeString(self::$SCHEMA_HA_STATUS, $this->haStatus->value, 2);
        }
        if (isset($this->processingStatus)) {
            $serializer->serializeString(self::$SCHEMA_PROCESSING_STATUS, $this->processingStatus, 3);
        }
        if (isset($this->lastUpdatedTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_UPDATED_TIME, $this->lastUpdatedTime, 4);
        }
        if (isset($this->sqlServerCredentials)) {
            $serializer->serializeString(self::$SCHEMA_SQL_SERVER_CREDENTIALS, $this->sqlServerCredentials, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->sqlServerLicenseUsage,
            2 => $this->haStatus,
            3 => $this->processingStatus,
            4 => $this->lastUpdatedTime,
            5 => $this->sqlServerCredentials,
            6 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceId,
            $this->sqlServerLicenseUsage,
            $this->haStatus,
            $this->processingStatus,
            $this->lastUpdatedTime,
            $this->sqlServerCredentials,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
