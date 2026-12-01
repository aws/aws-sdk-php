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
 * In IPAM, a scope is the highest-level container within IPAM. An IPAM contains two default scopes. Each scope
 * represents the IP space for a single network. The private scope is intended for all private IP address space. The
 * public scope is intended for all public IP address space. Scopes enable you to reuse IP addresses across multiple
 * unconnected networks without causing IP address overlap or conflict. For more information, see How IPAM works in the
 * Amazon VPC IPAM User Guide.
 */
final class IpamScope implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamScope';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_IPAM_SCOPE_ID;
    private static Schema $SCHEMA_IPAM_SCOPE_ARN;
    private static Schema $SCHEMA_IPAM_ARN;
    private static Schema $SCHEMA_IPAM_REGION;
    private static Schema $SCHEMA_IPAM_SCOPE_TYPE;
    private static Schema $SCHEMA_IS_DEFAULT;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_POOL_COUNT;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_EXTERNAL_AUTHORITY_CONFIGURATION;

    public readonly ?IpamScopeType $ipamScopeType;
    public readonly ?IpamScopeState $state;

    /**
     * @param ?string $ownerId The Amazon Web Services account ID of the owner of the scope.
     * @param ?string $ipamScopeId The ID of the scope.
     * @param ?string $ipamScopeArn The Amazon Resource Name (ARN) of the scope.
     * @param ?string $ipamArn The ARN of the IPAM.
     * @param ?string $ipamRegion The Amazon Web Services Region of the IPAM scope.
     * @param ?IpamScopeType $ipamScopeType The type of the scope.
     * @param ?bool $isDefault Defines if the scope is the default scope or not.
     * @param ?string $description The description of the scope.
     * @param ?int $poolCount The number of pools in the scope.
     * @param ?IpamScopeState $state The state of the IPAM scope.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?IpamScopeExternalAuthorityConfiguration $externalAuthorityConfiguration The external authority configuration
     *        for this IPAM scope, if configured. The configuration that links an Amazon VPC IPAM scope to an external
     * authority
     *        system. It specifies the type of external system and the external resource identifier that identifies your
     * account or
     *        instance in that system. In IPAM, an external authority is a third-party IP address management system that
     * provides
     *        CIDR blocks when you provision address space for top-level IPAM pools. This allows you to use your existing IP
     *        management system to control which address ranges are allocated to Amazon Web Services while using Amazon VPC
     * IPAM to
     *        manage subnets within those ranges.
     */
    public function __construct(
        public readonly ?string $ownerId = null,
        public readonly ?string $ipamScopeId = null,
        public readonly ?string $ipamScopeArn = null,
        public readonly ?string $ipamArn = null,
        public readonly ?string $ipamRegion = null,
        IpamScopeType|string|null $ipamScopeType = null,
        public readonly ?bool $isDefault = null,
        public readonly ?string $description = null,
        public readonly ?int $poolCount = null,
        IpamScopeState|string|null $state = null,
        public readonly ?array $tags = null,
        public readonly ?IpamScopeExternalAuthorityConfiguration $externalAuthorityConfiguration = null
    ) {
        $this->ipamScopeType = $ipamScopeType === null || $ipamScopeType instanceof IpamScopeType ? $ipamScopeType : IpamScopeType::fromValue($ipamScopeType);
        $this->state = $state === null || $state instanceof IpamScopeState ? $state : IpamScopeState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamScope();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OWNER_ID = $m[0];
        self::$SCHEMA_IPAM_SCOPE_ID = $m[1];
        self::$SCHEMA_IPAM_SCOPE_ARN = $m[2];
        self::$SCHEMA_IPAM_ARN = $m[3];
        self::$SCHEMA_IPAM_REGION = $m[4];
        self::$SCHEMA_IPAM_SCOPE_TYPE = $m[5];
        self::$SCHEMA_IS_DEFAULT = $m[6];
        self::$SCHEMA_DESCRIPTION = $m[7];
        self::$SCHEMA_POOL_COUNT = $m[8];
        self::$SCHEMA_STATE = $m[9];
        self::$SCHEMA_TAGS = $m[10];
        self::$SCHEMA_EXTERNAL_AUTHORITY_CONFIGURATION = $m[11];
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
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 0);
        }
        if (isset($this->ipamScopeId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_SCOPE_ID, $this->ipamScopeId, 1);
        }
        if (isset($this->ipamScopeArn)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_SCOPE_ARN, $this->ipamScopeArn, 2);
        }
        if (isset($this->ipamArn)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_ARN, $this->ipamArn, 3);
        }
        if (isset($this->ipamRegion)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_REGION, $this->ipamRegion, 4);
        }
        if (isset($this->ipamScopeType)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_SCOPE_TYPE, $this->ipamScopeType->value, 5);
        }
        if (isset($this->isDefault)) {
            $serializer->serializeBoolean(self::$SCHEMA_IS_DEFAULT, $this->isDefault, 6);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 7);
        }
        if (isset($this->poolCount)) {
            $serializer->serializeInteger(self::$SCHEMA_POOL_COUNT, $this->poolCount, 8);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 9);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 10);
        }
        if (isset($this->externalAuthorityConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_EXTERNAL_AUTHORITY_CONFIGURATION, $this->externalAuthorityConfiguration, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ownerId,
            1 => $this->ipamScopeId,
            2 => $this->ipamScopeArn,
            3 => $this->ipamArn,
            4 => $this->ipamRegion,
            5 => $this->ipamScopeType,
            6 => $this->isDefault,
            7 => $this->description,
            8 => $this->poolCount,
            9 => $this->state,
            10 => $this->tags,
            11 => $this->externalAuthorityConfiguration,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ownerId,
            $this->ipamScopeId,
            $this->ipamScopeArn,
            $this->ipamArn,
            $this->ipamRegion,
            $this->ipamScopeType,
            $this->isDefault,
            $this->description,
            $this->poolCount,
            $this->state,
            $this->tags,
            $this->externalAuthorityConfiguration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
