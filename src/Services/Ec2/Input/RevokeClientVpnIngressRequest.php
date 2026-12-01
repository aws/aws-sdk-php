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

final class RevokeClientVpnIngressRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RevokeClientVpnIngressRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CLIENT_VPN_ENDPOINT_ID;
    private static Schema $SCHEMA_TARGET_NETWORK_CIDR;
    private static Schema $SCHEMA_ACCESS_GROUP_ID;
    private static Schema $SCHEMA_REVOKE_ALL_GROUPS;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $clientVpnEndpointId The ID of the Client VPN endpoint with which the authorization rule is
     *        associated.
     * @param ?string $targetNetworkCidr The IPv4 address range, in CIDR notation, of the network for which access is being
     *        removed.
     * @param ?string $accessGroupId The ID of the Active Directory group for which to revoke access.
     * @param ?bool $revokeAllGroups Indicates whether access should be revoked for all groups for a single
     *        TargetNetworkCidr that earlier authorized ingress for all groups using AuthorizeAllGroups. This does not
     * impact other
     *        authorization rules that allowed ingress to the same TargetNetworkCidr with a specific AccessGroupId.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $clientVpnEndpointId = null,
        public readonly ?string $targetNetworkCidr = null,
        public readonly ?string $accessGroupId = null,
        public readonly ?bool $revokeAllGroups = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::revokeClientVpnIngressRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CLIENT_VPN_ENDPOINT_ID = $m[0];
        self::$SCHEMA_TARGET_NETWORK_CIDR = $m[1];
        self::$SCHEMA_ACCESS_GROUP_ID = $m[2];
        self::$SCHEMA_REVOKE_ALL_GROUPS = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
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
        if (isset($this->clientVpnEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_VPN_ENDPOINT_ID, $this->clientVpnEndpointId, 0);
        }
        if (isset($this->targetNetworkCidr)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_NETWORK_CIDR, $this->targetNetworkCidr, 1);
        }
        if (isset($this->accessGroupId)) {
            $serializer->serializeString(self::$SCHEMA_ACCESS_GROUP_ID, $this->accessGroupId, 2);
        }
        if (isset($this->revokeAllGroups)) {
            $serializer->serializeBoolean(self::$SCHEMA_REVOKE_ALL_GROUPS, $this->revokeAllGroups, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->clientVpnEndpointId,
            1 => $this->targetNetworkCidr,
            2 => $this->accessGroupId,
            3 => $this->revokeAllGroups,
            4 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->clientVpnEndpointId,
            $this->targetNetworkCidr,
            $this->accessGroupId,
            $this->revokeAllGroups,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
