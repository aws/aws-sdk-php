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
 * Contains additional details about a service-specific credential.
 */
final class ServiceSpecificCredentialMetadata implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#ServiceSpecificCredentialMetadata';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USER_NAME;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_SERVICE_SPECIFIC_CREDENTIAL_ID;
    private static Schema $SCHEMA_SERVICE_NAME;
    private static Schema $SCHEMA_SERVICE_USER_NAME;
    private static Schema $SCHEMA_SERVICE_CREDENTIAL_ALIAS;
    private static Schema $SCHEMA_EXPIRATION_DATE;

    public readonly ?statusType $status;
    public readonly string $serviceUserName;

    /**
     * @param ?string $userName The name of the IAM user associated with the service-specific credential.
     * @param ?statusType $status The status of the service-specific credential. Active means that the key is valid for API
     *        calls, while Inactive means it is not.
     * @param ?float $createDate The date and time, in ISO 8601 date-time format, when the service-specific credential were
     *        created.
     * @param ?string $serviceSpecificCredentialId The unique identifier for the service-specific credential.
     * @param ?string $serviceName The name of the service associated with the service-specific credential.
     * @param ?string $serviceUserName The generated user name for the service-specific credential.
     * @param ?string $serviceCredentialAlias For Bedrock API keys and CloudWatch Logs API keys, this is the public portion
     *        of the credential that includes the IAM user name and a suffix containing version and creation information.
     * @param ?float $expirationDate The date and time when the service specific credential expires. This field is only
     *        present for Bedrock API keys and CloudWatch Logs API keys that were created with an expiration period.
     */
    public function __construct(
        public readonly ?string $userName = null,
        statusType|string|null $status = null,
        public readonly ?float $createDate = null,
        public readonly ?string $serviceSpecificCredentialId = null,
        public readonly ?string $serviceName = null,
        ?string $serviceUserName = null,
        public readonly ?string $serviceCredentialAlias = null,
        public readonly ?float $expirationDate = null
    ) {
        $this->status = $status === null || $status instanceof statusType ? $status : statusType::fromValue($status);
        $this->serviceUserName = $serviceUserName ?? '';
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::serviceSpecificCredentialMetadata();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USER_NAME = $m[0];
        self::$SCHEMA_STATUS = $m[1];
        self::$SCHEMA_CREATE_DATE = $m[2];
        self::$SCHEMA_SERVICE_SPECIFIC_CREDENTIAL_ID = $m[3];
        self::$SCHEMA_SERVICE_NAME = $m[4];
        self::$SCHEMA_SERVICE_USER_NAME = $m[5];
        self::$SCHEMA_SERVICE_CREDENTIAL_ALIAS = $m[6];
        self::$SCHEMA_EXPIRATION_DATE = $m[7];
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
        if (isset($this->userName)) {
            $serializer->serializeString(self::$SCHEMA_USER_NAME, $this->userName, 0);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 1);
        }
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 2);
        }
        if (isset($this->serviceSpecificCredentialId)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_SPECIFIC_CREDENTIAL_ID, $this->serviceSpecificCredentialId, 3);
        }
        if (isset($this->serviceName)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_NAME, $this->serviceName, 4);
        }
        $serializer->serializeString(self::$SCHEMA_SERVICE_USER_NAME, $this->serviceUserName, 5);
        if (isset($this->serviceCredentialAlias)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_CREDENTIAL_ALIAS, $this->serviceCredentialAlias, 6);
        }
        if (isset($this->expirationDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EXPIRATION_DATE, $this->expirationDate, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->userName,
            1 => $this->status,
            2 => $this->createDate,
            3 => $this->serviceSpecificCredentialId,
            4 => $this->serviceName,
            5 => $this->serviceUserName,
            6 => $this->serviceCredentialAlias,
            7 => $this->expirationDate,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->userName,
            $this->status,
            $this->createDate,
            $this->serviceSpecificCredentialId,
            $this->serviceName,
            $this->serviceUserName,
            $this->serviceCredentialAlias,
            $this->expirationDate
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
