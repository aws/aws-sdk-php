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
 * The Amazon EC2 launch template that can be used by an EC2 Fleet to configure Amazon EC2 instances. You must specify
 * either the ID or name of the launch template in the request, but not both. For information about launch templates,
 * see Launch an instance from a launch template in the Amazon EC2 User Guide.
 */
final class FleetLaunchTemplateSpecificationRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FleetLaunchTemplateSpecificationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_ID;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_NAME;
    private static Schema $SCHEMA_VERSION;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_SPECIFICATION_USER_DATA;

    /**
     * @param ?string $launchTemplateId The ID of the launch template. You must specify the LaunchTemplateId or the
     *        LaunchTemplateName, but not both.
     * @param ?string $launchTemplateName The name of the launch template. You must specify the LaunchTemplateName or the
     *        LaunchTemplateId, but not both.
     * @param ?string $version The launch template version number, $Latest, or $Default. You must specify a value, otherwise
     *        the request fails. If the value is $Latest, Amazon EC2 uses the latest version of the launch template. If the
     * value
     *        is $Default, Amazon EC2 uses the default version of the launch template.
     * @param ?string $launchTemplateSpecificationUserData The base64-encoded user data for instances launched by the fleet.
     *        User data is limited to 16 KB, in raw form, before it is base64-encoded. Supported only for fleets of type
     * instant.
     */
    public function __construct(
        public readonly ?string $launchTemplateId = null,
        public readonly ?string $launchTemplateName = null,
        public readonly ?string $version = null,
        /** @sensitive */
        public readonly ?string $launchTemplateSpecificationUserData = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::fleetLaunchTemplateSpecificationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAUNCH_TEMPLATE_ID = $m[0];
        self::$SCHEMA_LAUNCH_TEMPLATE_NAME = $m[1];
        self::$SCHEMA_VERSION = $m[2];
        self::$SCHEMA_LAUNCH_TEMPLATE_SPECIFICATION_USER_DATA = $m[3];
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
        if (isset($this->version)) {
            $serializer->serializeString(self::$SCHEMA_VERSION, $this->version, 2);
        }
        if (isset($this->launchTemplateSpecificationUserData)) {
            $serializer->serializeString(self::$SCHEMA_LAUNCH_TEMPLATE_SPECIFICATION_USER_DATA, $this->launchTemplateSpecificationUserData, 3);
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
            2 => $this->version,
            3 => $this->launchTemplateSpecificationUserData,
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
            $this->version,
            $this->launchTemplateSpecificationUserData
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
