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

final class UploadSSHPublicKeyRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#UploadSSHPublicKeyRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USER_NAME;
    private static Schema $SCHEMA_SSH_PUBLIC_KEY_BODY;

    /**
     * @param ?string $userName The name of the IAM user to associate the SSH public key with. This parameter allows
     *        (through its regex pattern) a string of characters consisting of upper and lowercase alphanumeric characters
     * with no
     *        spaces. You can also include any of the following characters: _+=,.@-
     * @param ?string $sSHPublicKeyBody The SSH public key. The public key must be encoded in ssh-rsa format or PEM format.
     *        The minimum bit-length of the public key is 2048 bits. For example, you can generate a 2048-bit key, and the
     *        resulting PEM file is 1679 bytes long. The regex pattern used to validate this parameter is a string of
     * characters
     *        consisting of the following: Any printable ASCII character ranging from the space character (\u0020) through
     * the end
     *        of the ASCII character range The printable characters in the Basic Latin and Latin-1 Supplement character set
     *        (through \u00FF) The special characters tab (\u0009), line feed (\u000A), and carriage return (\u000D)
     */
    public function __construct(
        public readonly ?string $userName = null,
        public readonly ?string $sSHPublicKeyBody = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::uploadSSHPublicKeyRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USER_NAME = $m[0];
        self::$SCHEMA_SSH_PUBLIC_KEY_BODY = $m[1];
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
        if (isset($this->sSHPublicKeyBody)) {
            $serializer->serializeString(self::$SCHEMA_SSH_PUBLIC_KEY_BODY, $this->sSHPublicKeyBody, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->userName,
            1 => $this->sSHPublicKeyBody,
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
            $this->sSHPublicKeyBody
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
