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
 * An IPAM discovered account. A discovered account is an Amazon Web Services account that is monitored under a resource
 * discovery. If you have integrated IPAM with Amazon Web Services Organizations, all accounts in the organization are
 * discovered accounts.
 */
final class IpamDiscoveredAccount implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamDiscoveredAccount';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ACCOUNT_ID;
    private static Schema $SCHEMA_DISCOVERY_REGION;
    private static Schema $SCHEMA_FAILURE_REASON;
    private static Schema $SCHEMA_LAST_ATTEMPTED_DISCOVERY_TIME;
    private static Schema $SCHEMA_LAST_SUCCESSFUL_DISCOVERY_TIME;
    private static Schema $SCHEMA_ORGANIZATIONAL_UNIT_ID;

    /**
     * @param ?string $accountId The account ID.
     * @param ?string $discoveryRegion The Amazon Web Services Region that the account information is returned from. An
     *        account can be discovered in multiple regions and will have a separate discovered account for each Region.
     * @param ?IpamDiscoveryFailureReason $failureReason The resource discovery failure reason.
     * @param ?float $lastAttemptedDiscoveryTime The last attempted resource discovery time.
     * @param ?float $lastSuccessfulDiscoveryTime The last successful resource discovery time.
     * @param ?string $organizationalUnitId The ID of an Organizational Unit in Amazon Web Services Organizations.
     */
    public function __construct(
        public readonly ?string $accountId = null,
        public readonly ?string $discoveryRegion = null,
        public readonly ?IpamDiscoveryFailureReason $failureReason = null,
        public readonly ?float $lastAttemptedDiscoveryTime = null,
        public readonly ?float $lastSuccessfulDiscoveryTime = null,
        public readonly ?string $organizationalUnitId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamDiscoveredAccount();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ACCOUNT_ID = $m[0];
        self::$SCHEMA_DISCOVERY_REGION = $m[1];
        self::$SCHEMA_FAILURE_REASON = $m[2];
        self::$SCHEMA_LAST_ATTEMPTED_DISCOVERY_TIME = $m[3];
        self::$SCHEMA_LAST_SUCCESSFUL_DISCOVERY_TIME = $m[4];
        self::$SCHEMA_ORGANIZATIONAL_UNIT_ID = $m[5];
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
        if (isset($this->accountId)) {
            $serializer->serializeString(self::$SCHEMA_ACCOUNT_ID, $this->accountId, 0);
        }
        if (isset($this->discoveryRegion)) {
            $serializer->serializeString(self::$SCHEMA_DISCOVERY_REGION, $this->discoveryRegion, 1);
        }
        if (isset($this->failureReason)) {
            $serializer->serializeStruct(self::$SCHEMA_FAILURE_REASON, $this->failureReason, 2);
        }
        if (isset($this->lastAttemptedDiscoveryTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_ATTEMPTED_DISCOVERY_TIME, $this->lastAttemptedDiscoveryTime, 3);
        }
        if (isset($this->lastSuccessfulDiscoveryTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_SUCCESSFUL_DISCOVERY_TIME, $this->lastSuccessfulDiscoveryTime, 4);
        }
        if (isset($this->organizationalUnitId)) {
            $serializer->serializeString(self::$SCHEMA_ORGANIZATIONAL_UNIT_ID, $this->organizationalUnitId, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->accountId,
            1 => $this->discoveryRegion,
            2 => $this->failureReason,
            3 => $this->lastAttemptedDiscoveryTime,
            4 => $this->lastSuccessfulDiscoveryTime,
            5 => $this->organizationalUnitId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->accountId,
            $this->discoveryRegion,
            $this->failureReason,
            $this->lastAttemptedDiscoveryTime,
            $this->lastSuccessfulDiscoveryTime,
            $this->organizationalUnitId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
