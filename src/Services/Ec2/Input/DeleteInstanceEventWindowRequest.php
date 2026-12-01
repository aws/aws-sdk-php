<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class DeleteInstanceEventWindowRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DeleteInstanceEventWindowRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_EVENT_WINDOW_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_FORCE_DELETE;

    /**
     * @param ?string $instanceEventWindowId The ID of the event window.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?bool $forceDelete Specify true to force delete the event window. Use the force delete parameter if the event
     *        window is currently associated with targets.
     */
    public function __construct(
        public readonly ?string $instanceEventWindowId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?bool $forceDelete = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deleteInstanceEventWindowRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_EVENT_WINDOW_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_FORCE_DELETE = $m[2];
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
        if (isset($this->instanceEventWindowId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_EVENT_WINDOW_ID, $this->instanceEventWindowId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->forceDelete)) {
            $serializer->serializeBoolean(self::$SCHEMA_FORCE_DELETE, $this->forceDelete, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceEventWindowId,
            1 => $this->dryRun,
            2 => $this->forceDelete,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceEventWindowId,
            $this->dryRun,
            $this->forceDelete
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
