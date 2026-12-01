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
 * Describes a launch template version that could not be deleted.
 */
final class DeleteLaunchTemplateVersionsResponseErrorItem implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DeleteLaunchTemplateVersionsResponseErrorItem';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_ID;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_NAME;
    private static Schema $SCHEMA_VERSION_NUMBER;
    private static Schema $SCHEMA_RESPONSE_ERROR;

    /**
     * @param ?string $launchTemplateId The ID of the launch template.
     * @param ?string $launchTemplateName The name of the launch template.
     * @param ?int $versionNumber The version number of the launch template.
     * @param ?ResponseError $responseError Information about the error.
     */
    public function __construct(
        public readonly ?string $launchTemplateId = null,
        public readonly ?string $launchTemplateName = null,
        public readonly ?int $versionNumber = null,
        public readonly ?ResponseError $responseError = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deleteLaunchTemplateVersionsResponseErrorItem();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAUNCH_TEMPLATE_ID = $m[0];
        self::$SCHEMA_LAUNCH_TEMPLATE_NAME = $m[1];
        self::$SCHEMA_VERSION_NUMBER = $m[2];
        self::$SCHEMA_RESPONSE_ERROR = $m[3];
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
        if (isset($this->responseError)) {
            $serializer->serializeStruct(self::$SCHEMA_RESPONSE_ERROR, $this->responseError, 3);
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
            3 => $this->responseError,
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
            $this->responseError
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
