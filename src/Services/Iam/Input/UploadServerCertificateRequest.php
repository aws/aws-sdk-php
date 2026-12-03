<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class UploadServerCertificateRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#UploadServerCertificateRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERVER_CERTIFICATE_NAME;
    private static Schema $SCHEMA_CERTIFICATE_BODY;
    private static Schema $SCHEMA_PRIVATE_KEY;
    private static Schema $SCHEMA_PATH;
    private static Schema $SCHEMA_CERTIFICATE_CHAIN;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $serverCertificateName The name for the server certificate. Do not include the path in this value. The
     *        name of the certificate cannot contain any spaces. This parameter allows (through its regex pattern) a string
     * of
     *        characters consisting of upper and lowercase alphanumeric characters with no spaces. You can also include any
     * of the
     *        following characters: _+=,.@-
     * @param ?string $certificateBody The contents of the public key certificate in PEM-encoded format. The regex pattern
     *        used to validate this parameter is a string of characters consisting of the following: Any printable ASCII
     * character
     *        ranging from the space character (\u0020) through the end of the ASCII character range The printable
     * characters in
     *        the Basic Latin and Latin-1 Supplement character set (through \u00FF) The special characters tab (\u0009),
     * line feed
     *        (\u000A), and carriage return (\u000D)
     * @param ?string $privateKey The contents of the private key in PEM-encoded format. The regex pattern used to validate
     *        this parameter is a string of characters consisting of the following: Any printable ASCII character ranging
     * from the
     *        space character (\u0020) through the end of the ASCII character range The printable characters in the Basic
     * Latin and
     *        Latin-1 Supplement character set (through \u00FF) The special characters tab (\u0009), line feed (\u000A), and
     *        carriage return (\u000D)
     * @param ?string $path The path for the server certificate. For more information about paths, see IAM identifiers in
     *        the IAM User Guide. This parameter is optional. If it is not included, it defaults to a slash (/). This
     * parameter
     *        allows (through its regex pattern) a string of characters consisting of either a forward slash (/) by itself
     * or a
     *        string that must begin and end with forward slashes. In addition, it can contain any ASCII character from the
     * !
     *        (\u0021) through the DEL character (\u007F), including most punctuation characters, digits, and upper and
     * lowercased
     *        letters. If you are uploading a server certificate specifically for use with Amazon CloudFront distributions,
     * you
     *        must specify a path using the path parameter. The path must begin with /cloudfront and must include a trailing
     * slash
     *        (for example, /cloudfront/test/).
     * @param ?string $certificateChain The contents of the certificate chain. This is typically a concatenation of the
     *        PEM-encoded public key certificates of the chain. The regex pattern used to validate this parameter is a
     * string of
     *        characters consisting of the following: Any printable ASCII character ranging from the space character
     * (\u0020)
     *        through the end of the ASCII character range The printable characters in the Basic Latin and Latin-1
     * Supplement
     *        character set (through \u00FF) The special characters tab (\u0009), line feed (\u000A), and carriage return
     * (\u000D)
     * @param list<\Aws\Services\Iam\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $serverCertificateName = null,
        public readonly ?string $certificateBody = null,
        /** @sensitive */
        public readonly ?string $privateKey = null,
        public readonly ?string $path = null,
        public readonly ?string $certificateChain = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::uploadServerCertificateRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERVER_CERTIFICATE_NAME = $m[0];
        self::$SCHEMA_CERTIFICATE_BODY = $m[1];
        self::$SCHEMA_PRIVATE_KEY = $m[2];
        self::$SCHEMA_PATH = $m[3];
        self::$SCHEMA_CERTIFICATE_CHAIN = $m[4];
        self::$SCHEMA_TAGS = $m[5];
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
        if (isset($this->certificateBody)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_BODY, $this->certificateBody, 1);
        }
        if (isset($this->privateKey)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_KEY, $this->privateKey, 2);
        }
        if (isset($this->path)) {
            $serializer->serializeString(self::$SCHEMA_PATH, $this->path, 3);
        }
        if (isset($this->certificateChain)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_CHAIN, $this->certificateChain, 4);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serverCertificateName,
            1 => $this->certificateBody,
            2 => $this->privateKey,
            3 => $this->path,
            4 => $this->certificateChain,
            5 => $this->tags,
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
            $this->certificateBody,
            $this->privateKey,
            $this->path,
            $this->certificateChain,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
