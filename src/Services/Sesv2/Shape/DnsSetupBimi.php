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
 * Requests a BIMI record for the identity, that Amazon SES recommends at default._bimi below the domain identity.
 */
final class DnsSetupBimi implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#DnsSetupBimi';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LOGO_URL;
    private static Schema $SCHEMA_CERTIFICATE_URL;

    /**
     * @param ?string $logoUrl The HTTPS URL of the brand logo to reference in the BIMI record. This value is required when
     *        you request a BIMI record.
     * @param ?string $certificateUrl The HTTPS URL of the Verified Mark Certificate (VMC) to reference in the BIMI record.
     *        This value is optional.
     */
    public function __construct(
        public readonly ?string $logoUrl = null,
        public readonly ?string $certificateUrl = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::dnsSetupBimi();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LOGO_URL = $m[0];
        self::$SCHEMA_CERTIFICATE_URL = $m[1];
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
        if (isset($this->logoUrl)) {
            $serializer->serializeString(self::$SCHEMA_LOGO_URL, $this->logoUrl, 0);
        }
        if (isset($this->certificateUrl)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_URL, $this->certificateUrl, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->logoUrl,
            1 => $this->certificateUrl,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->logoUrl,
            $this->certificateUrl
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
