<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ModifyVerifiedAccessEndpointCidrOptions;
use Aws\Services\Ec2\Shape\ModifyVerifiedAccessEndpointEniOptions;
use Aws\Services\Ec2\Shape\ModifyVerifiedAccessEndpointLoadBalancerOptions;
use Aws\Services\Ec2\Shape\ModifyVerifiedAccessEndpointRdsOptions;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyVerifiedAccessEndpointRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVerifiedAccessEndpointRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VERIFIED_ACCESS_ENDPOINT_ID;
    private static Schema $SCHEMA_VERIFIED_ACCESS_GROUP_ID;
    private static Schema $SCHEMA_LOAD_BALANCER_OPTIONS;
    private static Schema $SCHEMA_NETWORK_INTERFACE_OPTIONS;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_RDS_OPTIONS;
    private static Schema $SCHEMA_CIDR_OPTIONS;

    /**
     * @param ?string $verifiedAccessEndpointId The ID of the Verified Access endpoint.
     * @param ?string $verifiedAccessGroupId The ID of the Verified Access group.
     * @param ?ModifyVerifiedAccessEndpointLoadBalancerOptions $loadBalancerOptions The load balancer details if creating
     *        the Verified Access endpoint as load-balancertype.
     * @param ?ModifyVerifiedAccessEndpointEniOptions $networkInterfaceOptions The network interface options.
     * @param ?string $description A description for the Verified Access endpoint.
     * @param ?string $clientToken A unique, case-sensitive token that you provide to ensure idempotency of your
     *        modification request. For more information, see Ensuring idempotency.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?ModifyVerifiedAccessEndpointRdsOptions $rdsOptions The RDS options.
     * @param ?ModifyVerifiedAccessEndpointCidrOptions $cidrOptions The CIDR options.
     */
    public function __construct(
        public readonly ?string $verifiedAccessEndpointId = null,
        public readonly ?string $verifiedAccessGroupId = null,
        public readonly ?ModifyVerifiedAccessEndpointLoadBalancerOptions $loadBalancerOptions = null,
        public readonly ?ModifyVerifiedAccessEndpointEniOptions $networkInterfaceOptions = null,
        public readonly ?string $description = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $dryRun = null,
        public readonly ?ModifyVerifiedAccessEndpointRdsOptions $rdsOptions = null,
        public readonly ?ModifyVerifiedAccessEndpointCidrOptions $cidrOptions = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyVerifiedAccessEndpointRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VERIFIED_ACCESS_ENDPOINT_ID = $m[0];
        self::$SCHEMA_VERIFIED_ACCESS_GROUP_ID = $m[1];
        self::$SCHEMA_LOAD_BALANCER_OPTIONS = $m[2];
        self::$SCHEMA_NETWORK_INTERFACE_OPTIONS = $m[3];
        self::$SCHEMA_DESCRIPTION = $m[4];
        self::$SCHEMA_CLIENT_TOKEN = $m[5];
        self::$SCHEMA_DRY_RUN = $m[6];
        self::$SCHEMA_RDS_OPTIONS = $m[7];
        self::$SCHEMA_CIDR_OPTIONS = $m[8];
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
        if (isset($this->verifiedAccessEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_VERIFIED_ACCESS_ENDPOINT_ID, $this->verifiedAccessEndpointId, 0);
        }
        if (isset($this->verifiedAccessGroupId)) {
            $serializer->serializeString(self::$SCHEMA_VERIFIED_ACCESS_GROUP_ID, $this->verifiedAccessGroupId, 1);
        }
        if (isset($this->loadBalancerOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_LOAD_BALANCER_OPTIONS, $this->loadBalancerOptions, 2);
        }
        if (isset($this->networkInterfaceOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_NETWORK_INTERFACE_OPTIONS, $this->networkInterfaceOptions, 3);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 4);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 5);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 6);
        }
        if (isset($this->rdsOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_RDS_OPTIONS, $this->rdsOptions, 7);
        }
        if (isset($this->cidrOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CIDR_OPTIONS, $this->cidrOptions, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->verifiedAccessEndpointId,
            1 => $this->verifiedAccessGroupId,
            2 => $this->loadBalancerOptions,
            3 => $this->networkInterfaceOptions,
            4 => $this->description,
            5 => $this->clientToken,
            6 => $this->dryRun,
            7 => $this->rdsOptions,
            8 => $this->cidrOptions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->verifiedAccessEndpointId,
            $this->verifiedAccessGroupId,
            $this->loadBalancerOptions,
            $this->networkInterfaceOptions,
            $this->description,
            $this->clientToken,
            $this->dryRun,
            $this->rdsOptions,
            $this->cidrOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
