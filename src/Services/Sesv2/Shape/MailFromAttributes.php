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
 * A list of attributes that are associated with a MAIL FROM domain.
 */
final class MailFromAttributes implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#MailFromAttributes';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MAIL_FROM_DOMAIN;
    private static Schema $SCHEMA_MAIL_FROM_DOMAIN_STATUS;
    private static Schema $SCHEMA_BEHAVIOR_ON_MX_FAILURE;

    public readonly ?MailFromDomainStatus $mailFromDomainStatus;
    public readonly ?BehaviorOnMxFailure $behaviorOnMxFailure;

    /**
     * @param ?string $mailFromDomain The name of a domain that an email identity uses as a custom MAIL FROM domain.
     * @param ?MailFromDomainStatus $mailFromDomainStatus The status of the MAIL FROM domain. This status can have the
     *        following values: PENDING – Amazon SES hasn't started searching for the MX record yet. SUCCESS – Amazon
     * SES
     *        detected the required MX record for the MAIL FROM domain. FAILED – Amazon SES can't find the required MX
     * record, or
     *        the record no longer exists. TEMPORARY_FAILURE – A temporary issue occurred, which prevented Amazon SES from
     *        determining the status of the MAIL FROM domain.
     * @param ?BehaviorOnMxFailure $behaviorOnMxFailure The action to take if the required MX record can't be found when you
     *        send an email. When you set this value to USE_DEFAULT_VALUE, the mail is sent using amazonses.com as the MAIL
     * FROM
     *        domain. When you set this value to REJECT_MESSAGE, the Amazon SES API v2 returns a
     * MailFromDomainNotVerifiedException
     *        error, and doesn't attempt to deliver the email. These behaviors are taken when the custom MAIL FROM domain
     *        configuration is in the PENDING, FAILED, and TEMPORARY_FAILURE states.
     */
    public function __construct(
        public readonly ?string $mailFromDomain = null,
        MailFromDomainStatus|string|null $mailFromDomainStatus = null,
        BehaviorOnMxFailure|string|null $behaviorOnMxFailure = null
    ) {
        $this->mailFromDomainStatus = $mailFromDomainStatus === null || $mailFromDomainStatus instanceof MailFromDomainStatus ? $mailFromDomainStatus : MailFromDomainStatus::fromValue($mailFromDomainStatus);
        $this->behaviorOnMxFailure = $behaviorOnMxFailure === null || $behaviorOnMxFailure instanceof BehaviorOnMxFailure ? $behaviorOnMxFailure : BehaviorOnMxFailure::fromValue($behaviorOnMxFailure);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::mailFromAttributes();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MAIL_FROM_DOMAIN = $m[0];
        self::$SCHEMA_MAIL_FROM_DOMAIN_STATUS = $m[1];
        self::$SCHEMA_BEHAVIOR_ON_MX_FAILURE = $m[2];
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
        if (isset($this->mailFromDomain)) {
            $serializer->serializeString(self::$SCHEMA_MAIL_FROM_DOMAIN, $this->mailFromDomain, 0);
        }
        if (isset($this->mailFromDomainStatus)) {
            $serializer->serializeString(self::$SCHEMA_MAIL_FROM_DOMAIN_STATUS, $this->mailFromDomainStatus->value, 1);
        }
        if (isset($this->behaviorOnMxFailure)) {
            $serializer->serializeString(self::$SCHEMA_BEHAVIOR_ON_MX_FAILURE, $this->behaviorOnMxFailure->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->mailFromDomain,
            1 => $this->mailFromDomainStatus,
            2 => $this->behaviorOnMxFailure,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->mailFromDomain,
            $this->mailFromDomainStatus,
            $this->behaviorOnMxFailure
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
