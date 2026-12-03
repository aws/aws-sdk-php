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
 * Contains information about an SSH public key, without the key's body or fingerprint. This data type is used as a
 * response element in the ListSSHPublicKeys operation.
 */
final class SSHPublicKeyMetadata implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#SSHPublicKeyMetadata';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USER_NAME;
    private static Schema $SCHEMA_SSH_PUBLIC_KEY_ID;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_UPLOAD_DATE;

    public readonly ?statusType $status;

    /**
     * @param ?string $userName The name of the IAM user associated with the SSH public key.
     * @param ?string $sSHPublicKeyId The unique identifier for the SSH public key.
     * @param ?statusType $status The status of the SSH public key. Active means that the key can be used for authentication
     *        with an CodeCommit repository. Inactive means that the key cannot be used.
     * @param ?float $uploadDate The date and time, in ISO 8601 date-time format, when the SSH public key was uploaded.
     */
    public function __construct(
        public readonly ?string $userName = null,
        public readonly ?string $sSHPublicKeyId = null,
        statusType|string|null $status = null,
        public readonly ?float $uploadDate = null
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
        $s = Schemas::sSHPublicKeyMetadata();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USER_NAME = $m[0];
        self::$SCHEMA_SSH_PUBLIC_KEY_ID = $m[1];
        self::$SCHEMA_STATUS = $m[2];
        self::$SCHEMA_UPLOAD_DATE = $m[3];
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
        if (isset($this->sSHPublicKeyId)) {
            $serializer->serializeString(self::$SCHEMA_SSH_PUBLIC_KEY_ID, $this->sSHPublicKeyId, 1);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 2);
        }
        if (isset($this->uploadDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_UPLOAD_DATE, $this->uploadDate, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->userName,
            1 => $this->sSHPublicKeyId,
            2 => $this->status,
            3 => $this->uploadDate,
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
            $this->sSHPublicKeyId,
            $this->status,
            $this->uploadDate
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
