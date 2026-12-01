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

final class GetVpnConnectionDeviceSampleConfigurationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetVpnConnectionDeviceSampleConfigurationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VPN_CONNECTION_ID;
    private static Schema $SCHEMA_VPN_CONNECTION_DEVICE_TYPE_ID;
    private static Schema $SCHEMA_INTERNET_KEY_EXCHANGE_VERSION;
    private static Schema $SCHEMA_SAMPLE_TYPE;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $vpnConnectionId The VpnConnectionId specifies the Site-to-Site VPN connection used for the sample
     *        configuration.
     * @param ?string $vpnConnectionDeviceTypeId Device identifier provided by the GetVpnConnectionDeviceTypes API.
     * @param ?string $internetKeyExchangeVersion The IKE version to be used in the sample configuration file for your
     *        customer gateway device. You can specify one of the following versions: ikev1 or ikev2.
     * @param ?string $sampleType The type of sample configuration to generate. Valid values are "compatibility" (includes
     *        IKEv1) or "recommended" (throws UnsupportedOperationException for IKEv1).
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $vpnConnectionId = null,
        public readonly ?string $vpnConnectionDeviceTypeId = null,
        public readonly ?string $internetKeyExchangeVersion = null,
        public readonly ?string $sampleType = null,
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
        $s = Schemas::getVpnConnectionDeviceSampleConfigurationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VPN_CONNECTION_ID = $m[0];
        self::$SCHEMA_VPN_CONNECTION_DEVICE_TYPE_ID = $m[1];
        self::$SCHEMA_INTERNET_KEY_EXCHANGE_VERSION = $m[2];
        self::$SCHEMA_SAMPLE_TYPE = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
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
        if (isset($this->vpnConnectionDeviceTypeId)) {
            $serializer->serializeString(self::$SCHEMA_VPN_CONNECTION_DEVICE_TYPE_ID, $this->vpnConnectionDeviceTypeId, 1);
        }
        if (isset($this->internetKeyExchangeVersion)) {
            $serializer->serializeString(self::$SCHEMA_INTERNET_KEY_EXCHANGE_VERSION, $this->internetKeyExchangeVersion, 2);
        }
        if (isset($this->sampleType)) {
            $serializer->serializeString(self::$SCHEMA_SAMPLE_TYPE, $this->sampleType, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vpnConnectionId,
            1 => $this->vpnConnectionDeviceTypeId,
            2 => $this->internetKeyExchangeVersion,
            3 => $this->sampleType,
            4 => $this->dryRun,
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
            $this->vpnConnectionDeviceTypeId,
            $this->internetKeyExchangeVersion,
            $this->sampleType,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
