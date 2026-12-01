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

final class CreateTrafficMirrorTargetRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateTrafficMirrorTargetRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_NETWORK_LOAD_BALANCER_ARN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_GATEWAY_LOAD_BALANCER_ENDPOINT_ID;

    /**
     * @param ?string $networkInterfaceId The network interface ID that is associated with the target.
     * @param ?string $networkLoadBalancerArn The Amazon Resource Name (ARN) of the Network Load Balancer that is associated
     *        with the target.
     * @param ?string $description The description of the Traffic Mirror target.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see How to ensure idempotency.
     * @param ?string $gatewayLoadBalancerEndpointId The ID of the Gateway Load Balancer endpoint.
     */
    public function __construct(
        public readonly ?string $networkInterfaceId = null,
        public readonly ?string $networkLoadBalancerArn = null,
        public readonly ?string $description = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $clientToken = null,
        public readonly ?string $gatewayLoadBalancerEndpointId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createTrafficMirrorTargetRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[0];
        self::$SCHEMA_NETWORK_LOAD_BALANCER_ARN = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
        self::$SCHEMA_CLIENT_TOKEN = $m[5];
        self::$SCHEMA_GATEWAY_LOAD_BALANCER_ENDPOINT_ID = $m[6];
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
        if (isset($this->networkLoadBalancerArn)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_LOAD_BALANCER_ARN, $this->networkLoadBalancerArn, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 5);
        }
        if (isset($this->gatewayLoadBalancerEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_GATEWAY_LOAD_BALANCER_ENDPOINT_ID, $this->gatewayLoadBalancerEndpointId, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInterfaceId,
            1 => $this->networkLoadBalancerArn,
            2 => $this->description,
            3 => $this->tagSpecifications,
            4 => $this->dryRun,
            5 => $this->clientToken,
            6 => $this->gatewayLoadBalancerEndpointId,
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
            $this->networkLoadBalancerArn,
            $this->description,
            $this->tagSpecifications,
            $this->dryRun,
            $this->clientToken,
            $this->gatewayLoadBalancerEndpointId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
