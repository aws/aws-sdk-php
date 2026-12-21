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
 * Contains information about one outbound signer of a workload identity provider. This data type is used as a response
 * element in the ListWorkloadIdentityProviderOutboundSigners operation. It is the flat form of what
 * WorkloadIdentityOutboundSigners reports per credential format, so SignerType tells you an entry's format and which
 * member of Configuration is set.
 */
final class WorkloadIdentityOutboundSignerSummary implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#WorkloadIdentityOutboundSignerSummary';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SIGNER_TYPE;
    private static Schema $SCHEMA_START_SIGNING_TIME;
    private static Schema $SCHEMA_CONFIGURATION;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_SIGNING_ALGORITHM;
    private static Schema $SCHEMA_END_SIGNING_TIME;
    private static Schema $SCHEMA_DISCOVERY_EXPIRATION_TIME;

    public readonly ?workloadIdentityOutboundSignerTypeType $signerType;
    public readonly ?workloadIdentityOutboundSignerStatusType $status;

    /**
     * @param ?workloadIdentityOutboundSignerTypeType $signerType The credential format of the signer. It is also the value
     *        you pass to DisableWorkloadIdentityProviderOutboundSigner or EnableWorkloadIdentityProviderOutboundSigner to
     * act on
     *        the signers of that format.
     * @param ?float $startSigningTime The date and time, in ISO 8601 date-time format, when the signer starts or started
     *        signing. For JWT signers, this is when the provider was created.
     * @param ?WorkloadIdentityOutboundSignerDetailConfiguration $configuration The signer's authority. The X509 member is
     *        set for X.509 signers and the Jwt member for JWT signers.
     * @param ?workloadIdentityOutboundSignerStatusType $status The signer's status. IAM calculates it from the signer's
     *        times rather than storing it. The start time counts as inside the signing window and the end time as outside
     * it.
     *        Returned for X.509 signers only. IN_TRANSITION – Attached, but StartSigningTime has not arrived. IAM
     * publishes the
     *        signer's trust material so that verifiers can obtain it before the signer starts signing. ACTIVE – Signing
     * new
     *        credentials. This is the only status that issues credentials. VALIDATING – No longer signing, but IAM still
     *        publishes the signer's trust material, so credentials it issued still verify. INACTIVE – Retired. The signer
     *        neither signs nor verifies.
     * @param ?string $signingAlgorithm The JSON Web Signature (JWS) algorithm, alg, that the signer uses. Returned for JWT
     *        signers only.
     * @param ?float $endSigningTime The date and time, in ISO 8601 date-time format, when the signer stops or stopped
     *        signing. Absent while there is no end to the signing window. Returned for X.509 signers only.
     * @param ?float $discoveryExpirationTime The date and time, in ISO 8601 date-time format, when the signer's trust
     *        material stops being published. Absent while the trust material remains published. Returned for X.509 signers
     * only.
     */
    public function __construct(
        workloadIdentityOutboundSignerTypeType|string|null $signerType = null,
        public readonly ?float $startSigningTime = null,
        public readonly ?WorkloadIdentityOutboundSignerDetailConfiguration $configuration = null,
        workloadIdentityOutboundSignerStatusType|string|null $status = null,
        public readonly ?string $signingAlgorithm = null,
        public readonly ?float $endSigningTime = null,
        public readonly ?float $discoveryExpirationTime = null
    ) {
        $this->signerType = $signerType === null || $signerType instanceof workloadIdentityOutboundSignerTypeType ? $signerType : workloadIdentityOutboundSignerTypeType::fromValue($signerType);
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
        $s = Schemas::workloadIdentityOutboundSignerSummary();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SIGNER_TYPE = $m[0];
        self::$SCHEMA_START_SIGNING_TIME = $m[1];
        self::$SCHEMA_CONFIGURATION = $m[2];
        self::$SCHEMA_STATUS = $m[3];
        self::$SCHEMA_SIGNING_ALGORITHM = $m[4];
        self::$SCHEMA_END_SIGNING_TIME = $m[5];
        self::$SCHEMA_DISCOVERY_EXPIRATION_TIME = $m[6];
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
        if (isset($this->signerType)) {
            $serializer->serializeString(self::$SCHEMA_SIGNER_TYPE, $this->signerType->value, 0);
        }
        if (isset($this->startSigningTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_SIGNING_TIME, $this->startSigningTime, 1);
        }
        if (isset($this->configuration)) {
            $serializer->serializeUnion(self::$SCHEMA_CONFIGURATION, $this->configuration, 2);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 3);
        }
        if (isset($this->signingAlgorithm)) {
            $serializer->serializeString(self::$SCHEMA_SIGNING_ALGORITHM, $this->signingAlgorithm, 4);
        }
        if (isset($this->endSigningTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_SIGNING_TIME, $this->endSigningTime, 5);
        }
        if (isset($this->discoveryExpirationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_DISCOVERY_EXPIRATION_TIME, $this->discoveryExpirationTime, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->signerType,
            1 => $this->startSigningTime,
            2 => $this->configuration,
            3 => $this->status,
            4 => $this->signingAlgorithm,
            5 => $this->endSigningTime,
            6 => $this->discoveryExpirationTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->signerType,
            $this->startSigningTime,
            $this->configuration,
            $this->status,
            $this->signingAlgorithm,
            $this->endSigningTime,
            $this->discoveryExpirationTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
