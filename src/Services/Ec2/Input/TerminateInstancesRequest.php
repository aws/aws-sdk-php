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

final class TerminateInstancesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TerminateInstancesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_IDS;
    private static Schema $SCHEMA_FORCE;
    private static Schema $SCHEMA_SKIP_OS_SHUTDOWN;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param list<string>|null $instanceIds
     * @param ?bool $force Forces the instances to terminate. The instance will first attempt a graceful shutdown, which
     *        includes flushing file system caches and metadata. If the graceful shutdown fails to complete within the
     * timeout
     *        period, the instance shuts down forcibly without flushing the file system caches and metadata.
     * @param ?bool $skipOsShutdown Specifies whether to bypass the graceful OS shutdown process when the instance is
     *        terminated. Default: false
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?array $instanceIds = null,
        public readonly ?bool $force = null,
        public readonly ?bool $skipOsShutdown = null,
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
        $s = Schemas::terminateInstancesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_IDS = $m[0];
        self::$SCHEMA_FORCE = $m[1];
        self::$SCHEMA_SKIP_OS_SHUTDOWN = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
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
        if (isset($this->instanceIds)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_IDS, $this->instanceIds, 0);
        }
        if (isset($this->force)) {
            $serializer->serializeBoolean(self::$SCHEMA_FORCE, $this->force, 1);
        }
        if (isset($this->skipOsShutdown)) {
            $serializer->serializeBoolean(self::$SCHEMA_SKIP_OS_SHUTDOWN, $this->skipOsShutdown, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceIds,
            1 => $this->force,
            2 => $this->skipOsShutdown,
            3 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceIds,
            $this->force,
            $this->skipOsShutdown,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
