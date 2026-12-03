<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\statusType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class UpdateServiceSpecificCredentialRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#UpdateServiceSpecificCredentialRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERVICE_SPECIFIC_CREDENTIAL_ID;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_USER_NAME;

    public readonly ?statusType $status;

    /**
     * @param ?string $serviceSpecificCredentialId The unique identifier of the service-specific credential. This parameter
     *        allows (through its regex pattern) a string of characters that can consist of any upper or lowercased letter
     * or
     *        digit.
     * @param ?statusType $status The status to be assigned to the service-specific credential.
     * @param ?string $userName The name of the IAM user associated with the service-specific credential. If you do not
     *        specify this value, then the operation assumes the user whose credentials are used to call the operation. This
     *        parameter allows (through its regex pattern) a string of characters consisting of upper and lowercase
     * alphanumeric
     *        characters with no spaces. You can also include any of the following characters: _+=,.@-
     */
    public function __construct(
        public readonly ?string $serviceSpecificCredentialId = null,
        statusType|string|null $status = null,
        public readonly ?string $userName = null
    ) {
        $this->status = $status === null || $status instanceof statusType ? $status : statusType::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::updateServiceSpecificCredentialRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERVICE_SPECIFIC_CREDENTIAL_ID = $m[0];
        self::$SCHEMA_STATUS = $m[1];
        self::$SCHEMA_USER_NAME = $m[2];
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
        if (isset($this->serviceSpecificCredentialId)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_SPECIFIC_CREDENTIAL_ID, $this->serviceSpecificCredentialId, 0);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 1);
        }
        if (isset($this->userName)) {
            $serializer->serializeString(self::$SCHEMA_USER_NAME, $this->userName, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serviceSpecificCredentialId,
            1 => $this->status,
            2 => $this->userName,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->serviceSpecificCredentialId,
            $this->status,
            $this->userName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
