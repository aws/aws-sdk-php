<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Contains the details of a service-specific credential.
 */
final class ServiceSpecificCredential implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#ServiceSpecificCredential';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_SERVICE_NAME;
    private static Schema $SCHEMA_SERVICE_SPECIFIC_CREDENTIAL_ID;
    private static Schema $SCHEMA_USER_NAME;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_SERVICE_USER_NAME;
    private static Schema $SCHEMA_SERVICE_PASSWORD;
    private static Schema $SCHEMA_EXPIRATION_DATE;
    private static Schema $SCHEMA_SERVICE_CREDENTIAL_ALIAS;
    private static Schema $SCHEMA_SERVICE_CREDENTIAL_SECRET;

    public readonly ?statusType $status;
    public readonly string $serviceUserName;
    /** @sensitive */
    public readonly string $servicePassword;

    /**
     * @param ?float $createDate The date and time, in ISO 8601 date-time format, when the service-specific credential were
     *        created.
     * @param ?string $serviceName The name of the service associated with the service-specific credential.
     * @param ?string $serviceSpecificCredentialId The unique identifier for the service-specific credential.
     * @param ?string $userName The name of the IAM user associated with the service-specific credential.
     * @param ?statusType $status The status of the service-specific credential. Active means that the key is valid for API
     *        calls, while Inactive means it is not.
     * @param ?string $serviceUserName The generated user name for the service-specific credential. This value is generated
     *        by combining the IAM user's name combined with the ID number of the Amazon Web Services account, as in
     *        jane-at-123456789012, for example. This value cannot be configured by the user.
     * @param ?string $servicePassword The generated password for the service-specific credential.
     * @param ?float $expirationDate The date and time when the service specific credential expires. This field is only
     *        present for Bedrock API keys and CloudWatch Logs API keys that were created with an expiration period.
     * @param ?string $serviceCredentialAlias For Bedrock API keys and CloudWatch Logs API keys, this is the public portion
     *        of the credential that includes the IAM user name and a suffix containing version and creation information.
     * @param ?string $serviceCredentialSecret For Bedrock API keys and CloudWatch Logs API keys, this is the secret portion
     *        of the credential that should be used to authenticate API calls. This value is returned only when the
     * credential is
     *        created.
     */
    public function __construct(
        public readonly ?float $createDate = null,
        public readonly ?string $serviceName = null,
        public readonly ?string $serviceSpecificCredentialId = null,
        public readonly ?string $userName = null,
        statusType|string|null $status = null,
        ?string $serviceUserName = null,
        ?string $servicePassword = null,
        public readonly ?float $expirationDate = null,
        public readonly ?string $serviceCredentialAlias = null,
        /** @sensitive */
        public readonly ?string $serviceCredentialSecret = null
    ) {
        $this->status = $status === null || $status instanceof statusType ? $status : statusType::fromValue($status);
        $this->serviceUserName = $serviceUserName ?? '';
        $this->servicePassword = $servicePassword ?? '';
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::serviceSpecificCredential();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CREATE_DATE = $m[0];
        self::$SCHEMA_SERVICE_NAME = $m[1];
        self::$SCHEMA_SERVICE_SPECIFIC_CREDENTIAL_ID = $m[2];
        self::$SCHEMA_USER_NAME = $m[3];
        self::$SCHEMA_STATUS = $m[4];
        self::$SCHEMA_SERVICE_USER_NAME = $m[5];
        self::$SCHEMA_SERVICE_PASSWORD = $m[6];
        self::$SCHEMA_EXPIRATION_DATE = $m[7];
        self::$SCHEMA_SERVICE_CREDENTIAL_ALIAS = $m[8];
        self::$SCHEMA_SERVICE_CREDENTIAL_SECRET = $m[9];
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
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 0);
        }
        if (isset($this->serviceName)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_NAME, $this->serviceName, 1);
        }
        if (isset($this->serviceSpecificCredentialId)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_SPECIFIC_CREDENTIAL_ID, $this->serviceSpecificCredentialId, 2);
        }
        if (isset($this->userName)) {
            $serializer->serializeString(self::$SCHEMA_USER_NAME, $this->userName, 3);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 4);
        }
        $serializer->serializeString(self::$SCHEMA_SERVICE_USER_NAME, $this->serviceUserName, 5);
        $serializer->serializeString(self::$SCHEMA_SERVICE_PASSWORD, $this->servicePassword, 6);
        if (isset($this->expirationDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EXPIRATION_DATE, $this->expirationDate, 7);
        }
        if (isset($this->serviceCredentialAlias)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_CREDENTIAL_ALIAS, $this->serviceCredentialAlias, 8);
        }
        if (isset($this->serviceCredentialSecret)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_CREDENTIAL_SECRET, $this->serviceCredentialSecret, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->createDate,
            1 => $this->serviceName,
            2 => $this->serviceSpecificCredentialId,
            3 => $this->userName,
            4 => $this->status,
            5 => $this->serviceUserName,
            6 => $this->servicePassword,
            7 => $this->expirationDate,
            8 => $this->serviceCredentialAlias,
            9 => $this->serviceCredentialSecret,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->createDate,
            $this->serviceName,
            $this->serviceSpecificCredentialId,
            $this->userName,
            $this->status,
            $this->serviceUserName,
            $this->servicePassword,
            $this->expirationDate,
            $this->serviceCredentialAlias,
            $this->serviceCredentialSecret
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
