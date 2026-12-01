<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ExportEnvironment;
use Aws\Services\Ec2\Shape\ExportToS3TaskSpecification;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateInstanceExportTaskRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateInstanceExportTaskRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_TARGET_ENVIRONMENT;
    private static Schema $SCHEMA_EXPORT_TO_S3_TASK;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_DESCRIPTION;

    public readonly ?ExportEnvironment $targetEnvironment;

    /**
     * @param ?string $instanceId The ID of the instance.
     * @param ?ExportEnvironment $targetEnvironment The target virtualization environment.
     * @param ?ExportToS3TaskSpecification $exportToS3Task The format and location for an export instance task.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $description A description for the conversion task or the resource being exported. The maximum length
     *        is 255 characters.
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        ExportEnvironment|string|null $targetEnvironment = null,
        public readonly ?ExportToS3TaskSpecification $exportToS3Task = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $description = null
    ) {
        $this->targetEnvironment = $targetEnvironment === null || $targetEnvironment instanceof ExportEnvironment ? $targetEnvironment : ExportEnvironment::fromValue($targetEnvironment);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createInstanceExportTaskRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_TARGET_ENVIRONMENT = $m[1];
        self::$SCHEMA_EXPORT_TO_S3_TASK = $m[2];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[3];
        self::$SCHEMA_DESCRIPTION = $m[4];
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
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 0);
        }
        if (isset($this->targetEnvironment)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_ENVIRONMENT, $this->targetEnvironment->value, 1);
        }
        if (isset($this->exportToS3Task)) {
            $serializer->serializeStruct(self::$SCHEMA_EXPORT_TO_S3_TASK, $this->exportToS3Task, 2);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 3);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->targetEnvironment,
            2 => $this->exportToS3Task,
            3 => $this->tagSpecifications,
            4 => $this->description,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceId,
            $this->targetEnvironment,
            $this->exportToS3Task,
            $this->tagSpecifications,
            $this->description
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
