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
 * The options for the transit gateway multicast domain.
 */
final class CreateTransitGatewayMulticastDomainRequestOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateTransitGatewayMulticastDomainRequestOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IGMPV2_SUPPORT;
    private static Schema $SCHEMA_STATIC_SOURCES_SUPPORT;
    private static Schema $SCHEMA_AUTO_ACCEPT_SHARED_ASSOCIATIONS;

    public readonly ?Igmpv2SupportValue $igmpv2Support;
    public readonly ?StaticSourcesSupportValue $staticSourcesSupport;
    public readonly ?AutoAcceptSharedAssociationsValue $autoAcceptSharedAssociations;

    /**
     * @param ?Igmpv2SupportValue $igmpv2Support Specify whether to enable Internet Group Management Protocol (IGMP) version
     *        2 for the transit gateway multicast domain.
     * @param ?StaticSourcesSupportValue $staticSourcesSupport Specify whether to enable support for statically configuring
     *        multicast group sources for a domain.
     * @param ?AutoAcceptSharedAssociationsValue $autoAcceptSharedAssociations Indicates whether to automatically accept
     *        cross-account subnet associations that are associated with the transit gateway multicast domain.
     */
    public function __construct(
        Igmpv2SupportValue|string|null $igmpv2Support = null,
        StaticSourcesSupportValue|string|null $staticSourcesSupport = null,
        AutoAcceptSharedAssociationsValue|string|null $autoAcceptSharedAssociations = null
    ) {
        $this->igmpv2Support = $igmpv2Support === null || $igmpv2Support instanceof Igmpv2SupportValue ? $igmpv2Support : Igmpv2SupportValue::fromValue($igmpv2Support);
        $this->staticSourcesSupport = $staticSourcesSupport === null || $staticSourcesSupport instanceof StaticSourcesSupportValue ? $staticSourcesSupport : StaticSourcesSupportValue::fromValue($staticSourcesSupport);
        $this->autoAcceptSharedAssociations = $autoAcceptSharedAssociations === null || $autoAcceptSharedAssociations instanceof AutoAcceptSharedAssociationsValue ? $autoAcceptSharedAssociations : AutoAcceptSharedAssociationsValue::fromValue($autoAcceptSharedAssociations);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createTransitGatewayMulticastDomainRequestOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IGMPV2_SUPPORT = $m[0];
        self::$SCHEMA_STATIC_SOURCES_SUPPORT = $m[1];
        self::$SCHEMA_AUTO_ACCEPT_SHARED_ASSOCIATIONS = $m[2];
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
        if (isset($this->igmpv2Support)) {
            $serializer->serializeString(self::$SCHEMA_IGMPV2_SUPPORT, $this->igmpv2Support->value, 0);
        }
        if (isset($this->staticSourcesSupport)) {
            $serializer->serializeString(self::$SCHEMA_STATIC_SOURCES_SUPPORT, $this->staticSourcesSupport->value, 1);
        }
        if (isset($this->autoAcceptSharedAssociations)) {
            $serializer->serializeString(self::$SCHEMA_AUTO_ACCEPT_SHARED_ASSOCIATIONS, $this->autoAcceptSharedAssociations->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->igmpv2Support,
            1 => $this->staticSourcesSupport,
            2 => $this->autoAcceptSharedAssociations,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->igmpv2Support,
            $this->staticSourcesSupport,
            $this->autoAcceptSharedAssociations
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
