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
 * ENA Express uses Amazon Web Services Scalable Reliable Datagram (SRD) technology to increase the maximum bandwidth
 * used per stream and minimize tail latency of network traffic between EC2 instances. With ENA Express, you can
 * communicate between two EC2 instances in the same subnet within the same account, or in different accounts. Both
 * sending and receiving instances must have ENA Express enabled. To improve the reliability of network packet delivery,
 * ENA Express reorders network packets on the receiving end by default. However, some UDP-based applications are
 * designed to handle network packets that are out of order to reduce the overhead for packet delivery at the network
 * layer. When ENA Express is enabled, you can specify whether UDP network traffic uses it.
 */
final class InstanceAttachmentEnaSrdSpecification implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceAttachmentEnaSrdSpecification';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENA_SRD_ENABLED;
    private static Schema $SCHEMA_ENA_SRD_UDP_SPECIFICATION;

    /**
     * @param ?bool $enaSrdEnabled Indicates whether ENA Express is enabled for the network interface.
     * @param ?InstanceAttachmentEnaSrdUdpSpecification $enaSrdUdpSpecification Configures ENA Express for UDP network
     *        traffic.
     */
    public function __construct(
        public readonly ?bool $enaSrdEnabled = null,
        public readonly ?InstanceAttachmentEnaSrdUdpSpecification $enaSrdUdpSpecification = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceAttachmentEnaSrdSpecification();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENA_SRD_ENABLED = $m[0];
        self::$SCHEMA_ENA_SRD_UDP_SPECIFICATION = $m[1];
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
        if (isset($this->enaSrdEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENA_SRD_ENABLED, $this->enaSrdEnabled, 0);
        }
        if (isset($this->enaSrdUdpSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_ENA_SRD_UDP_SPECIFICATION, $this->enaSrdUdpSpecification, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->enaSrdEnabled,
            1 => $this->enaSrdUdpSpecification,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->enaSrdEnabled,
            $this->enaSrdUdpSpecification
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
