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
 * The outcome for each requested record set. There is one entry for each block supplied in the request.
 */
final class DnsSetupRecords implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#DnsSetupRecords';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DKIM;
    private static Schema $SCHEMA_MAIL_FROM;
    private static Schema $SCHEMA_DMARC;
    private static Schema $SCHEMA_TRACKING;
    private static Schema $SCHEMA_BIMI;

    /**
     * @param ?DnsSetupRecordsResult $dkim The outcome for the Easy DKIM record set. This entry is present only when you
     *        request DKIM. The value can be one of the following: INCLUDED – The identity uses Easy DKIM. SKIPPED with
     * the
     *        reason EXTERNAL_KEY – The identity doesn't use Easy DKIM for signing. SKIPPED with the reason NOT_CONFIGURED
     * –
     *        The identity has no DKIM configured.
     * @param ?DnsSetupRecordsResult $mailFrom The outcome for the custom MAIL FROM record set. This entry is present only
     *        when you request MAIL FROM. The value can be one of the following: INCLUDED – The identity has a custom MAIL
     * FROM
     *        domain below the identity. SKIPPED with the reason NOT_CONFIGURED – The identity has no custom MAIL FROM
     * domain.
     *        SKIPPED with the reason CONFLICT – The custom MAIL FROM domain isn't below the identity.
     * @param ?DnsSetupRecordsResult $dmarc The outcome for the DMARC record set. This entry is present only when you
     *        request DMARC. The value can be one of the following: INCLUDED – No DMARC record exists at the identity, or
     * at a
     *        parent domain whose DMARC policy a receiver would apply. SKIPPED with the reason EXISTING_RECORD – A DMARC
     * record
     *        already exists there. SKIPPED with the reason CONFLICT – Amazon SES can't resolve the DNS name.
     * @param ?DnsSetupRecordsResult $tracking The outcome for the open and click tracking record set. This entry is present
     *        only when you request tracking. The value can be one of the following: INCLUDED – The tracking subdomain
     * holds no
     *        record. SKIPPED with the reason EXISTING_RECORD – The tracking subdomain already holds a record. SKIPPED
     * with the
     *        reason CONFLICT – The tracking subdomain is the same as the custom MAIL FROM domain, or Amazon SES can't
     * resolve
     *        the DNS name.
     * @param ?DnsSetupRecordsResult $bimi The outcome for the BIMI record set. This entry is present only when you request
     *        BIMI. The value can be one of the following: INCLUDED – No BIMI record exists at default._bimi below the
     * identity
     *        or inherited from its organizational domain. SKIPPED with the reason EXISTING_RECORD – A BIMI record already
     * exists
     *        there. SKIPPED with the reason CONFLICT – Amazon SES can't resolve the DNS name.
     */
    public function __construct(
        public readonly ?DnsSetupRecordsResult $dkim = null,
        public readonly ?DnsSetupRecordsResult $mailFrom = null,
        public readonly ?DnsSetupRecordsResult $dmarc = null,
        public readonly ?DnsSetupRecordsResult $tracking = null,
        public readonly ?DnsSetupRecordsResult $bimi = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::dnsSetupRecords();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DKIM = $m[0];
        self::$SCHEMA_MAIL_FROM = $m[1];
        self::$SCHEMA_DMARC = $m[2];
        self::$SCHEMA_TRACKING = $m[3];
        self::$SCHEMA_BIMI = $m[4];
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
        if (isset($this->dkim)) {
            $serializer->serializeStruct(self::$SCHEMA_DKIM, $this->dkim, 0);
        }
        if (isset($this->mailFrom)) {
            $serializer->serializeStruct(self::$SCHEMA_MAIL_FROM, $this->mailFrom, 1);
        }
        if (isset($this->dmarc)) {
            $serializer->serializeStruct(self::$SCHEMA_DMARC, $this->dmarc, 2);
        }
        if (isset($this->tracking)) {
            $serializer->serializeStruct(self::$SCHEMA_TRACKING, $this->tracking, 3);
        }
        if (isset($this->bimi)) {
            $serializer->serializeStruct(self::$SCHEMA_BIMI, $this->bimi, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dkim,
            1 => $this->mailFrom,
            2 => $this->dmarc,
            3 => $this->tracking,
            4 => $this->bimi,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dkim,
            $this->mailFrom,
            $this->dmarc,
            $this->tracking,
            $this->bimi
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
