<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class CreateSecurityGroupResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateSecurityGroupResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_GROUP_ID;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_SECURITY_GROUP_ARN;
    private static Schema $SCHEMA_MAX_RULES;

    /**
     * @param ?string $groupId The ID of the security group.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $securityGroupArn The security group ARN.
     * @param ?int $maxRules The maximum number of inbound or outbound rules for the security group.
     */
    public function __construct(
        public readonly ?string $groupId = null,
        public readonly ?array $tags = null,
        public readonly ?string $securityGroupArn = null,
        public readonly ?int $maxRules = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createSecurityGroupResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_GROUP_ID = $m[0];
        self::$SCHEMA_TAGS = $m[1];
        self::$SCHEMA_SECURITY_GROUP_ARN = $m[2];
        self::$SCHEMA_MAX_RULES = $m[3];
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
        if (isset($this->groupId)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_ID, $this->groupId, 0);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 1);
        }
        if (isset($this->securityGroupArn)) {
            $serializer->serializeString(self::$SCHEMA_SECURITY_GROUP_ARN, $this->securityGroupArn, 2);
        }
        if (isset($this->maxRules)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RULES, $this->maxRules, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->groupId,
            1 => $this->tags,
            2 => $this->securityGroupArn,
            3 => $this->maxRules,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->groupId,
            $this->tags,
            $this->securityGroupArn,
            $this->maxRules
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
