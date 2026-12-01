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
 * Describes a launch template.
 */
final class LaunchTemplate implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LaunchTemplate';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_ID;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_NAME;
    private static Schema $SCHEMA_CREATE_TIME;
    private static Schema $SCHEMA_CREATED_BY;
    private static Schema $SCHEMA_DEFAULT_VERSION_NUMBER;
    private static Schema $SCHEMA_LATEST_VERSION_NUMBER;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_OPERATOR;

    /**
     * @param ?string $launchTemplateId The ID of the launch template.
     * @param ?string $launchTemplateName The name of the launch template.
     * @param ?float $createTime The time launch template was created.
     * @param ?string $createdBy The principal that created the launch template.
     * @param ?int $defaultVersionNumber The version number of the default version of the launch template.
     * @param ?int $latestVersionNumber The version number of the latest version of the launch template.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?OperatorResponse $operator The entity that manages the launch template.
     */
    public function __construct(
        public readonly ?string $launchTemplateId = null,
        public readonly ?string $launchTemplateName = null,
        public readonly ?float $createTime = null,
        public readonly ?string $createdBy = null,
        public readonly ?int $defaultVersionNumber = null,
        public readonly ?int $latestVersionNumber = null,
        public readonly ?array $tags = null,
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
        $s = Schemas::launchTemplate();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAUNCH_TEMPLATE_ID = $m[0];
        self::$SCHEMA_LAUNCH_TEMPLATE_NAME = $m[1];
        self::$SCHEMA_CREATE_TIME = $m[2];
        self::$SCHEMA_CREATED_BY = $m[3];
        self::$SCHEMA_DEFAULT_VERSION_NUMBER = $m[4];
        self::$SCHEMA_LATEST_VERSION_NUMBER = $m[5];
        self::$SCHEMA_TAGS = $m[6];
        self::$SCHEMA_OPERATOR = $m[7];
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
        if (isset($this->createTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_TIME, $this->createTime, 2);
        }
        if (isset($this->createdBy)) {
            $serializer->serializeString(self::$SCHEMA_CREATED_BY, $this->createdBy, 3);
        }
        if (isset($this->defaultVersionNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_DEFAULT_VERSION_NUMBER, $this->defaultVersionNumber, 4);
        }
        if (isset($this->latestVersionNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_LATEST_VERSION_NUMBER, $this->latestVersionNumber, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
        if (isset($this->operator)) {
            $serializer->serializeStruct(self::$SCHEMA_OPERATOR, $this->operator, 7);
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
            2 => $this->createTime,
            3 => $this->createdBy,
            4 => $this->defaultVersionNumber,
            5 => $this->latestVersionNumber,
            6 => $this->tags,
            7 => $this->operator,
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
            $this->createTime,
            $this->createdBy,
            $this->defaultVersionNumber,
            $this->latestVersionNumber,
            $this->tags,
            $this->operator
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
