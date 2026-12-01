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
 * Launch instances with ENA Express settings configured from your launch template.
 */
final class EnaSrdSpecificationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#EnaSrdSpecificationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENA_SRD_ENABLED;
    private static Schema $SCHEMA_ENA_SRD_UDP_SPECIFICATION;

    /**
     * @param ?bool $enaSrdEnabled Specifies whether ENA Express is enabled for the network interface when you launch an
     *        instance.
     * @param ?EnaSrdUdpSpecificationRequest $enaSrdUdpSpecification Contains ENA Express settings for UDP network traffic
     *        for the network interface attached to the instance.
     */
    public function __construct(
        public readonly ?bool $enaSrdEnabled = null,
        public readonly ?EnaSrdUdpSpecificationRequest $enaSrdUdpSpecification = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::enaSrdSpecificationRequest();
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
