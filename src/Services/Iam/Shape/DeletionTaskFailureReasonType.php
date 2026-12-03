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
 * The reason that the service-linked role deletion failed. This data type is used as a response element in the
 * GetServiceLinkedRoleDeletionStatus operation.
 */
final class DeletionTaskFailureReasonType implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#DeletionTaskFailureReasonType';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REASON;
    private static Schema $SCHEMA_ROLE_USAGE_LIST;

    /**
     * @param ?string $reason A short description of the reason that the service-linked role deletion failed.
     * @param list<\Aws\Services\Iam\Shape\RoleUsageType>|null $roleUsageList
     */
    public function __construct(
        public readonly ?string $reason = null,
        public readonly ?array $roleUsageList = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deletionTaskFailureReasonType();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REASON = $m[0];
        self::$SCHEMA_ROLE_USAGE_LIST = $m[1];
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
        if (isset($this->reason)) {
            $serializer->serializeString(self::$SCHEMA_REASON, $this->reason, 0);
        }
        if (isset($this->roleUsageList)) {
            $serializer->serializeList(self::$SCHEMA_ROLE_USAGE_LIST, $this->roleUsageList, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->reason,
            1 => $this->roleUsageList,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->reason,
            $this->roleUsageList
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
