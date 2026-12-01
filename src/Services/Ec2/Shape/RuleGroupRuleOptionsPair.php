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
 * Describes the rule options for a stateful rule group.
 */
final class RuleGroupRuleOptionsPair implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RuleGroupRuleOptionsPair';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RULE_GROUP_ARN;
    private static Schema $SCHEMA_RULE_OPTIONS;

    /**
     * @param ?string $ruleGroupArn The ARN of the rule group.
     * @param list<\Aws\Services\Ec2\Shape\RuleOption>|null $ruleOptions
     */
    public function __construct(
        public readonly ?string $ruleGroupArn = null,
        public readonly ?array $ruleOptions = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ruleGroupRuleOptionsPair();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RULE_GROUP_ARN = $m[0];
        self::$SCHEMA_RULE_OPTIONS = $m[1];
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
        if (isset($this->ruleGroupArn)) {
            $serializer->serializeString(self::$SCHEMA_RULE_GROUP_ARN, $this->ruleGroupArn, 0);
        }
        if (isset($this->ruleOptions)) {
            $serializer->serializeList(self::$SCHEMA_RULE_OPTIONS, $this->ruleOptions, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ruleGroupArn,
            1 => $this->ruleOptions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ruleGroupArn,
            $this->ruleOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
