<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A request to set the attributes that control how bounce and complaint events are processed.
 */
final class PutEmailIdentityFeedbackAttributesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#PutEmailIdentityFeedbackAttributesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EMAIL_IDENTITY;
    private static Schema $SCHEMA_EMAIL_FORWARDING_ENABLED;

    /**
     * @param ?string $emailIdentity The email identity.
     * @param ?bool $emailForwardingEnabled Sets the feedback forwarding configuration for the identity. If the value is
     *        true, you receive email notifications when bounce or complaint events occur. These notifications are sent to
     * the
     *        address that you specified in the Return-Path header of the original email. You're required to have a method
     * of
     *        tracking bounces and complaints. If you haven't set up another mechanism for receiving bounce or complaint
     *        notifications (for example, by setting up an event destination), you receive an email notification when these
     * events
     *        occur (even if this setting is disabled).
     */
    public function __construct(
        public readonly ?string $emailIdentity = null,
        public readonly ?bool $emailForwardingEnabled = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putEmailIdentityFeedbackAttributesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EMAIL_IDENTITY = $m[0];
        self::$SCHEMA_EMAIL_FORWARDING_ENABLED = $m[1];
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
        if (isset($this->emailForwardingEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_EMAIL_FORWARDING_ENABLED, $this->emailForwardingEnabled, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->emailIdentity,
            1 => $this->emailForwardingEnabled,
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
            $this->emailForwardingEnabled
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
