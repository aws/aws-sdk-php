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
 * Describes an Automated Internet Firewall that inspects traffic between a VPC and its internet gateway or egress-only
 * internet gateway.
 */
final class NetworkFirewallAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#NetworkFirewallAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FIREWALL_ARN;
    private static Schema $SCHEMA_FIREWALL_ONBOARDING_STATUS;
    private static Schema $SCHEMA_FIREWALL_MODE;

    public readonly ?FirewallOnboardingStatus $firewallOnboardingStatus;
    public readonly ?FirewallMode $firewallMode;

    /**
     * @param ?string $firewallArn The Amazon Resource Name (ARN) of the firewall.
     * @param ?FirewallOnboardingStatus $firewallOnboardingStatus The status of the firewall for the VPC. Possible values:
     *        active: The firewall inspects traffic for the VPC. disabling: Amazon Web Services is removing the firewall
     * from the
     *        VPC. pending: Amazon Web Services is setting up the firewall for the VPC. The firewall might not inspect
     * traffic yet.
     * @param ?FirewallMode $firewallMode The mode of the firewall. Possible values: enforce: The firewall applies its
     *        policy to traffic. monitor: The firewall logs traffic that its policy would act on, but doesn't block it.
     */
    public function __construct(
        public readonly ?string $firewallArn = null,
        FirewallOnboardingStatus|string|null $firewallOnboardingStatus = null,
        FirewallMode|string|null $firewallMode = null
    ) {
        $this->firewallOnboardingStatus = $firewallOnboardingStatus === null || $firewallOnboardingStatus instanceof FirewallOnboardingStatus ? $firewallOnboardingStatus : FirewallOnboardingStatus::fromValue($firewallOnboardingStatus);
        $this->firewallMode = $firewallMode === null || $firewallMode instanceof FirewallMode ? $firewallMode : FirewallMode::fromValue($firewallMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::networkFirewallAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FIREWALL_ARN = $m[0];
        self::$SCHEMA_FIREWALL_ONBOARDING_STATUS = $m[1];
        self::$SCHEMA_FIREWALL_MODE = $m[2];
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
        if (isset($this->firewallOnboardingStatus)) {
            $serializer->serializeString(self::$SCHEMA_FIREWALL_ONBOARDING_STATUS, $this->firewallOnboardingStatus->value, 1);
        }
        if (isset($this->firewallMode)) {
            $serializer->serializeString(self::$SCHEMA_FIREWALL_MODE, $this->firewallMode->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->firewallArn,
            1 => $this->firewallOnboardingStatus,
            2 => $this->firewallMode,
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
            $this->firewallOnboardingStatus,
            $this->firewallMode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
