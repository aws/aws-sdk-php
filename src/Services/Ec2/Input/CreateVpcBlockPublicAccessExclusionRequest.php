<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\InternetGatewayExclusionMode;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateVpcBlockPublicAccessExclusionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVpcBlockPublicAccessExclusionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INTERNET_GATEWAY_EXCLUSION_MODE;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    public readonly ?InternetGatewayExclusionMode $internetGatewayExclusionMode;

    /**
     * @param ?InternetGatewayExclusionMode $internetGatewayExclusionMode The exclusion mode for internet gateway traffic.
     *        allow-bidirectional: Allow all internet traffic to and from the excluded VPCs and subnets. allow-egress: Allow
     *        outbound internet traffic from the excluded VPCs and subnets. Block inbound internet traffic to the excluded
     * VPCs and
     *        subnets. Only applies when VPC Block Public Access is set to Bidirectional.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $subnetId A subnet ID.
     * @param ?string $vpcId A VPC ID.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        InternetGatewayExclusionMode|string|null $internetGatewayExclusionMode = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $subnetId = null,
        public readonly ?string $vpcId = null,
        public readonly ?array $tagSpecifications = null
    ) {
        $this->internetGatewayExclusionMode = $internetGatewayExclusionMode === null || $internetGatewayExclusionMode instanceof InternetGatewayExclusionMode ? $internetGatewayExclusionMode : InternetGatewayExclusionMode::fromValue($internetGatewayExclusionMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createVpcBlockPublicAccessExclusionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INTERNET_GATEWAY_EXCLUSION_MODE = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_SUBNET_ID = $m[2];
        self::$SCHEMA_VPC_ID = $m[3];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[4];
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
        if (isset($this->internetGatewayExclusionMode)) {
            $serializer->serializeString(self::$SCHEMA_INTERNET_GATEWAY_EXCLUSION_MODE, $this->internetGatewayExclusionMode->value, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 2);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 3);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->internetGatewayExclusionMode,
            1 => $this->dryRun,
            2 => $this->subnetId,
            3 => $this->vpcId,
            4 => $this->tagSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->internetGatewayExclusionMode,
            $this->dryRun,
            $this->subnetId,
            $this->vpcId,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
