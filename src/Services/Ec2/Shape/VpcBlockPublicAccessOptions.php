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
 * VPC Block Public Access (BPA) enables you to block resources in VPCs and subnets that you own in a Region from
 * reaching or being reached from the internet through internet gateways and egress-only internet gateways. To learn
 * more about VPC BPA, see Block public access to VPCs and subnets in the Amazon VPC User Guide.
 */
final class VpcBlockPublicAccessOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpcBlockPublicAccessOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AWS_ACCOUNT_ID;
    private static Schema $SCHEMA_AWS_REGION;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_INTERNET_GATEWAY_BLOCK_MODE;
    private static Schema $SCHEMA_REASON;
    private static Schema $SCHEMA_LAST_UPDATE_TIMESTAMP;
    private static Schema $SCHEMA_MANAGED_BY;
    private static Schema $SCHEMA_EXCLUSIONS_ALLOWED;

    public readonly ?VpcBlockPublicAccessState $state;
    public readonly ?InternetGatewayBlockMode $internetGatewayBlockMode;
    public readonly ?ManagedBy $managedBy;
    public readonly ?VpcBlockPublicAccessExclusionsAllowed $exclusionsAllowed;

    /**
     * @param ?string $awsAccountId An Amazon Web Services account ID.
     * @param ?string $awsRegion An Amazon Web Services Region.
     * @param ?VpcBlockPublicAccessState $state The current state of VPC BPA.
     * @param ?InternetGatewayBlockMode $internetGatewayBlockMode The current mode of VPC BPA. off: VPC BPA is not enabled
     *        and traffic is allowed to and from internet gateways and egress-only internet gateways in this Region.
     *        block-bidirectional: Block all traffic to and from internet gateways and egress-only internet gateways in this
     * Region
     *        (except for excluded VPCs and subnets). block-ingress: Block all internet traffic to the VPCs in this Region
     * (except
     *        for VPCs or subnets which are excluded). Only traffic to and from NAT gateways and egress-only internet
     * gateways is
     *        allowed because these gateways only allow outbound connections to be established.
     * @param ?string $reason The reason for the current state.
     * @param ?float $lastUpdateTimestamp The last time the VPC BPA mode was updated.
     * @param ?ManagedBy $managedBy The entity that manages the state of VPC BPA. Possible values include: account - The
     *        state is managed by the account. declarative-policy - The state is managed by a declarative policy and can't
     * be
     *        modified by the account.
     * @param ?VpcBlockPublicAccessExclusionsAllowed $exclusionsAllowed Determines if exclusions are allowed. If you have
     *        enabled VPC BPA at the Organization level, exclusions may be not-allowed. Otherwise, they are allowed.
     */
    public function __construct(
        public readonly ?string $awsAccountId = null,
        public readonly ?string $awsRegion = null,
        VpcBlockPublicAccessState|string|null $state = null,
        InternetGatewayBlockMode|string|null $internetGatewayBlockMode = null,
        public readonly ?string $reason = null,
        public readonly ?float $lastUpdateTimestamp = null,
        ManagedBy|string|null $managedBy = null,
        VpcBlockPublicAccessExclusionsAllowed|string|null $exclusionsAllowed = null
    ) {
        $this->state = $state === null || $state instanceof VpcBlockPublicAccessState ? $state : VpcBlockPublicAccessState::fromValue($state);
        $this->internetGatewayBlockMode = $internetGatewayBlockMode === null || $internetGatewayBlockMode instanceof InternetGatewayBlockMode ? $internetGatewayBlockMode : InternetGatewayBlockMode::fromValue($internetGatewayBlockMode);
        $this->managedBy = $managedBy === null || $managedBy instanceof ManagedBy ? $managedBy : ManagedBy::fromValue($managedBy);
        $this->exclusionsAllowed = $exclusionsAllowed === null || $exclusionsAllowed instanceof VpcBlockPublicAccessExclusionsAllowed ? $exclusionsAllowed : VpcBlockPublicAccessExclusionsAllowed::fromValue($exclusionsAllowed);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vpcBlockPublicAccessOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AWS_ACCOUNT_ID = $m[0];
        self::$SCHEMA_AWS_REGION = $m[1];
        self::$SCHEMA_STATE = $m[2];
        self::$SCHEMA_INTERNET_GATEWAY_BLOCK_MODE = $m[3];
        self::$SCHEMA_REASON = $m[4];
        self::$SCHEMA_LAST_UPDATE_TIMESTAMP = $m[5];
        self::$SCHEMA_MANAGED_BY = $m[6];
        self::$SCHEMA_EXCLUSIONS_ALLOWED = $m[7];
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
        if (isset($this->awsAccountId)) {
            $serializer->serializeString(self::$SCHEMA_AWS_ACCOUNT_ID, $this->awsAccountId, 0);
        }
        if (isset($this->awsRegion)) {
            $serializer->serializeString(self::$SCHEMA_AWS_REGION, $this->awsRegion, 1);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 2);
        }
        if (isset($this->internetGatewayBlockMode)) {
            $serializer->serializeString(self::$SCHEMA_INTERNET_GATEWAY_BLOCK_MODE, $this->internetGatewayBlockMode->value, 3);
        }
        if (isset($this->reason)) {
            $serializer->serializeString(self::$SCHEMA_REASON, $this->reason, 4);
        }
        if (isset($this->lastUpdateTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_UPDATE_TIMESTAMP, $this->lastUpdateTimestamp, 5);
        }
        if (isset($this->managedBy)) {
            $serializer->serializeString(self::$SCHEMA_MANAGED_BY, $this->managedBy->value, 6);
        }
        if (isset($this->exclusionsAllowed)) {
            $serializer->serializeString(self::$SCHEMA_EXCLUSIONS_ALLOWED, $this->exclusionsAllowed->value, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->awsAccountId,
            1 => $this->awsRegion,
            2 => $this->state,
            3 => $this->internetGatewayBlockMode,
            4 => $this->reason,
            5 => $this->lastUpdateTimestamp,
            6 => $this->managedBy,
            7 => $this->exclusionsAllowed,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->awsAccountId,
            $this->awsRegion,
            $this->state,
            $this->internetGatewayBlockMode,
            $this->reason,
            $this->lastUpdateTimestamp,
            $this->managedBy,
            $this->exclusionsAllowed
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
