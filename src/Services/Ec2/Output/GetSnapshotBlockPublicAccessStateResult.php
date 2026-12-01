<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ManagedBy;
use Aws\Services\Ec2\Shape\SnapshotBlockPublicAccessState;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetSnapshotBlockPublicAccessStateResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetSnapshotBlockPublicAccessStateResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_MANAGED_BY;

    public readonly ?SnapshotBlockPublicAccessState $state;
    public readonly ?ManagedBy $managedBy;

    /**
     * @param ?SnapshotBlockPublicAccessState $state The current state of block public access for snapshots. Possible values
     *        include: block-all-sharing - All public sharing of snapshots is blocked. Users in the account can't request
     * new
     *        public sharing. Additionally, snapshots that were already publicly shared are treated as private and are not
     * publicly
     *        available. block-new-sharing - Only new public sharing of snapshots is blocked. Users in the account can't
     * request
     *        new public sharing. However, snapshots that were already publicly shared, remain publicly available. unblocked
     * -
     *        Public sharing is not blocked. Users can publicly share snapshots.
     * @param ?ManagedBy $managedBy The entity that manages the state for block public access for snapshots. Possible values
     *        include: account - The state is managed by the account. declarative-policy - The state is managed by a
     * declarative
     *        policy and can't be modified by the account.
     */
    public function __construct(
        SnapshotBlockPublicAccessState|string|null $state = null,
        ManagedBy|string|null $managedBy = null
    ) {
        $this->state = $state === null || $state instanceof SnapshotBlockPublicAccessState ? $state : SnapshotBlockPublicAccessState::fromValue($state);
        $this->managedBy = $managedBy === null || $managedBy instanceof ManagedBy ? $managedBy : ManagedBy::fromValue($managedBy);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getSnapshotBlockPublicAccessStateResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_STATE = $m[0];
        self::$SCHEMA_MANAGED_BY = $m[1];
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
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 0);
        }
        if (isset($this->managedBy)) {
            $serializer->serializeString(self::$SCHEMA_MANAGED_BY, $this->managedBy->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->state,
            1 => $this->managedBy,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->state,
            $this->managedBy
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
