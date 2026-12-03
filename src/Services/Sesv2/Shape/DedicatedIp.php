<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains information about a dedicated IP address that is associated with your Amazon SES account. To learn more
 * about requesting dedicated IP addresses, see Requesting and Relinquishing Dedicated IP Addresses in the Amazon SES
 * Developer Guide.
 */
final class DedicatedIp implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#DedicatedIp';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IP;
    private static Schema $SCHEMA_WARMUP_STATUS;
    private static Schema $SCHEMA_WARMUP_PERCENTAGE;
    private static Schema $SCHEMA_POOL_NAME;

    public readonly ?WarmupStatus $warmupStatus;

    /**
     * @param ?string $ip An IPv4 address.
     * @param ?WarmupStatus $warmupStatus The warm-up status of a dedicated IP address. The status can have one of the
     *        following values: IN_PROGRESS – The IP address isn't ready to use because the dedicated IP warm-up process
     * is
     *        ongoing. DONE – The dedicated IP warm-up process is complete, and the IP address is ready to use.
     * NOT_APPLICABLE
     *        – The warm-up status doesn't apply to this IP address. This status is used for IP addresses in managed
     * dedicated IP
     *        pools, where Amazon SES automatically handles the warm-up process.
     * @param ?int $warmupPercentage Indicates the progress of your dedicated IP warm-up: 0-100 – For standard dedicated
     *        IP addresses, this shows the warm-up completion percentage. A value of 100 means the IP address is fully
     * warmed up
     *        and ready for use. -1 – Appears for IP addresses in managed dedicated pools where Amazon SES automatically
     * handles
     *        the warm-up process, making the percentage not applicable.
     * @param ?string $poolName The name of the dedicated IP pool that the IP address is associated with.
     */
    public function __construct(
        public readonly ?string $ip = null,
        WarmupStatus|string|null $warmupStatus = null,
        public readonly ?int $warmupPercentage = null,
        public readonly ?string $poolName = null
    ) {
        $this->warmupStatus = $warmupStatus === null || $warmupStatus instanceof WarmupStatus ? $warmupStatus : WarmupStatus::fromValue($warmupStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::dedicatedIp();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IP = $m[0];
        self::$SCHEMA_WARMUP_STATUS = $m[1];
        self::$SCHEMA_WARMUP_PERCENTAGE = $m[2];
        self::$SCHEMA_POOL_NAME = $m[3];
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
        if (isset($this->ip)) {
            $serializer->serializeString(self::$SCHEMA_IP, $this->ip, 0);
        }
        if (isset($this->warmupStatus)) {
            $serializer->serializeString(self::$SCHEMA_WARMUP_STATUS, $this->warmupStatus->value, 1);
        }
        if (isset($this->warmupPercentage)) {
            $serializer->serializeInteger(self::$SCHEMA_WARMUP_PERCENTAGE, $this->warmupPercentage, 2);
        }
        if (isset($this->poolName)) {
            $serializer->serializeString(self::$SCHEMA_POOL_NAME, $this->poolName, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ip,
            1 => $this->warmupStatus,
            2 => $this->warmupPercentage,
            3 => $this->poolName,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ip,
            $this->warmupStatus,
            $this->warmupPercentage,
            $this->poolName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
