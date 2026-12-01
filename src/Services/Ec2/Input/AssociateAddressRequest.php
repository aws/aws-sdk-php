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

final class AssociateAddressRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AssociateAddressRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ALLOCATION_ID;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_PUBLIC_IP;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESS;
    private static Schema $SCHEMA_ALLOW_REASSOCIATION;

    /**
     * @param ?string $allocationId The allocation ID. This is required.
     * @param ?string $instanceId The ID of the instance. The instance must have exactly one attached network interface. You
     *        can specify either the instance ID or the network interface ID, but not both.
     * @param ?string $publicIp Deprecated.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $networkInterfaceId The ID of the network interface. If the instance has more than one network
     *        interface, you must specify a network interface ID. You can specify either the instance ID or the network
     * interface
     *        ID, but not both.
     * @param ?string $privateIpAddress The primary or secondary private IP address to associate with the Elastic IP
     *        address. If no private IP address is specified, the Elastic IP address is associated with the primary private
     * IP
     *        address.
     * @param ?bool $allowReassociation Reassociation is automatic, but you can specify false to ensure the operation fails
     *        if the Elastic IP address is already associated with another resource.
     */
    public function __construct(
        public readonly ?string $allocationId = null,
        public readonly ?string $instanceId = null,
        public readonly ?string $publicIp = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $networkInterfaceId = null,
        public readonly ?string $privateIpAddress = null,
        public readonly ?bool $allowReassociation = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::associateAddressRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ALLOCATION_ID = $m[0];
        self::$SCHEMA_INSTANCE_ID = $m[1];
        self::$SCHEMA_PUBLIC_IP = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[4];
        self::$SCHEMA_PRIVATE_IP_ADDRESS = $m[5];
        self::$SCHEMA_ALLOW_REASSOCIATION = $m[6];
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
        if (isset($this->allocationId)) {
            $serializer->serializeString(self::$SCHEMA_ALLOCATION_ID, $this->allocationId, 0);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 1);
        }
        if (isset($this->publicIp)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IP, $this->publicIp, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 4);
        }
        if (isset($this->privateIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_IP_ADDRESS, $this->privateIpAddress, 5);
        }
        if (isset($this->allowReassociation)) {
            $serializer->serializeBoolean(self::$SCHEMA_ALLOW_REASSOCIATION, $this->allowReassociation, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->allocationId,
            1 => $this->instanceId,
            2 => $this->publicIp,
            3 => $this->dryRun,
            4 => $this->networkInterfaceId,
            5 => $this->privateIpAddress,
            6 => $this->allowReassociation,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->allocationId,
            $this->instanceId,
            $this->publicIp,
            $this->dryRun,
            $this->networkInterfaceId,
            $this->privateIpAddress,
            $this->allowReassociation
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
