<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\RouteServerBgpOptionsRequest;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateRouteServerPeerRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateRouteServerPeerRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROUTE_SERVER_ENDPOINT_ID;
    private static Schema $SCHEMA_PEER_ADDRESS;
    private static Schema $SCHEMA_BGP_OPTIONS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    /**
     * @param ?string $routeServerEndpointId The ID of the route server endpoint for which to create a peer.
     * @param ?string $peerAddress The IPv4 address of the peer device.
     * @param ?RouteServerBgpOptionsRequest $bgpOptions The BGP options for the peer, including ASN (Autonomous System
     *        Number) and BFD (Bidrectional Forwarding Detection) settings.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?string $routeServerEndpointId = null,
        public readonly ?string $peerAddress = null,
        public readonly ?RouteServerBgpOptionsRequest $bgpOptions = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $tagSpecifications = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createRouteServerPeerRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROUTE_SERVER_ENDPOINT_ID = $m[0];
        self::$SCHEMA_PEER_ADDRESS = $m[1];
        self::$SCHEMA_BGP_OPTIONS = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[4];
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
        if (isset($this->routeServerEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_SERVER_ENDPOINT_ID, $this->routeServerEndpointId, 0);
        }
        if (isset($this->peerAddress)) {
            $serializer->serializeString(self::$SCHEMA_PEER_ADDRESS, $this->peerAddress, 1);
        }
        if (isset($this->bgpOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_BGP_OPTIONS, $this->bgpOptions, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->routeServerEndpointId,
            1 => $this->peerAddress,
            2 => $this->bgpOptions,
            3 => $this->dryRun,
            4 => $this->tagSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->routeServerEndpointId,
            $this->peerAddress,
            $this->bgpOptions,
            $this->dryRun,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
