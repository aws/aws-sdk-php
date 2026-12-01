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
 * Contains information about the current security configuration of an active VPN tunnel.
 */
final class ActiveVpnTunnelStatus implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ActiveVpnTunnelStatus';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PHASE1_ENCRYPTION_ALGORITHM;
    private static Schema $SCHEMA_PHASE2_ENCRYPTION_ALGORITHM;
    private static Schema $SCHEMA_PHASE1_INTEGRITY_ALGORITHM;
    private static Schema $SCHEMA_PHASE2_INTEGRITY_ALGORITHM;
    private static Schema $SCHEMA_PHASE1_DH_GROUP;
    private static Schema $SCHEMA_PHASE2_DH_GROUP;
    private static Schema $SCHEMA_IKE_VERSION;
    private static Schema $SCHEMA_PROVISIONING_STATUS;
    private static Schema $SCHEMA_PROVISIONING_STATUS_REASON;
    private static Schema $SCHEMA_PHASE1_ADDITIONAL_KEY_EXCHANGES;
    private static Schema $SCHEMA_PHASE2_ADDITIONAL_KEY_EXCHANGES;

    public readonly ?VpnTunnelProvisioningStatus $provisioningStatus;

    /**
     * @param ?string $phase1EncryptionAlgorithm The encryption algorithm negotiated in Phase 1 IKE negotiations.
     * @param ?string $phase2EncryptionAlgorithm The encryption algorithm negotiated in Phase 2 IKE negotiations.
     * @param ?string $phase1IntegrityAlgorithm The integrity algorithm negotiated in Phase 1 IKE negotiations.
     * @param ?string $phase2IntegrityAlgorithm The integrity algorithm negotiated in Phase 2 IKE negotiations.
     * @param ?int $phase1DHGroup The Diffie-Hellman group number being used in Phase 1 IKE negotiations.
     * @param ?int $phase2DHGroup The Diffie-Hellman group number being used in Phase 2 IKE negotiations.
     * @param ?string $ikeVersion The version of the Internet Key Exchange (IKE) protocol being used.
     * @param ?VpnTunnelProvisioningStatus $provisioningStatus The current provisioning status of the VPN tunnel.
     * @param ?string $provisioningStatusReason The reason for the current provisioning status.
     * @param list<\Aws\Services\Ec2\Shape\ActiveVpnTunnelAdditionalKeyExchange>|null $phase1AdditionalKeyExchanges
     * @param list<\Aws\Services\Ec2\Shape\ActiveVpnTunnelAdditionalKeyExchange>|null $phase2AdditionalKeyExchanges
     */
    public function __construct(
        public readonly ?string $phase1EncryptionAlgorithm = null,
        public readonly ?string $phase2EncryptionAlgorithm = null,
        public readonly ?string $phase1IntegrityAlgorithm = null,
        public readonly ?string $phase2IntegrityAlgorithm = null,
        public readonly ?int $phase1DHGroup = null,
        public readonly ?int $phase2DHGroup = null,
        public readonly ?string $ikeVersion = null,
        VpnTunnelProvisioningStatus|string|null $provisioningStatus = null,
        public readonly ?string $provisioningStatusReason = null,
        public readonly ?array $phase1AdditionalKeyExchanges = null,
        public readonly ?array $phase2AdditionalKeyExchanges = null
    ) {
        $this->provisioningStatus = $provisioningStatus === null || $provisioningStatus instanceof VpnTunnelProvisioningStatus ? $provisioningStatus : VpnTunnelProvisioningStatus::fromValue($provisioningStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::activeVpnTunnelStatus();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PHASE1_ENCRYPTION_ALGORITHM = $m[0];
        self::$SCHEMA_PHASE2_ENCRYPTION_ALGORITHM = $m[1];
        self::$SCHEMA_PHASE1_INTEGRITY_ALGORITHM = $m[2];
        self::$SCHEMA_PHASE2_INTEGRITY_ALGORITHM = $m[3];
        self::$SCHEMA_PHASE1_DH_GROUP = $m[4];
        self::$SCHEMA_PHASE2_DH_GROUP = $m[5];
        self::$SCHEMA_IKE_VERSION = $m[6];
        self::$SCHEMA_PROVISIONING_STATUS = $m[7];
        self::$SCHEMA_PROVISIONING_STATUS_REASON = $m[8];
        self::$SCHEMA_PHASE1_ADDITIONAL_KEY_EXCHANGES = $m[9];
        self::$SCHEMA_PHASE2_ADDITIONAL_KEY_EXCHANGES = $m[10];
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
        if (isset($this->phase1EncryptionAlgorithm)) {
            $serializer->serializeString(self::$SCHEMA_PHASE1_ENCRYPTION_ALGORITHM, $this->phase1EncryptionAlgorithm, 0);
        }
        if (isset($this->phase2EncryptionAlgorithm)) {
            $serializer->serializeString(self::$SCHEMA_PHASE2_ENCRYPTION_ALGORITHM, $this->phase2EncryptionAlgorithm, 1);
        }
        if (isset($this->phase1IntegrityAlgorithm)) {
            $serializer->serializeString(self::$SCHEMA_PHASE1_INTEGRITY_ALGORITHM, $this->phase1IntegrityAlgorithm, 2);
        }
        if (isset($this->phase2IntegrityAlgorithm)) {
            $serializer->serializeString(self::$SCHEMA_PHASE2_INTEGRITY_ALGORITHM, $this->phase2IntegrityAlgorithm, 3);
        }
        if (isset($this->phase1DHGroup)) {
            $serializer->serializeInteger(self::$SCHEMA_PHASE1_DH_GROUP, $this->phase1DHGroup, 4);
        }
        if (isset($this->phase2DHGroup)) {
            $serializer->serializeInteger(self::$SCHEMA_PHASE2_DH_GROUP, $this->phase2DHGroup, 5);
        }
        if (isset($this->ikeVersion)) {
            $serializer->serializeString(self::$SCHEMA_IKE_VERSION, $this->ikeVersion, 6);
        }
        if (isset($this->provisioningStatus)) {
            $serializer->serializeString(self::$SCHEMA_PROVISIONING_STATUS, $this->provisioningStatus->value, 7);
        }
        if (isset($this->provisioningStatusReason)) {
            $serializer->serializeString(self::$SCHEMA_PROVISIONING_STATUS_REASON, $this->provisioningStatusReason, 8);
        }
        if (isset($this->phase1AdditionalKeyExchanges)) {
            $serializer->serializeList(self::$SCHEMA_PHASE1_ADDITIONAL_KEY_EXCHANGES, $this->phase1AdditionalKeyExchanges, 9);
        }
        if (isset($this->phase2AdditionalKeyExchanges)) {
            $serializer->serializeList(self::$SCHEMA_PHASE2_ADDITIONAL_KEY_EXCHANGES, $this->phase2AdditionalKeyExchanges, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->phase1EncryptionAlgorithm,
            1 => $this->phase2EncryptionAlgorithm,
            2 => $this->phase1IntegrityAlgorithm,
            3 => $this->phase2IntegrityAlgorithm,
            4 => $this->phase1DHGroup,
            5 => $this->phase2DHGroup,
            6 => $this->ikeVersion,
            7 => $this->provisioningStatus,
            8 => $this->provisioningStatusReason,
            9 => $this->phase1AdditionalKeyExchanges,
            10 => $this->phase2AdditionalKeyExchanges,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->phase1EncryptionAlgorithm,
            $this->phase2EncryptionAlgorithm,
            $this->phase1IntegrityAlgorithm,
            $this->phase2IntegrityAlgorithm,
            $this->phase1DHGroup,
            $this->phase2DHGroup,
            $this->ikeVersion,
            $this->provisioningStatus,
            $this->provisioningStatusReason,
            $this->phase1AdditionalKeyExchanges,
            $this->phase2AdditionalKeyExchanges
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
