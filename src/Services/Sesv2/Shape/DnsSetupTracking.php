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
 * Requests the open and click tracking CNAME record for the identity. Amazon SES recommends this record at
 * SubdomainPrefix below the domain identity.
 */
final class DnsSetupTracking implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#DnsSetupTracking';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUBDOMAIN_PREFIX;

    /**
     * @param ?string $subdomainPrefix The subdomain where the open and click tracking record is published, below the domain
     *        identity.
     */
    public function __construct(
        public readonly ?string $subdomainPrefix = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::dnsSetupTracking();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUBDOMAIN_PREFIX = $m[0];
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
        if (isset($this->subdomainPrefix)) {
            $serializer->serializeString(self::$SCHEMA_SUBDOMAIN_PREFIX, $this->subdomainPrefix, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->subdomainPrefix,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->subdomainPrefix
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
