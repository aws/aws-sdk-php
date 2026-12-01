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
 * Describes the description of a security group rule. You can use this when you want to update the security group rule
 * description for either an inbound or outbound rule.
 */
final class SecurityGroupRuleDescription implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecurityGroupRuleDescription';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SECURITY_GROUP_RULE_ID;
    private static Schema $SCHEMA_DESCRIPTION;

    /**
     * @param ?string $securityGroupRuleId The ID of the security group rule.
     * @param ?string $description The description of the security group rule.
     */
    public function __construct(
        public readonly ?string $securityGroupRuleId = null,
        public readonly ?string $description = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::securityGroupRuleDescription();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SECURITY_GROUP_RULE_ID = $m[0];
        self::$SCHEMA_DESCRIPTION = $m[1];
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
        if (isset($this->securityGroupRuleId)) {
            $serializer->serializeString(self::$SCHEMA_SECURITY_GROUP_RULE_ID, $this->securityGroupRuleId, 0);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->securityGroupRuleId,
            1 => $this->description,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->securityGroupRuleId,
            $this->description
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
