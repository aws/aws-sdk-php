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
 * Information about the AMI.
 */
final class ImageMetadata implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImageMetadata';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_IMAGE_OWNER_ALIAS;
    private static Schema $SCHEMA_CREATION_DATE;
    private static Schema $SCHEMA_DEPRECATION_TIME;
    private static Schema $SCHEMA_IMAGE_ALLOWED;
    private static Schema $SCHEMA_IS_PUBLIC;
    private static Schema $SCHEMA_IMAGE_WATERMARKS;

    public readonly ?ImageState $state;

    /**
     * @param ?string $imageId The ID of the AMI.
     * @param ?string $name The name of the AMI.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the AMI.
     * @param ?ImageState $state The current state of the AMI. If the state is available, the AMI is successfully registered
     *        and can be used to launch an instance.
     * @param ?string $imageOwnerAlias The alias of the AMI owner. Valid values: amazon | aws-backup-vault | aws-marketplace
     * @param ?string $creationDate The date and time the AMI was created.
     * @param ?string $deprecationTime The deprecation date and time of the AMI, in UTC, in the following format:
     *        YYYY-MM-DDTHH:MM:SSZ.
     * @param ?bool $imageAllowed If true, the AMI satisfies the criteria for Allowed AMIs and can be discovered and used in
     *        the account. If false, the AMI can't be discovered or used in the account. For more information, see Control
     * the
     *        discovery and use of AMIs in Amazon EC2 with Allowed AMIs in Amazon EC2 User Guide.
     * @param ?bool $isPublic Indicates whether the AMI has public launch permissions. A value of true means this AMI has
     *        public launch permissions, while false means it has only implicit (AMI owner) or explicit (shared with your
     * account)
     *        launch permissions.
     * @param list<\Aws\Services\Ec2\Shape\ImageWatermark>|null $imageWatermarks
     */
    public function __construct(
        public readonly ?string $imageId = null,
        public readonly ?string $name = null,
        public readonly ?string $ownerId = null,
        ImageState|string|null $state = null,
        public readonly ?string $imageOwnerAlias = null,
        public readonly ?string $creationDate = null,
        public readonly ?string $deprecationTime = null,
        public readonly ?bool $imageAllowed = null,
        public readonly ?bool $isPublic = null,
        public readonly ?array $imageWatermarks = null
    ) {
        $this->state = $state === null || $state instanceof ImageState ? $state : ImageState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::imageMetadata();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IMAGE_ID = $m[0];
        self::$SCHEMA_NAME = $m[1];
        self::$SCHEMA_OWNER_ID = $m[2];
        self::$SCHEMA_STATE = $m[3];
        self::$SCHEMA_IMAGE_OWNER_ALIAS = $m[4];
        self::$SCHEMA_CREATION_DATE = $m[5];
        self::$SCHEMA_DEPRECATION_TIME = $m[6];
        self::$SCHEMA_IMAGE_ALLOWED = $m[7];
        self::$SCHEMA_IS_PUBLIC = $m[8];
        self::$SCHEMA_IMAGE_WATERMARKS = $m[9];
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
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 0);
        }
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 1);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 2);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 3);
        }
        if (isset($this->imageOwnerAlias)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_OWNER_ALIAS, $this->imageOwnerAlias, 4);
        }
        if (isset($this->creationDate)) {
            $serializer->serializeString(self::$SCHEMA_CREATION_DATE, $this->creationDate, 5);
        }
        if (isset($this->deprecationTime)) {
            $serializer->serializeString(self::$SCHEMA_DEPRECATION_TIME, $this->deprecationTime, 6);
        }
        if (isset($this->imageAllowed)) {
            $serializer->serializeBoolean(self::$SCHEMA_IMAGE_ALLOWED, $this->imageAllowed, 7);
        }
        if (isset($this->isPublic)) {
            $serializer->serializeBoolean(self::$SCHEMA_IS_PUBLIC, $this->isPublic, 8);
        }
        if (isset($this->imageWatermarks)) {
            $serializer->serializeList(self::$SCHEMA_IMAGE_WATERMARKS, $this->imageWatermarks, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->imageId,
            1 => $this->name,
            2 => $this->ownerId,
            3 => $this->state,
            4 => $this->imageOwnerAlias,
            5 => $this->creationDate,
            6 => $this->deprecationTime,
            7 => $this->imageAllowed,
            8 => $this->isPublic,
            9 => $this->imageWatermarks,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->imageId,
            $this->name,
            $this->ownerId,
            $this->state,
            $this->imageOwnerAlias,
            $this->creationDate,
            $this->deprecationTime,
            $this->imageAllowed,
            $this->isPublic,
            $this->imageWatermarks
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
