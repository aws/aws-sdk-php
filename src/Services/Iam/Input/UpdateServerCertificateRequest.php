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

final class UpdateServerCertificateRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#UpdateServerCertificateRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERVER_CERTIFICATE_NAME;
    private static Schema $SCHEMA_NEW_PATH;
    private static Schema $SCHEMA_NEW_SERVER_CERTIFICATE_NAME;

    /**
     * @param ?string $serverCertificateName The name of the server certificate that you want to update. This parameter
     *        allows (through its regex pattern) a string of characters consisting of upper and lowercase alphanumeric
     * characters
     *        with no spaces. You can also include any of the following characters: _+=,.@-
     * @param ?string $newPath The new path for the server certificate. Include this only if you are updating the server
     *        certificate's path. This parameter allows (through its regex pattern) a string of characters consisting of
     * either a
     *        forward slash (/) by itself or a string that must begin and end with forward slashes. In addition, it can
     * contain any
     *        ASCII character from the ! (\u0021) through the DEL character (\u007F), including most punctuation characters,
     *        digits, and upper and lowercased letters.
     * @param ?string $newServerCertificateName The new name for the server certificate. Include this only if you are
     *        updating the server certificate's name. The name of the certificate cannot contain any spaces. This parameter
     * allows
     *        (through its regex pattern) a string of characters consisting of upper and lowercase alphanumeric characters
     * with no
     *        spaces. You can also include any of the following characters: _+=,.@-
     */
    public function __construct(
        public readonly ?string $serverCertificateName = null,
        public readonly ?string $newPath = null,
        public readonly ?string $newServerCertificateName = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::updateServerCertificateRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERVER_CERTIFICATE_NAME = $m[0];
        self::$SCHEMA_NEW_PATH = $m[1];
        self::$SCHEMA_NEW_SERVER_CERTIFICATE_NAME = $m[2];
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
        if (isset($this->serverCertificateName)) {
            $serializer->serializeString(self::$SCHEMA_SERVER_CERTIFICATE_NAME, $this->serverCertificateName, 0);
        }
        if (isset($this->newPath)) {
            $serializer->serializeString(self::$SCHEMA_NEW_PATH, $this->newPath, 1);
        }
        if (isset($this->newServerCertificateName)) {
            $serializer->serializeString(self::$SCHEMA_NEW_SERVER_CERTIFICATE_NAME, $this->newServerCertificateName, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serverCertificateName,
            1 => $this->newPath,
            2 => $this->newServerCertificateName,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->serverCertificateName,
            $this->newPath,
            $this->newServerCertificateName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
