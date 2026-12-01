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

final class StopInstancesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#StopInstancesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_IDS;
    private static Schema $SCHEMA_HIBERNATE;
    private static Schema $SCHEMA_SKIP_OS_SHUTDOWN;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_FORCE;

    /**
     * @param list<string>|null $instanceIds
     * @param ?bool $hibernate Hibernates the instance if the instance was enabled for hibernation at launch. If the
     *        instance cannot hibernate successfully, a normal shutdown occurs. For more information, see Hibernate your
     * Amazon EC2
     *        instance in the Amazon EC2 User Guide. Default: false
     * @param ?bool $skipOsShutdown Specifies whether to bypass the graceful OS shutdown process when the instance is
     *        stopped. Bypassing the graceful OS shutdown might result in data loss or corruption (for example, memory
     * contents not
     *        flushed to disk or loss of in-flight IOs) or skipped shutdown scripts. Default: false
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?bool $force Forces the instance to stop. The instance will first attempt a graceful shutdown, which includes
     *        flushing file system caches and metadata. If the graceful shutdown fails to complete within the timeout
     * period, the
     *        instance shuts down forcibly without flushing the file system caches and metadata. After using this option,
     * you must
     *        perform file system check and repair procedures. This option is not recommended for Windows instances. For
     * more
     *        information, see Troubleshoot Amazon EC2 instance stop issues in the Amazon EC2 User Guide. Default: false
     */
    public function __construct(
        public readonly ?array $instanceIds = null,
        public readonly ?bool $hibernate = null,
        public readonly ?bool $skipOsShutdown = null,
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
        $s = Schemas::stopInstancesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_IDS = $m[0];
        self::$SCHEMA_HIBERNATE = $m[1];
        self::$SCHEMA_SKIP_OS_SHUTDOWN = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_FORCE = $m[4];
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
        if (isset($this->hibernate)) {
            $serializer->serializeBoolean(self::$SCHEMA_HIBERNATE, $this->hibernate, 1);
        }
        if (isset($this->skipOsShutdown)) {
            $serializer->serializeBoolean(self::$SCHEMA_SKIP_OS_SHUTDOWN, $this->skipOsShutdown, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->force)) {
            $serializer->serializeBoolean(self::$SCHEMA_FORCE, $this->force, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceIds,
            1 => $this->hibernate,
            2 => $this->skipOsShutdown,
            3 => $this->dryRun,
            4 => $this->force,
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
            $this->hibernate,
            $this->skipOsShutdown,
            $this->dryRun,
            $this->force
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
