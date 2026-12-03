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
 * An object that defines the message-level security options that apply to messages that you send using the
 * configuration set. Currently, these options determine whether Amazon SES API v2 adds an S/MIME signature to your
 * messages and, if so, the format of that signature.
 */
final class MessageSecurityOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#MessageSecurityOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SIGNING_SCHEME;

    /**
     * @param ?SigningScheme $signingScheme The signing scheme that Amazon SES API v2 applies to messages sent with the
     *        configuration set.
     */
    public function __construct(
        public readonly ?SigningScheme $signingScheme = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::messageSecurityOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SIGNING_SCHEME = $m[0];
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
        if (isset($this->signingScheme)) {
            $serializer->serializeUnion(self::$SCHEMA_SIGNING_SCHEME, $this->signingScheme, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->signingScheme,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->signingScheme
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
