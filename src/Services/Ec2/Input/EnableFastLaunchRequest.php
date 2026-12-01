<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\FastLaunchLaunchTemplateSpecificationRequest;
use Aws\Services\Ec2\Shape\FastLaunchSnapshotConfigurationRequest;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class EnableFastLaunchRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#EnableFastLaunchRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_SNAPSHOT_CONFIGURATION;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE;
    private static Schema $SCHEMA_MAX_PARALLEL_LAUNCHES;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $imageId Specify the ID of the image for which to enable Windows fast launch.
     * @param ?string $resourceType The type of resource to use for pre-provisioning the AMI for Windows fast launch.
     *        Supported values include: snapshot, which is the default value.
     * @param ?FastLaunchSnapshotConfigurationRequest $snapshotConfiguration Configuration settings for creating and
     *        managing the snapshots that are used for pre-provisioning the AMI for Windows fast launch. The associated
     *        ResourceType must be snapshot.
     * @param ?FastLaunchLaunchTemplateSpecificationRequest $launchTemplate The launch template to use when launching
     *        Windows instances from pre-provisioned snapshots. Launch template parameters can include either the name or ID
     * of the
     *        launch template, but not both.
     * @param ?int $maxParallelLaunches The maximum number of instances that Amazon EC2 can launch at the same time to
     *        create pre-provisioned snapshots for Windows fast launch. Value must be 6 or greater.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $imageId = null,
        public readonly ?string $resourceType = null,
        public readonly ?FastLaunchSnapshotConfigurationRequest $snapshotConfiguration = null,
        public readonly ?FastLaunchLaunchTemplateSpecificationRequest $launchTemplate = null,
        public readonly ?int $maxParallelLaunches = null,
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
        $s = Schemas::enableFastLaunchRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IMAGE_ID = $m[0];
        self::$SCHEMA_RESOURCE_TYPE = $m[1];
        self::$SCHEMA_SNAPSHOT_CONFIGURATION = $m[2];
        self::$SCHEMA_LAUNCH_TEMPLATE = $m[3];
        self::$SCHEMA_MAX_PARALLEL_LAUNCHES = $m[4];
        self::$SCHEMA_DRY_RUN = $m[5];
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
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 0);
        }
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType, 1);
        }
        if (isset($this->snapshotConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_SNAPSHOT_CONFIGURATION, $this->snapshotConfiguration, 2);
        }
        if (isset($this->launchTemplate)) {
            $serializer->serializeStruct(self::$SCHEMA_LAUNCH_TEMPLATE, $this->launchTemplate, 3);
        }
        if (isset($this->maxParallelLaunches)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_PARALLEL_LAUNCHES, $this->maxParallelLaunches, 4);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->imageId,
            1 => $this->resourceType,
            2 => $this->snapshotConfiguration,
            3 => $this->launchTemplate,
            4 => $this->maxParallelLaunches,
            5 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->imageId,
            $this->resourceType,
            $this->snapshotConfiguration,
            $this->launchTemplate,
            $this->maxParallelLaunches,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
