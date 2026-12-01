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

final class TerminateClientVpnConnectionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TerminateClientVpnConnectionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CLIENT_VPN_ENDPOINT_ID;
    private static Schema $SCHEMA_CONNECTION_ID;
    private static Schema $SCHEMA_USERNAME;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $clientVpnEndpointId The ID of the Client VPN endpoint to which the client is connected.
     * @param ?string $connectionId The ID of the client connection to be terminated.
     * @param ?string $username The name of the user who initiated the connection. Use this option to terminate all active
     *        connections for the specified user. This option can only be used if the user has established up to five
     * connections.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $clientVpnEndpointId = null,
        public readonly ?string $connectionId = null,
        public readonly ?string $username = null,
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
        $s = Schemas::terminateClientVpnConnectionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CLIENT_VPN_ENDPOINT_ID = $m[0];
        self::$SCHEMA_CONNECTION_ID = $m[1];
        self::$SCHEMA_USERNAME = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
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
        if (isset($this->connectionId)) {
            $serializer->serializeString(self::$SCHEMA_CONNECTION_ID, $this->connectionId, 1);
        }
        if (isset($this->username)) {
            $serializer->serializeString(self::$SCHEMA_USERNAME, $this->username, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->clientVpnEndpointId,
            1 => $this->connectionId,
            2 => $this->username,
            3 => $this->dryRun,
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
            $this->connectionId,
            $this->username,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
