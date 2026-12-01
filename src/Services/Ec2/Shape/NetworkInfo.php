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
 * Describes the networking features of the instance type.
 */
final class NetworkInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#NetworkInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_PERFORMANCE;
    private static Schema $SCHEMA_MAXIMUM_NETWORK_INTERFACES;
    private static Schema $SCHEMA_MAXIMUM_NETWORK_CARDS;
    private static Schema $SCHEMA_DEFAULT_NETWORK_CARD_INDEX;
    private static Schema $SCHEMA_NETWORK_CARDS;
    private static Schema $SCHEMA_IPV4_ADDRESSES_PER_INTERFACE;
    private static Schema $SCHEMA_IPV6_ADDRESSES_PER_INTERFACE;
    private static Schema $SCHEMA_IPV6_SUPPORTED;
    private static Schema $SCHEMA_ENA_SUPPORT;
    private static Schema $SCHEMA_EFA_SUPPORTED;
    private static Schema $SCHEMA_EFA_INFO;
    private static Schema $SCHEMA_ENCRYPTION_IN_TRANSIT_SUPPORTED;
    private static Schema $SCHEMA_ENA_SRD_SUPPORTED;
    private static Schema $SCHEMA_BANDWIDTH_WEIGHTINGS;
    private static Schema $SCHEMA_FLEXIBLE_ENA_QUEUES_SUPPORT;
    private static Schema $SCHEMA_CONNECTION_TRACKING_CONFIGURATION;
    private static Schema $SCHEMA_SECONDARY_NETWORK_SUPPORTED;
    private static Schema $SCHEMA_MAXIMUM_SECONDARY_NETWORK_INTERFACES;
    private static Schema $SCHEMA_IPV4_ADDRESSES_PER_SECONDARY_INTERFACE;

    public readonly ?EnaSupport $enaSupport;
    public readonly ?FlexibleEnaQueuesSupport $flexibleEnaQueuesSupport;

    /**
     * @param ?string $networkPerformance The network performance.
     * @param ?int $maximumNetworkInterfaces The maximum number of network interfaces for the instance type.
     * @param ?int $maximumNetworkCards The maximum number of physical network cards that can be allocated to the instance.
     * @param ?int $defaultNetworkCardIndex The index of the default network card, starting at 0.
     * @param list<\Aws\Services\Ec2\Shape\NetworkCardInfo>|null $networkCards
     * @param ?int $ipv4AddressesPerInterface The maximum number of IPv4 addresses per network interface.
     * @param ?int $ipv6AddressesPerInterface The maximum number of IPv6 addresses per network interface.
     * @param ?bool $ipv6Supported Indicates whether IPv6 is supported.
     * @param ?EnaSupport $enaSupport Indicates whether Elastic Network Adapter (ENA) is supported.
     * @param ?bool $efaSupported Indicates whether Elastic Fabric Adapter (EFA) is supported.
     * @param ?EfaInfo $efaInfo Describes the Elastic Fabric Adapters for the instance type.
     * @param ?bool $encryptionInTransitSupported Indicates whether the instance type automatically encrypts in-transit
     *        traffic between instances.
     * @param ?bool $enaSrdSupported Indicates whether the instance type supports ENA Express. ENA Express uses Amazon Web
     *        Services Scalable Reliable Datagram (SRD) technology to increase the maximum bandwidth used per stream and
     * minimize
     *        tail latency of network traffic between EC2 instances.
     * @param list<\Aws\Services\Ec2\Shape\BandwidthWeightingType>|null $bandwidthWeightings
     * @param ?FlexibleEnaQueuesSupport $flexibleEnaQueuesSupport Indicates whether changing the number of ENA queues is
     *        supported.
     * @param ?DefaultConnectionTrackingConfiguration $connectionTrackingConfiguration Indicates conntrack information for
     *        the instance type
     * @param ?bool $secondaryNetworkSupported Indicates whether secondary interface attachments from secondary network are
     *        supported.
     * @param ?int $maximumSecondaryNetworkInterfaces The maximum number of secondary interfaces for the instance type.
     * @param ?int $ipv4AddressesPerSecondaryInterface The maximum number of IPv4 addresses per secondary interface.
     */
    public function __construct(
        public readonly ?string $networkPerformance = null,
        public readonly ?int $maximumNetworkInterfaces = null,
        public readonly ?int $maximumNetworkCards = null,
        public readonly ?int $defaultNetworkCardIndex = null,
        public readonly ?array $networkCards = null,
        public readonly ?int $ipv4AddressesPerInterface = null,
        public readonly ?int $ipv6AddressesPerInterface = null,
        public readonly ?bool $ipv6Supported = null,
        EnaSupport|string|null $enaSupport = null,
        public readonly ?bool $efaSupported = null,
        public readonly ?EfaInfo $efaInfo = null,
        public readonly ?bool $encryptionInTransitSupported = null,
        public readonly ?bool $enaSrdSupported = null,
        public readonly ?array $bandwidthWeightings = null,
        FlexibleEnaQueuesSupport|string|null $flexibleEnaQueuesSupport = null,
        public readonly ?DefaultConnectionTrackingConfiguration $connectionTrackingConfiguration = null,
        public readonly ?bool $secondaryNetworkSupported = null,
        public readonly ?int $maximumSecondaryNetworkInterfaces = null,
        public readonly ?int $ipv4AddressesPerSecondaryInterface = null
    ) {
        $this->enaSupport = $enaSupport === null || $enaSupport instanceof EnaSupport ? $enaSupport : EnaSupport::fromValue($enaSupport);
        $this->flexibleEnaQueuesSupport = $flexibleEnaQueuesSupport === null || $flexibleEnaQueuesSupport instanceof FlexibleEnaQueuesSupport ? $flexibleEnaQueuesSupport : FlexibleEnaQueuesSupport::fromValue($flexibleEnaQueuesSupport);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::networkInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_PERFORMANCE = $m[0];
        self::$SCHEMA_MAXIMUM_NETWORK_INTERFACES = $m[1];
        self::$SCHEMA_MAXIMUM_NETWORK_CARDS = $m[2];
        self::$SCHEMA_DEFAULT_NETWORK_CARD_INDEX = $m[3];
        self::$SCHEMA_NETWORK_CARDS = $m[4];
        self::$SCHEMA_IPV4_ADDRESSES_PER_INTERFACE = $m[5];
        self::$SCHEMA_IPV6_ADDRESSES_PER_INTERFACE = $m[6];
        self::$SCHEMA_IPV6_SUPPORTED = $m[7];
        self::$SCHEMA_ENA_SUPPORT = $m[8];
        self::$SCHEMA_EFA_SUPPORTED = $m[9];
        self::$SCHEMA_EFA_INFO = $m[10];
        self::$SCHEMA_ENCRYPTION_IN_TRANSIT_SUPPORTED = $m[11];
        self::$SCHEMA_ENA_SRD_SUPPORTED = $m[12];
        self::$SCHEMA_BANDWIDTH_WEIGHTINGS = $m[13];
        self::$SCHEMA_FLEXIBLE_ENA_QUEUES_SUPPORT = $m[14];
        self::$SCHEMA_CONNECTION_TRACKING_CONFIGURATION = $m[15];
        self::$SCHEMA_SECONDARY_NETWORK_SUPPORTED = $m[16];
        self::$SCHEMA_MAXIMUM_SECONDARY_NETWORK_INTERFACES = $m[17];
        self::$SCHEMA_IPV4_ADDRESSES_PER_SECONDARY_INTERFACE = $m[18];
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
        if (isset($this->networkPerformance)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_PERFORMANCE, $this->networkPerformance, 0);
        }
        if (isset($this->maximumNetworkInterfaces)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_NETWORK_INTERFACES, $this->maximumNetworkInterfaces, 1);
        }
        if (isset($this->maximumNetworkCards)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_NETWORK_CARDS, $this->maximumNetworkCards, 2);
        }
        if (isset($this->defaultNetworkCardIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_DEFAULT_NETWORK_CARD_INDEX, $this->defaultNetworkCardIndex, 3);
        }
        if (isset($this->networkCards)) {
            $serializer->serializeList(self::$SCHEMA_NETWORK_CARDS, $this->networkCards, 4);
        }
        if (isset($this->ipv4AddressesPerInterface)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV4_ADDRESSES_PER_INTERFACE, $this->ipv4AddressesPerInterface, 5);
        }
        if (isset($this->ipv6AddressesPerInterface)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV6_ADDRESSES_PER_INTERFACE, $this->ipv6AddressesPerInterface, 6);
        }
        if (isset($this->ipv6Supported)) {
            $serializer->serializeBoolean(self::$SCHEMA_IPV6_SUPPORTED, $this->ipv6Supported, 7);
        }
        if (isset($this->enaSupport)) {
            $serializer->serializeString(self::$SCHEMA_ENA_SUPPORT, $this->enaSupport->value, 8);
        }
        if (isset($this->efaSupported)) {
            $serializer->serializeBoolean(self::$SCHEMA_EFA_SUPPORTED, $this->efaSupported, 9);
        }
        if (isset($this->efaInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_EFA_INFO, $this->efaInfo, 10);
        }
        if (isset($this->encryptionInTransitSupported)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENCRYPTION_IN_TRANSIT_SUPPORTED, $this->encryptionInTransitSupported, 11);
        }
        if (isset($this->enaSrdSupported)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENA_SRD_SUPPORTED, $this->enaSrdSupported, 12);
        }
        if (isset($this->bandwidthWeightings)) {
            $serializer->serializeList(self::$SCHEMA_BANDWIDTH_WEIGHTINGS, $this->bandwidthWeightings, 13);
        }
        if (isset($this->flexibleEnaQueuesSupport)) {
            $serializer->serializeString(self::$SCHEMA_FLEXIBLE_ENA_QUEUES_SUPPORT, $this->flexibleEnaQueuesSupport->value, 14);
        }
        if (isset($this->connectionTrackingConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_CONNECTION_TRACKING_CONFIGURATION, $this->connectionTrackingConfiguration, 15);
        }
        if (isset($this->secondaryNetworkSupported)) {
            $serializer->serializeBoolean(self::$SCHEMA_SECONDARY_NETWORK_SUPPORTED, $this->secondaryNetworkSupported, 16);
        }
        if (isset($this->maximumSecondaryNetworkInterfaces)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_SECONDARY_NETWORK_INTERFACES, $this->maximumSecondaryNetworkInterfaces, 17);
        }
        if (isset($this->ipv4AddressesPerSecondaryInterface)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV4_ADDRESSES_PER_SECONDARY_INTERFACE, $this->ipv4AddressesPerSecondaryInterface, 18);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkPerformance,
            1 => $this->maximumNetworkInterfaces,
            2 => $this->maximumNetworkCards,
            3 => $this->defaultNetworkCardIndex,
            4 => $this->networkCards,
            5 => $this->ipv4AddressesPerInterface,
            6 => $this->ipv6AddressesPerInterface,
            7 => $this->ipv6Supported,
            8 => $this->enaSupport,
            9 => $this->efaSupported,
            10 => $this->efaInfo,
            11 => $this->encryptionInTransitSupported,
            12 => $this->enaSrdSupported,
            13 => $this->bandwidthWeightings,
            14 => $this->flexibleEnaQueuesSupport,
            15 => $this->connectionTrackingConfiguration,
            16 => $this->secondaryNetworkSupported,
            17 => $this->maximumSecondaryNetworkInterfaces,
            18 => $this->ipv4AddressesPerSecondaryInterface,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkPerformance,
            $this->maximumNetworkInterfaces,
            $this->maximumNetworkCards,
            $this->defaultNetworkCardIndex,
            $this->networkCards,
            $this->ipv4AddressesPerInterface,
            $this->ipv6AddressesPerInterface,
            $this->ipv6Supported,
            $this->enaSupport,
            $this->efaSupported,
            $this->efaInfo,
            $this->encryptionInTransitSupported,
            $this->enaSrdSupported,
            $this->bandwidthWeightings,
            $this->flexibleEnaQueuesSupport,
            $this->connectionTrackingConfiguration,
            $this->secondaryNetworkSupported,
            $this->maximumSecondaryNetworkInterfaces,
            $this->ipv4AddressesPerSecondaryInterface
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
