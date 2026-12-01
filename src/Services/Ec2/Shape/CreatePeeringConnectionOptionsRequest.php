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
 * The VPC peering connection options to apply to the requester VPC when you create a VPC peering connection.
 */
final class CreatePeeringConnectionOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreatePeeringConnectionOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ALLOW_MULTIPATH_RESILIENCE;
    private static Schema $SCHEMA_MULTIPATH_RESILIENCE_MODE;

    public readonly ?MultipathResilienceMode $multipathResilienceMode;

    /**
     * @param ?bool $allowMultipathResilience Specifies whether you allow multipath resilience for the requester VPC.
     *        Multipath resilience is supported only for inter-Region VPC peering connections between supported Regions. It
     * takes
     *        effect only when both the requester and the accepter allow it. Accepting the VPC peering connection request
     * also
     *        allows multipath resilience for the accepter VPC. If you don't specify this parameter, the default is false.
     * @param ?MultipathResilienceMode $multipathResilienceMode The multipath resilience mode. You can specify this
     *        parameter only if AllowMultipathResilience is true. The following value is valid: always-on – Replicates
     * traffic
     *        across multiple network paths while multipath resilience is in effect. If AllowMultipathResilience is true and
     * you
     *        don't specify a mode, the default is always-on.
     */
    public function __construct(
        public readonly ?bool $allowMultipathResilience = null,
        MultipathResilienceMode|string|null $multipathResilienceMode = null
    ) {
        $this->multipathResilienceMode = $multipathResilienceMode === null || $multipathResilienceMode instanceof MultipathResilienceMode ? $multipathResilienceMode : MultipathResilienceMode::fromValue($multipathResilienceMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createPeeringConnectionOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ALLOW_MULTIPATH_RESILIENCE = $m[0];
        self::$SCHEMA_MULTIPATH_RESILIENCE_MODE = $m[1];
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
        if (isset($this->allowMultipathResilience)) {
            $serializer->serializeBoolean(self::$SCHEMA_ALLOW_MULTIPATH_RESILIENCE, $this->allowMultipathResilience, 0);
        }
        if (isset($this->multipathResilienceMode)) {
            $serializer->serializeString(self::$SCHEMA_MULTIPATH_RESILIENCE_MODE, $this->multipathResilienceMode->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->allowMultipathResilience,
            1 => $this->multipathResilienceMode,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->allowMultipathResilience,
            $this->multipathResilienceMode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
