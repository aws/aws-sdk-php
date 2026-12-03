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

final class DeleteSSHPublicKeyRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#DeleteSSHPublicKeyRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USER_NAME;
    private static Schema $SCHEMA_SSH_PUBLIC_KEY_ID;

    /**
     * @param ?string $userName The name of the IAM user associated with the SSH public key. This parameter allows (through
     *        its regex pattern) a string of characters consisting of upper and lowercase alphanumeric characters with no
     * spaces.
     *        You can also include any of the following characters: _+=,.@-
     * @param ?string $sSHPublicKeyId The unique identifier for the SSH public key. This parameter allows (through its regex
     *        pattern) a string of characters that can consist of any upper or lowercased letter or digit.
     */
    public function __construct(
        public readonly ?string $userName = null,
        public readonly ?string $sSHPublicKeyId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deleteSSHPublicKeyRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USER_NAME = $m[0];
        self::$SCHEMA_SSH_PUBLIC_KEY_ID = $m[1];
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
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->userName,
            1 => $this->sSHPublicKeyId,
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
            $this->sSHPublicKeyId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
