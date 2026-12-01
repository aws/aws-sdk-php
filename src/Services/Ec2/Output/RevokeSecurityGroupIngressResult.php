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
final class RevokeSecurityGroupIngressResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RevokeSecurityGroupIngressResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RETURN;
    private static Schema $SCHEMA_UNKNOWN_IP_PERMISSIONS;
    private static Schema $SCHEMA_REVOKED_SECURITY_GROUP_RULES;

    /**
     * @param ?bool $return Returns true if the request succeeds; otherwise, returns an error.
     * @param list<\Aws\Services\Ec2\Shape\IpPermission>|null $unknownIpPermissions
     * @param list<\Aws\Services\Ec2\Shape\RevokedSecurityGroupRule>|null $revokedSecurityGroupRules
     */
    public function __construct(
        public readonly ?bool $return = null,
        public readonly ?array $unknownIpPermissions = null,
        public readonly ?array $revokedSecurityGroupRules = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::revokeSecurityGroupIngressResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RETURN = $m[0];
        self::$SCHEMA_UNKNOWN_IP_PERMISSIONS = $m[1];
        self::$SCHEMA_REVOKED_SECURITY_GROUP_RULES = $m[2];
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
        if (isset($this->return)) {
            $serializer->serializeBoolean(self::$SCHEMA_RETURN, $this->return, 0);
        }
        if (isset($this->unknownIpPermissions)) {
            $serializer->serializeList(self::$SCHEMA_UNKNOWN_IP_PERMISSIONS, $this->unknownIpPermissions, 1);
        }
        if (isset($this->revokedSecurityGroupRules)) {
            $serializer->serializeList(self::$SCHEMA_REVOKED_SECURITY_GROUP_RULES, $this->revokedSecurityGroupRules, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->return,
            1 => $this->unknownIpPermissions,
            2 => $this->revokedSecurityGroupRules,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->return,
            $this->unknownIpPermissions,
            $this->revokedSecurityGroupRules
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
