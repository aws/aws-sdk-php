<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\BehaviorOnMxFailure;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A request to configure the custom MAIL FROM domain for a verified identity.
 */
final class PutEmailIdentityMailFromAttributesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#PutEmailIdentityMailFromAttributesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EMAIL_IDENTITY;
    private static Schema $SCHEMA_MAIL_FROM_DOMAIN;
    private static Schema $SCHEMA_BEHAVIOR_ON_MX_FAILURE;

    public readonly ?BehaviorOnMxFailure $behaviorOnMxFailure;

    /**
     * @param ?string $emailIdentity The verified email identity.
     * @param ?string $mailFromDomain The custom MAIL FROM domain that you want the verified identity to use. The MAIL FROM
     *        domain must meet the following criteria: It has to be a subdomain of the verified identity. It can't be used
     * to
     *        receive email. It can't be used in a "From" address if the MAIL FROM domain is a destination for feedback
     * forwarding
     *        emails.
     * @param ?BehaviorOnMxFailure $behaviorOnMxFailure The action to take if the required MX record isn't found when you
     *        send an email. When you set this value to USE_DEFAULT_VALUE, the mail is sent using amazonses.com as the MAIL
     * FROM
     *        domain. When you set this value to REJECT_MESSAGE, the Amazon SES API v2 returns a
     * MailFromDomainNotVerifiedException
     *        error, and doesn't attempt to deliver the email. These behaviors are taken when the custom MAIL FROM domain
     *        configuration is in the PENDING, FAILED, and TEMPORARY_FAILURE states.
     */
    public function __construct(
        public readonly ?string $emailIdentity = null,
        public readonly ?string $mailFromDomain = null,
        BehaviorOnMxFailure|string|null $behaviorOnMxFailure = null
    ) {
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
        $s = Schemas::putEmailIdentityMailFromAttributesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EMAIL_IDENTITY = $m[0];
        self::$SCHEMA_MAIL_FROM_DOMAIN = $m[1];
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
        if (isset($this->emailIdentity)) {
            $serializer->serializeString(self::$SCHEMA_EMAIL_IDENTITY, $this->emailIdentity, 0);
        }
        if (isset($this->mailFromDomain)) {
            $serializer->serializeString(self::$SCHEMA_MAIL_FROM_DOMAIN, $this->mailFromDomain, 1);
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
            0 => $this->emailIdentity,
            1 => $this->mailFromDomain,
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
            $this->emailIdentity,
            $this->mailFromDomain,
            $this->behaviorOnMxFailure
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
