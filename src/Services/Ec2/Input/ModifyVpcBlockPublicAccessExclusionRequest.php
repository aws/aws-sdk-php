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

final class ModifyVpcBlockPublicAccessExclusionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVpcBlockPublicAccessExclusionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EXCLUSION_ID;
    private static Schema $SCHEMA_INTERNET_GATEWAY_EXCLUSION_MODE;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?InternetGatewayExclusionMode $internetGatewayExclusionMode;

    /**
     * @param ?string $exclusionId The ID of an exclusion.
     * @param ?InternetGatewayExclusionMode $internetGatewayExclusionMode The exclusion mode for internet gateway traffic.
     *        allow-bidirectional: Allow all internet traffic to and from the excluded VPCs and subnets. allow-egress: Allow
     *        outbound internet traffic from the excluded VPCs and subnets. Block inbound internet traffic to the excluded
     * VPCs and
     *        subnets. Only applies when VPC Block Public Access is set to Bidirectional.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $exclusionId = null,
        InternetGatewayExclusionMode|string|null $internetGatewayExclusionMode = null,
        public readonly ?bool $dryRun = null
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
        $s = Schemas::modifyVpcBlockPublicAccessExclusionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EXCLUSION_ID = $m[0];
        self::$SCHEMA_INTERNET_GATEWAY_EXCLUSION_MODE = $m[1];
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
        if (isset($this->exclusionId)) {
            $serializer->serializeString(self::$SCHEMA_EXCLUSION_ID, $this->exclusionId, 0);
        }
        if (isset($this->internetGatewayExclusionMode)) {
            $serializer->serializeString(self::$SCHEMA_INTERNET_GATEWAY_EXCLUSION_MODE, $this->internetGatewayExclusionMode->value, 1);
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
            0 => $this->exclusionId,
            1 => $this->internetGatewayExclusionMode,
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
            $this->exclusionId,
            $this->internetGatewayExclusionMode,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
