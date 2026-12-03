<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains details about the most recent attempt to access an action within the service. This data type is used as a
 * response element in the GetServiceLastAccessedDetails operation.
 */
final class TrackedActionLastAccessed implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#TrackedActionLastAccessed';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ACTION_NAME;
    private static Schema $SCHEMA_LAST_ACCESSED_ENTITY;
    private static Schema $SCHEMA_LAST_ACCESSED_TIME;
    private static Schema $SCHEMA_LAST_ACCESSED_REGION;

    /**
     * @param ?string $actionName The name of the tracked action to which access was attempted. Tracked actions are actions
     *        that report activity to IAM.
     * @param ?float $lastAccessedTime The date and time, in ISO 8601 date-time format, when an authenticated entity most
     *        recently attempted to access the tracked service. Amazon Web Services does not report unauthenticated
     * requests. This
     *        field is null if no IAM entities attempted to access the service within the tracking period.
     * @param ?string $lastAccessedRegion The Region from which the authenticated entity (user or role) last attempted to
     *        access the tracked action. Amazon Web Services does not report unauthenticated requests. This field is null if
     * no IAM
     *        entities attempted to access the service within the tracking period.
     */
    public function __construct(
        public readonly ?string $actionName = null,
        public readonly ?string $lastAccessedEntity = null,
        public readonly ?float $lastAccessedTime = null,
        public readonly ?string $lastAccessedRegion = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::trackedActionLastAccessed();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ACTION_NAME = $m[0];
        self::$SCHEMA_LAST_ACCESSED_ENTITY = $m[1];
        self::$SCHEMA_LAST_ACCESSED_TIME = $m[2];
        self::$SCHEMA_LAST_ACCESSED_REGION = $m[3];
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
        if (isset($this->actionName)) {
            $serializer->serializeString(self::$SCHEMA_ACTION_NAME, $this->actionName, 0);
        }
        if (isset($this->lastAccessedEntity)) {
            $serializer->serializeString(self::$SCHEMA_LAST_ACCESSED_ENTITY, $this->lastAccessedEntity, 1);
        }
        if (isset($this->lastAccessedTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_ACCESSED_TIME, $this->lastAccessedTime, 2);
        }
        if (isset($this->lastAccessedRegion)) {
            $serializer->serializeString(self::$SCHEMA_LAST_ACCESSED_REGION, $this->lastAccessedRegion, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->actionName,
            1 => $this->lastAccessedEntity,
            2 => $this->lastAccessedTime,
            3 => $this->lastAccessedRegion,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->actionName,
            $this->lastAccessedEntity,
            $this->lastAccessedTime,
            $this->lastAccessedRegion
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
