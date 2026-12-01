<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes a custom configuration for a System Integrity Protection (SIP) modification task.
 */
final class MacSystemIntegrityProtectionConfigurationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#MacSystemIntegrityProtectionConfigurationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_APPLE_INTERNAL;
    private static Schema $SCHEMA_BASE_SYSTEM;
    private static Schema $SCHEMA_DEBUGGING_RESTRICTIONS;
    private static Schema $SCHEMA_D_TRACE_RESTRICTIONS;
    private static Schema $SCHEMA_FILESYSTEM_PROTECTIONS;
    private static Schema $SCHEMA_KEXT_SIGNING;
    private static Schema $SCHEMA_NVRAM_PROTECTIONS;

    public readonly ?MacSystemIntegrityProtectionSettingStatus $appleInternal;
    public readonly ?MacSystemIntegrityProtectionSettingStatus $baseSystem;
    public readonly ?MacSystemIntegrityProtectionSettingStatus $debuggingRestrictions;
    public readonly ?MacSystemIntegrityProtectionSettingStatus $dTraceRestrictions;
    public readonly ?MacSystemIntegrityProtectionSettingStatus $filesystemProtections;
    public readonly ?MacSystemIntegrityProtectionSettingStatus $kextSigning;
    public readonly ?MacSystemIntegrityProtectionSettingStatus $nvramProtections;

    /**
     * @param ?MacSystemIntegrityProtectionSettingStatus $appleInternal Enables or disables Apple Internal.
     * @param ?MacSystemIntegrityProtectionSettingStatus $baseSystem Enables or disables Base System.
     * @param ?MacSystemIntegrityProtectionSettingStatus $debuggingRestrictions Enables or disables Debugging Restrictions.
     * @param ?MacSystemIntegrityProtectionSettingStatus $dTraceRestrictions Enables or disables Dtrace Restrictions.
     * @param ?MacSystemIntegrityProtectionSettingStatus $filesystemProtections Enables or disables Filesystem Protections.
     * @param ?MacSystemIntegrityProtectionSettingStatus $kextSigning Enables or disables Kext Signing.
     * @param ?MacSystemIntegrityProtectionSettingStatus $nvramProtections Enables or disables Nvram Protections.
     */
    public function __construct(
        MacSystemIntegrityProtectionSettingStatus|string|null $appleInternal = null,
        MacSystemIntegrityProtectionSettingStatus|string|null $baseSystem = null,
        MacSystemIntegrityProtectionSettingStatus|string|null $debuggingRestrictions = null,
        MacSystemIntegrityProtectionSettingStatus|string|null $dTraceRestrictions = null,
        MacSystemIntegrityProtectionSettingStatus|string|null $filesystemProtections = null,
        MacSystemIntegrityProtectionSettingStatus|string|null $kextSigning = null,
        MacSystemIntegrityProtectionSettingStatus|string|null $nvramProtections = null
    ) {
        $this->appleInternal = $appleInternal === null || $appleInternal instanceof MacSystemIntegrityProtectionSettingStatus ? $appleInternal : MacSystemIntegrityProtectionSettingStatus::fromValue($appleInternal);
        $this->baseSystem = $baseSystem === null || $baseSystem instanceof MacSystemIntegrityProtectionSettingStatus ? $baseSystem : MacSystemIntegrityProtectionSettingStatus::fromValue($baseSystem);
        $this->debuggingRestrictions = $debuggingRestrictions === null || $debuggingRestrictions instanceof MacSystemIntegrityProtectionSettingStatus ? $debuggingRestrictions : MacSystemIntegrityProtectionSettingStatus::fromValue($debuggingRestrictions);
        $this->dTraceRestrictions = $dTraceRestrictions === null || $dTraceRestrictions instanceof MacSystemIntegrityProtectionSettingStatus ? $dTraceRestrictions : MacSystemIntegrityProtectionSettingStatus::fromValue($dTraceRestrictions);
        $this->filesystemProtections = $filesystemProtections === null || $filesystemProtections instanceof MacSystemIntegrityProtectionSettingStatus ? $filesystemProtections : MacSystemIntegrityProtectionSettingStatus::fromValue($filesystemProtections);
        $this->kextSigning = $kextSigning === null || $kextSigning instanceof MacSystemIntegrityProtectionSettingStatus ? $kextSigning : MacSystemIntegrityProtectionSettingStatus::fromValue($kextSigning);
        $this->nvramProtections = $nvramProtections === null || $nvramProtections instanceof MacSystemIntegrityProtectionSettingStatus ? $nvramProtections : MacSystemIntegrityProtectionSettingStatus::fromValue($nvramProtections);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::macSystemIntegrityProtectionConfigurationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_APPLE_INTERNAL = $m[0];
        self::$SCHEMA_BASE_SYSTEM = $m[1];
        self::$SCHEMA_DEBUGGING_RESTRICTIONS = $m[2];
        self::$SCHEMA_D_TRACE_RESTRICTIONS = $m[3];
        self::$SCHEMA_FILESYSTEM_PROTECTIONS = $m[4];
        self::$SCHEMA_KEXT_SIGNING = $m[5];
        self::$SCHEMA_NVRAM_PROTECTIONS = $m[6];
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
        if (isset($this->appleInternal)) {
            $serializer->serializeString(self::$SCHEMA_APPLE_INTERNAL, $this->appleInternal->value, 0);
        }
        if (isset($this->baseSystem)) {
            $serializer->serializeString(self::$SCHEMA_BASE_SYSTEM, $this->baseSystem->value, 1);
        }
        if (isset($this->debuggingRestrictions)) {
            $serializer->serializeString(self::$SCHEMA_DEBUGGING_RESTRICTIONS, $this->debuggingRestrictions->value, 2);
        }
        if (isset($this->dTraceRestrictions)) {
            $serializer->serializeString(self::$SCHEMA_D_TRACE_RESTRICTIONS, $this->dTraceRestrictions->value, 3);
        }
        if (isset($this->filesystemProtections)) {
            $serializer->serializeString(self::$SCHEMA_FILESYSTEM_PROTECTIONS, $this->filesystemProtections->value, 4);
        }
        if (isset($this->kextSigning)) {
            $serializer->serializeString(self::$SCHEMA_KEXT_SIGNING, $this->kextSigning->value, 5);
        }
        if (isset($this->nvramProtections)) {
            $serializer->serializeString(self::$SCHEMA_NVRAM_PROTECTIONS, $this->nvramProtections->value, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->appleInternal,
            1 => $this->baseSystem,
            2 => $this->debuggingRestrictions,
            3 => $this->dTraceRestrictions,
            4 => $this->filesystemProtections,
            5 => $this->kextSigning,
            6 => $this->nvramProtections,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->appleInternal,
            $this->baseSystem,
            $this->debuggingRestrictions,
            $this->dTraceRestrictions,
            $this->filesystemProtections,
            $this->kextSigning,
            $this->nvramProtections
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
