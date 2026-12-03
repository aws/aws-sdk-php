<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateServiceSpecificCredentialRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#CreateServiceSpecificCredentialRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USER_NAME;
    private static Schema $SCHEMA_SERVICE_NAME;
    private static Schema $SCHEMA_CREDENTIAL_AGE_DAYS;

    /**
     * @param ?string $userName The name of the IAM user that is to be associated with the credentials. The new
     *        service-specific credentials have the same permissions as the associated user except that they can be used
     * only to
     *        access the specified service. This parameter allows (through its regex pattern) a string of characters
     * consisting of
     *        upper and lowercase alphanumeric characters with no spaces. You can also include any of the following
     * characters:
     *        _+=,.@-
     * @param ?string $serviceName The name of the Amazon Web Services service that is to be associated with the
     *        credentials. The service you specify here is the only service that can be accessed using these credentials.
     * @param ?int $credentialAgeDays The number of days until the service specific credential expires. This field is only
     *        valid for services that support long-term API keys and must be a positive integer. When not specified, the
     * credential
     *        will not expire. To see which services support long-term API keys, refer to API keys for Amazon Web Services
     * services
     *        in the IAM User Guide.
     */
    public function __construct(
        public readonly ?string $userName = null,
        public readonly ?string $serviceName = null,
        public readonly ?int $credentialAgeDays = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createServiceSpecificCredentialRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USER_NAME = $m[0];
        self::$SCHEMA_SERVICE_NAME = $m[1];
        self::$SCHEMA_CREDENTIAL_AGE_DAYS = $m[2];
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
        if (isset($this->serviceName)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_NAME, $this->serviceName, 1);
        }
        if (isset($this->credentialAgeDays)) {
            $serializer->serializeInteger(self::$SCHEMA_CREDENTIAL_AGE_DAYS, $this->credentialAgeDays, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->userName,
            1 => $this->serviceName,
            2 => $this->credentialAgeDays,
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
            $this->serviceName,
            $this->credentialAgeDays
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
