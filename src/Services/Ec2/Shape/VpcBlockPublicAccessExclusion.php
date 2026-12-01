<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A VPC BPA exclusion is a mode that can be applied to a single VPC or subnet that exempts it from the account’s BPA
 * mode and will allow bidirectional or egress-only access. You can create BPA exclusions for VPCs and subnets even when
 * BPA is not enabled on the account to ensure that there is no traffic disruption to the exclusions when VPC BPA is
 * turned on. To learn more about VPC BPA, see Block public access to VPCs and subnets in the Amazon VPC User Guide.
 */
final class VpcBlockPublicAccessExclusion implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpcBlockPublicAccessExclusion';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EXCLUSION_ID;
    private static Schema $SCHEMA_INTERNET_GATEWAY_EXCLUSION_MODE;
    private static Schema $SCHEMA_RESOURCE_ARN;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_REASON;
    private static Schema $SCHEMA_CREATION_TIMESTAMP;
    private static Schema $SCHEMA_LAST_UPDATE_TIMESTAMP;
    private static Schema $SCHEMA_DELETION_TIMESTAMP;
    private static Schema $SCHEMA_TAGS;

    public readonly ?InternetGatewayExclusionMode $internetGatewayExclusionMode;
    public readonly ?VpcBlockPublicAccessExclusionState $state;

    /**
     * @param ?string $exclusionId The ID of the exclusion.
     * @param ?InternetGatewayExclusionMode $internetGatewayExclusionMode The exclusion mode for internet gateway traffic.
     *        allow-bidirectional: Allow all internet traffic to and from the excluded VPCs and subnets. allow-egress: Allow
     *        outbound internet traffic from the excluded VPCs and subnets. Block inbound internet traffic to the excluded
     * VPCs and
     *        subnets. Only applies when VPC Block Public Access is set to Bidirectional.
     * @param ?string $resourceArn The ARN of the exclusion.
     * @param ?VpcBlockPublicAccessExclusionState $state The state of the exclusion.
     * @param ?string $reason The reason for the current exclusion state.
     * @param ?float $creationTimestamp When the exclusion was created.
     * @param ?float $lastUpdateTimestamp When the exclusion was last updated.
     * @param ?float $deletionTimestamp When the exclusion was deleted.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $exclusionId = null,
        InternetGatewayExclusionMode|string|null $internetGatewayExclusionMode = null,
        public readonly ?string $resourceArn = null,
        VpcBlockPublicAccessExclusionState|string|null $state = null,
        public readonly ?string $reason = null,
        public readonly ?float $creationTimestamp = null,
        public readonly ?float $lastUpdateTimestamp = null,
        public readonly ?float $deletionTimestamp = null,
        public readonly ?array $tags = null
    ) {
        $this->internetGatewayExclusionMode = $internetGatewayExclusionMode === null || $internetGatewayExclusionMode instanceof InternetGatewayExclusionMode ? $internetGatewayExclusionMode : InternetGatewayExclusionMode::fromValue($internetGatewayExclusionMode);
        $this->state = $state === null || $state instanceof VpcBlockPublicAccessExclusionState ? $state : VpcBlockPublicAccessExclusionState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vpcBlockPublicAccessExclusion();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EXCLUSION_ID = $m[0];
        self::$SCHEMA_INTERNET_GATEWAY_EXCLUSION_MODE = $m[1];
        self::$SCHEMA_RESOURCE_ARN = $m[2];
        self::$SCHEMA_STATE = $m[3];
        self::$SCHEMA_REASON = $m[4];
        self::$SCHEMA_CREATION_TIMESTAMP = $m[5];
        self::$SCHEMA_LAST_UPDATE_TIMESTAMP = $m[6];
        self::$SCHEMA_DELETION_TIMESTAMP = $m[7];
        self::$SCHEMA_TAGS = $m[8];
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
        if (isset($this->resourceArn)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ARN, $this->resourceArn, 2);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 3);
        }
        if (isset($this->reason)) {
            $serializer->serializeString(self::$SCHEMA_REASON, $this->reason, 4);
        }
        if (isset($this->creationTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATION_TIMESTAMP, $this->creationTimestamp, 5);
        }
        if (isset($this->lastUpdateTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_UPDATE_TIMESTAMP, $this->lastUpdateTimestamp, 6);
        }
        if (isset($this->deletionTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_DELETION_TIMESTAMP, $this->deletionTimestamp, 7);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 8);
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
            2 => $this->resourceArn,
            3 => $this->state,
            4 => $this->reason,
            5 => $this->creationTimestamp,
            6 => $this->lastUpdateTimestamp,
            7 => $this->deletionTimestamp,
            8 => $this->tags,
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
            $this->resourceArn,
            $this->state,
            $this->reason,
            $this->creationTimestamp,
            $this->lastUpdateTimestamp,
            $this->deletionTimestamp,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
