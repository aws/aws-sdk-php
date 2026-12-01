<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\LaunchTemplate;
use Aws\Services\Ec2\Shape\ValidationWarning;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class CreateLaunchTemplateResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateLaunchTemplateResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE;
    private static Schema $SCHEMA_WARNING;

    /**
     * @param ?LaunchTemplate $launchTemplate Information about the launch template.
     * @param ?ValidationWarning $warning If the launch template contains parameters or parameter combinations that are not
     *        valid, an error code and an error message are returned for each issue that's found.
     */
    public function __construct(
        public readonly ?LaunchTemplate $launchTemplate = null,
        public readonly ?ValidationWarning $warning = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createLaunchTemplateResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAUNCH_TEMPLATE = $m[0];
        self::$SCHEMA_WARNING = $m[1];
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
        if (isset($this->launchTemplate)) {
            $serializer->serializeStruct(self::$SCHEMA_LAUNCH_TEMPLATE, $this->launchTemplate, 0);
        }
        if (isset($this->warning)) {
            $serializer->serializeStruct(self::$SCHEMA_WARNING, $this->warning, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->launchTemplate,
            1 => $this->warning,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->launchTemplate,
            $this->warning
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
