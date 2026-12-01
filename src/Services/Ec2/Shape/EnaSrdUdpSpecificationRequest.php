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
 * Configures ENA Express for UDP network traffic from your launch template.
 */
final class EnaSrdUdpSpecificationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#EnaSrdUdpSpecificationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENA_SRD_UDP_ENABLED;

    /**
     * @param ?bool $enaSrdUdpEnabled Indicates whether UDP traffic uses ENA Express for your instance. To ensure that UDP
     *        traffic can use ENA Express when you launch an instance, you must also set EnaSrdEnabled in the
     *        EnaSrdSpecificationRequest to true.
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
        $s = Schemas::enaSrdUdpSpecificationRequest();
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
