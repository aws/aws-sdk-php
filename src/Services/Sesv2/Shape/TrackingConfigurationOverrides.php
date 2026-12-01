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
 * An object that overrides, for a single email sending request, the engagement tracking settings that would otherwise
 * apply. Use these overrides to turn open tracking or click tracking on or off for an individual message, for example
 * to suppress tracking in a transactional message that you send from an account or a configuration set that has
 * tracking enabled. Without an override, engagement tracking is determined by your account-level EngagementMetrics
 * setting, which you configure using the PutAccountVdmAttributes operation, by the EngagementMetrics setting of the
 * configuration set that the message uses, which you configure using the PutConfigurationSetVdmOptions operation, and
 * by whether that configuration set has an event destination whose MatchingEventTypes include the OPEN or CLICK event
 * types. For more information about tracking open and click events, see the Amazon SES Developer Guide.
 */
final class TrackingConfigurationOverrides implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#TrackingConfigurationOverrides';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OPEN_TRACKING_ENABLED;
    private static Schema $SCHEMA_CLICK_TRACKING_ENABLED;

    public readonly ?FeatureStatus $openTrackingEnabled;
    public readonly ?FeatureStatus $clickTrackingEnabled;

    /**
     * @param ?FeatureStatus $openTrackingEnabled Specifies whether Amazon SES tracks when the recipient opens this message.
     *        Can be one of the following: ENABLED – Amazon SES tracks opens for this message, even when your
     * account-level and
     *        configuration set settings don't enable open tracking. DISABLED – Amazon SES doesn't track opens for this
     * message,
     *        even when your account-level or configuration set settings enable open tracking. Amazon SES doesn't add the
     * tracking
     *        image to the message. If you don't specify this value, Amazon SES uses the open tracking setting that would
     * otherwise
     *        apply to the message.
     * @param ?FeatureStatus $clickTrackingEnabled Specifies whether Amazon SES tracks when the recipient clicks a link in
     *        this message. Can be one of the following: ENABLED – Amazon SES tracks clicks for this message, even when
     * your
     *        account-level and configuration set settings don't enable click tracking. DISABLED – Amazon SES doesn't
     * track
     *        clicks for this message, even when your account-level or configuration set settings enable click tracking.
     * Amazon SES
     *        doesn't rewrite the links in the message. If you don't specify this value, Amazon SES uses the click tracking
     * setting
     *        that would otherwise apply to the message. Enabling open or click tracking with an override doesn't create an
     * event
     *        destination. Amazon SES records the resulting open and click events in VDM, where you can review them using
     * VDM
     *        metrics and Message Insights. To also receive these events at a destination that you own, the configuration
     * set that
     *        the message uses must have an event destination that publishes open and click events.
     */
    public function __construct(
        FeatureStatus|string|null $openTrackingEnabled = null,
        FeatureStatus|string|null $clickTrackingEnabled = null
    ) {
        $this->openTrackingEnabled = $openTrackingEnabled === null || $openTrackingEnabled instanceof FeatureStatus ? $openTrackingEnabled : FeatureStatus::fromValue($openTrackingEnabled);
        $this->clickTrackingEnabled = $clickTrackingEnabled === null || $clickTrackingEnabled instanceof FeatureStatus ? $clickTrackingEnabled : FeatureStatus::fromValue($clickTrackingEnabled);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::trackingConfigurationOverrides();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OPEN_TRACKING_ENABLED = $m[0];
        self::$SCHEMA_CLICK_TRACKING_ENABLED = $m[1];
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
        if (isset($this->openTrackingEnabled)) {
            $serializer->serializeString(self::$SCHEMA_OPEN_TRACKING_ENABLED, $this->openTrackingEnabled->value, 0);
        }
        if (isset($this->clickTrackingEnabled)) {
            $serializer->serializeString(self::$SCHEMA_CLICK_TRACKING_ENABLED, $this->clickTrackingEnabled->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->openTrackingEnabled,
            1 => $this->clickTrackingEnabled,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->openTrackingEnabled,
            $this->clickTrackingEnabled
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
