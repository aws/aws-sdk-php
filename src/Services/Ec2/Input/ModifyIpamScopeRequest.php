<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ExternalAuthorityConfiguration;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyIpamScopeRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyIpamScopeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_SCOPE_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_EXTERNAL_AUTHORITY_CONFIGURATION;
    private static Schema $SCHEMA_REMOVE_EXTERNAL_AUTHORITY_CONFIGURATION;

    /**
     * @param ?string $ipamScopeId The ID of the scope you want to modify.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $description The description of the scope you want to modify.
     * @param ?ExternalAuthorityConfiguration $externalAuthorityConfiguration The configuration that links an Amazon VPC
     *        IPAM scope to an external authority system. It specifies the type of external system and the external resource
     *        identifier that identifies your account or instance in that system. In IPAM, an external authority is a
     * third-party
     *        IP address management system that provides CIDR blocks when you provision address space for top-level IPAM
     * pools.
     *        This allows you to use your existing IP management system to control which address ranges are allocated to
     * Amazon Web
     *        Services while using Amazon VPC IPAM to manage subnets within those ranges.
     * @param ?bool $removeExternalAuthorityConfiguration Remove the external authority configuration. true to remove.
     */
    public function __construct(
        public readonly ?string $ipamScopeId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $description = null,
        public readonly ?ExternalAuthorityConfiguration $externalAuthorityConfiguration = null,
        public readonly ?bool $removeExternalAuthorityConfiguration = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyIpamScopeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_SCOPE_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_EXTERNAL_AUTHORITY_CONFIGURATION = $m[3];
        self::$SCHEMA_REMOVE_EXTERNAL_AUTHORITY_CONFIGURATION = $m[4];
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
        if (isset($this->ipamScopeId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_SCOPE_ID, $this->ipamScopeId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->externalAuthorityConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_EXTERNAL_AUTHORITY_CONFIGURATION, $this->externalAuthorityConfiguration, 3);
        }
        if (isset($this->removeExternalAuthorityConfiguration)) {
            $serializer->serializeBoolean(self::$SCHEMA_REMOVE_EXTERNAL_AUTHORITY_CONFIGURATION, $this->removeExternalAuthorityConfiguration, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamScopeId,
            1 => $this->dryRun,
            2 => $this->description,
            3 => $this->externalAuthorityConfiguration,
            4 => $this->removeExternalAuthorityConfiguration,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamScopeId,
            $this->dryRun,
            $this->description,
            $this->externalAuthorityConfiguration,
            $this->removeExternalAuthorityConfiguration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
