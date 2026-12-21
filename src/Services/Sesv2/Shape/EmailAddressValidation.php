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
 * An object that defines the email address validation options for a contact list import job. When validation is
 * enabled, Amazon SES doesn't import a contact whose email address is on the account-level suppression list, or whose
 * email address validation confidence is below ConfidenceVerdictThreshold. Each contact that isn't imported is counted
 * in FailedRecordsCount and listed, with the reason, in the failed records file of the import job. To create an import
 * job with validation enabled, you need permission for ses:GetEmailAddressInsights and ses:GetSuppressedDestination, in
 * addition to ses:CreateImportJob.
 */
final class EmailAddressValidation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#EmailAddressValidation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_CONFIDENCE_VERDICT_THRESHOLD;

    public readonly ?FeatureStatus $status;
    public readonly ?EmailAddressValidationConfidenceVerdictThreshold $confidenceVerdictThreshold;

    /**
     * @param ?FeatureStatus $status Specifies whether Amazon SES validates the email addresses of the import job. If the
     *        value is ENABLED, Amazon SES validates each email address before it imports the contact. If the value is
     * DISABLED,
     *        Amazon SES imports the contacts without validation and ignores ConfidenceVerdictThreshold.
     * @param ?EmailAddressValidationConfidenceVerdictThreshold $confidenceVerdictThreshold The lowest email address
     *        validation confidence for which Amazon SES imports a contact. If you don't specify a value, Amazon SES uses
     * MANAGED.
     */
    public function __construct(
        FeatureStatus|string|null $status = null,
        EmailAddressValidationConfidenceVerdictThreshold|string|null $confidenceVerdictThreshold = null
    ) {
        $this->status = $status === null || $status instanceof FeatureStatus ? $status : FeatureStatus::fromValue($status);
        $this->confidenceVerdictThreshold = $confidenceVerdictThreshold === null || $confidenceVerdictThreshold instanceof EmailAddressValidationConfidenceVerdictThreshold ? $confidenceVerdictThreshold : EmailAddressValidationConfidenceVerdictThreshold::fromValue($confidenceVerdictThreshold);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::emailAddressValidation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_STATUS = $m[0];
        self::$SCHEMA_CONFIDENCE_VERDICT_THRESHOLD = $m[1];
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
        if (isset($this->confidenceVerdictThreshold)) {
            $serializer->serializeString(self::$SCHEMA_CONFIDENCE_VERDICT_THRESHOLD, $this->confidenceVerdictThreshold->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->status,
            1 => $this->confidenceVerdictThreshold,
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
            $this->confidenceVerdictThreshold
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
