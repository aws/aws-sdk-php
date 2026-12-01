<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ManagedResourceDefaultVisibility;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyManagedResourceVisibilityRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyManagedResourceVisibilityRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DEFAULT_VISIBILITY;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?ManagedResourceDefaultVisibility $defaultVisibility;

    /**
     * @param ?ManagedResourceDefaultVisibility $defaultVisibility The default visibility setting for managed resources.
     *        Valid values: hidden | visible.
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        ManagedResourceDefaultVisibility|string|null $defaultVisibility = null,
        public readonly ?bool $dryRun = null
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
        $s = Schemas::modifyManagedResourceVisibilityRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DEFAULT_VISIBILITY = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->defaultVisibility,
            1 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->defaultVisibility,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
