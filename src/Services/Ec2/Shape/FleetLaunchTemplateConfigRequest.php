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
 * Describes a launch template and overrides.
 */
final class FleetLaunchTemplateConfigRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FleetLaunchTemplateConfigRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_SPECIFICATION;
    private static Schema $SCHEMA_OVERRIDES;

    /**
     * @param ?FleetLaunchTemplateSpecificationRequest $launchTemplateSpecification The launch template to use. You must
     *        specify either the launch template ID or launch template name in the request.
     * @param list<\Aws\Services\Ec2\Shape\FleetLaunchTemplateOverridesRequest>|null $overrides
     */
    public function __construct(
        public readonly ?FleetLaunchTemplateSpecificationRequest $launchTemplateSpecification = null,
        public readonly ?array $overrides = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::fleetLaunchTemplateConfigRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAUNCH_TEMPLATE_SPECIFICATION = $m[0];
        self::$SCHEMA_OVERRIDES = $m[1];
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
        if (isset($this->launchTemplateSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_LAUNCH_TEMPLATE_SPECIFICATION, $this->launchTemplateSpecification, 0);
        }
        if (isset($this->overrides)) {
            $serializer->serializeList(self::$SCHEMA_OVERRIDES, $this->overrides, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->launchTemplateSpecification,
            1 => $this->overrides,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->launchTemplateSpecification,
            $this->overrides
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
