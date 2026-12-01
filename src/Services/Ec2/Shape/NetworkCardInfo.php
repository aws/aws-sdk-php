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
 * Describes the network card support of the instance type.
 */
final class NetworkCardInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#NetworkCardInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_CARD_INDEX;
    private static Schema $SCHEMA_NETWORK_PERFORMANCE;
    private static Schema $SCHEMA_MAXIMUM_NETWORK_INTERFACES;
    private static Schema $SCHEMA_ADDITIONAL_FLEXIBLE_NETWORK_INTERFACES;
    private static Schema $SCHEMA_BASELINE_BANDWIDTH_IN_GBPS;
    private static Schema $SCHEMA_PEAK_BANDWIDTH_IN_GBPS;
    private static Schema $SCHEMA_DEFAULT_ENA_QUEUE_COUNT_PER_INTERFACE;
    private static Schema $SCHEMA_MAXIMUM_ENA_QUEUE_COUNT;
    private static Schema $SCHEMA_MAXIMUM_ENA_QUEUE_COUNT_PER_INTERFACE;
    private static Schema $SCHEMA_INTERFACE_TYPES;

    /**
     * @param ?int $networkCardIndex The index of the network card.
     * @param ?string $networkPerformance The network performance of the network card.
     * @param ?int $maximumNetworkInterfaces The maximum number of network interfaces for the network card.
     * @param ?int $additionalFlexibleNetworkInterfaces The number of additional network interfaces that can be attached to
     *        an instance when using flexible Elastic Network Adapter (ENA) queues. This number is in addition to the base
     * number
     *        specified by maximumNetworkInterfaces.
     * @param ?float $baselineBandwidthInGbps The baseline network performance of the network card, in Gbps.
     * @param ?float $peakBandwidthInGbps The peak (burst) network performance of the network card, in Gbps.
     * @param ?int $defaultEnaQueueCountPerInterface The default number of the ENA queues for each interface.
     * @param ?int $maximumEnaQueueCount The maximum number of the ENA queues.
     * @param ?int $maximumEnaQueueCountPerInterface The maximum number of the ENA queues for each interface.
     * @param list<\Aws\Services\Ec2\Shape\NetworkCardInterfaceType>|null $interfaceTypes
     */
    public function __construct(
        public readonly ?int $networkCardIndex = null,
        public readonly ?string $networkPerformance = null,
        public readonly ?int $maximumNetworkInterfaces = null,
        public readonly ?int $additionalFlexibleNetworkInterfaces = null,
        public readonly ?float $baselineBandwidthInGbps = null,
        public readonly ?float $peakBandwidthInGbps = null,
        public readonly ?int $defaultEnaQueueCountPerInterface = null,
        public readonly ?int $maximumEnaQueueCount = null,
        public readonly ?int $maximumEnaQueueCountPerInterface = null,
        public readonly ?array $interfaceTypes = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::networkCardInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_CARD_INDEX = $m[0];
        self::$SCHEMA_NETWORK_PERFORMANCE = $m[1];
        self::$SCHEMA_MAXIMUM_NETWORK_INTERFACES = $m[2];
        self::$SCHEMA_ADDITIONAL_FLEXIBLE_NETWORK_INTERFACES = $m[3];
        self::$SCHEMA_BASELINE_BANDWIDTH_IN_GBPS = $m[4];
        self::$SCHEMA_PEAK_BANDWIDTH_IN_GBPS = $m[5];
        self::$SCHEMA_DEFAULT_ENA_QUEUE_COUNT_PER_INTERFACE = $m[6];
        self::$SCHEMA_MAXIMUM_ENA_QUEUE_COUNT = $m[7];
        self::$SCHEMA_MAXIMUM_ENA_QUEUE_COUNT_PER_INTERFACE = $m[8];
        self::$SCHEMA_INTERFACE_TYPES = $m[9];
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
        if (isset($this->networkCardIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_NETWORK_CARD_INDEX, $this->networkCardIndex, 0);
        }
        if (isset($this->networkPerformance)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_PERFORMANCE, $this->networkPerformance, 1);
        }
        if (isset($this->maximumNetworkInterfaces)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_NETWORK_INTERFACES, $this->maximumNetworkInterfaces, 2);
        }
        if (isset($this->additionalFlexibleNetworkInterfaces)) {
            $serializer->serializeInteger(self::$SCHEMA_ADDITIONAL_FLEXIBLE_NETWORK_INTERFACES, $this->additionalFlexibleNetworkInterfaces, 3);
        }
        if (isset($this->baselineBandwidthInGbps)) {
            $serializer->serializeFloat(self::$SCHEMA_BASELINE_BANDWIDTH_IN_GBPS, $this->baselineBandwidthInGbps, 4);
        }
        if (isset($this->peakBandwidthInGbps)) {
            $serializer->serializeFloat(self::$SCHEMA_PEAK_BANDWIDTH_IN_GBPS, $this->peakBandwidthInGbps, 5);
        }
        if (isset($this->defaultEnaQueueCountPerInterface)) {
            $serializer->serializeInteger(self::$SCHEMA_DEFAULT_ENA_QUEUE_COUNT_PER_INTERFACE, $this->defaultEnaQueueCountPerInterface, 6);
        }
        if (isset($this->maximumEnaQueueCount)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_ENA_QUEUE_COUNT, $this->maximumEnaQueueCount, 7);
        }
        if (isset($this->maximumEnaQueueCountPerInterface)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_ENA_QUEUE_COUNT_PER_INTERFACE, $this->maximumEnaQueueCountPerInterface, 8);
        }
        if (isset($this->interfaceTypes)) {
            $serializer->serializeList(self::$SCHEMA_INTERFACE_TYPES, $this->interfaceTypes, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkCardIndex,
            1 => $this->networkPerformance,
            2 => $this->maximumNetworkInterfaces,
            3 => $this->additionalFlexibleNetworkInterfaces,
            4 => $this->baselineBandwidthInGbps,
            5 => $this->peakBandwidthInGbps,
            6 => $this->defaultEnaQueueCountPerInterface,
            7 => $this->maximumEnaQueueCount,
            8 => $this->maximumEnaQueueCountPerInterface,
            9 => $this->interfaceTypes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkCardIndex,
            $this->networkPerformance,
            $this->maximumNetworkInterfaces,
            $this->additionalFlexibleNetworkInterfaces,
            $this->baselineBandwidthInGbps,
            $this->peakBandwidthInGbps,
            $this->defaultEnaQueueCountPerInterface,
            $this->maximumEnaQueueCount,
            $this->maximumEnaQueueCountPerInterface,
            $this->interfaceTypes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
