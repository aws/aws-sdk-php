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
 * Describes the Automated Internet Firewall that inspects traffic for an internet gateway or egress-only internet
 * gateway route.
 */
final class IgwFirewall implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IgwFirewall';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FIREWALL_ARN;
    private static Schema $SCHEMA_STATUS;

    public readonly ?FirewallOnboardingStatus $status;

    /**
     * @param ?string $firewallArn The ARN of the firewall that inspects traffic for this route.
     * @param ?FirewallOnboardingStatus $status The status of the firewall that inspects traffic for this route. Uses the
     *        same values as NetworkFirewallAssociation$firewallOnboardingStatus: active, disabling, or pending.
     */
    public function __construct(
        public readonly ?string $firewallArn = null,
        FirewallOnboardingStatus|string|null $status = null
    ) {
        $this->status = $status === null || $status instanceof FirewallOnboardingStatus ? $status : FirewallOnboardingStatus::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::igwFirewall();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FIREWALL_ARN = $m[0];
        self::$SCHEMA_STATUS = $m[1];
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
        if (isset($this->firewallArn)) {
            $serializer->serializeString(self::$SCHEMA_FIREWALL_ARN, $this->firewallArn, 0);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->firewallArn,
            1 => $this->status,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->firewallArn,
            $this->status
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
