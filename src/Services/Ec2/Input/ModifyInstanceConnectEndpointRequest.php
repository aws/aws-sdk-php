<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\IpAddressType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyInstanceConnectEndpointRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyInstanceConnectEndpointRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_CONNECT_ENDPOINT_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_IP_ADDRESS_TYPE;
    private static Schema $SCHEMA_SECURITY_GROUP_IDS;
    private static Schema $SCHEMA_PRESERVE_CLIENT_IP;

    public readonly ?IpAddressType $ipAddressType;

    /**
     * @param ?string $instanceConnectEndpointId The ID of the EC2 Instance Connect Endpoint to modify.
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?IpAddressType $ipAddressType The new IP address type for the EC2 Instance Connect Endpoint. PreserveClientIp
     *        is only supported on IPv4 EC2 Instance Connect Endpoints. To use PreserveClientIp, the value for IpAddressType
     * must
     *        be ipv4.
     * @param list<string>|null $securityGroupIds
     * @param ?bool $preserveClientIp Indicates whether the client IP address is preserved as the source when you connect to
     *        a resource. The following are the possible values. true - Use the IP address of the client. Your instance must
     * have
     *        an IPv4 address. false - Use the IP address of the network interface.
     */
    public function __construct(
        public readonly ?string $instanceConnectEndpointId = null,
        public readonly ?bool $dryRun = null,
        IpAddressType|string|null $ipAddressType = null,
        public readonly ?array $securityGroupIds = null,
        public readonly ?bool $preserveClientIp = null
    ) {
        $this->ipAddressType = $ipAddressType === null || $ipAddressType instanceof IpAddressType ? $ipAddressType : IpAddressType::fromValue($ipAddressType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyInstanceConnectEndpointRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_CONNECT_ENDPOINT_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_IP_ADDRESS_TYPE = $m[2];
        self::$SCHEMA_SECURITY_GROUP_IDS = $m[3];
        self::$SCHEMA_PRESERVE_CLIENT_IP = $m[4];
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
        if (isset($this->instanceConnectEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_CONNECT_ENDPOINT_ID, $this->instanceConnectEndpointId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->ipAddressType)) {
            $serializer->serializeString(self::$SCHEMA_IP_ADDRESS_TYPE, $this->ipAddressType->value, 2);
        }
        if (isset($this->securityGroupIds)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUP_IDS, $this->securityGroupIds, 3);
        }
        if (isset($this->preserveClientIp)) {
            $serializer->serializeBoolean(self::$SCHEMA_PRESERVE_CLIENT_IP, $this->preserveClientIp, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceConnectEndpointId,
            1 => $this->dryRun,
            2 => $this->ipAddressType,
            3 => $this->securityGroupIds,
            4 => $this->preserveClientIp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceConnectEndpointId,
            $this->dryRun,
            $this->ipAddressType,
            $this->securityGroupIds,
            $this->preserveClientIp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
