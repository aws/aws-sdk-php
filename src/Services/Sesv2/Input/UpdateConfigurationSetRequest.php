<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\ContactListOptions;
use Aws\Services\Sesv2\Shape\MessageSecurityOptions;
use Aws\Services\Sesv2\Shape\TrackingOptions;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A request to update the configuration of an existing configuration set.
 */
final class UpdateConfigurationSetRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#UpdateConfigurationSetRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONFIGURATION_SET_NAME;
    private static Schema $SCHEMA_MESSAGE_SECURITY_OPTIONS;
    private static Schema $SCHEMA_TRACKING_OPTIONS;
    private static Schema $SCHEMA_CONTACT_LIST_OPTIONS;

    /**
     * @param ?string $configurationSetName The name of the configuration set to update.
     * @param ?MessageSecurityOptions $messageSecurityOptions The security options that apply to the MIME message itself for
     *        messages sent with the configuration set.
     * @param ?TrackingOptions $trackingOptions The tracking options to update for the configuration set. Use the
     *        MessageThreading member to change the message threading options. You can specify only the message threading
     * members
     *        that you want to change. Amazon SES API v2 does not change the members that you omit. To change the custom
     * tracking
     *        domain, use PutConfigurationSetTrackingOptions.
     * @param ?ContactListOptions $contactListOptions An object that contains the contact list, and optionally the topic,
     *        that Amazon SES applies to emails that you send using the configuration set. If you specify this value, it
     * replaces
     *        the stored value. To stop applying a contact list or topic, specify NoContactListOptions. If the contact list
     * or the
     *        topic that you specify doesn't exist, the request fails with a NotFoundException. When you specify a contact
     * list,
     *        Amazon SES API v2 authorizes the request against both the configuration set and the contact list. Your IAM
     * policy
     *        must allow ses:UpdateConfigurationSet on the contact list's ARN as well as on the configuration set's ARN.
     * Otherwise,
     *        the request fails with an AccessDeniedException.
     */
    public function __construct(
        public readonly ?string $configurationSetName = null,
        public readonly ?MessageSecurityOptions $messageSecurityOptions = null,
        public readonly ?TrackingOptions $trackingOptions = null,
        public readonly ?ContactListOptions $contactListOptions = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::updateConfigurationSetRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONFIGURATION_SET_NAME = $m[0];
        self::$SCHEMA_MESSAGE_SECURITY_OPTIONS = $m[1];
        self::$SCHEMA_TRACKING_OPTIONS = $m[2];
        self::$SCHEMA_CONTACT_LIST_OPTIONS = $m[3];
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
        if (isset($this->configurationSetName)) {
            $serializer->serializeString(self::$SCHEMA_CONFIGURATION_SET_NAME, $this->configurationSetName, 0);
        }
        if (isset($this->messageSecurityOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_MESSAGE_SECURITY_OPTIONS, $this->messageSecurityOptions, 1);
        }
        if (isset($this->trackingOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_TRACKING_OPTIONS, $this->trackingOptions, 2);
        }
        if (isset($this->contactListOptions)) {
            $serializer->serializeUnion(self::$SCHEMA_CONTACT_LIST_OPTIONS, $this->contactListOptions, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->configurationSetName,
            1 => $this->messageSecurityOptions,
            2 => $this->trackingOptions,
            3 => $this->contactListOptions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->configurationSetName,
            $this->messageSecurityOptions,
            $this->trackingOptions,
            $this->contactListOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
