<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\PublicIpDnsOption;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyPublicIpDnsNameOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyPublicIpDnsNameOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_HOSTNAME_TYPE;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?PublicIpDnsOption $hostnameType;

    /**
     * @param ?string $networkInterfaceId A network interface ID.
     * @param ?PublicIpDnsOption $hostnameType The public hostname type. For more information, see EC2 instance hostnames,
     *        DNS names, and domains in the Amazon EC2 User Guide. public-dual-stack-dns-name: A dual-stack public hostname
     * for a
     *        network interface. Requests from within the VPC resolve to both the private IPv4 address and the IPv6 Global
     * Unicast
     *        Address of the network interface. Requests from the internet resolve to both the public IPv4 and the IPv6 GUA
     * address
     *        of the network interface. public-ipv4-dns-name: An IPv4-enabled public hostname for a network interface.
     * Requests
     *        from within the VPC resolve to the private primary IPv4 address of the network interface. Requests from the
     * internet
     *        resolve to the public IPv4 address of the network interface. public-ipv6-dns-name: An IPv6-enabled public
     * hostname
     *        for a network interface. Requests from within the VPC or from the internet resolve to the IPv6 GUA of the
     * network
     *        interface.
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $networkInterfaceId = null,
        PublicIpDnsOption|string|null $hostnameType = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->hostnameType = $hostnameType === null || $hostnameType instanceof PublicIpDnsOption ? $hostnameType : PublicIpDnsOption::fromValue($hostnameType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyPublicIpDnsNameOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[0];
        self::$SCHEMA_HOSTNAME_TYPE = $m[1];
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
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 0);
        }
        if (isset($this->hostnameType)) {
            $serializer->serializeString(self::$SCHEMA_HOSTNAME_TYPE, $this->hostnameType->value, 1);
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
            0 => $this->networkInterfaceId,
            1 => $this->hostnameType,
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
            $this->networkInterfaceId,
            $this->hostnameType,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
