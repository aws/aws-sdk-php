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
 * Information about a Complaint event.
 */
final class Complaint implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#Complaint';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_COMPLAINT_SUB_TYPE;
    private static Schema $SCHEMA_COMPLAINT_FEEDBACK_TYPE;

    /**
     * @param ?string $complaintSubType Can either be null or OnAccountSuppressionList. If the value is
     *        OnAccountSuppressionList, SES accepted the message, but didn't attempt to send it because it was on the
     * account-level
     *        suppression list.
     * @param ?string $complaintFeedbackType The value of the Feedback-Type field from the feedback report received from the
     *        ISP.
     */
    public function __construct(
        public readonly ?string $complaintSubType = null,
        public readonly ?string $complaintFeedbackType = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::complaint();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_COMPLAINT_SUB_TYPE = $m[0];
        self::$SCHEMA_COMPLAINT_FEEDBACK_TYPE = $m[1];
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
        if (isset($this->complaintSubType)) {
            $serializer->serializeString(self::$SCHEMA_COMPLAINT_SUB_TYPE, $this->complaintSubType, 0);
        }
        if (isset($this->complaintFeedbackType)) {
            $serializer->serializeString(self::$SCHEMA_COMPLAINT_FEEDBACK_TYPE, $this->complaintFeedbackType, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->complaintSubType,
            1 => $this->complaintFeedbackType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->complaintSubType,
            $this->complaintFeedbackType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
