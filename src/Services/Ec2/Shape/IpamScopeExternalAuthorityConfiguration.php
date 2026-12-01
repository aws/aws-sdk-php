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
 * The configuration that links an Amazon VPC IPAM scope to an external authority system. It specifies the type of
 * external system and the external resource identifier that identifies your account or instance in that system. In
 * IPAM, an external authority is a third-party IP address management system that provides CIDR blocks when you
 * provision address space for top-level IPAM pools. This allows you to use your existing IP management system to
 * control which address ranges are allocated to Amazon Web Services while using Amazon VPC IPAM to manage subnets
 * within those ranges.
 */
final class IpamScopeExternalAuthorityConfiguration implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamScopeExternalAuthorityConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_EXTERNAL_RESOURCE_IDENTIFIER;

    public readonly ?IpamScopeExternalAuthorityType $type;

    /**
     * @param ?IpamScopeExternalAuthorityType $type The type of external authority managing this scope. Currently supports
     *        Infoblox for integration with Infoblox Universal DDI.
     * @param ?string $externalResourceIdentifier The identifier for the external resource managing this scope. For Infoblox
     *        integrations, this is the Infoblox resource identifier in the format .identity.account...
     */
    public function __construct(
        IpamScopeExternalAuthorityType|string|null $type = null,
        public readonly ?string $externalResourceIdentifier = null
    ) {
        $this->type = $type === null || $type instanceof IpamScopeExternalAuthorityType ? $type : IpamScopeExternalAuthorityType::fromValue($type);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamScopeExternalAuthorityConfiguration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TYPE = $m[0];
        self::$SCHEMA_EXTERNAL_RESOURCE_IDENTIFIER = $m[1];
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
        if (isset($this->externalResourceIdentifier)) {
            $serializer->serializeString(self::$SCHEMA_EXTERNAL_RESOURCE_IDENTIFIER, $this->externalResourceIdentifier, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->type,
            1 => $this->externalResourceIdentifier,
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
            $this->externalResourceIdentifier
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
