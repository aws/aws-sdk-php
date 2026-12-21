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
 * Describes the BGP options for a virtual edge network route server peer.
 */
final class VirtualEdgeNetworkRouteServerPeerBgpOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VirtualEdgeNetworkRouteServerPeerBgpOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PEER_ASN;
    private static Schema $SCHEMA_PEER_LIVENESS_DETECTION;
    private static Schema $SCHEMA_BFD_CONFIGURATION;

    public readonly ?VirtualEdgeNetworkRouteServerPeerLivenessDetection $peerLivenessDetection;

    /**
     * @param ?int $peerAsn The autonomous system number (ASN) of the peer. The ASN must be a private ASN in the range
     *        64512-65534 or 4200000000-4294967294.
     * @param ?VirtualEdgeNetworkRouteServerPeerLivenessDetection $peerLivenessDetection The method used to detect whether
     *        the peer is available. The default is bgp-keepalive.
     * @param ?VirtualEdgeNetworkRouteServerPeerBfdConfigurationRequest $bfdConfiguration The BFD configuration for the
     *        peer. You can specify this only when PeerLivenessDetection is bfd.
     */
    public function __construct(
        public readonly ?int $peerAsn = null,
        VirtualEdgeNetworkRouteServerPeerLivenessDetection|string|null $peerLivenessDetection = null,
        public readonly ?VirtualEdgeNetworkRouteServerPeerBfdConfigurationRequest $bfdConfiguration = null
    ) {
        $this->peerLivenessDetection = $peerLivenessDetection === null || $peerLivenessDetection instanceof VirtualEdgeNetworkRouteServerPeerLivenessDetection ? $peerLivenessDetection : VirtualEdgeNetworkRouteServerPeerLivenessDetection::fromValue($peerLivenessDetection);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::virtualEdgeNetworkRouteServerPeerBgpOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PEER_ASN = $m[0];
        self::$SCHEMA_PEER_LIVENESS_DETECTION = $m[1];
        self::$SCHEMA_BFD_CONFIGURATION = $m[2];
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
        if (isset($this->bfdConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_BFD_CONFIGURATION, $this->bfdConfiguration, 2);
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
            2 => $this->bfdConfiguration,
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
            $this->peerLivenessDetection,
            $this->bfdConfiguration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
