<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\InstanceEventWindowDisassociationRequest;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class DisassociateInstanceEventWindowRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DisassociateInstanceEventWindowRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_EVENT_WINDOW_ID;
    private static Schema $SCHEMA_ASSOCIATION_TARGET;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $instanceEventWindowId The ID of the event window.
     * @param ?InstanceEventWindowDisassociationRequest $associationTarget One or more targets to disassociate from the
     *        specified event window.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $instanceEventWindowId = null,
        public readonly ?InstanceEventWindowDisassociationRequest $associationTarget = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::disassociateInstanceEventWindowRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_EVENT_WINDOW_ID = $m[0];
        self::$SCHEMA_ASSOCIATION_TARGET = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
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
        if (isset($this->associationTarget)) {
            $serializer->serializeStruct(self::$SCHEMA_ASSOCIATION_TARGET, $this->associationTarget, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceEventWindowId,
            1 => $this->associationTarget,
            2 => $this->dryRun,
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
            $this->associationTarget,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
