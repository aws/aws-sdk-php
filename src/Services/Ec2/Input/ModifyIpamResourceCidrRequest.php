<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyIpamResourceCidrRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyIpamResourceCidrRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESOURCE_ID;
    private static Schema $SCHEMA_RESOURCE_CIDR;
    private static Schema $SCHEMA_RESOURCE_REGION;
    private static Schema $SCHEMA_CURRENT_IPAM_SCOPE_ID;
    private static Schema $SCHEMA_MONITORED;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_DESTINATION_IPAM_SCOPE_ID;

    /**
     * @param ?string $resourceId The ID of the resource you want to modify.
     * @param ?string $resourceCidr The CIDR of the resource you want to modify.
     * @param ?string $resourceRegion The Amazon Web Services Region of the resource you want to modify.
     * @param ?string $currentIpamScopeId The ID of the current scope that the resource CIDR is in.
     * @param ?bool $monitored Determines if the resource is monitored by IPAM. If a resource is monitored, the resource is
     *        discovered by IPAM and you can view details about the resource’s CIDR.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $destinationIpamScopeId The ID of the scope you want to transfer the resource CIDR to.
     */
    public function __construct(
        public readonly ?string $resourceId = null,
        public readonly ?string $resourceCidr = null,
        public readonly ?string $resourceRegion = null,
        public readonly ?string $currentIpamScopeId = null,
        public readonly ?bool $monitored = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $destinationIpamScopeId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyIpamResourceCidrRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESOURCE_ID = $m[0];
        self::$SCHEMA_RESOURCE_CIDR = $m[1];
        self::$SCHEMA_RESOURCE_REGION = $m[2];
        self::$SCHEMA_CURRENT_IPAM_SCOPE_ID = $m[3];
        self::$SCHEMA_MONITORED = $m[4];
        self::$SCHEMA_DRY_RUN = $m[5];
        self::$SCHEMA_DESTINATION_IPAM_SCOPE_ID = $m[6];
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
        if (isset($this->resourceId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ID, $this->resourceId, 0);
        }
        if (isset($this->resourceCidr)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_CIDR, $this->resourceCidr, 1);
        }
        if (isset($this->resourceRegion)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_REGION, $this->resourceRegion, 2);
        }
        if (isset($this->currentIpamScopeId)) {
            $serializer->serializeString(self::$SCHEMA_CURRENT_IPAM_SCOPE_ID, $this->currentIpamScopeId, 3);
        }
        if (isset($this->monitored)) {
            $serializer->serializeBoolean(self::$SCHEMA_MONITORED, $this->monitored, 4);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 5);
        }
        if (isset($this->destinationIpamScopeId)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_IPAM_SCOPE_ID, $this->destinationIpamScopeId, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->resourceId,
            1 => $this->resourceCidr,
            2 => $this->resourceRegion,
            3 => $this->currentIpamScopeId,
            4 => $this->monitored,
            5 => $this->dryRun,
            6 => $this->destinationIpamScopeId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->resourceId,
            $this->resourceCidr,
            $this->resourceRegion,
            $this->currentIpamScopeId,
            $this->monitored,
            $this->dryRun,
            $this->destinationIpamScopeId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
