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
 * The result of the SendBulkEmail operation of each specified BulkEmailEntry.
 */
final class BulkEmailEntryResult implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#BulkEmailEntryResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_ERROR;
    private static Schema $SCHEMA_MESSAGE_ID;

    public readonly ?BulkEmailStatus $status;

    /**
     * @param ?BulkEmailStatus $status The status of a message sent using the SendBulkEmail operation. Possible values for
     *        this parameter include: SUCCESS – Amazon SES accepted the message, and will attempt to deliver it to the
     *        recipients. MESSAGE_REJECTED – The message was rejected because it contained a virus.
     * MAIL_FROM_DOMAIN_NOT_VERIFIED
     *        – The sender's email address or domain was not verified. CONFIGURATION_SET_NOT_FOUND – The configuration
     * set you
     *        specified does not exist. TEMPLATE_NOT_FOUND – The template you specified does not exist. ACCOUNT_SUSPENDED
     * –
     *        Your account has been shut down because of issues related to your email sending practices. ACCOUNT_THROTTLED
     * – The
     *        number of emails you can send has been reduced because your account has exceeded its allocated sending limit.
     *        ACCOUNT_DAILY_QUOTA_EXCEEDED – You have reached or exceeded the maximum number of emails you can send from
     * your
     *        account in a 24-hour period. INVALID_SENDING_POOL_NAME – The configuration set you specified refers to an IP
     * pool
     *        that does not exist. ACCOUNT_SENDING_PAUSED – Email sending for the Amazon SES account was disabled using
     * the
     *        PutAccountSendingAttributes operation. CONFIGURATION_SET_SENDING_PAUSED – Email sending for this
     * configuration set
     *        was disabled using the PutConfigurationSetSendingOptions operation. INVALID_PARAMETER – One or more of the
     *        parameters you specified when calling this operation was invalid. See the error message for additional
     * information.
     *        TRANSIENT_FAILURE – Amazon SES was unable to process your request because of a temporary issue. FAILED –
     * Amazon
     *        SES was unable to process your request. See the error message for additional information.
     * @param ?string $error A description of an error that prevented a message being sent using the SendBulkEmail
     *        operation.
     * @param ?string $messageId The unique message identifier returned from the SendBulkEmail operation.
     */
    public function __construct(
        BulkEmailStatus|string|null $status = null,
        public readonly ?string $error = null,
        public readonly ?string $messageId = null
    ) {
        $this->status = $status === null || $status instanceof BulkEmailStatus ? $status : BulkEmailStatus::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::bulkEmailEntryResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_STATUS = $m[0];
        self::$SCHEMA_ERROR = $m[1];
        self::$SCHEMA_MESSAGE_ID = $m[2];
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
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 0);
        }
        if (isset($this->error)) {
            $serializer->serializeString(self::$SCHEMA_ERROR, $this->error, 1);
        }
        if (isset($this->messageId)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE_ID, $this->messageId, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->status,
            1 => $this->error,
            2 => $this->messageId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->status,
            $this->error,
            $this->messageId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
