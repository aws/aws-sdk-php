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

final class CreateInstanceConnectEndpointRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateInstanceConnectEndpointRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_SECURITY_GROUP_IDS;
    private static Schema $SCHEMA_PRESERVE_CLIENT_IP;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_IP_ADDRESS_TYPE;

    public readonly ?IpAddressType $ipAddressType;

    /**
     * @param ?string $subnetId The ID of the subnet in which to create the EC2 Instance Connect Endpoint.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<string>|null $securityGroupIds
     * @param ?bool $preserveClientIp Indicates whether the client IP address is preserved as the source. The following are
     *        the possible values. true - Use the client IP address as the source. false - Use the network interface IP
     * address as
     *        the source. PreserveClientIp is only supported on IPv4 EC2 Instance Connect Endpoints. To use
     * PreserveClientIp, the
     *        value for IpAddressType must be ipv4. Default: false
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?IpAddressType $ipAddressType The IP address type of the endpoint. If no value is specified, the default value
     *        is determined by the IP address type of the subnet: dualstack - If the subnet has both IPv4 and IPv6 CIDRs
     * ipv4 - If
     *        the subnet has only IPv4 CIDRs ipv6 - If the subnet has only IPv6 CIDRs PreserveClientIp is only supported on
     * IPv4
     *        EC2 Instance Connect Endpoints. To use PreserveClientIp, the value for IpAddressType must be ipv4.
     */
    public function __construct(
        public readonly ?string $subnetId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $securityGroupIds = null,
        public readonly ?bool $preserveClientIp = null,
        public readonly ?string $clientToken = null,
        public readonly ?array $tagSpecifications = null,
        IpAddressType|string|null $ipAddressType = null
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
        $s = Schemas::createInstanceConnectEndpointRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUBNET_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_SECURITY_GROUP_IDS = $m[2];
        self::$SCHEMA_PRESERVE_CLIENT_IP = $m[3];
        self::$SCHEMA_CLIENT_TOKEN = $m[4];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[5];
        self::$SCHEMA_IP_ADDRESS_TYPE = $m[6];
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
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->securityGroupIds)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUP_IDS, $this->securityGroupIds, 2);
        }
        if (isset($this->preserveClientIp)) {
            $serializer->serializeBoolean(self::$SCHEMA_PRESERVE_CLIENT_IP, $this->preserveClientIp, 3);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 4);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 5);
        }
        if (isset($this->ipAddressType)) {
            $serializer->serializeString(self::$SCHEMA_IP_ADDRESS_TYPE, $this->ipAddressType->value, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->subnetId,
            1 => $this->dryRun,
            2 => $this->securityGroupIds,
            3 => $this->preserveClientIp,
            4 => $this->clientToken,
            5 => $this->tagSpecifications,
            6 => $this->ipAddressType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->subnetId,
            $this->dryRun,
            $this->securityGroupIds,
            $this->preserveClientIp,
            $this->clientToken,
            $this->tagSpecifications,
            $this->ipAddressType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
