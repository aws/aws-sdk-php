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
 * The VDM attributes that apply to your Amazon SES account.
 */
final class VdmAttributes implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#VdmAttributes';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VDM_ENABLED;
    private static Schema $SCHEMA_DASHBOARD_ATTRIBUTES;
    private static Schema $SCHEMA_GUARDIAN_ATTRIBUTES;

    public readonly ?FeatureStatus $vdmEnabled;

    /**
     * @param ?FeatureStatus $vdmEnabled Specifies the status of your VDM configuration. Can be one of the following:
     *        ENABLED – Amazon SES enables VDM for your account. DISABLED – Amazon SES disables VDM for your account.
     * @param ?DashboardAttributes $dashboardAttributes Specifies additional settings for your VDM configuration as
     *        applicable to the Dashboard.
     * @param ?GuardianAttributes $guardianAttributes Specifies additional settings for your VDM configuration as applicable
     *        to the Guardian.
     */
    public function __construct(
        FeatureStatus|string|null $vdmEnabled = null,
        public readonly ?DashboardAttributes $dashboardAttributes = null,
        public readonly ?GuardianAttributes $guardianAttributes = null
    ) {
        $this->vdmEnabled = $vdmEnabled === null || $vdmEnabled instanceof FeatureStatus ? $vdmEnabled : FeatureStatus::fromValue($vdmEnabled);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vdmAttributes();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VDM_ENABLED = $m[0];
        self::$SCHEMA_DASHBOARD_ATTRIBUTES = $m[1];
        self::$SCHEMA_GUARDIAN_ATTRIBUTES = $m[2];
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
        if (isset($this->vdmEnabled)) {
            $serializer->serializeString(self::$SCHEMA_VDM_ENABLED, $this->vdmEnabled->value, 0);
        }
        if (isset($this->dashboardAttributes)) {
            $serializer->serializeStruct(self::$SCHEMA_DASHBOARD_ATTRIBUTES, $this->dashboardAttributes, 1);
        }
        if (isset($this->guardianAttributes)) {
            $serializer->serializeStruct(self::$SCHEMA_GUARDIAN_ATTRIBUTES, $this->guardianAttributes, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vdmEnabled,
            1 => $this->dashboardAttributes,
            2 => $this->guardianAttributes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->vdmEnabled,
            $this->dashboardAttributes,
            $this->guardianAttributes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
