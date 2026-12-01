<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class DeleteLaunchTemplateVersionsResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DeleteLaunchTemplateVersionsResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUCCESSFULLY_DELETED_LAUNCH_TEMPLATE_VERSIONS;
    private static Schema $SCHEMA_UNSUCCESSFULLY_DELETED_LAUNCH_TEMPLATE_VERSIONS;

    /**
     * @param list<\Aws\Services\Ec2\Shape\DeleteLaunchTemplateVersionsResponseSuccessItem>|null $successfullyDeletedLaunchTemplateVersions
     * @param list<\Aws\Services\Ec2\Shape\DeleteLaunchTemplateVersionsResponseErrorItem>|null $unsuccessfullyDeletedLaunchTemplateVersions
     */
    public function __construct(
        public readonly ?array $successfullyDeletedLaunchTemplateVersions = null,
        public readonly ?array $unsuccessfullyDeletedLaunchTemplateVersions = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deleteLaunchTemplateVersionsResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUCCESSFULLY_DELETED_LAUNCH_TEMPLATE_VERSIONS = $m[0];
        self::$SCHEMA_UNSUCCESSFULLY_DELETED_LAUNCH_TEMPLATE_VERSIONS = $m[1];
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
        if (isset($this->successfullyDeletedLaunchTemplateVersions)) {
            $serializer->serializeList(self::$SCHEMA_SUCCESSFULLY_DELETED_LAUNCH_TEMPLATE_VERSIONS, $this->successfullyDeletedLaunchTemplateVersions, 0);
        }
        if (isset($this->unsuccessfullyDeletedLaunchTemplateVersions)) {
            $serializer->serializeList(self::$SCHEMA_UNSUCCESSFULLY_DELETED_LAUNCH_TEMPLATE_VERSIONS, $this->unsuccessfullyDeletedLaunchTemplateVersions, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->successfullyDeletedLaunchTemplateVersions,
            1 => $this->unsuccessfullyDeletedLaunchTemplateVersions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->successfullyDeletedLaunchTemplateVersions,
            $this->unsuccessfullyDeletedLaunchTemplateVersions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
