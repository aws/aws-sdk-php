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
 * Contains the read-only form of one JWT outbound signer, as reported in the Jwt member of a
 * WorkloadIdentityOutboundSigners object. IAM creates these keys with the provider and rotates them on its own
 * schedule, so you attach nothing here. What you read back is which algorithm each key signs under, and since when.
 * This data type carries no status and no retirement times, unlike the X.509 signer detail, because these keys are
 * never disabled, deleted or scheduled to stop. Every key reported is signing.
 */
final class WorkloadIdentityJwtOutboundSignerDetail implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#WorkloadIdentityJwtOutboundSignerDetail';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SIGNING_ALGORITHM;
    private static Schema $SCHEMA_CONFIGURATION;
    private static Schema $SCHEMA_START_SIGNING_TIME;

    /**
     * @param ?string $signingAlgorithm The JSON Web Signature (JWS) algorithm, alg, that the key signs under. It matches
     *        both the alg header of the credentials this key issues and the alg of its JWKS entry.
     * @param ?WorkloadIdentityJwtSignerConfiguration $configuration The key's own configuration.
     * @param ?float $startSigningTime The date and time, in ISO 8601 date-time format, when the provider was created. These
     *        keys sign from the moment the provider exists, with no propagation wait.
     */
    public function __construct(
        public readonly ?string $signingAlgorithm = null,
        public readonly ?WorkloadIdentityJwtSignerConfiguration $configuration = null,
        public readonly ?float $startSigningTime = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::workloadIdentityJwtOutboundSignerDetail();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SIGNING_ALGORITHM = $m[0];
        self::$SCHEMA_CONFIGURATION = $m[1];
        self::$SCHEMA_START_SIGNING_TIME = $m[2];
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
        if (isset($this->signingAlgorithm)) {
            $serializer->serializeString(self::$SCHEMA_SIGNING_ALGORITHM, $this->signingAlgorithm, 0);
        }
        if (isset($this->configuration)) {
            $serializer->serializeStruct(self::$SCHEMA_CONFIGURATION, $this->configuration, 1);
        }
        if (isset($this->startSigningTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_SIGNING_TIME, $this->startSigningTime, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->signingAlgorithm,
            1 => $this->configuration,
            2 => $this->startSigningTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->signingAlgorithm,
            $this->configuration,
            $this->startSigningTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
