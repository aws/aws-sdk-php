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
 * An object that defines the tracking options for a configuration set. When you use the Amazon SES API v2 to send an
 * email, it contains an invisible image that's used to track when recipients open your email. If your email contains
 * links, those links are changed slightly in order to track when recipients click them. These images and links include
 * references to a domain operated by Amazon Web Services. You can optionally configure the Amazon SES to use a domain
 * that you operate for these images and links. This object also holds the message threading options of the
 * configuration set. You must specify CustomRedirectDomain, MessageThreading, or both.
 */
final class TrackingOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#TrackingOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CUSTOM_REDIRECT_DOMAIN;
    private static Schema $SCHEMA_HTTPS_POLICY;
    private static Schema $SCHEMA_MESSAGE_THREADING;

    public readonly string $customRedirectDomain;
    public readonly ?HttpsPolicy $httpsPolicy;

    /**
     * @param ?string $customRedirectDomain The domain to use for tracking open and click events. This value is optional
     *        when you specify MessageThreading.
     * @param ?HttpsPolicy $httpsPolicy The https policy to use for tracking open and click events.
     * @param ?MessageThreading $messageThreading An object that defines the message threading options for emails that you
     *        send using the configuration set. When you enable message threading, Amazon SES API v2 adds a Reply-To header
     * and an
     *        X-SES-CONVERSATION-ID header to each email. Replies from your recipients go to the Mail Manager rule set that
     * you
     *        specify.
     */
    public function __construct(
        ?string $customRedirectDomain = null,
        HttpsPolicy|string|null $httpsPolicy = null,
        public readonly ?MessageThreading $messageThreading = null
    ) {
        $this->customRedirectDomain = $customRedirectDomain ?? '';
        $this->httpsPolicy = $httpsPolicy === null || $httpsPolicy instanceof HttpsPolicy ? $httpsPolicy : HttpsPolicy::fromValue($httpsPolicy);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::trackingOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CUSTOM_REDIRECT_DOMAIN = $m[0];
        self::$SCHEMA_HTTPS_POLICY = $m[1];
        self::$SCHEMA_MESSAGE_THREADING = $m[2];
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
        $serializer->serializeString(self::$SCHEMA_CUSTOM_REDIRECT_DOMAIN, $this->customRedirectDomain, 0);
        if (isset($this->httpsPolicy)) {
            $serializer->serializeString(self::$SCHEMA_HTTPS_POLICY, $this->httpsPolicy->value, 1);
        }
        if (isset($this->messageThreading)) {
            $serializer->serializeStruct(self::$SCHEMA_MESSAGE_THREADING, $this->messageThreading, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->customRedirectDomain,
            1 => $this->httpsPolicy,
            2 => $this->messageThreading,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->customRedirectDomain,
            $this->httpsPolicy,
            $this->messageThreading
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
