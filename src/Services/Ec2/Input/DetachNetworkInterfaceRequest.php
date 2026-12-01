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

/**
 * Contains the parameters for DetachNetworkInterface.
 */
final class DetachNetworkInterfaceRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DetachNetworkInterfaceRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ATTACHMENT_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_FORCE;

    /**
     * @param ?string $attachmentId The ID of the attachment.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?bool $force Specifies whether to force a detachment. Use the Force parameter only as a last resort to detach
     *        a network interface from a failed instance. If you use the Force parameter to detach a network interface, you
     * might
     *        not be able to attach a different network interface to the same index on the instance without first stopping
     * and
     *        starting the instance. If you force the detachment of a network interface, the instance metadata might not get
     *        updated. This means that the attributes associated with the detached network interface might still be visible.
     * The
     *        instance metadata will get updated when you stop and start the instance.
     */
    public function __construct(
        public readonly ?string $attachmentId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?bool $force = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::detachNetworkInterfaceRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ATTACHMENT_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_FORCE = $m[2];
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
        if (isset($this->attachmentId)) {
            $serializer->serializeString(self::$SCHEMA_ATTACHMENT_ID, $this->attachmentId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->force)) {
            $serializer->serializeBoolean(self::$SCHEMA_FORCE, $this->force, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->attachmentId,
            1 => $this->dryRun,
            2 => $this->force,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->attachmentId,
            $this->dryRun,
            $this->force
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
