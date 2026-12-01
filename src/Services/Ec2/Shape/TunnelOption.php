<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * The VPN tunnel options.
 */
final class TunnelOption implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TunnelOption';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OUTSIDE_IP_ADDRESS;
    private static Schema $SCHEMA_TUNNEL_INSIDE_CIDR;
    private static Schema $SCHEMA_TUNNEL_INSIDE_IPV6_CIDR;
    private static Schema $SCHEMA_PRE_SHARED_KEY;
    private static Schema $SCHEMA_PHASE1_LIFETIME_SECONDS;
    private static Schema $SCHEMA_PHASE2_LIFETIME_SECONDS;
    private static Schema $SCHEMA_REKEY_MARGIN_TIME_SECONDS;
    private static Schema $SCHEMA_REKEY_FUZZ_PERCENTAGE;
    private static Schema $SCHEMA_REPLAY_WINDOW_SIZE;
    private static Schema $SCHEMA_DPD_TIMEOUT_SECONDS;
    private static Schema $SCHEMA_DPD_TIMEOUT_ACTION;
    private static Schema $SCHEMA_PHASE1_ENCRYPTION_ALGORITHMS;
    private static Schema $SCHEMA_PHASE2_ENCRYPTION_ALGORITHMS;
    private static Schema $SCHEMA_PHASE1_INTEGRITY_ALGORITHMS;
    private static Schema $SCHEMA_PHASE2_INTEGRITY_ALGORITHMS;
    private static Schema $SCHEMA_PHASE1_DH_GROUP_NUMBERS;
    private static Schema $SCHEMA_PHASE2_DH_GROUP_NUMBERS;
    private static Schema $SCHEMA_IKE_VERSIONS;
    private static Schema $SCHEMA_STARTUP_ACTION;
    private static Schema $SCHEMA_LOG_OPTIONS;
    private static Schema $SCHEMA_ENABLE_TUNNEL_LIFECYCLE_CONTROL;
    private static Schema $SCHEMA_PHASE1_ADDITIONAL_KEY_EXCHANGES;
    private static Schema $SCHEMA_PHASE2_ADDITIONAL_KEY_EXCHANGES;

    /**
     * @param ?string $outsideIpAddress The external IP address of the VPN tunnel.
     * @param ?string $tunnelInsideCidr The range of inside IPv4 addresses for the tunnel.
     * @param ?string $tunnelInsideIpv6Cidr The range of inside IPv6 addresses for the tunnel.
     * @param ?string $preSharedKey The pre-shared key (PSK) to establish initial authentication between the virtual private
     *        gateway and the customer gateway.
     * @param ?int $phase1LifetimeSeconds The lifetime for phase 1 of the IKE negotiation, in seconds.
     * @param ?int $phase2LifetimeSeconds The lifetime for phase 2 of the IKE negotiation, in seconds.
     * @param ?int $rekeyMarginTimeSeconds The margin time, in seconds, before the phase 2 lifetime expires, during which
     *        the Amazon Web Services side of the VPN connection performs an IKE rekey.
     * @param ?int $rekeyFuzzPercentage The percentage of the rekey window determined by RekeyMarginTimeSeconds during which
     *        the rekey time is randomly selected.
     * @param ?int $replayWindowSize The number of packets in an IKE replay window.
     * @param ?int $dpdTimeoutSeconds The number of seconds after which a DPD timeout occurs.
     * @param ?string $dpdTimeoutAction The action to take after a DPD timeout occurs.
     * @param list<\Aws\Services\Ec2\Shape\Phase1EncryptionAlgorithmsListValue>|null $phase1EncryptionAlgorithms
     * @param list<\Aws\Services\Ec2\Shape\Phase2EncryptionAlgorithmsListValue>|null $phase2EncryptionAlgorithms
     * @param list<\Aws\Services\Ec2\Shape\Phase1IntegrityAlgorithmsListValue>|null $phase1IntegrityAlgorithms
     * @param list<\Aws\Services\Ec2\Shape\Phase2IntegrityAlgorithmsListValue>|null $phase2IntegrityAlgorithms
     * @param list<\Aws\Services\Ec2\Shape\Phase1DHGroupNumbersListValue>|null $phase1DHGroupNumbers
     * @param list<\Aws\Services\Ec2\Shape\Phase2DHGroupNumbersListValue>|null $phase2DHGroupNumbers
     * @param list<\Aws\Services\Ec2\Shape\IKEVersionsListValue>|null $ikeVersions
     * @param ?string $startupAction The action to take when the establishing the VPN tunnels for a VPN connection.
     * @param ?VpnTunnelLogOptions $logOptions Options for logging VPN tunnel activity.
     * @param ?bool $enableTunnelLifecycleControl Status of tunnel endpoint lifecycle control feature.
     * @param list<\Aws\Services\Ec2\Shape\VpnAdditionalKeyExchange>|null $phase1AdditionalKeyExchanges
     * @param list<\Aws\Services\Ec2\Shape\VpnAdditionalKeyExchange>|null $phase2AdditionalKeyExchanges
     */
    public function __construct(
        public readonly ?string $outsideIpAddress = null,
        public readonly ?string $tunnelInsideCidr = null,
        public readonly ?string $tunnelInsideIpv6Cidr = null,
        /** @sensitive */
        public readonly ?string $preSharedKey = null,
        public readonly ?int $phase1LifetimeSeconds = null,
        public readonly ?int $phase2LifetimeSeconds = null,
        public readonly ?int $rekeyMarginTimeSeconds = null,
        public readonly ?int $rekeyFuzzPercentage = null,
        public readonly ?int $replayWindowSize = null,
        public readonly ?int $dpdTimeoutSeconds = null,
        public readonly ?string $dpdTimeoutAction = null,
        public readonly ?array $phase1EncryptionAlgorithms = null,
        public readonly ?array $phase2EncryptionAlgorithms = null,
        public readonly ?array $phase1IntegrityAlgorithms = null,
        public readonly ?array $phase2IntegrityAlgorithms = null,
        public readonly ?array $phase1DHGroupNumbers = null,
        public readonly ?array $phase2DHGroupNumbers = null,
        public readonly ?array $ikeVersions = null,
        public readonly ?string $startupAction = null,
        public readonly ?VpnTunnelLogOptions $logOptions = null,
        public readonly ?bool $enableTunnelLifecycleControl = null,
        public readonly ?array $phase1AdditionalKeyExchanges = null,
        public readonly ?array $phase2AdditionalKeyExchanges = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::tunnelOption();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OUTSIDE_IP_ADDRESS = $m[0];
        self::$SCHEMA_TUNNEL_INSIDE_CIDR = $m[1];
        self::$SCHEMA_TUNNEL_INSIDE_IPV6_CIDR = $m[2];
        self::$SCHEMA_PRE_SHARED_KEY = $m[3];
        self::$SCHEMA_PHASE1_LIFETIME_SECONDS = $m[4];
        self::$SCHEMA_PHASE2_LIFETIME_SECONDS = $m[5];
        self::$SCHEMA_REKEY_MARGIN_TIME_SECONDS = $m[6];
        self::$SCHEMA_REKEY_FUZZ_PERCENTAGE = $m[7];
        self::$SCHEMA_REPLAY_WINDOW_SIZE = $m[8];
        self::$SCHEMA_DPD_TIMEOUT_SECONDS = $m[9];
        self::$SCHEMA_DPD_TIMEOUT_ACTION = $m[10];
        self::$SCHEMA_PHASE1_ENCRYPTION_ALGORITHMS = $m[11];
        self::$SCHEMA_PHASE2_ENCRYPTION_ALGORITHMS = $m[12];
        self::$SCHEMA_PHASE1_INTEGRITY_ALGORITHMS = $m[13];
        self::$SCHEMA_PHASE2_INTEGRITY_ALGORITHMS = $m[14];
        self::$SCHEMA_PHASE1_DH_GROUP_NUMBERS = $m[15];
        self::$SCHEMA_PHASE2_DH_GROUP_NUMBERS = $m[16];
        self::$SCHEMA_IKE_VERSIONS = $m[17];
        self::$SCHEMA_STARTUP_ACTION = $m[18];
        self::$SCHEMA_LOG_OPTIONS = $m[19];
        self::$SCHEMA_ENABLE_TUNNEL_LIFECYCLE_CONTROL = $m[20];
        self::$SCHEMA_PHASE1_ADDITIONAL_KEY_EXCHANGES = $m[21];
        self::$SCHEMA_PHASE2_ADDITIONAL_KEY_EXCHANGES = $m[22];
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
        if (isset($this->outsideIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_OUTSIDE_IP_ADDRESS, $this->outsideIpAddress, 0);
        }
        if (isset($this->tunnelInsideCidr)) {
            $serializer->serializeString(self::$SCHEMA_TUNNEL_INSIDE_CIDR, $this->tunnelInsideCidr, 1);
        }
        if (isset($this->tunnelInsideIpv6Cidr)) {
            $serializer->serializeString(self::$SCHEMA_TUNNEL_INSIDE_IPV6_CIDR, $this->tunnelInsideIpv6Cidr, 2);
        }
        if (isset($this->preSharedKey)) {
            $serializer->serializeString(self::$SCHEMA_PRE_SHARED_KEY, $this->preSharedKey, 3);
        }
        if (isset($this->phase1LifetimeSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_PHASE1_LIFETIME_SECONDS, $this->phase1LifetimeSeconds, 4);
        }
        if (isset($this->phase2LifetimeSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_PHASE2_LIFETIME_SECONDS, $this->phase2LifetimeSeconds, 5);
        }
        if (isset($this->rekeyMarginTimeSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_REKEY_MARGIN_TIME_SECONDS, $this->rekeyMarginTimeSeconds, 6);
        }
        if (isset($this->rekeyFuzzPercentage)) {
            $serializer->serializeInteger(self::$SCHEMA_REKEY_FUZZ_PERCENTAGE, $this->rekeyFuzzPercentage, 7);
        }
        if (isset($this->replayWindowSize)) {
            $serializer->serializeInteger(self::$SCHEMA_REPLAY_WINDOW_SIZE, $this->replayWindowSize, 8);
        }
        if (isset($this->dpdTimeoutSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_DPD_TIMEOUT_SECONDS, $this->dpdTimeoutSeconds, 9);
        }
        if (isset($this->dpdTimeoutAction)) {
            $serializer->serializeString(self::$SCHEMA_DPD_TIMEOUT_ACTION, $this->dpdTimeoutAction, 10);
        }
        if (isset($this->phase1EncryptionAlgorithms)) {
            $serializer->serializeList(self::$SCHEMA_PHASE1_ENCRYPTION_ALGORITHMS, $this->phase1EncryptionAlgorithms, 11);
        }
        if (isset($this->phase2EncryptionAlgorithms)) {
            $serializer->serializeList(self::$SCHEMA_PHASE2_ENCRYPTION_ALGORITHMS, $this->phase2EncryptionAlgorithms, 12);
        }
        if (isset($this->phase1IntegrityAlgorithms)) {
            $serializer->serializeList(self::$SCHEMA_PHASE1_INTEGRITY_ALGORITHMS, $this->phase1IntegrityAlgorithms, 13);
        }
        if (isset($this->phase2IntegrityAlgorithms)) {
            $serializer->serializeList(self::$SCHEMA_PHASE2_INTEGRITY_ALGORITHMS, $this->phase2IntegrityAlgorithms, 14);
        }
        if (isset($this->phase1DHGroupNumbers)) {
            $serializer->serializeList(self::$SCHEMA_PHASE1_DH_GROUP_NUMBERS, $this->phase1DHGroupNumbers, 15);
        }
        if (isset($this->phase2DHGroupNumbers)) {
            $serializer->serializeList(self::$SCHEMA_PHASE2_DH_GROUP_NUMBERS, $this->phase2DHGroupNumbers, 16);
        }
        if (isset($this->ikeVersions)) {
            $serializer->serializeList(self::$SCHEMA_IKE_VERSIONS, $this->ikeVersions, 17);
        }
        if (isset($this->startupAction)) {
            $serializer->serializeString(self::$SCHEMA_STARTUP_ACTION, $this->startupAction, 18);
        }
        if (isset($this->logOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_LOG_OPTIONS, $this->logOptions, 19);
        }
        if (isset($this->enableTunnelLifecycleControl)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENABLE_TUNNEL_LIFECYCLE_CONTROL, $this->enableTunnelLifecycleControl, 20);
        }
        if (isset($this->phase1AdditionalKeyExchanges)) {
            $serializer->serializeList(self::$SCHEMA_PHASE1_ADDITIONAL_KEY_EXCHANGES, $this->phase1AdditionalKeyExchanges, 21);
        }
        if (isset($this->phase2AdditionalKeyExchanges)) {
            $serializer->serializeList(self::$SCHEMA_PHASE2_ADDITIONAL_KEY_EXCHANGES, $this->phase2AdditionalKeyExchanges, 22);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->outsideIpAddress,
            1 => $this->tunnelInsideCidr,
            2 => $this->tunnelInsideIpv6Cidr,
            3 => $this->preSharedKey,
            4 => $this->phase1LifetimeSeconds,
            5 => $this->phase2LifetimeSeconds,
            6 => $this->rekeyMarginTimeSeconds,
            7 => $this->rekeyFuzzPercentage,
            8 => $this->replayWindowSize,
            9 => $this->dpdTimeoutSeconds,
            10 => $this->dpdTimeoutAction,
            11 => $this->phase1EncryptionAlgorithms,
            12 => $this->phase2EncryptionAlgorithms,
            13 => $this->phase1IntegrityAlgorithms,
            14 => $this->phase2IntegrityAlgorithms,
            15 => $this->phase1DHGroupNumbers,
            16 => $this->phase2DHGroupNumbers,
            17 => $this->ikeVersions,
            18 => $this->startupAction,
            19 => $this->logOptions,
            20 => $this->enableTunnelLifecycleControl,
            21 => $this->phase1AdditionalKeyExchanges,
            22 => $this->phase2AdditionalKeyExchanges,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->outsideIpAddress,
            $this->tunnelInsideCidr,
            $this->tunnelInsideIpv6Cidr,
            $this->preSharedKey,
            $this->phase1LifetimeSeconds,
            $this->phase2LifetimeSeconds,
            $this->rekeyMarginTimeSeconds,
            $this->rekeyFuzzPercentage,
            $this->replayWindowSize,
            $this->dpdTimeoutSeconds,
            $this->dpdTimeoutAction,
            $this->phase1EncryptionAlgorithms,
            $this->phase2EncryptionAlgorithms,
            $this->phase1IntegrityAlgorithms,
            $this->phase2IntegrityAlgorithms,
            $this->phase1DHGroupNumbers,
            $this->phase2DHGroupNumbers,
            $this->ikeVersions,
            $this->startupAction,
            $this->logOptions,
            $this->enableTunnelLifecycleControl,
            $this->phase1AdditionalKeyExchanges,
            $this->phase2AdditionalKeyExchanges
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
