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

final class UpdateSigningCertificateRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#UpdateSigningCertificateRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CERTIFICATE_ID;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_USER_NAME;

    public readonly ?statusType $status;

    /**
     * @param ?string $certificateId The ID of the signing certificate you want to update. This parameter allows (through
     *        its regex pattern) a string of characters that can consist of any upper or lowercased letter or digit.
     * @param ?statusType $status The status you want to assign to the certificate. Active means that the certificate can be
     *        used for programmatic calls to Amazon Web Services Inactive means that the certificate cannot be used.
     * @param ?string $userName The name of the IAM user the signing certificate belongs to. This parameter allows (through
     *        its regex pattern) a string of characters consisting of upper and lowercase alphanumeric characters with no
     * spaces.
     *        You can also include any of the following characters: _+=,.@-
     */
    public function __construct(
        public readonly ?string $certificateId = null,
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
        $s = Schemas::updateSigningCertificateRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CERTIFICATE_ID = $m[0];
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
        if (isset($this->certificateId)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_ID, $this->certificateId, 0);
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
            0 => $this->certificateId,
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
            $this->certificateId,
            $this->status,
            $this->userName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
