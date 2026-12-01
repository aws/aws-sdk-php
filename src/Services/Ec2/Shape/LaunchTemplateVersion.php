<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Describes a launch template version.
 */
final class LaunchTemplateVersion implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LaunchTemplateVersion';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_ID;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_NAME;
    private static Schema $SCHEMA_VERSION_NUMBER;
    private static Schema $SCHEMA_VERSION_DESCRIPTION;
    private static Schema $SCHEMA_CREATE_TIME;
    private static Schema $SCHEMA_CREATED_BY;
    private static Schema $SCHEMA_DEFAULT_VERSION;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_DATA;
    private static Schema $SCHEMA_OPERATOR;

    /**
     * @param ?string $launchTemplateId The ID of the launch template.
     * @param ?string $launchTemplateName The name of the launch template.
     * @param ?int $versionNumber The version number.
     * @param ?string $versionDescription The description for the version.
     * @param ?float $createTime The time the version was created.
     * @param ?string $createdBy The principal that created the version.
     * @param ?bool $defaultVersion Indicates whether the version is the default version.
     * @param ?ResponseLaunchTemplateData $launchTemplateData Information about the launch template.
     * @param ?OperatorResponse $operator The entity that manages the launch template.
     */
    public function __construct(
        public readonly ?string $launchTemplateId = null,
        public readonly ?string $launchTemplateName = null,
        public readonly ?int $versionNumber = null,
        public readonly ?string $versionDescription = null,
        public readonly ?float $createTime = null,
        public readonly ?string $createdBy = null,
        public readonly ?bool $defaultVersion = null,
        public readonly ?ResponseLaunchTemplateData $launchTemplateData = null,
        public readonly ?OperatorResponse $operator = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::launchTemplateVersion();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAUNCH_TEMPLATE_ID = $m[0];
        self::$SCHEMA_LAUNCH_TEMPLATE_NAME = $m[1];
        self::$SCHEMA_VERSION_NUMBER = $m[2];
        self::$SCHEMA_VERSION_DESCRIPTION = $m[3];
        self::$SCHEMA_CREATE_TIME = $m[4];
        self::$SCHEMA_CREATED_BY = $m[5];
        self::$SCHEMA_DEFAULT_VERSION = $m[6];
        self::$SCHEMA_LAUNCH_TEMPLATE_DATA = $m[7];
        self::$SCHEMA_OPERATOR = $m[8];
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
        if (isset($this->launchTemplateId)) {
            $serializer->serializeString(self::$SCHEMA_LAUNCH_TEMPLATE_ID, $this->launchTemplateId, 0);
        }
        if (isset($this->launchTemplateName)) {
            $serializer->serializeString(self::$SCHEMA_LAUNCH_TEMPLATE_NAME, $this->launchTemplateName, 1);
        }
        if (isset($this->versionNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_VERSION_NUMBER, $this->versionNumber, 2);
        }
        if (isset($this->versionDescription)) {
            $serializer->serializeString(self::$SCHEMA_VERSION_DESCRIPTION, $this->versionDescription, 3);
        }
        if (isset($this->createTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_TIME, $this->createTime, 4);
        }
        if (isset($this->createdBy)) {
            $serializer->serializeString(self::$SCHEMA_CREATED_BY, $this->createdBy, 5);
        }
        if (isset($this->defaultVersion)) {
            $serializer->serializeBoolean(self::$SCHEMA_DEFAULT_VERSION, $this->defaultVersion, 6);
        }
        if (isset($this->launchTemplateData)) {
            $serializer->serializeStruct(self::$SCHEMA_LAUNCH_TEMPLATE_DATA, $this->launchTemplateData, 7);
        }
        if (isset($this->operator)) {
            $serializer->serializeStruct(self::$SCHEMA_OPERATOR, $this->operator, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->launchTemplateId,
            1 => $this->launchTemplateName,
            2 => $this->versionNumber,
            3 => $this->versionDescription,
            4 => $this->createTime,
            5 => $this->createdBy,
            6 => $this->defaultVersion,
            7 => $this->launchTemplateData,
            8 => $this->operator,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->launchTemplateId,
            $this->launchTemplateName,
            $this->versionNumber,
            $this->versionDescription,
            $this->createTime,
            $this->createdBy,
            $this->defaultVersion,
            $this->launchTemplateData,
            $this->operator
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
