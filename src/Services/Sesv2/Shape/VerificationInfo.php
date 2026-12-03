<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * An object that contains additional information about the verification status for the identity.
 */
final class VerificationInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#VerificationInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAST_CHECKED_TIMESTAMP;
    private static Schema $SCHEMA_LAST_SUCCESS_TIMESTAMP;
    private static Schema $SCHEMA_ERROR_TYPE;
    private static Schema $SCHEMA_SOA_RECORD;

    public readonly ?VerificationError $errorType;

    /**
     * @param ?float $lastCheckedTimestamp The last time a verification attempt was made for this identity.
     * @param ?float $lastSuccessTimestamp The last time a successful verification was made for this identity.
     * @param ?VerificationError $errorType Provides the reason for the failure describing why Amazon SES was not able to
     *        successfully verify the identity. Below are the possible values: INVALID_VALUE – Amazon SES was able to find
     * the
     *        record, but the value contained within the record was invalid. Ensure you have published the correct values
     * for the
     *        record. TYPE_NOT_FOUND – The queried hostname exists but does not have the requested type of DNS record.
     * Ensure
     *        that you have published the correct type of DNS record. HOST_NOT_FOUND – The queried hostname does not exist
     * or was
     *        not reachable at the time of the request. Ensure that you have published the required DNS record(s).
     * SERVICE_ERROR
     *        – A temporary issue is preventing Amazon SES from determining the verification status of the domain.
     *        DNS_SERVER_ERROR – The DNS server encountered an issue and was unable to complete the request.
     *        REPLICATION_ACCESS_DENIED – The verification failed because the user does not have the required permissions
     * to
     *        replicate the DKIM key from the primary region. Ensure you have the necessary permissions in both primary and
     * replica
     *        regions. REPLICATION_PRIMARY_NOT_FOUND – The verification failed because no corresponding identity was found
     * in the
     *        specified primary region. Ensure the identity exists in the primary region before attempting replication.
     *        REPLICATION_PRIMARY_BYO_DKIM_NOT_SUPPORTED – The verification failed because the identity in the primary
     * region is
     *        configured with Bring Your Own DKIM (BYODKIM). DKIM key replication is only supported for identities using
     * Easy DKIM.
     *        REPLICATION_REPLICA_AS_PRIMARY_NOT_SUPPORTED – The verification failed because the specified primary
     * identity is a
     *        replica of another identity, and multi-level replication is not supported; the primary identity must be a
     * non-replica
     *        identity. REPLICATION_PRIMARY_INVALID_REGION – The verification failed due to an invalid primary region
     * specified.
     *        Ensure you provide a valid Amazon Web Services region where Amazon SES is available and different from the
     * replica
     *        region.
     * @param ?SOARecord $sOARecord An object that contains information about the start of authority (SOA) record associated
     *        with the identity.
     */
    public function __construct(
        public readonly ?float $lastCheckedTimestamp = null,
        public readonly ?float $lastSuccessTimestamp = null,
        VerificationError|string|null $errorType = null,
        public readonly ?SOARecord $sOARecord = null
    ) {
        $this->errorType = $errorType === null || $errorType instanceof VerificationError ? $errorType : VerificationError::fromValue($errorType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::verificationInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAST_CHECKED_TIMESTAMP = $m[0];
        self::$SCHEMA_LAST_SUCCESS_TIMESTAMP = $m[1];
        self::$SCHEMA_ERROR_TYPE = $m[2];
        self::$SCHEMA_SOA_RECORD = $m[3];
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
        if (isset($this->lastCheckedTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_CHECKED_TIMESTAMP, $this->lastCheckedTimestamp, 0);
        }
        if (isset($this->lastSuccessTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_SUCCESS_TIMESTAMP, $this->lastSuccessTimestamp, 1);
        }
        if (isset($this->errorType)) {
            $serializer->serializeString(self::$SCHEMA_ERROR_TYPE, $this->errorType->value, 2);
        }
        if (isset($this->sOARecord)) {
            $serializer->serializeStruct(self::$SCHEMA_SOA_RECORD, $this->sOARecord, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->lastCheckedTimestamp,
            1 => $this->lastSuccessTimestamp,
            2 => $this->errorType,
            3 => $this->sOARecord,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->lastCheckedTimestamp,
            $this->lastSuccessTimestamp,
            $this->errorType,
            $this->sOARecord
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
