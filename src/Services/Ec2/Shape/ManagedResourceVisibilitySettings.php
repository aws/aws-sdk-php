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
 * Describes the managed resource visibility settings for the account.
 */
final class ManagedResourceVisibilitySettings implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ManagedResourceVisibilitySettings';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DEFAULT_VISIBILITY;

    public readonly ?ManagedResourceDefaultVisibility $defaultVisibility;

    /**
     * @param ?ManagedResourceDefaultVisibility $defaultVisibility The default visibility setting for managed resources. A
     *        value of hidden indicates that managed resources are not included in Describe operation responses by default.
     * A value
     *        of visible indicates that managed resources are included by default.
     */
    public function __construct(
        ManagedResourceDefaultVisibility|string|null $defaultVisibility = null
    ) {
        $this->defaultVisibility = $defaultVisibility === null || $defaultVisibility instanceof ManagedResourceDefaultVisibility ? $defaultVisibility : ManagedResourceDefaultVisibility::fromValue($defaultVisibility);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::managedResourceVisibilitySettings();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DEFAULT_VISIBILITY = $m[0];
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
        if (isset($this->defaultVisibility)) {
            $serializer->serializeString(self::$SCHEMA_DEFAULT_VISIBILITY, $this->defaultVisibility->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->defaultVisibility,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->defaultVisibility
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
