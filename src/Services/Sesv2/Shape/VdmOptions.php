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
 * An object that defines the VDM settings that apply to emails that you send using the configuration set.
 */
final class VdmOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#VdmOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DASHBOARD_OPTIONS;
    private static Schema $SCHEMA_GUARDIAN_OPTIONS;

    /**
     * @param ?DashboardOptions $dashboardOptions Specifies additional settings for your VDM configuration as applicable to
     *        the Dashboard.
     * @param ?GuardianOptions $guardianOptions Specifies additional settings for your VDM configuration as applicable to
     *        the Guardian.
     */
    public function __construct(
        public readonly ?DashboardOptions $dashboardOptions = null,
        public readonly ?GuardianOptions $guardianOptions = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vdmOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DASHBOARD_OPTIONS = $m[0];
        self::$SCHEMA_GUARDIAN_OPTIONS = $m[1];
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
        if (isset($this->dashboardOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_DASHBOARD_OPTIONS, $this->dashboardOptions, 0);
        }
        if (isset($this->guardianOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_GUARDIAN_OPTIONS, $this->guardianOptions, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dashboardOptions,
            1 => $this->guardianOptions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dashboardOptions,
            $this->guardianOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
