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
 * Request to create a launch template for a Windows fast launch enabled AMI. Note - You can specify either the
 * LaunchTemplateName or the LaunchTemplateId, but not both.
 */
final class FastLaunchLaunchTemplateSpecificationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FastLaunchLaunchTemplateSpecificationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VERSION;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_ID;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_NAME;

    /**
     * @param ?string $version Specify the version of the launch template that the AMI should use for Windows fast launch.
     * @param ?string $launchTemplateId Specify the ID of the launch template that the AMI should use for Windows fast
     *        launch.
     * @param ?string $launchTemplateName Specify the name of the launch template that the AMI should use for Windows fast
     *        launch.
     */
    public function __construct(
        public readonly ?string $version = null,
        public readonly ?string $launchTemplateId = null,
        public readonly ?string $launchTemplateName = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::fastLaunchLaunchTemplateSpecificationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VERSION = $m[0];
        self::$SCHEMA_LAUNCH_TEMPLATE_ID = $m[1];
        self::$SCHEMA_LAUNCH_TEMPLATE_NAME = $m[2];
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
        if (isset($this->version)) {
            $serializer->serializeString(self::$SCHEMA_VERSION, $this->version, 0);
        }
        if (isset($this->launchTemplateId)) {
            $serializer->serializeString(self::$SCHEMA_LAUNCH_TEMPLATE_ID, $this->launchTemplateId, 1);
        }
        if (isset($this->launchTemplateName)) {
            $serializer->serializeString(self::$SCHEMA_LAUNCH_TEMPLATE_NAME, $this->launchTemplateName, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->version,
            1 => $this->launchTemplateId,
            2 => $this->launchTemplateName,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->version,
            $this->launchTemplateId,
            $this->launchTemplateName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
