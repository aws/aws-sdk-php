<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ManagedBy;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetImageBlockPublicAccessStateResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetImageBlockPublicAccessStateResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IMAGE_BLOCK_PUBLIC_ACCESS_STATE;
    private static Schema $SCHEMA_MANAGED_BY;

    public readonly ?ManagedBy $managedBy;

    /**
     * @param ?string $imageBlockPublicAccessState The current state of block public access for AMIs at the account level in
     *        the specified Amazon Web Services Region. Possible values: block-new-sharing - Any attempt to publicly share
     * your
     *        AMIs in the specified Region is blocked. unblocked - Your AMIs in the specified Region can be publicly shared.
     * @param ?ManagedBy $managedBy The entity that manages the state for block public access for AMIs. Possible values
     *        include: account - The state is managed by the account. declarative-policy - The state is managed by a
     * declarative
     *        policy and can't be modified by the account.
     */
    public function __construct(
        public readonly ?string $imageBlockPublicAccessState = null,
        ManagedBy|string|null $managedBy = null
    ) {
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
        $s = Schemas::getImageBlockPublicAccessStateResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IMAGE_BLOCK_PUBLIC_ACCESS_STATE = $m[0];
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
        if (isset($this->imageBlockPublicAccessState)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_BLOCK_PUBLIC_ACCESS_STATE, $this->imageBlockPublicAccessState, 0);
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
            0 => $this->imageBlockPublicAccessState,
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
            $this->imageBlockPublicAccessState,
            $this->managedBy
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
