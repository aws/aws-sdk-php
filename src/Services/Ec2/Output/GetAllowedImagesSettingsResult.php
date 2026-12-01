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
final class GetAllowedImagesSettingsResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetAllowedImagesSettingsResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_IMAGE_CRITERIA;
    private static Schema $SCHEMA_MANAGED_BY;

    public readonly ?ManagedBy $managedBy;

    /**
     * @param ?string $state The current state of the Allowed AMIs setting at the account level in the specified Amazon Web
     *        Services Region. Possible values: disabled: All AMIs are allowed. audit-mode: All AMIs are allowed, but the
     *        ImageAllowed field is set to true if the AMI would be allowed with the current list of criteria if allowed
     * AMIs was
     *        enabled. enabled: Only AMIs matching the image criteria are discoverable and available for use.
     * @param list<\Aws\Services\Ec2\Shape\ImageCriterion>|null $imageCriteria
     * @param ?ManagedBy $managedBy The entity that manages the Allowed AMIs settings. Possible values include: account -
     *        The Allowed AMIs settings is managed by the account. declarative-policy - The Allowed AMIs settings is managed
     * by a
     *        declarative policy and can't be modified by the account.
     */
    public function __construct(
        public readonly ?string $state = null,
        public readonly ?array $imageCriteria = null,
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
        $s = Schemas::getAllowedImagesSettingsResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_STATE = $m[0];
        self::$SCHEMA_IMAGE_CRITERIA = $m[1];
        self::$SCHEMA_MANAGED_BY = $m[2];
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
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state, 0);
        }
        if (isset($this->imageCriteria)) {
            $serializer->serializeList(self::$SCHEMA_IMAGE_CRITERIA, $this->imageCriteria, 1);
        }
        if (isset($this->managedBy)) {
            $serializer->serializeString(self::$SCHEMA_MANAGED_BY, $this->managedBy->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->state,
            1 => $this->imageCriteria,
            2 => $this->managedBy,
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
            $this->imageCriteria,
            $this->managedBy
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
