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
 * Client Route Enforcement is a feature of Client VPN that helps enforce administrator defined routes on devices
 * connected through the VPN. This feature helps improve your security posture by ensuring that network traffic
 * originating from a connected client is not inadvertently sent outside the VPN tunnel. Client Route Enforcement works
 * by monitoring the route table of a connected device for routing policy changes to the VPN connection. If the feature
 * detects any VPN routing policy modifications, it will automatically force an update to the route table, reverting it
 * back to the expected route configurations.
 */
final class ClientRouteEnforcementOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ClientRouteEnforcementOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENFORCED;

    /**
     * @param ?bool $enforced Enable or disable Client Route Enforcement. The state can either be true (enabled) or false
     *        (disabled). The default is false. Valid values: true | false Default value: false
     */
    public function __construct(
        public readonly ?bool $enforced = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::clientRouteEnforcementOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENFORCED = $m[0];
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
        if (isset($this->enforced)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENFORCED, $this->enforced, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->enforced,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->enforced
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
