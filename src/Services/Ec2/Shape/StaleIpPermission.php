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
 * Describes a stale rule in a security group.
 */
final class StaleIpPermission implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#StaleIpPermission';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FROM_PORT;
    private static Schema $SCHEMA_IP_PROTOCOL;
    private static Schema $SCHEMA_IP_RANGES;
    private static Schema $SCHEMA_PREFIX_LIST_IDS;
    private static Schema $SCHEMA_TO_PORT;
    private static Schema $SCHEMA_USER_ID_GROUP_PAIRS;

    /**
     * @param ?int $fromPort If the protocol is TCP or UDP, this is the start of the port range. If the protocol is ICMP or
     *        ICMPv6, this is the ICMP type or -1 (all ICMP types).
     * @param ?string $ipProtocol The IP protocol name (tcp, udp, icmp, icmpv6) or number (see Protocol Numbers).
     * @param list<string>|null $ipRanges
     * @param list<string>|null $prefixListIds
     * @param ?int $toPort If the protocol is TCP or UDP, this is the end of the port range. If the protocol is ICMP or
     *        ICMPv6, this is the ICMP code or -1 (all ICMP codes).
     * @param list<\Aws\Services\Ec2\Shape\UserIdGroupPair>|null $userIdGroupPairs
     */
    public function __construct(
        public readonly ?int $fromPort = null,
        public readonly ?string $ipProtocol = null,
        public readonly ?array $ipRanges = null,
        public readonly ?array $prefixListIds = null,
        public readonly ?int $toPort = null,
        public readonly ?array $userIdGroupPairs = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::staleIpPermission();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FROM_PORT = $m[0];
        self::$SCHEMA_IP_PROTOCOL = $m[1];
        self::$SCHEMA_IP_RANGES = $m[2];
        self::$SCHEMA_PREFIX_LIST_IDS = $m[3];
        self::$SCHEMA_TO_PORT = $m[4];
        self::$SCHEMA_USER_ID_GROUP_PAIRS = $m[5];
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
        if (isset($this->fromPort)) {
            $serializer->serializeInteger(self::$SCHEMA_FROM_PORT, $this->fromPort, 0);
        }
        if (isset($this->ipProtocol)) {
            $serializer->serializeString(self::$SCHEMA_IP_PROTOCOL, $this->ipProtocol, 1);
        }
        if (isset($this->ipRanges)) {
            $serializer->serializeList(self::$SCHEMA_IP_RANGES, $this->ipRanges, 2);
        }
        if (isset($this->prefixListIds)) {
            $serializer->serializeList(self::$SCHEMA_PREFIX_LIST_IDS, $this->prefixListIds, 3);
        }
        if (isset($this->toPort)) {
            $serializer->serializeInteger(self::$SCHEMA_TO_PORT, $this->toPort, 4);
        }
        if (isset($this->userIdGroupPairs)) {
            $serializer->serializeList(self::$SCHEMA_USER_ID_GROUP_PAIRS, $this->userIdGroupPairs, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->fromPort,
            1 => $this->ipProtocol,
            2 => $this->ipRanges,
            3 => $this->prefixListIds,
            4 => $this->toPort,
            5 => $this->userIdGroupPairs,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->fromPort,
            $this->ipProtocol,
            $this->ipRanges,
            $this->prefixListIds,
            $this->toPort,
            $this->userIdGroupPairs
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
