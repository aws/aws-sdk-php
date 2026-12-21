<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Output;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\DnsSetupRecords;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * The result of a CreateDnsSetupUrl request. The SetupRecords field reports the outcome for each requested record set.
 * The SetupUrl field is present only when at least one record set is INCLUDED.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class CreateDnsSetupUrlResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#CreateDnsSetupUrlResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SETUP_RECORDS;
    private static Schema $SCHEMA_SETUP_URL;
    private static Schema $SCHEMA_DNS_PROVIDER;

    /**
     * @param ?DnsSetupRecords $setupRecords The outcome for each requested record set. There is one entry for each block
     *        that you supplied in the request.
     * @param ?string $setupUrl The setup URL to open at the DNS provider to approve the record updates. This field is
     *        present only when at least one requested record set is INCLUDED.
     * @param ?string $dnsProvider This field contains the name of the DNS provider that Amazon SES identified for the
     *        domain.
     */
    public function __construct(
        public readonly ?DnsSetupRecords $setupRecords = null,
        /** @sensitive */
        public readonly ?string $setupUrl = null,
        public readonly ?string $dnsProvider = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createDnsSetupUrlResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SETUP_RECORDS = $m[0];
        self::$SCHEMA_SETUP_URL = $m[1];
        self::$SCHEMA_DNS_PROVIDER = $m[2];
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
        if (isset($this->setupRecords)) {
            $serializer->serializeStruct(self::$SCHEMA_SETUP_RECORDS, $this->setupRecords, 0);
        }
        if (isset($this->setupUrl)) {
            $serializer->serializeString(self::$SCHEMA_SETUP_URL, $this->setupUrl, 1);
        }
        if (isset($this->dnsProvider)) {
            $serializer->serializeString(self::$SCHEMA_DNS_PROVIDER, $this->dnsProvider, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->setupRecords,
            1 => $this->setupUrl,
            2 => $this->dnsProvider,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->setupRecords,
            $this->setupUrl,
            $this->dnsProvider
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
