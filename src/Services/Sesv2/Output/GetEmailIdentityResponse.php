<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Output;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\DkimAttributes;
use Aws\Services\Sesv2\Shape\IdentityType;
use Aws\Services\Sesv2\Shape\MailFromAttributes;
use Aws\Services\Sesv2\Shape\VerificationInfo;
use Aws\Services\Sesv2\Shape\VerificationStatus;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Details about an email identity.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetEmailIdentityResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#GetEmailIdentityResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FEEDBACK_FORWARDING_STATUS;
    private static Schema $SCHEMA_VERIFIED_FOR_SENDING_STATUS;
    private static Schema $SCHEMA_IDENTITY_TYPE;
    private static Schema $SCHEMA_DKIM_ATTRIBUTES;
    private static Schema $SCHEMA_MAIL_FROM_ATTRIBUTES;
    private static Schema $SCHEMA_POLICIES;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_CONFIGURATION_SET_NAME;
    private static Schema $SCHEMA_VERIFICATION_STATUS;
    private static Schema $SCHEMA_VERIFICATION_INFO;

    public readonly bool $feedbackForwardingStatus;
    public readonly bool $verifiedForSendingStatus;
    public readonly ?IdentityType $identityType;
    public readonly ?VerificationStatus $verificationStatus;

    /**
     * @param ?bool $feedbackForwardingStatus The feedback forwarding configuration for the identity. If the value is true,
     *        you receive email notifications when bounce or complaint events occur. These notifications are sent to the
     * address
     *        that you specified in the Return-Path header of the original email. You're required to have a method of
     * tracking
     *        bounces and complaints. If you haven't set up another mechanism for receiving bounce or complaint
     * notifications (for
     *        example, by setting up an event destination), you receive an email notification when these events occur (even
     * if this
     *        setting is disabled).
     * @param ?bool $verifiedForSendingStatus Specifies whether or not the identity is verified. You can only send email
     *        from verified email addresses or domains. For more information about verifying identities, see the Amazon
     * Pinpoint
     *        User Guide.
     * @param ?IdentityType $identityType The email identity type. Note: the MANAGED_DOMAIN identity type is not supported.
     * @param ?DkimAttributes $dkimAttributes An object that contains information about the DKIM attributes for the
     *        identity.
     * @param ?MailFromAttributes $mailFromAttributes An object that contains information about the Mail-From attributes for
     *        the email identity.
     * @param array<string, string>|null $policies
     * @param list<\Aws\Services\Sesv2\Shape\Tag>|null $tags
     * @param ?string $configurationSetName The configuration set used by default when sending from this identity.
     * @param ?VerificationStatus $verificationStatus The verification status of the identity. The status can be one of the
     *        following: PENDING – The verification process was initiated, but Amazon SES hasn't yet been able to verify
     * the
     *        identity. SUCCESS – The verification process completed successfully. FAILED – The verification process
     * failed.
     *        TEMPORARY_FAILURE – A temporary issue is preventing Amazon SES from determining the verification status of
     * the
     *        identity. NOT_STARTED – The verification process hasn't been initiated for the identity.
     * @param ?VerificationInfo $verificationInfo An object that contains additional information about the verification
     *        status for the identity.
     */
    public function __construct(
        ?bool $feedbackForwardingStatus = null,
        ?bool $verifiedForSendingStatus = null,
        IdentityType|string|null $identityType = null,
        public readonly ?DkimAttributes $dkimAttributes = null,
        public readonly ?MailFromAttributes $mailFromAttributes = null,
        public readonly ?array $policies = null,
        public readonly ?array $tags = null,
        public readonly ?string $configurationSetName = null,
        VerificationStatus|string|null $verificationStatus = null,
        public readonly ?VerificationInfo $verificationInfo = null
    ) {
        $this->feedbackForwardingStatus = $feedbackForwardingStatus ?? false;
        $this->verifiedForSendingStatus = $verifiedForSendingStatus ?? false;
        $this->identityType = $identityType === null || $identityType instanceof IdentityType ? $identityType : IdentityType::fromValue($identityType);
        $this->verificationStatus = $verificationStatus === null || $verificationStatus instanceof VerificationStatus ? $verificationStatus : VerificationStatus::fromValue($verificationStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getEmailIdentityResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FEEDBACK_FORWARDING_STATUS = $m[0];
        self::$SCHEMA_VERIFIED_FOR_SENDING_STATUS = $m[1];
        self::$SCHEMA_IDENTITY_TYPE = $m[2];
        self::$SCHEMA_DKIM_ATTRIBUTES = $m[3];
        self::$SCHEMA_MAIL_FROM_ATTRIBUTES = $m[4];
        self::$SCHEMA_POLICIES = $m[5];
        self::$SCHEMA_TAGS = $m[6];
        self::$SCHEMA_CONFIGURATION_SET_NAME = $m[7];
        self::$SCHEMA_VERIFICATION_STATUS = $m[8];
        self::$SCHEMA_VERIFICATION_INFO = $m[9];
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
        $serializer->serializeBoolean(self::$SCHEMA_FEEDBACK_FORWARDING_STATUS, $this->feedbackForwardingStatus, 0);
        $serializer->serializeBoolean(self::$SCHEMA_VERIFIED_FOR_SENDING_STATUS, $this->verifiedForSendingStatus, 1);
        if (isset($this->identityType)) {
            $serializer->serializeString(self::$SCHEMA_IDENTITY_TYPE, $this->identityType->value, 2);
        }
        if (isset($this->dkimAttributes)) {
            $serializer->serializeStruct(self::$SCHEMA_DKIM_ATTRIBUTES, $this->dkimAttributes, 3);
        }
        if (isset($this->mailFromAttributes)) {
            $serializer->serializeStruct(self::$SCHEMA_MAIL_FROM_ATTRIBUTES, $this->mailFromAttributes, 4);
        }
        if (isset($this->policies)) {
            $serializer->serializeMap(self::$SCHEMA_POLICIES, $this->policies, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
        if (isset($this->configurationSetName)) {
            $serializer->serializeString(self::$SCHEMA_CONFIGURATION_SET_NAME, $this->configurationSetName, 7);
        }
        if (isset($this->verificationStatus)) {
            $serializer->serializeString(self::$SCHEMA_VERIFICATION_STATUS, $this->verificationStatus->value, 8);
        }
        if (isset($this->verificationInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_VERIFICATION_INFO, $this->verificationInfo, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->feedbackForwardingStatus,
            1 => $this->verifiedForSendingStatus,
            2 => $this->identityType,
            3 => $this->dkimAttributes,
            4 => $this->mailFromAttributes,
            5 => $this->policies,
            6 => $this->tags,
            7 => $this->configurationSetName,
            8 => $this->verificationStatus,
            9 => $this->verificationInfo,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->feedbackForwardingStatus,
            $this->verifiedForSendingStatus,
            $this->identityType,
            $this->dkimAttributes,
            $this->mailFromAttributes,
            $this->policies,
            $this->tags,
            $this->configurationSetName,
            $this->verificationStatus,
            $this->verificationInfo
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
