<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\ArchivingOptions;
use Aws\Services\Sesv2\Shape\ContactListOptions;
use Aws\Services\Sesv2\Shape\DeliveryOptions;
use Aws\Services\Sesv2\Shape\MessageSecurityOptions;
use Aws\Services\Sesv2\Shape\ReputationOptions;
use Aws\Services\Sesv2\Shape\SendingOptions;
use Aws\Services\Sesv2\Shape\SuppressionOptions;
use Aws\Services\Sesv2\Shape\TrackingOptions;
use Aws\Services\Sesv2\Shape\VdmOptions;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A request to create a configuration set.
 */
final class CreateConfigurationSetRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#CreateConfigurationSetRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONFIGURATION_SET_NAME;
    private static Schema $SCHEMA_TRACKING_OPTIONS;
    private static Schema $SCHEMA_DELIVERY_OPTIONS;
    private static Schema $SCHEMA_REPUTATION_OPTIONS;
    private static Schema $SCHEMA_SENDING_OPTIONS;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_SUPPRESSION_OPTIONS;
    private static Schema $SCHEMA_VDM_OPTIONS;
    private static Schema $SCHEMA_ARCHIVING_OPTIONS;
    private static Schema $SCHEMA_MESSAGE_SECURITY_OPTIONS;
    private static Schema $SCHEMA_CONTACT_LIST_OPTIONS;

    /**
     * @param ?string $configurationSetName The name of the configuration set. The name can contain up to 64 alphanumeric
     *        characters, including letters, numbers, hyphens (-) and underscores (_) only.
     * @param ?TrackingOptions $trackingOptions An object that defines the open and click tracking options for emails that
     *        you send using the configuration set.
     * @param ?DeliveryOptions $deliveryOptions An object that defines the dedicated IP pool that is used to send emails
     *        that you send using the configuration set.
     * @param ?ReputationOptions $reputationOptions An object that defines whether or not Amazon SES collects reputation
     *        metrics for the emails that you send that use the configuration set.
     * @param ?SendingOptions $sendingOptions An object that defines whether or not Amazon SES can send email that you send
     *        using the configuration set.
     * @param list<\Aws\Services\Sesv2\Shape\Tag>|null $tags
     * @param ?SuppressionOptions $suppressionOptions An object that contains information about the suppression list
     *        preferences for the configuration set. You can optionally include a SuppressionScope to override the tenant or
     *        account suppression scope for emails sent using this configuration set.
     * @param ?VdmOptions $vdmOptions An object that defines the VDM options for emails that you send using the
     *        configuration set.
     * @param ?ArchivingOptions $archivingOptions An object that defines the MailManager archiving options for emails that
     *        you send using the configuration set.
     * @param ?MessageSecurityOptions $messageSecurityOptions The message security options to apply to the configuration
     *        set, such as the signing scheme used for messages that you send with the configuration set.
     * @param ?ContactListOptions $contactListOptions An object that contains the contact list, and optionally the topic,
     *        that Amazon SES applies to emails that you send using the configuration set. If the contact list or the topic
     * that
     *        you specify doesn't exist, the request fails with a NotFoundException. When you specify a contact list, Amazon
     * SES
     *        API v2 authorizes the request against both the configuration set and the contact list. Your IAM policy must
     * allow
     *        ses:CreateConfigurationSet on the contact list's ARN as well as on the configuration set's ARN. Otherwise, the
     *        request fails with an AccessDeniedException.
     */
    public function __construct(
        public readonly ?string $configurationSetName = null,
        public readonly ?TrackingOptions $trackingOptions = null,
        public readonly ?DeliveryOptions $deliveryOptions = null,
        public readonly ?ReputationOptions $reputationOptions = null,
        public readonly ?SendingOptions $sendingOptions = null,
        public readonly ?array $tags = null,
        public readonly ?SuppressionOptions $suppressionOptions = null,
        public readonly ?VdmOptions $vdmOptions = null,
        public readonly ?ArchivingOptions $archivingOptions = null,
        public readonly ?MessageSecurityOptions $messageSecurityOptions = null,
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
        $s = Schemas::createConfigurationSetRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONFIGURATION_SET_NAME = $m[0];
        self::$SCHEMA_TRACKING_OPTIONS = $m[1];
        self::$SCHEMA_DELIVERY_OPTIONS = $m[2];
        self::$SCHEMA_REPUTATION_OPTIONS = $m[3];
        self::$SCHEMA_SENDING_OPTIONS = $m[4];
        self::$SCHEMA_TAGS = $m[5];
        self::$SCHEMA_SUPPRESSION_OPTIONS = $m[6];
        self::$SCHEMA_VDM_OPTIONS = $m[7];
        self::$SCHEMA_ARCHIVING_OPTIONS = $m[8];
        self::$SCHEMA_MESSAGE_SECURITY_OPTIONS = $m[9];
        self::$SCHEMA_CONTACT_LIST_OPTIONS = $m[10];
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
        if (isset($this->trackingOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_TRACKING_OPTIONS, $this->trackingOptions, 1);
        }
        if (isset($this->deliveryOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_DELIVERY_OPTIONS, $this->deliveryOptions, 2);
        }
        if (isset($this->reputationOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_REPUTATION_OPTIONS, $this->reputationOptions, 3);
        }
        if (isset($this->sendingOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_SENDING_OPTIONS, $this->sendingOptions, 4);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 5);
        }
        if (isset($this->suppressionOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_SUPPRESSION_OPTIONS, $this->suppressionOptions, 6);
        }
        if (isset($this->vdmOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_VDM_OPTIONS, $this->vdmOptions, 7);
        }
        if (isset($this->archivingOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_ARCHIVING_OPTIONS, $this->archivingOptions, 8);
        }
        if (isset($this->messageSecurityOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_MESSAGE_SECURITY_OPTIONS, $this->messageSecurityOptions, 9);
        }
        if (isset($this->contactListOptions)) {
            $serializer->serializeUnion(self::$SCHEMA_CONTACT_LIST_OPTIONS, $this->contactListOptions, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->configurationSetName,
            1 => $this->trackingOptions,
            2 => $this->deliveryOptions,
            3 => $this->reputationOptions,
            4 => $this->sendingOptions,
            5 => $this->tags,
            6 => $this->suppressionOptions,
            7 => $this->vdmOptions,
            8 => $this->archivingOptions,
            9 => $this->messageSecurityOptions,
            10 => $this->contactListOptions,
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
            $this->trackingOptions,
            $this->deliveryOptions,
            $this->reputationOptions,
            $this->sendingOptions,
            $this->tags,
            $this->suppressionOptions,
            $this->vdmOptions,
            $this->archivingOptions,
            $this->messageSecurityOptions,
            $this->contactListOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
