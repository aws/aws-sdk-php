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
 * The BGP configuration options for a route server peer.
 */
final class RouteServerBgpOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RouteServerBgpOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PEER_ASN;
    private static Schema $SCHEMA_PEER_LIVENESS_DETECTION;

    public readonly ?RouteServerPeerLivenessMode $peerLivenessDetection;

    /**
     * @param ?int $peerAsn The Border Gateway Protocol (BGP) Autonomous System Number (ASN) for the appliance. Valid values
     *        are from 1 to 4294967295. We recommend using a private ASN in the 64512–65534 (16-bit ASN) or
     *        4200000000–4294967294 (32-bit ASN) range.
     * @param ?RouteServerPeerLivenessMode $peerLivenessDetection The liveness detection protocol used for the BGP peer. The
     *        requested liveness detection protocol for the BGP peer. bgp-keepalive: The standard BGP keep alive mechanism
     *        (RFC4271) that is stable but may take longer to fail-over in cases of network impact or router failure. bfd:
     * An
     *        additional Bidirectional Forwarding Detection (BFD) protocol (RFC5880) that enables fast failover by using
     * more
     *        sensitive liveness detection. Defaults to bgp-keepalive.
     */
    public function __construct(
        public readonly ?int $peerAsn = null,
        RouteServerPeerLivenessMode|string|null $peerLivenessDetection = null
    ) {
        $this->peerLivenessDetection = $peerLivenessDetection === null || $peerLivenessDetection instanceof RouteServerPeerLivenessMode ? $peerLivenessDetection : RouteServerPeerLivenessMode::fromValue($peerLivenessDetection);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::routeServerBgpOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PEER_ASN = $m[0];
        self::$SCHEMA_PEER_LIVENESS_DETECTION = $m[1];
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
        if (isset($this->peerAsn)) {
            $serializer->serializeInteger(self::$SCHEMA_PEER_ASN, $this->peerAsn, 0);
        }
        if (isset($this->peerLivenessDetection)) {
            $serializer->serializeString(self::$SCHEMA_PEER_LIVENESS_DETECTION, $this->peerLivenessDetection->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->peerAsn,
            1 => $this->peerLivenessDetection,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->peerAsn,
            $this->peerLivenessDetection
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
