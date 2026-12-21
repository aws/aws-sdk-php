<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\DnsSetupBimi;
use Aws\Services\Sesv2\Shape\DnsSetupDkim;
use Aws\Services\Sesv2\Shape\DnsSetupDmarc;
use Aws\Services\Sesv2\Shape\DnsSetupMailFrom;
use Aws\Services\Sesv2\Shape\DnsSetupTracking;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A request to create a DNS setup URL for a domain identity. Supply one block for each Domain Name System (DNS) record
 * set that you want to request. You must supply at least one of Dkim, MailFrom, Dmarc, Tracking, or Bimi. If you don't,
 * the request returns a BadRequestException. Every record uses a name at or below the domain identity.
 */
final class CreateDnsSetupUrlRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#CreateDnsSetupUrlRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EMAIL_IDENTITY;
    private static Schema $SCHEMA_DKIM;
    private static Schema $SCHEMA_MAIL_FROM;
    private static Schema $SCHEMA_DMARC;
    private static Schema $SCHEMA_TRACKING;
    private static Schema $SCHEMA_BIMI;

    /**
     * @param ?string $emailIdentity The domain identity that the DNS records apply to. This must be a domain identity in
     *        your account.
     * @param ?DnsSetupDkim $dkim Include this block to request the Easy DKIM CNAME records for the identity.
     * @param ?DnsSetupMailFrom $mailFrom Include this block to request the MX and Sender Policy Framework (SPF) records for
     *        the identity's custom MAIL FROM domain.
     * @param ?DnsSetupDmarc $dmarc Include this block to request a Domain-based Message Authentication, Reporting, and
     *        Conformance (DMARC) record for the identity. Amazon SES leaves this record out when a DMARC record already
     * exists at
     *        the identity, or at a parent domain whose DMARC policy a receiver would apply.
     * @param ?DnsSetupTracking $tracking Include this block to request the open and click tracking CNAME record for the
     *        identity, at the subdomain that you specify.
     * @param ?DnsSetupBimi $bimi Include this block to request a Brand Indicators for Message Identification (BIMI) record
     *        for the identity, at default._bimi below the domain identity. Amazon SES leaves this record out when a BIMI
     * record
     *        already exists there, or is inherited from the identity's organizational domain.
     */
    public function __construct(
        public readonly ?string $emailIdentity = null,
        public readonly ?DnsSetupDkim $dkim = null,
        public readonly ?DnsSetupMailFrom $mailFrom = null,
        public readonly ?DnsSetupDmarc $dmarc = null,
        public readonly ?DnsSetupTracking $tracking = null,
        public readonly ?DnsSetupBimi $bimi = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createDnsSetupUrlRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EMAIL_IDENTITY = $m[0];
        self::$SCHEMA_DKIM = $m[1];
        self::$SCHEMA_MAIL_FROM = $m[2];
        self::$SCHEMA_DMARC = $m[3];
        self::$SCHEMA_TRACKING = $m[4];
        self::$SCHEMA_BIMI = $m[5];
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
        if (isset($this->emailIdentity)) {
            $serializer->serializeString(self::$SCHEMA_EMAIL_IDENTITY, $this->emailIdentity, 0);
        }
        if (isset($this->dkim)) {
            $serializer->serializeStruct(self::$SCHEMA_DKIM, $this->dkim, 1);
        }
        if (isset($this->mailFrom)) {
            $serializer->serializeStruct(self::$SCHEMA_MAIL_FROM, $this->mailFrom, 2);
        }
        if (isset($this->dmarc)) {
            $serializer->serializeStruct(self::$SCHEMA_DMARC, $this->dmarc, 3);
        }
        if (isset($this->tracking)) {
            $serializer->serializeStruct(self::$SCHEMA_TRACKING, $this->tracking, 4);
        }
        if (isset($this->bimi)) {
            $serializer->serializeStruct(self::$SCHEMA_BIMI, $this->bimi, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->emailIdentity,
            1 => $this->dkim,
            2 => $this->mailFrom,
            3 => $this->dmarc,
            4 => $this->tracking,
            5 => $this->bimi,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->emailIdentity,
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
