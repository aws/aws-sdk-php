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
 * ENA Express is compatible with both TCP and UDP transport protocols. When it's enabled, TCP traffic automatically
 * uses it. However, some UDP-based applications are designed to handle network packets that are out of order, without a
 * need for retransmission, such as live video broadcasting or other near-real-time applications. For UDP traffic, you
 * can specify whether to use ENA Express, based on your application environment needs.
 */
final class InstanceAttachmentEnaSrdUdpSpecification implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceAttachmentEnaSrdUdpSpecification';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENA_SRD_UDP_ENABLED;

    /**
     * @param ?bool $enaSrdUdpEnabled Indicates whether UDP traffic to and from the instance uses ENA Express. To specify
     *        this setting, you must first enable ENA Express.
     */
    public function __construct(
        public readonly ?bool $enaSrdUdpEnabled = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceAttachmentEnaSrdUdpSpecification();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENA_SRD_UDP_ENABLED = $m[0];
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
        if (isset($this->enaSrdUdpEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENA_SRD_UDP_ENABLED, $this->enaSrdUdpEnabled, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->enaSrdUdpEnabled,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->enaSrdUdpEnabled
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
