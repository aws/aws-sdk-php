<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the read-only form of one X.509 outbound signer, as reported in the X509 member of a
 * WorkloadIdentityOutboundSigners object. The times and the status say the same thing two ways. The times are
 * authoritative, so you can always reconstruct the state by comparing them to the current time. Status is IAM's own
 * reading of those times, so the common question of whether a signer is signing does not require the arithmetic.
 */
final class WorkloadIdentityX509OutboundSignerDetail implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#WorkloadIdentityX509OutboundSignerDetail';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONFIGURATION;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_START_SIGNING_TIME;
    private static Schema $SCHEMA_END_SIGNING_TIME;
    private static Schema $SCHEMA_DISCOVERY_EXPIRATION_TIME;

    public readonly ?workloadIdentityOutboundSignerStatusType $status;

    /**
     * @param ?WorkloadIdentityPrivateCa $configuration The certificate authority that you attached, read back.
     * @param ?workloadIdentityOutboundSignerStatusType $status The signer's status, which IAM derives from the signer's
     *        times rather than storing. For what each value means, see WorkloadIdentityOutboundSignerSummary.
     * @param ?float $startSigningTime The date and time, in ISO 8601 date-time format, when the signer begins or began
     *        signing.
     * @param ?float $endSigningTime The date and time, in ISO 8601 date-time format, when the signer stops or stopped
     *        signing. Absent while the signer has no scheduled end, which is the steady state. It is set once a rotation, a
     *        disable or a delete takes the signer out of service.
     * @param ?float $discoveryExpirationTime The date and time, in ISO 8601 date-time format, when the signer's trust
     *        material stops being published. Absent while the trust material stays published. Once set, it is later than
     *        EndSigningTime, because the trust material outlives the signing window so that credentials the signer already
     * issued
     *        keep verifying until they expire.
     */
    public function __construct(
        public readonly ?WorkloadIdentityPrivateCa $configuration = null,
        workloadIdentityOutboundSignerStatusType|string|null $status = null,
        public readonly ?float $startSigningTime = null,
        public readonly ?float $endSigningTime = null,
        public readonly ?float $discoveryExpirationTime = null
    ) {
        $this->status = $status === null || $status instanceof workloadIdentityOutboundSignerStatusType ? $status : workloadIdentityOutboundSignerStatusType::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::workloadIdentityX509OutboundSignerDetail();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONFIGURATION = $m[0];
        self::$SCHEMA_STATUS = $m[1];
        self::$SCHEMA_START_SIGNING_TIME = $m[2];
        self::$SCHEMA_END_SIGNING_TIME = $m[3];
        self::$SCHEMA_DISCOVERY_EXPIRATION_TIME = $m[4];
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
        if (isset($this->configuration)) {
            $serializer->serializeStruct(self::$SCHEMA_CONFIGURATION, $this->configuration, 0);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 1);
        }
        if (isset($this->startSigningTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_SIGNING_TIME, $this->startSigningTime, 2);
        }
        if (isset($this->endSigningTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_SIGNING_TIME, $this->endSigningTime, 3);
        }
        if (isset($this->discoveryExpirationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_DISCOVERY_EXPIRATION_TIME, $this->discoveryExpirationTime, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->configuration,
            1 => $this->status,
            2 => $this->startSigningTime,
            3 => $this->endSigningTime,
            4 => $this->discoveryExpirationTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->configuration,
            $this->status,
            $this->startSigningTime,
            $this->endSigningTime,
            $this->discoveryExpirationTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
