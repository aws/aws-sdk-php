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
 * Contains information about a server certificate. This data type is used as a response element in the
 * GetServerCertificate operation.
 */
final class ServerCertificate implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#ServerCertificate';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERVER_CERTIFICATE_METADATA;
    private static Schema $SCHEMA_CERTIFICATE_BODY;
    private static Schema $SCHEMA_CERTIFICATE_CHAIN;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?ServerCertificateMetadata $serverCertificateMetadata The meta information of the server certificate, such as
     *        its name, path, ID, and ARN.
     * @param ?string $certificateBody The contents of the public key certificate.
     * @param ?string $certificateChain The contents of the public key certificate chain.
     * @param list<\Aws\Services\Iam\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?ServerCertificateMetadata $serverCertificateMetadata = null,
        public readonly ?string $certificateBody = null,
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
        $s = Schemas::serverCertificate();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERVER_CERTIFICATE_METADATA = $m[0];
        self::$SCHEMA_CERTIFICATE_BODY = $m[1];
        self::$SCHEMA_CERTIFICATE_CHAIN = $m[2];
        self::$SCHEMA_TAGS = $m[3];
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
        if (isset($this->serverCertificateMetadata)) {
            $serializer->serializeStruct(self::$SCHEMA_SERVER_CERTIFICATE_METADATA, $this->serverCertificateMetadata, 0);
        }
        if (isset($this->certificateBody)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_BODY, $this->certificateBody, 1);
        }
        if (isset($this->certificateChain)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_CHAIN, $this->certificateChain, 2);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serverCertificateMetadata,
            1 => $this->certificateBody,
            2 => $this->certificateChain,
            3 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->serverCertificateMetadata,
            $this->certificateBody,
            $this->certificateChain,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
