<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ModifyVpnTunnelOptionsSpecification;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class ModifyVpnTunnelOptionsRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVpnTunnelOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VPN_CONNECTION_ID;
    private static Schema $SCHEMA_VPN_TUNNEL_OUTSIDE_IP_ADDRESS;
    private static Schema $SCHEMA_TUNNEL_OPTIONS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_SKIP_TUNNEL_REPLACEMENT;
    private static Schema $SCHEMA_PRE_SHARED_KEY_STORAGE;

    /**
     * @param ?string $vpnConnectionId The ID of the Amazon Web Services Site-to-Site VPN connection.
     * @param ?string $vpnTunnelOutsideIpAddress The external IP address of the VPN tunnel.
     * @param ?ModifyVpnTunnelOptionsSpecification $tunnelOptions The tunnel options to modify.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?bool $skipTunnelReplacement Choose whether or not to trigger immediate tunnel replacement. This is only
     *        applicable when turning on or off EnableTunnelLifecycleControl. Valid values: True | False
     * @param ?string $preSharedKeyStorage Specifies the storage mode for the pre-shared key (PSK). Valid values are
     *        Standard (stored in Site-to-Site VPN service) or SecretsManager (stored in Amazon Web Services Secrets
     * Manager).
     */
    public function __construct(
        public readonly ?string $vpnConnectionId = null,
        public readonly ?string $vpnTunnelOutsideIpAddress = null,
        /** @sensitive */
        public readonly ?ModifyVpnTunnelOptionsSpecification $tunnelOptions = null,
        public readonly ?bool $dryRun = null,
        public readonly ?bool $skipTunnelReplacement = null,
        public readonly ?string $preSharedKeyStorage = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyVpnTunnelOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VPN_CONNECTION_ID = $m[0];
        self::$SCHEMA_VPN_TUNNEL_OUTSIDE_IP_ADDRESS = $m[1];
        self::$SCHEMA_TUNNEL_OPTIONS = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_SKIP_TUNNEL_REPLACEMENT = $m[4];
        self::$SCHEMA_PRE_SHARED_KEY_STORAGE = $m[5];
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
        if (isset($this->tunnelOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_TUNNEL_OPTIONS, $this->tunnelOptions, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->skipTunnelReplacement)) {
            $serializer->serializeBoolean(self::$SCHEMA_SKIP_TUNNEL_REPLACEMENT, $this->skipTunnelReplacement, 4);
        }
        if (isset($this->preSharedKeyStorage)) {
            $serializer->serializeString(self::$SCHEMA_PRE_SHARED_KEY_STORAGE, $this->preSharedKeyStorage, 5);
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
            2 => $this->tunnelOptions,
            3 => $this->dryRun,
            4 => $this->skipTunnelReplacement,
            5 => $this->preSharedKeyStorage,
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
            $this->tunnelOptions,
            $this->dryRun,
            $this->skipTunnelReplacement,
            $this->preSharedKeyStorage
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
