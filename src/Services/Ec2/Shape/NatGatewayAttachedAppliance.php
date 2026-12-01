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
 * Information about an appliance attached to a NAT Gateway, providing managed security solutions for traffic filtering
 * and inspection.
 */
final class NatGatewayAttachedAppliance implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#NatGatewayAttachedAppliance';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_APPLIANCE_ARN;
    private static Schema $SCHEMA_VPC_ENDPOINT_ID;
    private static Schema $SCHEMA_ATTACHMENT_STATE;
    private static Schema $SCHEMA_MODIFICATION_STATE;
    private static Schema $SCHEMA_FAILURE_CODE;
    private static Schema $SCHEMA_FAILURE_MESSAGE;

    public readonly ?NatGatewayApplianceType $type;
    public readonly ?NatGatewayApplianceState $attachmentState;
    public readonly ?NatGatewayApplianceModifyState $modificationState;

    /**
     * @param ?NatGatewayApplianceType $type The type of appliance attached to the NAT Gateway. For network firewall proxy
     *        functionality, this will be "network-firewall-proxy".
     * @param ?string $applianceArn The Amazon Resource Name (ARN) of the attached appliance, identifying the specific proxy
     *        or security appliance resource.
     * @param ?string $vpcEndpointId The VPC endpoint ID used to route traffic from application VPCs to the proxy for
     *        inspection and filtering.
     * @param ?NatGatewayApplianceState $attachmentState The current attachment state of the appliance.
     * @param ?NatGatewayApplianceModifyState $modificationState The current modification state of the appliance.
     * @param ?string $failureCode The failure code if the appliance attachment or modification operation failed.
     * @param ?string $failureMessage A descriptive message explaining the failure if the appliance attachment or
     *        modification operation failed.
     */
    public function __construct(
        NatGatewayApplianceType|string|null $type = null,
        public readonly ?string $applianceArn = null,
        public readonly ?string $vpcEndpointId = null,
        NatGatewayApplianceState|string|null $attachmentState = null,
        NatGatewayApplianceModifyState|string|null $modificationState = null,
        public readonly ?string $failureCode = null,
        public readonly ?string $failureMessage = null
    ) {
        $this->type = $type === null || $type instanceof NatGatewayApplianceType ? $type : NatGatewayApplianceType::fromValue($type);
        $this->attachmentState = $attachmentState === null || $attachmentState instanceof NatGatewayApplianceState ? $attachmentState : NatGatewayApplianceState::fromValue($attachmentState);
        $this->modificationState = $modificationState === null || $modificationState instanceof NatGatewayApplianceModifyState ? $modificationState : NatGatewayApplianceModifyState::fromValue($modificationState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::natGatewayAttachedAppliance();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TYPE = $m[0];
        self::$SCHEMA_APPLIANCE_ARN = $m[1];
        self::$SCHEMA_VPC_ENDPOINT_ID = $m[2];
        self::$SCHEMA_ATTACHMENT_STATE = $m[3];
        self::$SCHEMA_MODIFICATION_STATE = $m[4];
        self::$SCHEMA_FAILURE_CODE = $m[5];
        self::$SCHEMA_FAILURE_MESSAGE = $m[6];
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
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 0);
        }
        if (isset($this->applianceArn)) {
            $serializer->serializeString(self::$SCHEMA_APPLIANCE_ARN, $this->applianceArn, 1);
        }
        if (isset($this->vpcEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ENDPOINT_ID, $this->vpcEndpointId, 2);
        }
        if (isset($this->attachmentState)) {
            $serializer->serializeString(self::$SCHEMA_ATTACHMENT_STATE, $this->attachmentState->value, 3);
        }
        if (isset($this->modificationState)) {
            $serializer->serializeString(self::$SCHEMA_MODIFICATION_STATE, $this->modificationState->value, 4);
        }
        if (isset($this->failureCode)) {
            $serializer->serializeString(self::$SCHEMA_FAILURE_CODE, $this->failureCode, 5);
        }
        if (isset($this->failureMessage)) {
            $serializer->serializeString(self::$SCHEMA_FAILURE_MESSAGE, $this->failureMessage, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->type,
            1 => $this->applianceArn,
            2 => $this->vpcEndpointId,
            3 => $this->attachmentState,
            4 => $this->modificationState,
            5 => $this->failureCode,
            6 => $this->failureMessage,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->type,
            $this->applianceArn,
            $this->vpcEndpointId,
            $this->attachmentState,
            $this->modificationState,
            $this->failureCode,
            $this->failureMessage
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
