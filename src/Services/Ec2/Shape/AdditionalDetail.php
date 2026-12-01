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
 * Describes an additional detail for a path analysis. For more information, see Reachability Analyzer additional detail
 * codes.
 */
final class AdditionalDetail implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AdditionalDetail';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ADDITIONAL_DETAIL_TYPE;
    private static Schema $SCHEMA_COMPONENT;
    private static Schema $SCHEMA_VPC_ENDPOINT_SERVICE;
    private static Schema $SCHEMA_RULE_OPTIONS;
    private static Schema $SCHEMA_RULE_GROUP_TYPE_PAIRS;
    private static Schema $SCHEMA_RULE_GROUP_RULE_OPTIONS_PAIRS;
    private static Schema $SCHEMA_SERVICE_NAME;
    private static Schema $SCHEMA_LOAD_BALANCERS;

    /**
     * @param ?string $additionalDetailType The additional detail code.
     * @param ?AnalysisComponent $component The path component.
     * @param ?AnalysisComponent $vpcEndpointService The VPC endpoint service.
     * @param list<\Aws\Services\Ec2\Shape\RuleOption>|null $ruleOptions
     * @param list<\Aws\Services\Ec2\Shape\RuleGroupTypePair>|null $ruleGroupTypePairs
     * @param list<\Aws\Services\Ec2\Shape\RuleGroupRuleOptionsPair>|null $ruleGroupRuleOptionsPairs
     * @param ?string $serviceName The name of the VPC endpoint service.
     * @param list<\Aws\Services\Ec2\Shape\AnalysisComponent>|null $loadBalancers
     */
    public function __construct(
        public readonly ?string $additionalDetailType = null,
        public readonly ?AnalysisComponent $component = null,
        public readonly ?AnalysisComponent $vpcEndpointService = null,
        public readonly ?array $ruleOptions = null,
        public readonly ?array $ruleGroupTypePairs = null,
        public readonly ?array $ruleGroupRuleOptionsPairs = null,
        public readonly ?string $serviceName = null,
        public readonly ?array $loadBalancers = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::additionalDetail();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ADDITIONAL_DETAIL_TYPE = $m[0];
        self::$SCHEMA_COMPONENT = $m[1];
        self::$SCHEMA_VPC_ENDPOINT_SERVICE = $m[2];
        self::$SCHEMA_RULE_OPTIONS = $m[3];
        self::$SCHEMA_RULE_GROUP_TYPE_PAIRS = $m[4];
        self::$SCHEMA_RULE_GROUP_RULE_OPTIONS_PAIRS = $m[5];
        self::$SCHEMA_SERVICE_NAME = $m[6];
        self::$SCHEMA_LOAD_BALANCERS = $m[7];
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
        if (isset($this->additionalDetailType)) {
            $serializer->serializeString(self::$SCHEMA_ADDITIONAL_DETAIL_TYPE, $this->additionalDetailType, 0);
        }
        if (isset($this->component)) {
            $serializer->serializeStruct(self::$SCHEMA_COMPONENT, $this->component, 1);
        }
        if (isset($this->vpcEndpointService)) {
            $serializer->serializeStruct(self::$SCHEMA_VPC_ENDPOINT_SERVICE, $this->vpcEndpointService, 2);
        }
        if (isset($this->ruleOptions)) {
            $serializer->serializeList(self::$SCHEMA_RULE_OPTIONS, $this->ruleOptions, 3);
        }
        if (isset($this->ruleGroupTypePairs)) {
            $serializer->serializeList(self::$SCHEMA_RULE_GROUP_TYPE_PAIRS, $this->ruleGroupTypePairs, 4);
        }
        if (isset($this->ruleGroupRuleOptionsPairs)) {
            $serializer->serializeList(self::$SCHEMA_RULE_GROUP_RULE_OPTIONS_PAIRS, $this->ruleGroupRuleOptionsPairs, 5);
        }
        if (isset($this->serviceName)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_NAME, $this->serviceName, 6);
        }
        if (isset($this->loadBalancers)) {
            $serializer->serializeList(self::$SCHEMA_LOAD_BALANCERS, $this->loadBalancers, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->additionalDetailType,
            1 => $this->component,
            2 => $this->vpcEndpointService,
            3 => $this->ruleOptions,
            4 => $this->ruleGroupTypePairs,
            5 => $this->ruleGroupRuleOptionsPairs,
            6 => $this->serviceName,
            7 => $this->loadBalancers,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->additionalDetailType,
            $this->component,
            $this->vpcEndpointService,
            $this->ruleOptions,
            $this->ruleGroupTypePairs,
            $this->ruleGroupRuleOptionsPairs,
            $this->serviceName,
            $this->loadBalancers
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
