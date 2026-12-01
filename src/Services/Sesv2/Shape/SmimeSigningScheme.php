<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Specifies that Amazon SES API v2 signs messages sent with the configuration set using S/MIME.
 */
final class SmimeSigningScheme implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#SmimeSigningScheme';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SIGNATURE_FORMAT;

    public readonly ?SignatureFormat $signatureFormat;

    /**
     * @param ?SignatureFormat $signatureFormat The format of the S/MIME signature that Amazon SES API v2 applies to
     *        messages.
     */
    public function __construct(
        SignatureFormat|string|null $signatureFormat = null
    ) {
        $this->signatureFormat = $signatureFormat === null || $signatureFormat instanceof SignatureFormat ? $signatureFormat : SignatureFormat::fromValue($signatureFormat);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::smimeSigningScheme();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SIGNATURE_FORMAT = $m[0];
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
        if (isset($this->signatureFormat)) {
            $serializer->serializeString(self::$SCHEMA_SIGNATURE_FORMAT, $this->signatureFormat->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->signatureFormat,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->signatureFormat
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
