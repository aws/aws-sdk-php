<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\EnaSrdSpecification;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the parameters for AttachNetworkInterface.
 */
final class AttachNetworkInterfaceRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AttachNetworkInterfaceRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_DEVICE_INDEX;
    private static Schema $SCHEMA_NETWORK_CARD_INDEX;
    private static Schema $SCHEMA_ENA_SRD_SPECIFICATION;
    private static Schema $SCHEMA_ENA_QUEUE_COUNT;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param ?string $instanceId The ID of the instance.
     * @param ?int $deviceIndex The index of the device for the network interface attachment.
     * @param ?int $networkCardIndex The index of the network card. Some instance types support multiple network cards. The
     *        primary network interface must be assigned to network card index 0. The default is network card index 0.
     * @param ?EnaSrdSpecification $enaSrdSpecification Configures ENA Express for the network interface that this action
     *        attaches to the instance.
     * @param ?int $enaQueueCount The number of ENA queues to be created with the instance.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $networkInterfaceId = null,
        public readonly ?string $instanceId = null,
        public readonly ?int $deviceIndex = null,
        public readonly ?int $networkCardIndex = null,
        public readonly ?EnaSrdSpecification $enaSrdSpecification = null,
        public readonly ?int $enaQueueCount = null,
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
        $s = Schemas::attachNetworkInterfaceRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[0];
        self::$SCHEMA_INSTANCE_ID = $m[1];
        self::$SCHEMA_DEVICE_INDEX = $m[2];
        self::$SCHEMA_NETWORK_CARD_INDEX = $m[3];
        self::$SCHEMA_ENA_SRD_SPECIFICATION = $m[4];
        self::$SCHEMA_ENA_QUEUE_COUNT = $m[5];
        self::$SCHEMA_DRY_RUN = $m[6];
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
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 0);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 1);
        }
        if (isset($this->deviceIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_DEVICE_INDEX, $this->deviceIndex, 2);
        }
        if (isset($this->networkCardIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_NETWORK_CARD_INDEX, $this->networkCardIndex, 3);
        }
        if (isset($this->enaSrdSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_ENA_SRD_SPECIFICATION, $this->enaSrdSpecification, 4);
        }
        if (isset($this->enaQueueCount)) {
            $serializer->serializeInteger(self::$SCHEMA_ENA_QUEUE_COUNT, $this->enaQueueCount, 5);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInterfaceId,
            1 => $this->instanceId,
            2 => $this->deviceIndex,
            3 => $this->networkCardIndex,
            4 => $this->enaSrdSpecification,
            5 => $this->enaQueueCount,
            6 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkInterfaceId,
            $this->instanceId,
            $this->deviceIndex,
            $this->networkCardIndex,
            $this->enaSrdSpecification,
            $this->enaQueueCount,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
