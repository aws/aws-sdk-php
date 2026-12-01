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
 * Describes the permissions for a security group rule.
 */
final class IpPermission implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpPermission';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IP_PROTOCOL;
    private static Schema $SCHEMA_FROM_PORT;
    private static Schema $SCHEMA_TO_PORT;
    private static Schema $SCHEMA_USER_ID_GROUP_PAIRS;
    private static Schema $SCHEMA_IP_RANGES;
    private static Schema $SCHEMA_IPV6_RANGES;
    private static Schema $SCHEMA_PREFIX_LIST_IDS;

    /**
     * @param ?string $ipProtocol The IP protocol name (tcp, udp, icmp, icmpv6) or number (see Protocol Numbers). Use -1 to
     *        specify all protocols. When authorizing security group rules, specifying -1 or a protocol number other than
     * tcp, udp,
     *        icmp, or icmpv6 allows traffic on all ports, regardless of any port range you specify. For tcp, udp, and icmp,
     * you
     *        must specify a port range. For icmpv6, the port range is optional; if you omit the port range, traffic for all
     * types
     *        and codes is allowed.
     * @param ?int $fromPort If the protocol is TCP or UDP, this is the start of the port range. If the protocol is ICMP or
     *        ICMPv6, this is the ICMP type or -1 (all ICMP types).
     * @param ?int $toPort If the protocol is TCP or UDP, this is the end of the port range. If the protocol is ICMP or
     *        ICMPv6, this is the ICMP code or -1 (all ICMP codes). If the start port is -1 (all ICMP types), then the end
     * port
     *        must be -1 (all ICMP codes).
     * @param list<\Aws\Services\Ec2\Shape\UserIdGroupPair>|null $userIdGroupPairs
     * @param list<\Aws\Services\Ec2\Shape\IpRange>|null $ipRanges
     * @param list<\Aws\Services\Ec2\Shape\Ipv6Range>|null $ipv6Ranges
     * @param list<\Aws\Services\Ec2\Shape\PrefixListId>|null $prefixListIds
     */
    public function __construct(
        public readonly ?string $ipProtocol = null,
        public readonly ?int $fromPort = null,
        public readonly ?int $toPort = null,
        public readonly ?array $userIdGroupPairs = null,
        public readonly ?array $ipRanges = null,
        public readonly ?array $ipv6Ranges = null,
        public readonly ?array $prefixListIds = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipPermission();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IP_PROTOCOL = $m[0];
        self::$SCHEMA_FROM_PORT = $m[1];
        self::$SCHEMA_TO_PORT = $m[2];
        self::$SCHEMA_USER_ID_GROUP_PAIRS = $m[3];
        self::$SCHEMA_IP_RANGES = $m[4];
        self::$SCHEMA_IPV6_RANGES = $m[5];
        self::$SCHEMA_PREFIX_LIST_IDS = $m[6];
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
        if (isset($this->ipProtocol)) {
            $serializer->serializeString(self::$SCHEMA_IP_PROTOCOL, $this->ipProtocol, 0);
        }
        if (isset($this->fromPort)) {
            $serializer->serializeInteger(self::$SCHEMA_FROM_PORT, $this->fromPort, 1);
        }
        if (isset($this->toPort)) {
            $serializer->serializeInteger(self::$SCHEMA_TO_PORT, $this->toPort, 2);
        }
        if (isset($this->userIdGroupPairs)) {
            $serializer->serializeList(self::$SCHEMA_USER_ID_GROUP_PAIRS, $this->userIdGroupPairs, 3);
        }
        if (isset($this->ipRanges)) {
            $serializer->serializeList(self::$SCHEMA_IP_RANGES, $this->ipRanges, 4);
        }
        if (isset($this->ipv6Ranges)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_RANGES, $this->ipv6Ranges, 5);
        }
        if (isset($this->prefixListIds)) {
            $serializer->serializeList(self::$SCHEMA_PREFIX_LIST_IDS, $this->prefixListIds, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipProtocol,
            1 => $this->fromPort,
            2 => $this->toPort,
            3 => $this->userIdGroupPairs,
            4 => $this->ipRanges,
            5 => $this->ipv6Ranges,
            6 => $this->prefixListIds,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipProtocol,
            $this->fromPort,
            $this->toPort,
            $this->userIdGroupPairs,
            $this->ipRanges,
            $this->ipv6Ranges,
            $this->prefixListIds
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
