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
 * The Amazon Web Services Site-to-Site VPN tunnel options to modify.
 *
 * @sensitive Contains sensitive data. Do not log.
 */
final class ModifyVpnTunnelOptionsSpecification implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVpnTunnelOptionsSpecification';

    private static Schema $SCHEMA;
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
     * @param ?string $tunnelInsideCidr The range of inside IPv4 addresses for the tunnel. Any specified CIDR blocks must be
     *        unique across all VPN connections that use the same virtual private gateway. Constraints: A size /30 CIDR
     * block from
     *        the 169.254.0.0/16 range. The following CIDR blocks are reserved and cannot be used: 169.254.0.0/30
     * 169.254.1.0/30
     *        169.254.2.0/30 169.254.3.0/30 169.254.4.0/30 169.254.5.0/30 169.254.169.252/30
     * @param ?string $tunnelInsideIpv6Cidr The range of inside IPv6 addresses for the tunnel. Any specified CIDR blocks
     *        must be unique across all VPN connections that use the same transit gateway. Constraints: A size /126 CIDR
     * block from
     *        the local fd00::/8 range.
     * @param ?string $preSharedKey The pre-shared key (PSK) to establish initial authentication between the virtual private
     *        gateway and the customer gateway. Constraints: Allowed characters are alphanumeric characters, periods (.),
     * and
     *        underscores (_). Must be between 8 and 64 characters in length and cannot start with zero (0).
     * @param ?int $phase1LifetimeSeconds The lifetime for phase 1 of the IKE negotiation, in seconds. Constraints: A value
     *        between 900 and 28,800. Default: 28800
     * @param ?int $phase2LifetimeSeconds The lifetime for phase 2 of the IKE negotiation, in seconds. Constraints: A value
     *        between 900 and 3,600. The value must be less than the value for Phase1LifetimeSeconds. Default: 3600
     * @param ?int $rekeyMarginTimeSeconds The margin time, in seconds, before the phase 2 lifetime expires, during which
     *        the Amazon Web Services side of the VPN connection performs an IKE rekey. The exact time of the rekey is
     * randomly
     *        selected based on the value for RekeyFuzzPercentage. Constraints: A value between 60 and half of
     *        Phase2LifetimeSeconds. Default: 270
     * @param ?int $rekeyFuzzPercentage The percentage of the rekey window (determined by RekeyMarginTimeSeconds) during
     *        which the rekey time is randomly selected. Constraints: A value between 0 and 100. Default: 100
     * @param ?int $replayWindowSize The number of packets in an IKE replay window. Constraints: A value between 64 and
     *        2048. Default: 1024
     * @param ?int $dPDTimeoutSeconds The number of seconds after which a DPD timeout occurs. A DPD timeout of 40 seconds
     *        means that the VPN endpoint will consider the peer dead 30 seconds after the first failed keep-alive.
     * Constraints: A
     *        value greater than or equal to 30. Default: 40
     * @param ?string $dPDTimeoutAction The action to take after DPD timeout occurs. Specify restart to restart the IKE
     *        initiation. Specify clear to end the IKE session. Valid Values: clear | none | restart Default: clear
     * @param list<\Aws\Services\Ec2\Shape\Phase1EncryptionAlgorithmsRequestListValue>|null $phase1EncryptionAlgorithms
     * @param list<\Aws\Services\Ec2\Shape\Phase2EncryptionAlgorithmsRequestListValue>|null $phase2EncryptionAlgorithms
     * @param list<\Aws\Services\Ec2\Shape\Phase1IntegrityAlgorithmsRequestListValue>|null $phase1IntegrityAlgorithms
     * @param list<\Aws\Services\Ec2\Shape\Phase2IntegrityAlgorithmsRequestListValue>|null $phase2IntegrityAlgorithms
     * @param list<\Aws\Services\Ec2\Shape\Phase1DHGroupNumbersRequestListValue>|null $phase1DHGroupNumbers
     * @param list<\Aws\Services\Ec2\Shape\Phase2DHGroupNumbersRequestListValue>|null $phase2DHGroupNumbers
     * @param list<\Aws\Services\Ec2\Shape\IKEVersionsRequestListValue>|null $iKEVersions
     * @param ?string $startupAction The action to take when the establishing the tunnel for the VPN connection. By default,
     *        your customer gateway device must initiate the IKE negotiation and bring up the tunnel. Specify start for
     * Amazon Web
     *        Services to initiate the IKE negotiation. Valid Values: add | start Default: add
     * @param ?VpnTunnelLogOptionsSpecification $logOptions Options for logging VPN tunnel activity.
     * @param ?bool $enableTunnelLifecycleControl Turn on or off tunnel endpoint lifecycle control feature.
     * @param list<\Aws\Services\Ec2\Shape\VpnAdditionalKeyExchangeRequest>|null $phase1AdditionalKeyExchanges
     * @param list<\Aws\Services\Ec2\Shape\VpnAdditionalKeyExchangeRequest>|null $phase2AdditionalKeyExchanges
     */
    public function __construct(
        public readonly ?string $tunnelInsideCidr = null,
        public readonly ?string $tunnelInsideIpv6Cidr = null,
        /** @sensitive */
        public readonly ?string $preSharedKey = null,
        public readonly ?int $phase1LifetimeSeconds = null,
        public readonly ?int $phase2LifetimeSeconds = null,
        public readonly ?int $rekeyMarginTimeSeconds = null,
        public readonly ?int $rekeyFuzzPercentage = null,
        public readonly ?int $replayWindowSize = null,
        public readonly ?int $dPDTimeoutSeconds = null,
        public readonly ?string $dPDTimeoutAction = null,
        public readonly ?array $phase1EncryptionAlgorithms = null,
        public readonly ?array $phase2EncryptionAlgorithms = null,
        public readonly ?array $phase1IntegrityAlgorithms = null,
        public readonly ?array $phase2IntegrityAlgorithms = null,
        public readonly ?array $phase1DHGroupNumbers = null,
        public readonly ?array $phase2DHGroupNumbers = null,
        public readonly ?array $iKEVersions = null,
        public readonly ?string $startupAction = null,
        public readonly ?VpnTunnelLogOptionsSpecification $logOptions = null,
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
        $s = Schemas::modifyVpnTunnelOptionsSpecification();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TUNNEL_INSIDE_CIDR = $m[0];
        self::$SCHEMA_TUNNEL_INSIDE_IPV6_CIDR = $m[1];
        self::$SCHEMA_PRE_SHARED_KEY = $m[2];
        self::$SCHEMA_PHASE1_LIFETIME_SECONDS = $m[3];
        self::$SCHEMA_PHASE2_LIFETIME_SECONDS = $m[4];
        self::$SCHEMA_REKEY_MARGIN_TIME_SECONDS = $m[5];
        self::$SCHEMA_REKEY_FUZZ_PERCENTAGE = $m[6];
        self::$SCHEMA_REPLAY_WINDOW_SIZE = $m[7];
        self::$SCHEMA_DPD_TIMEOUT_SECONDS = $m[8];
        self::$SCHEMA_DPD_TIMEOUT_ACTION = $m[9];
        self::$SCHEMA_PHASE1_ENCRYPTION_ALGORITHMS = $m[10];
        self::$SCHEMA_PHASE2_ENCRYPTION_ALGORITHMS = $m[11];
        self::$SCHEMA_PHASE1_INTEGRITY_ALGORITHMS = $m[12];
        self::$SCHEMA_PHASE2_INTEGRITY_ALGORITHMS = $m[13];
        self::$SCHEMA_PHASE1_DH_GROUP_NUMBERS = $m[14];
        self::$SCHEMA_PHASE2_DH_GROUP_NUMBERS = $m[15];
        self::$SCHEMA_IKE_VERSIONS = $m[16];
        self::$SCHEMA_STARTUP_ACTION = $m[17];
        self::$SCHEMA_LOG_OPTIONS = $m[18];
        self::$SCHEMA_ENABLE_TUNNEL_LIFECYCLE_CONTROL = $m[19];
        self::$SCHEMA_PHASE1_ADDITIONAL_KEY_EXCHANGES = $m[20];
        self::$SCHEMA_PHASE2_ADDITIONAL_KEY_EXCHANGES = $m[21];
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
        if (isset($this->tunnelInsideCidr)) {
            $serializer->serializeString(self::$SCHEMA_TUNNEL_INSIDE_CIDR, $this->tunnelInsideCidr, 0);
        }
        if (isset($this->tunnelInsideIpv6Cidr)) {
            $serializer->serializeString(self::$SCHEMA_TUNNEL_INSIDE_IPV6_CIDR, $this->tunnelInsideIpv6Cidr, 1);
        }
        if (isset($this->preSharedKey)) {
            $serializer->serializeString(self::$SCHEMA_PRE_SHARED_KEY, $this->preSharedKey, 2);
        }
        if (isset($this->phase1LifetimeSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_PHASE1_LIFETIME_SECONDS, $this->phase1LifetimeSeconds, 3);
        }
        if (isset($this->phase2LifetimeSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_PHASE2_LIFETIME_SECONDS, $this->phase2LifetimeSeconds, 4);
        }
        if (isset($this->rekeyMarginTimeSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_REKEY_MARGIN_TIME_SECONDS, $this->rekeyMarginTimeSeconds, 5);
        }
        if (isset($this->rekeyFuzzPercentage)) {
            $serializer->serializeInteger(self::$SCHEMA_REKEY_FUZZ_PERCENTAGE, $this->rekeyFuzzPercentage, 6);
        }
        if (isset($this->replayWindowSize)) {
            $serializer->serializeInteger(self::$SCHEMA_REPLAY_WINDOW_SIZE, $this->replayWindowSize, 7);
        }
        if (isset($this->dPDTimeoutSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_DPD_TIMEOUT_SECONDS, $this->dPDTimeoutSeconds, 8);
        }
        if (isset($this->dPDTimeoutAction)) {
            $serializer->serializeString(self::$SCHEMA_DPD_TIMEOUT_ACTION, $this->dPDTimeoutAction, 9);
        }
        if (isset($this->phase1EncryptionAlgorithms)) {
            $serializer->serializeList(self::$SCHEMA_PHASE1_ENCRYPTION_ALGORITHMS, $this->phase1EncryptionAlgorithms, 10);
        }
        if (isset($this->phase2EncryptionAlgorithms)) {
            $serializer->serializeList(self::$SCHEMA_PHASE2_ENCRYPTION_ALGORITHMS, $this->phase2EncryptionAlgorithms, 11);
        }
        if (isset($this->phase1IntegrityAlgorithms)) {
            $serializer->serializeList(self::$SCHEMA_PHASE1_INTEGRITY_ALGORITHMS, $this->phase1IntegrityAlgorithms, 12);
        }
        if (isset($this->phase2IntegrityAlgorithms)) {
            $serializer->serializeList(self::$SCHEMA_PHASE2_INTEGRITY_ALGORITHMS, $this->phase2IntegrityAlgorithms, 13);
        }
        if (isset($this->phase1DHGroupNumbers)) {
            $serializer->serializeList(self::$SCHEMA_PHASE1_DH_GROUP_NUMBERS, $this->phase1DHGroupNumbers, 14);
        }
        if (isset($this->phase2DHGroupNumbers)) {
            $serializer->serializeList(self::$SCHEMA_PHASE2_DH_GROUP_NUMBERS, $this->phase2DHGroupNumbers, 15);
        }
        if (isset($this->iKEVersions)) {
            $serializer->serializeList(self::$SCHEMA_IKE_VERSIONS, $this->iKEVersions, 16);
        }
        if (isset($this->startupAction)) {
            $serializer->serializeString(self::$SCHEMA_STARTUP_ACTION, $this->startupAction, 17);
        }
        if (isset($this->logOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_LOG_OPTIONS, $this->logOptions, 18);
        }
        if (isset($this->enableTunnelLifecycleControl)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENABLE_TUNNEL_LIFECYCLE_CONTROL, $this->enableTunnelLifecycleControl, 19);
        }
        if (isset($this->phase1AdditionalKeyExchanges)) {
            $serializer->serializeList(self::$SCHEMA_PHASE1_ADDITIONAL_KEY_EXCHANGES, $this->phase1AdditionalKeyExchanges, 20);
        }
        if (isset($this->phase2AdditionalKeyExchanges)) {
            $serializer->serializeList(self::$SCHEMA_PHASE2_ADDITIONAL_KEY_EXCHANGES, $this->phase2AdditionalKeyExchanges, 21);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->tunnelInsideCidr,
            1 => $this->tunnelInsideIpv6Cidr,
            2 => $this->preSharedKey,
            3 => $this->phase1LifetimeSeconds,
            4 => $this->phase2LifetimeSeconds,
            5 => $this->rekeyMarginTimeSeconds,
            6 => $this->rekeyFuzzPercentage,
            7 => $this->replayWindowSize,
            8 => $this->dPDTimeoutSeconds,
            9 => $this->dPDTimeoutAction,
            10 => $this->phase1EncryptionAlgorithms,
            11 => $this->phase2EncryptionAlgorithms,
            12 => $this->phase1IntegrityAlgorithms,
            13 => $this->phase2IntegrityAlgorithms,
            14 => $this->phase1DHGroupNumbers,
            15 => $this->phase2DHGroupNumbers,
            16 => $this->iKEVersions,
            17 => $this->startupAction,
            18 => $this->logOptions,
            19 => $this->enableTunnelLifecycleControl,
            20 => $this->phase1AdditionalKeyExchanges,
            21 => $this->phase2AdditionalKeyExchanges,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->tunnelInsideCidr,
            $this->tunnelInsideIpv6Cidr,
            $this->preSharedKey,
            $this->phase1LifetimeSeconds,
            $this->phase2LifetimeSeconds,
            $this->rekeyMarginTimeSeconds,
            $this->rekeyFuzzPercentage,
            $this->replayWindowSize,
            $this->dPDTimeoutSeconds,
            $this->dPDTimeoutAction,
            $this->phase1EncryptionAlgorithms,
            $this->phase2EncryptionAlgorithms,
            $this->phase1IntegrityAlgorithms,
            $this->phase2IntegrityAlgorithms,
            $this->phase1DHGroupNumbers,
            $this->phase2DHGroupNumbers,
            $this->iKEVersions,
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
