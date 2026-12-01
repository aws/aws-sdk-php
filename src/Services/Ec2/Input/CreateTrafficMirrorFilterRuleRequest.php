<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\TrafficDirection;
use Aws\Services\Ec2\Shape\TrafficMirrorPortRangeRequest;
use Aws\Services\Ec2\Shape\TrafficMirrorRuleAction;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateTrafficMirrorFilterRuleRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateTrafficMirrorFilterRuleRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRAFFIC_MIRROR_FILTER_ID;
    private static Schema $SCHEMA_TRAFFIC_DIRECTION;
    private static Schema $SCHEMA_RULE_NUMBER;
    private static Schema $SCHEMA_RULE_ACTION;
    private static Schema $SCHEMA_DESTINATION_CIDR_BLOCK;
    private static Schema $SCHEMA_SOURCE_CIDR_BLOCK;
    private static Schema $SCHEMA_DESTINATION_PORT_RANGE;
    private static Schema $SCHEMA_SOURCE_PORT_RANGE;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    public readonly ?TrafficDirection $trafficDirection;
    public readonly ?TrafficMirrorRuleAction $ruleAction;

    /**
     * @param ?string $trafficMirrorFilterId The ID of the filter that this rule is associated with.
     * @param ?TrafficDirection $trafficDirection The type of traffic.
     * @param ?int $ruleNumber The number of the Traffic Mirror rule. This number must be unique for each Traffic Mirror
     *        rule in a given direction. The rules are processed in ascending order by rule number.
     * @param ?TrafficMirrorRuleAction $ruleAction The action to take on the filtered traffic.
     * @param ?string $destinationCidrBlock The destination CIDR block to assign to the Traffic Mirror rule.
     * @param ?string $sourceCidrBlock The source CIDR block to assign to the Traffic Mirror rule.
     * @param ?TrafficMirrorPortRangeRequest $destinationPortRange The destination port range.
     * @param ?TrafficMirrorPortRangeRequest $sourcePortRange The source port range.
     * @param ?int $protocol The protocol, for example UDP, to assign to the Traffic Mirror rule. For information about the
     *        protocol value, see Protocol Numbers on the Internet Assigned Numbers Authority (IANA) website.
     * @param ?string $description The description of the Traffic Mirror rule.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see How to ensure idempotency.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?string $trafficMirrorFilterId = null,
        TrafficDirection|string|null $trafficDirection = null,
        public readonly ?int $ruleNumber = null,
        TrafficMirrorRuleAction|string|null $ruleAction = null,
        public readonly ?string $destinationCidrBlock = null,
        public readonly ?string $sourceCidrBlock = null,
        public readonly ?TrafficMirrorPortRangeRequest $destinationPortRange = null,
        public readonly ?TrafficMirrorPortRangeRequest $sourcePortRange = null,
        public readonly ?int $protocol = null,
        public readonly ?string $description = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $clientToken = null,
        public readonly ?array $tagSpecifications = null
    ) {
        $this->trafficDirection = $trafficDirection === null || $trafficDirection instanceof TrafficDirection ? $trafficDirection : TrafficDirection::fromValue($trafficDirection);
        $this->ruleAction = $ruleAction === null || $ruleAction instanceof TrafficMirrorRuleAction ? $ruleAction : TrafficMirrorRuleAction::fromValue($ruleAction);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createTrafficMirrorFilterRuleRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRAFFIC_MIRROR_FILTER_ID = $m[0];
        self::$SCHEMA_TRAFFIC_DIRECTION = $m[1];
        self::$SCHEMA_RULE_NUMBER = $m[2];
        self::$SCHEMA_RULE_ACTION = $m[3];
        self::$SCHEMA_DESTINATION_CIDR_BLOCK = $m[4];
        self::$SCHEMA_SOURCE_CIDR_BLOCK = $m[5];
        self::$SCHEMA_DESTINATION_PORT_RANGE = $m[6];
        self::$SCHEMA_SOURCE_PORT_RANGE = $m[7];
        self::$SCHEMA_PROTOCOL = $m[8];
        self::$SCHEMA_DESCRIPTION = $m[9];
        self::$SCHEMA_DRY_RUN = $m[10];
        self::$SCHEMA_CLIENT_TOKEN = $m[11];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[12];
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
        if (isset($this->trafficMirrorFilterId)) {
            $serializer->serializeString(self::$SCHEMA_TRAFFIC_MIRROR_FILTER_ID, $this->trafficMirrorFilterId, 0);
        }
        if (isset($this->trafficDirection)) {
            $serializer->serializeString(self::$SCHEMA_TRAFFIC_DIRECTION, $this->trafficDirection->value, 1);
        }
        if (isset($this->ruleNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_RULE_NUMBER, $this->ruleNumber, 2);
        }
        if (isset($this->ruleAction)) {
            $serializer->serializeString(self::$SCHEMA_RULE_ACTION, $this->ruleAction->value, 3);
        }
        if (isset($this->destinationCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_CIDR_BLOCK, $this->destinationCidrBlock, 4);
        }
        if (isset($this->sourceCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_CIDR_BLOCK, $this->sourceCidrBlock, 5);
        }
        if (isset($this->destinationPortRange)) {
            $serializer->serializeStruct(self::$SCHEMA_DESTINATION_PORT_RANGE, $this->destinationPortRange, 6);
        }
        if (isset($this->sourcePortRange)) {
            $serializer->serializeStruct(self::$SCHEMA_SOURCE_PORT_RANGE, $this->sourcePortRange, 7);
        }
        if (isset($this->protocol)) {
            $serializer->serializeInteger(self::$SCHEMA_PROTOCOL, $this->protocol, 8);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 9);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 10);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 11);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 12);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->trafficMirrorFilterId,
            1 => $this->trafficDirection,
            2 => $this->ruleNumber,
            3 => $this->ruleAction,
            4 => $this->destinationCidrBlock,
            5 => $this->sourceCidrBlock,
            6 => $this->destinationPortRange,
            7 => $this->sourcePortRange,
            8 => $this->protocol,
            9 => $this->description,
            10 => $this->dryRun,
            11 => $this->clientToken,
            12 => $this->tagSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->trafficMirrorFilterId,
            $this->trafficDirection,
            $this->ruleNumber,
            $this->ruleAction,
            $this->destinationCidrBlock,
            $this->sourceCidrBlock,
            $this->destinationPortRange,
            $this->sourcePortRange,
            $this->protocol,
            $this->description,
            $this->dryRun,
            $this->clientToken,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
