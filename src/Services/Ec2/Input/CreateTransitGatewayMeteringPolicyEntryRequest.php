<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\TransitGatewayAttachmentResourceType;
use Aws\Services\Ec2\Shape\TransitGatewayMeteringPayerType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateTransitGatewayMeteringPolicyEntryRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateTransitGatewayMeteringPolicyEntryRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_METERING_POLICY_ID;
    private static Schema $SCHEMA_POLICY_RULE_NUMBER;
    private static Schema $SCHEMA_METERED_ACCOUNT;
    private static Schema $SCHEMA_SOURCE_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_SOURCE_TRANSIT_GATEWAY_ATTACHMENT_TYPE;
    private static Schema $SCHEMA_SOURCE_CIDR_BLOCK;
    private static Schema $SCHEMA_SOURCE_PORT_RANGE;
    private static Schema $SCHEMA_DESTINATION_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_DESTINATION_TRANSIT_GATEWAY_ATTACHMENT_TYPE;
    private static Schema $SCHEMA_DESTINATION_CIDR_BLOCK;
    private static Schema $SCHEMA_DESTINATION_PORT_RANGE;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?TransitGatewayMeteringPayerType $meteredAccount;
    public readonly ?TransitGatewayAttachmentResourceType $sourceTransitGatewayAttachmentType;
    public readonly ?TransitGatewayAttachmentResourceType $destinationTransitGatewayAttachmentType;

    /**
     * @param ?string $transitGatewayMeteringPolicyId The ID of the transit gateway metering policy to add the entry to.
     * @param ?int $policyRuleNumber The rule number for the metering policy entry. Rules are processed in order from lowest
     *        to highest number.
     * @param ?TransitGatewayMeteringPayerType $meteredAccount The Amazon Web Services account ID to which the metered
     *        traffic should be attributed.
     * @param ?string $sourceTransitGatewayAttachmentId The ID of the source transit gateway attachment for traffic
     *        matching.
     * @param ?TransitGatewayAttachmentResourceType $sourceTransitGatewayAttachmentType The type of the source transit
     *        gateway attachment for traffic matching. Note that the tgw-peering resource type has been deprecated. To
     * configure
     *        metering policies for Connect, use the transport attachment type.
     * @param ?string $sourceCidrBlock The source CIDR block for traffic matching.
     * @param ?string $sourcePortRange The source port range for traffic matching.
     * @param ?string $destinationTransitGatewayAttachmentId The ID of the destination transit gateway attachment for
     *        traffic matching.
     * @param ?TransitGatewayAttachmentResourceType $destinationTransitGatewayAttachmentType The type of the destination
     *        transit gateway attachment for traffic matching. Note that the tgw-peering resource type has been deprecated.
     * To
     *        configure metering policies for Connect, use the transport attachment type.
     * @param ?string $destinationCidrBlock The destination CIDR block for traffic matching.
     * @param ?string $destinationPortRange The destination port range for traffic matching.
     * @param ?string $protocol The protocol for traffic matching (1, 6, 17, etc.).
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $transitGatewayMeteringPolicyId = null,
        public readonly ?int $policyRuleNumber = null,
        TransitGatewayMeteringPayerType|string|null $meteredAccount = null,
        public readonly ?string $sourceTransitGatewayAttachmentId = null,
        TransitGatewayAttachmentResourceType|string|null $sourceTransitGatewayAttachmentType = null,
        public readonly ?string $sourceCidrBlock = null,
        public readonly ?string $sourcePortRange = null,
        public readonly ?string $destinationTransitGatewayAttachmentId = null,
        TransitGatewayAttachmentResourceType|string|null $destinationTransitGatewayAttachmentType = null,
        public readonly ?string $destinationCidrBlock = null,
        public readonly ?string $destinationPortRange = null,
        public readonly ?string $protocol = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->meteredAccount = $meteredAccount === null || $meteredAccount instanceof TransitGatewayMeteringPayerType ? $meteredAccount : TransitGatewayMeteringPayerType::fromValue($meteredAccount);
        $this->sourceTransitGatewayAttachmentType = $sourceTransitGatewayAttachmentType === null || $sourceTransitGatewayAttachmentType instanceof TransitGatewayAttachmentResourceType ? $sourceTransitGatewayAttachmentType : TransitGatewayAttachmentResourceType::fromValue($sourceTransitGatewayAttachmentType);
        $this->destinationTransitGatewayAttachmentType = $destinationTransitGatewayAttachmentType === null || $destinationTransitGatewayAttachmentType instanceof TransitGatewayAttachmentResourceType ? $destinationTransitGatewayAttachmentType : TransitGatewayAttachmentResourceType::fromValue($destinationTransitGatewayAttachmentType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createTransitGatewayMeteringPolicyEntryRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_METERING_POLICY_ID = $m[0];
        self::$SCHEMA_POLICY_RULE_NUMBER = $m[1];
        self::$SCHEMA_METERED_ACCOUNT = $m[2];
        self::$SCHEMA_SOURCE_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[3];
        self::$SCHEMA_SOURCE_TRANSIT_GATEWAY_ATTACHMENT_TYPE = $m[4];
        self::$SCHEMA_SOURCE_CIDR_BLOCK = $m[5];
        self::$SCHEMA_SOURCE_PORT_RANGE = $m[6];
        self::$SCHEMA_DESTINATION_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[7];
        self::$SCHEMA_DESTINATION_TRANSIT_GATEWAY_ATTACHMENT_TYPE = $m[8];
        self::$SCHEMA_DESTINATION_CIDR_BLOCK = $m[9];
        self::$SCHEMA_DESTINATION_PORT_RANGE = $m[10];
        self::$SCHEMA_PROTOCOL = $m[11];
        self::$SCHEMA_DRY_RUN = $m[12];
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
        if (isset($this->transitGatewayMeteringPolicyId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_METERING_POLICY_ID, $this->transitGatewayMeteringPolicyId, 0);
        }
        if (isset($this->policyRuleNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_POLICY_RULE_NUMBER, $this->policyRuleNumber, 1);
        }
        if (isset($this->meteredAccount)) {
            $serializer->serializeString(self::$SCHEMA_METERED_ACCOUNT, $this->meteredAccount->value, 2);
        }
        if (isset($this->sourceTransitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->sourceTransitGatewayAttachmentId, 3);
        }
        if (isset($this->sourceTransitGatewayAttachmentType)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_TRANSIT_GATEWAY_ATTACHMENT_TYPE, $this->sourceTransitGatewayAttachmentType->value, 4);
        }
        if (isset($this->sourceCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_CIDR_BLOCK, $this->sourceCidrBlock, 5);
        }
        if (isset($this->sourcePortRange)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_PORT_RANGE, $this->sourcePortRange, 6);
        }
        if (isset($this->destinationTransitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->destinationTransitGatewayAttachmentId, 7);
        }
        if (isset($this->destinationTransitGatewayAttachmentType)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_TRANSIT_GATEWAY_ATTACHMENT_TYPE, $this->destinationTransitGatewayAttachmentType->value, 8);
        }
        if (isset($this->destinationCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_CIDR_BLOCK, $this->destinationCidrBlock, 9);
        }
        if (isset($this->destinationPortRange)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_PORT_RANGE, $this->destinationPortRange, 10);
        }
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol, 11);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 12);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayMeteringPolicyId,
            1 => $this->policyRuleNumber,
            2 => $this->meteredAccount,
            3 => $this->sourceTransitGatewayAttachmentId,
            4 => $this->sourceTransitGatewayAttachmentType,
            5 => $this->sourceCidrBlock,
            6 => $this->sourcePortRange,
            7 => $this->destinationTransitGatewayAttachmentId,
            8 => $this->destinationTransitGatewayAttachmentType,
            9 => $this->destinationCidrBlock,
            10 => $this->destinationPortRange,
            11 => $this->protocol,
            12 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayMeteringPolicyId,
            $this->policyRuleNumber,
            $this->meteredAccount,
            $this->sourceTransitGatewayAttachmentId,
            $this->sourceTransitGatewayAttachmentType,
            $this->sourceCidrBlock,
            $this->sourcePortRange,
            $this->destinationTransitGatewayAttachmentId,
            $this->destinationTransitGatewayAttachmentType,
            $this->destinationCidrBlock,
            $this->destinationPortRange,
            $this->protocol,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
