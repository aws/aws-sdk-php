<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Output;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\AccountDetails;
use Aws\Services\Sesv2\Shape\DeliveryAttributes;
use Aws\Services\Sesv2\Shape\PricingAttributes;
use Aws\Services\Sesv2\Shape\SendQuota;
use Aws\Services\Sesv2\Shape\SuppressionAttributes;
use Aws\Services\Sesv2\Shape\VdmAttributes;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * A list of details about the email-sending capabilities of your Amazon SES account in the current Amazon Web Services
 * Region.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetAccountResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#GetAccountResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DEDICATED_IP_AUTO_WARMUP_ENABLED;
    private static Schema $SCHEMA_PRODUCTION_ACCESS_ENABLED;
    private static Schema $SCHEMA_SENDING_ENABLED;
    private static Schema $SCHEMA_ENFORCEMENT_STATUS;
    private static Schema $SCHEMA_SEND_QUOTA;
    private static Schema $SCHEMA_SUPPRESSION_ATTRIBUTES;
    private static Schema $SCHEMA_DETAILS;
    private static Schema $SCHEMA_VDM_ATTRIBUTES;
    private static Schema $SCHEMA_PRICING_ATTRIBUTES;
    private static Schema $SCHEMA_DELIVERY_ATTRIBUTES;

    public readonly bool $dedicatedIpAutoWarmupEnabled;
    public readonly bool $productionAccessEnabled;
    public readonly bool $sendingEnabled;

    /**
     * @param ?bool $dedicatedIpAutoWarmupEnabled Indicates whether or not the automatic warm-up feature is enabled for
     *        dedicated IP addresses that are associated with your account.
     * @param ?bool $productionAccessEnabled Indicates whether or not your account has production access in the current
     *        Amazon Web Services Region. If the value is false, then your account is in the sandbox. When your account is
     * in the
     *        sandbox, you can only send email to verified identities. If the value is true, then your account has
     * production
     *        access. When your account has production access, you can send email to any address. The sending quota and
     * maximum
     *        sending rate for your account vary based on your specific use case.
     * @param ?bool $sendingEnabled Indicates whether or not email sending is enabled for your Amazon SES account in the
     *        current Amazon Web Services Region.
     * @param ?string $enforcementStatus The reputation status of your Amazon SES account. The status can be one of the
     *        following: HEALTHY – There are no reputation-related issues that currently impact your account. PROBATION
     * – We've
     *        identified potential issues with your Amazon SES account. We're placing your account under review while you
     * work on
     *        correcting these issues. SHUTDOWN – Your account's ability to send email is currently paused because of an
     * issue
     *        with the email sent from your account. When you correct the issue, you can contact us and request that your
     * account's
     *        ability to send email is resumed.
     * @param ?SendQuota $sendQuota An object that contains information about the per-day and per-second sending limits for
     *        your Amazon SES account in the current Amazon Web Services Region.
     * @param ?SuppressionAttributes $suppressionAttributes An object that contains information about the email address
     *        suppression preferences for your account in the current Amazon Web Services Region.
     * @param ?AccountDetails $details An object that defines your account details.
     * @param ?VdmAttributes $vdmAttributes The VDM attributes that apply to your Amazon SES account.
     * @param ?PricingAttributes $pricingAttributes The pricing attributes that apply to your Amazon SES account, including
     *        the currently active pricing plan and any scheduled change.
     * @param ?DeliveryAttributes $deliveryAttributes The delivery attributes that apply to your Amazon SES account in the
     *        current Amazon Web Services Region.
     */
    public function __construct(
        ?bool $dedicatedIpAutoWarmupEnabled = null,
        ?bool $productionAccessEnabled = null,
        ?bool $sendingEnabled = null,
        public readonly ?string $enforcementStatus = null,
        public readonly ?SendQuota $sendQuota = null,
        public readonly ?SuppressionAttributes $suppressionAttributes = null,
        public readonly ?AccountDetails $details = null,
        public readonly ?VdmAttributes $vdmAttributes = null,
        public readonly ?PricingAttributes $pricingAttributes = null,
        public readonly ?DeliveryAttributes $deliveryAttributes = null
    ) {
        $this->dedicatedIpAutoWarmupEnabled = $dedicatedIpAutoWarmupEnabled ?? false;
        $this->productionAccessEnabled = $productionAccessEnabled ?? false;
        $this->sendingEnabled = $sendingEnabled ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getAccountResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DEDICATED_IP_AUTO_WARMUP_ENABLED = $m[0];
        self::$SCHEMA_PRODUCTION_ACCESS_ENABLED = $m[1];
        self::$SCHEMA_SENDING_ENABLED = $m[2];
        self::$SCHEMA_ENFORCEMENT_STATUS = $m[3];
        self::$SCHEMA_SEND_QUOTA = $m[4];
        self::$SCHEMA_SUPPRESSION_ATTRIBUTES = $m[5];
        self::$SCHEMA_DETAILS = $m[6];
        self::$SCHEMA_VDM_ATTRIBUTES = $m[7];
        self::$SCHEMA_PRICING_ATTRIBUTES = $m[8];
        self::$SCHEMA_DELIVERY_ATTRIBUTES = $m[9];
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
        $serializer->serializeBoolean(self::$SCHEMA_DEDICATED_IP_AUTO_WARMUP_ENABLED, $this->dedicatedIpAutoWarmupEnabled, 0);
        $serializer->serializeBoolean(self::$SCHEMA_PRODUCTION_ACCESS_ENABLED, $this->productionAccessEnabled, 1);
        $serializer->serializeBoolean(self::$SCHEMA_SENDING_ENABLED, $this->sendingEnabled, 2);
        if (isset($this->enforcementStatus)) {
            $serializer->serializeString(self::$SCHEMA_ENFORCEMENT_STATUS, $this->enforcementStatus, 3);
        }
        if (isset($this->sendQuota)) {
            $serializer->serializeStruct(self::$SCHEMA_SEND_QUOTA, $this->sendQuota, 4);
        }
        if (isset($this->suppressionAttributes)) {
            $serializer->serializeStruct(self::$SCHEMA_SUPPRESSION_ATTRIBUTES, $this->suppressionAttributes, 5);
        }
        if (isset($this->details)) {
            $serializer->serializeStruct(self::$SCHEMA_DETAILS, $this->details, 6);
        }
        if (isset($this->vdmAttributes)) {
            $serializer->serializeStruct(self::$SCHEMA_VDM_ATTRIBUTES, $this->vdmAttributes, 7);
        }
        if (isset($this->pricingAttributes)) {
            $serializer->serializeStruct(self::$SCHEMA_PRICING_ATTRIBUTES, $this->pricingAttributes, 8);
        }
        if (isset($this->deliveryAttributes)) {
            $serializer->serializeStruct(self::$SCHEMA_DELIVERY_ATTRIBUTES, $this->deliveryAttributes, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dedicatedIpAutoWarmupEnabled,
            1 => $this->productionAccessEnabled,
            2 => $this->sendingEnabled,
            3 => $this->enforcementStatus,
            4 => $this->sendQuota,
            5 => $this->suppressionAttributes,
            6 => $this->details,
            7 => $this->vdmAttributes,
            8 => $this->pricingAttributes,
            9 => $this->deliveryAttributes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dedicatedIpAutoWarmupEnabled,
            $this->productionAccessEnabled,
            $this->sendingEnabled,
            $this->enforcementStatus,
            $this->sendQuota,
            $this->suppressionAttributes,
            $this->details,
            $this->vdmAttributes,
            $this->pricingAttributes,
            $this->deliveryAttributes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
