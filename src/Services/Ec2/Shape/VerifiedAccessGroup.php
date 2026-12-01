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
 * Describes a Verified Access group.
 */
final class VerifiedAccessGroup implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VerifiedAccessGroup';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VERIFIED_ACCESS_GROUP_ID;
    private static Schema $SCHEMA_VERIFIED_ACCESS_INSTANCE_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_OWNER;
    private static Schema $SCHEMA_VERIFIED_ACCESS_GROUP_ARN;
    private static Schema $SCHEMA_CREATION_TIME;
    private static Schema $SCHEMA_LAST_UPDATED_TIME;
    private static Schema $SCHEMA_DELETION_TIME;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_SSE_SPECIFICATION;

    /**
     * @param ?string $verifiedAccessGroupId The ID of the Verified Access group.
     * @param ?string $verifiedAccessInstanceId The ID of the Amazon Web Services Verified Access instance.
     * @param ?string $description A description for the Amazon Web Services Verified Access group.
     * @param ?string $owner The Amazon Web Services account number that owns the group.
     * @param ?string $verifiedAccessGroupArn The ARN of the Verified Access group.
     * @param ?string $creationTime The creation time.
     * @param ?string $lastUpdatedTime The last updated time.
     * @param ?string $deletionTime The deletion time.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?VerifiedAccessSseSpecificationResponse $sseSpecification The options in use for server side encryption.
     */
    public function __construct(
        public readonly ?string $verifiedAccessGroupId = null,
        public readonly ?string $verifiedAccessInstanceId = null,
        public readonly ?string $description = null,
        public readonly ?string $owner = null,
        public readonly ?string $verifiedAccessGroupArn = null,
        public readonly ?string $creationTime = null,
        public readonly ?string $lastUpdatedTime = null,
        public readonly ?string $deletionTime = null,
        public readonly ?array $tags = null,
        public readonly ?VerifiedAccessSseSpecificationResponse $sseSpecification = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::verifiedAccessGroup();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VERIFIED_ACCESS_GROUP_ID = $m[0];
        self::$SCHEMA_VERIFIED_ACCESS_INSTANCE_ID = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_OWNER = $m[3];
        self::$SCHEMA_VERIFIED_ACCESS_GROUP_ARN = $m[4];
        self::$SCHEMA_CREATION_TIME = $m[5];
        self::$SCHEMA_LAST_UPDATED_TIME = $m[6];
        self::$SCHEMA_DELETION_TIME = $m[7];
        self::$SCHEMA_TAGS = $m[8];
        self::$SCHEMA_SSE_SPECIFICATION = $m[9];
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
        if (isset($this->verifiedAccessGroupId)) {
            $serializer->serializeString(self::$SCHEMA_VERIFIED_ACCESS_GROUP_ID, $this->verifiedAccessGroupId, 0);
        }
        if (isset($this->verifiedAccessInstanceId)) {
            $serializer->serializeString(self::$SCHEMA_VERIFIED_ACCESS_INSTANCE_ID, $this->verifiedAccessInstanceId, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->owner)) {
            $serializer->serializeString(self::$SCHEMA_OWNER, $this->owner, 3);
        }
        if (isset($this->verifiedAccessGroupArn)) {
            $serializer->serializeString(self::$SCHEMA_VERIFIED_ACCESS_GROUP_ARN, $this->verifiedAccessGroupArn, 4);
        }
        if (isset($this->creationTime)) {
            $serializer->serializeString(self::$SCHEMA_CREATION_TIME, $this->creationTime, 5);
        }
        if (isset($this->lastUpdatedTime)) {
            $serializer->serializeString(self::$SCHEMA_LAST_UPDATED_TIME, $this->lastUpdatedTime, 6);
        }
        if (isset($this->deletionTime)) {
            $serializer->serializeString(self::$SCHEMA_DELETION_TIME, $this->deletionTime, 7);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 8);
        }
        if (isset($this->sseSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_SSE_SPECIFICATION, $this->sseSpecification, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->verifiedAccessGroupId,
            1 => $this->verifiedAccessInstanceId,
            2 => $this->description,
            3 => $this->owner,
            4 => $this->verifiedAccessGroupArn,
            5 => $this->creationTime,
            6 => $this->lastUpdatedTime,
            7 => $this->deletionTime,
            8 => $this->tags,
            9 => $this->sseSpecification,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->verifiedAccessGroupId,
            $this->verifiedAccessInstanceId,
            $this->description,
            $this->owner,
            $this->verifiedAccessGroupArn,
            $this->creationTime,
            $this->lastUpdatedTime,
            $this->deletionTime,
            $this->tags,
            $this->sseSpecification
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
