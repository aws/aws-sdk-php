<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ReplaceVpnTunnelRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ReplaceVpnTunnelRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VPN_CONNECTION_ID;
    private static Schema $SCHEMA_VPN_TUNNEL_OUTSIDE_IP_ADDRESS;
    private static Schema $SCHEMA_APPLY_PENDING_MAINTENANCE;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $vpnConnectionId The ID of the Site-to-Site VPN connection.
     * @param ?string $vpnTunnelOutsideIpAddress The external IP address of the VPN tunnel.
     * @param ?bool $applyPendingMaintenance Trigger pending tunnel endpoint maintenance.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $vpnConnectionId = null,
        public readonly ?string $vpnTunnelOutsideIpAddress = null,
        public readonly ?bool $applyPendingMaintenance = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::replaceVpnTunnelRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VPN_CONNECTION_ID = $m[0];
        self::$SCHEMA_VPN_TUNNEL_OUTSIDE_IP_ADDRESS = $m[1];
        self::$SCHEMA_APPLY_PENDING_MAINTENANCE = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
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
        if (isset($this->vpnConnectionId)) {
            $serializer->serializeString(self::$SCHEMA_VPN_CONNECTION_ID, $this->vpnConnectionId, 0);
        }
        if (isset($this->vpnTunnelOutsideIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_VPN_TUNNEL_OUTSIDE_IP_ADDRESS, $this->vpnTunnelOutsideIpAddress, 1);
        }
        if (isset($this->applyPendingMaintenance)) {
            $serializer->serializeBoolean(self::$SCHEMA_APPLY_PENDING_MAINTENANCE, $this->applyPendingMaintenance, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vpnConnectionId,
            1 => $this->vpnTunnelOutsideIpAddress,
            2 => $this->applyPendingMaintenance,
            3 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->vpnConnectionId,
            $this->vpnTunnelOutsideIpAddress,
            $this->applyPendingMaintenance,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
