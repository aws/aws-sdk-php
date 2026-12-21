<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\ConfigurationOverrides;
use Aws\Services\Sesv2\Shape\Destination;
use Aws\Services\Sesv2\Shape\EmailContent;
use Aws\Services\Sesv2\Shape\ListManagementOptions;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Represents a request to send a single formatted email using Amazon SES. For more information, see the Amazon SES
 * Developer Guide.
 */
final class SendEmailRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#SendEmailRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONTENT;
    private static Schema $SCHEMA_FROM_EMAIL_ADDRESS;
    private static Schema $SCHEMA_FROM_EMAIL_ADDRESS_IDENTITY_ARN;
    private static Schema $SCHEMA_DESTINATION;
    private static Schema $SCHEMA_REPLY_TO_ADDRESSES;
    private static Schema $SCHEMA_FEEDBACK_FORWARDING_EMAIL_ADDRESS;
    private static Schema $SCHEMA_FEEDBACK_FORWARDING_EMAIL_ADDRESS_IDENTITY_ARN;
    private static Schema $SCHEMA_EMAIL_TAGS;
    private static Schema $SCHEMA_CONFIGURATION_SET_NAME;
    private static Schema $SCHEMA_ENDPOINT_ID;
    private static Schema $SCHEMA_TENANT_NAME;
    private static Schema $SCHEMA_LIST_MANAGEMENT_OPTIONS;
    private static Schema $SCHEMA_CONFIGURATION_OVERRIDES;

    /**
     * @param ?EmailContent $content An object that contains the body of the message. You can send either a Simple message,
     *        Raw message, or a Templated message.
     * @param ?string $fromEmailAddress The email address to use as the "From" address for the email. The address that you
     *        specify has to be verified.
     * @param ?string $fromEmailAddressIdentityArn This parameter is used only for sending authorization. It is the ARN of
     *        the identity that is associated with the sending authorization policy that permits you to use the email
     * address
     *        specified in the FromEmailAddress parameter. For example, if the owner of example.com (which has ARN
     *        arn:aws:ses:us-east-1:123456789012:identity/example.com) attaches a policy to it that authorizes you to use
     *        sender@example.com, then you would specify the FromEmailAddressIdentityArn to be
     *        arn:aws:ses:us-east-1:123456789012:identity/example.com, and the FromEmailAddress to be sender@example.com.
     * For more
     *        information about sending authorization, see the Amazon SES Developer Guide. For Raw emails, the
     *        FromEmailAddressIdentityArn value overrides the X-SES-SOURCE-ARN and X-SES-FROM-ARN headers specified in raw
     * email
     *        message content.
     * @param ?Destination $destination An object that contains the recipients of the email message.
     * @param list<string>|null $replyToAddresses
     * @param ?string $feedbackForwardingEmailAddress The address that you want bounce and complaint notifications to be
     *        sent to.
     * @param ?string $feedbackForwardingEmailAddressIdentityArn This parameter is used only for sending authorization. It
     *        is the ARN of the identity that is associated with the sending authorization policy that permits you to use
     * the email
     *        address specified in the FeedbackForwardingEmailAddress parameter. For example, if the owner of example.com
     * (which
     *        has ARN arn:aws:ses:us-east-1:123456789012:identity/example.com) attaches a policy to it that authorizes you
     * to use
     *        feedback@example.com, then you would specify the FeedbackForwardingEmailAddressIdentityArn to be
     *        arn:aws:ses:us-east-1:123456789012:identity/example.com, and the FeedbackForwardingEmailAddress to be
     *        feedback@example.com. For more information about sending authorization, see the Amazon SES Developer Guide.
     * @param list<\Aws\Services\Sesv2\Shape\MessageTag>|null $emailTags
     * @param ?string $configurationSetName The name of the configuration set to use when sending the email.
     * @param ?string $endpointId The ID of the multi-region endpoint (global-endpoint).
     * @param ?string $tenantName The name of the tenant through which this email will be sent. The email sending operation
     *        will only succeed if all referenced resources (identities, configuration sets, and templates) are associated
     * with
     *        this tenant.
     * @param ?ListManagementOptions $listManagementOptions An object used to specify a list or topic to which an email
     *        belongs, which will be used when a contact chooses to unsubscribe. If the configuration set that the email
     * uses
     *        specifies ContactListOptions, this value overrides it for this email.
     * @param ?ConfigurationOverrides $configurationOverrides An object that overrides, for this message only, settings that
     *        would otherwise apply to it. Each setting that you don't override keeps the value that already applies.
     */
    public function __construct(
        public readonly ?EmailContent $content = null,
        public readonly ?string $fromEmailAddress = null,
        public readonly ?string $fromEmailAddressIdentityArn = null,
        public readonly ?Destination $destination = null,
        public readonly ?array $replyToAddresses = null,
        public readonly ?string $feedbackForwardingEmailAddress = null,
        public readonly ?string $feedbackForwardingEmailAddressIdentityArn = null,
        public readonly ?array $emailTags = null,
        public readonly ?string $configurationSetName = null,
        public readonly ?string $endpointId = null,
        public readonly ?string $tenantName = null,
        public readonly ?ListManagementOptions $listManagementOptions = null,
        public readonly ?ConfigurationOverrides $configurationOverrides = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::sendEmailRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONTENT = $m[0];
        self::$SCHEMA_FROM_EMAIL_ADDRESS = $m[1];
        self::$SCHEMA_FROM_EMAIL_ADDRESS_IDENTITY_ARN = $m[2];
        self::$SCHEMA_DESTINATION = $m[3];
        self::$SCHEMA_REPLY_TO_ADDRESSES = $m[4];
        self::$SCHEMA_FEEDBACK_FORWARDING_EMAIL_ADDRESS = $m[5];
        self::$SCHEMA_FEEDBACK_FORWARDING_EMAIL_ADDRESS_IDENTITY_ARN = $m[6];
        self::$SCHEMA_EMAIL_TAGS = $m[7];
        self::$SCHEMA_CONFIGURATION_SET_NAME = $m[8];
        self::$SCHEMA_ENDPOINT_ID = $m[9];
        self::$SCHEMA_TENANT_NAME = $m[10];
        self::$SCHEMA_LIST_MANAGEMENT_OPTIONS = $m[11];
        self::$SCHEMA_CONFIGURATION_OVERRIDES = $m[12];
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
        if (isset($this->content)) {
            $serializer->serializeStruct(self::$SCHEMA_CONTENT, $this->content, 0);
        }
        if (isset($this->fromEmailAddress)) {
            $serializer->serializeString(self::$SCHEMA_FROM_EMAIL_ADDRESS, $this->fromEmailAddress, 1);
        }
        if (isset($this->fromEmailAddressIdentityArn)) {
            $serializer->serializeString(self::$SCHEMA_FROM_EMAIL_ADDRESS_IDENTITY_ARN, $this->fromEmailAddressIdentityArn, 2);
        }
        if (isset($this->destination)) {
            $serializer->serializeStruct(self::$SCHEMA_DESTINATION, $this->destination, 3);
        }
        if (isset($this->replyToAddresses)) {
            $serializer->serializeList(self::$SCHEMA_REPLY_TO_ADDRESSES, $this->replyToAddresses, 4);
        }
        if (isset($this->feedbackForwardingEmailAddress)) {
            $serializer->serializeString(self::$SCHEMA_FEEDBACK_FORWARDING_EMAIL_ADDRESS, $this->feedbackForwardingEmailAddress, 5);
        }
        if (isset($this->feedbackForwardingEmailAddressIdentityArn)) {
            $serializer->serializeString(self::$SCHEMA_FEEDBACK_FORWARDING_EMAIL_ADDRESS_IDENTITY_ARN, $this->feedbackForwardingEmailAddressIdentityArn, 6);
        }
        if (isset($this->emailTags)) {
            $serializer->serializeList(self::$SCHEMA_EMAIL_TAGS, $this->emailTags, 7);
        }
        if (isset($this->configurationSetName)) {
            $serializer->serializeString(self::$SCHEMA_CONFIGURATION_SET_NAME, $this->configurationSetName, 8);
        }
        if (isset($this->endpointId)) {
            $serializer->serializeString(self::$SCHEMA_ENDPOINT_ID, $this->endpointId, 9);
        }
        if (isset($this->tenantName)) {
            $serializer->serializeString(self::$SCHEMA_TENANT_NAME, $this->tenantName, 10);
        }
        if (isset($this->listManagementOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_LIST_MANAGEMENT_OPTIONS, $this->listManagementOptions, 11);
        }
        if (isset($this->configurationOverrides)) {
            $serializer->serializeStruct(self::$SCHEMA_CONFIGURATION_OVERRIDES, $this->configurationOverrides, 12);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->content,
            1 => $this->fromEmailAddress,
            2 => $this->fromEmailAddressIdentityArn,
            3 => $this->destination,
            4 => $this->replyToAddresses,
            5 => $this->feedbackForwardingEmailAddress,
            6 => $this->feedbackForwardingEmailAddressIdentityArn,
            7 => $this->emailTags,
            8 => $this->configurationSetName,
            9 => $this->endpointId,
            10 => $this->tenantName,
            11 => $this->listManagementOptions,
            12 => $this->configurationOverrides,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->content,
            $this->fromEmailAddress,
            $this->fromEmailAddressIdentityArn,
            $this->destination,
            $this->replyToAddresses,
            $this->feedbackForwardingEmailAddress,
            $this->feedbackForwardingEmailAddressIdentityArn,
            $this->emailTags,
            $this->configurationSetName,
            $this->endpointId,
            $this->tenantName,
            $this->listManagementOptions,
            $this->configurationOverrides
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
