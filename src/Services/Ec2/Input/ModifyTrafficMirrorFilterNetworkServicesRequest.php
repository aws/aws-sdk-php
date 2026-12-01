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

final class ModifyTrafficMirrorFilterNetworkServicesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyTrafficMirrorFilterNetworkServicesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRAFFIC_MIRROR_FILTER_ID;
    private static Schema $SCHEMA_ADD_NETWORK_SERVICES;
    private static Schema $SCHEMA_REMOVE_NETWORK_SERVICES;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $trafficMirrorFilterId The ID of the Traffic Mirror filter.
     * @param list<\Aws\Services\Ec2\Shape\TrafficMirrorNetworkService>|null $addNetworkServices
     * @param list<\Aws\Services\Ec2\Shape\TrafficMirrorNetworkService>|null $removeNetworkServices
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $trafficMirrorFilterId = null,
        public readonly ?array $addNetworkServices = null,
        public readonly ?array $removeNetworkServices = null,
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
        $s = Schemas::modifyTrafficMirrorFilterNetworkServicesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRAFFIC_MIRROR_FILTER_ID = $m[0];
        self::$SCHEMA_ADD_NETWORK_SERVICES = $m[1];
        self::$SCHEMA_REMOVE_NETWORK_SERVICES = $m[2];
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
        if (isset($this->trafficMirrorFilterId)) {
            $serializer->serializeString(self::$SCHEMA_TRAFFIC_MIRROR_FILTER_ID, $this->trafficMirrorFilterId, 0);
        }
        if (isset($this->addNetworkServices)) {
            $serializer->serializeList(self::$SCHEMA_ADD_NETWORK_SERVICES, $this->addNetworkServices, 1);
        }
        if (isset($this->removeNetworkServices)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE_NETWORK_SERVICES, $this->removeNetworkServices, 2);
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
            0 => $this->trafficMirrorFilterId,
            1 => $this->addNetworkServices,
            2 => $this->removeNetworkServices,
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
            $this->trafficMirrorFilterId,
            $this->addNetworkServices,
            $this->removeNetworkServices,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
