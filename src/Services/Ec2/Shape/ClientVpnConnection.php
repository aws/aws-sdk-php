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
 * Describes a client connection.
 */
final class ClientVpnConnection implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ClientVpnConnection';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CLIENT_VPN_ENDPOINT_ID;
    private static Schema $SCHEMA_TIMESTAMP;
    private static Schema $SCHEMA_CONNECTION_ID;
    private static Schema $SCHEMA_USERNAME;
    private static Schema $SCHEMA_CONNECTION_ESTABLISHED_TIME;
    private static Schema $SCHEMA_INGRESS_BYTES;
    private static Schema $SCHEMA_EGRESS_BYTES;
    private static Schema $SCHEMA_INGRESS_PACKETS;
    private static Schema $SCHEMA_EGRESS_PACKETS;
    private static Schema $SCHEMA_CLIENT_IP;
    private static Schema $SCHEMA_CLIENT_IPV6_ADDRESS;
    private static Schema $SCHEMA_COMMON_NAME;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_CONNECTION_END_TIME;
    private static Schema $SCHEMA_POSTURE_COMPLIANCE_STATUSES;
    private static Schema $SCHEMA_AUTHORIZATION_POLICY_LAST_EVALUATED_TIME;

    /**
     * @param ?string $clientVpnEndpointId The ID of the Client VPN endpoint to which the client is connected.
     * @param ?string $timestamp The current date and time.
     * @param ?string $connectionId The ID of the client connection.
     * @param ?string $username The username of the client who established the client connection. This information is only
     *        provided if Active Directory client authentication is used.
     * @param ?string $connectionEstablishedTime The date and time the client connection was established.
     * @param ?string $ingressBytes The number of bytes sent by the client.
     * @param ?string $egressBytes The number of bytes received by the client.
     * @param ?string $ingressPackets The number of packets sent by the client.
     * @param ?string $egressPackets The number of packets received by the client.
     * @param ?string $clientIp The IP address of the client.
     * @param ?string $clientIpv6Address The IPv6 address assigned to the client connection when using a dual-stack Client
     *        VPN endpoint. This field is only populated when the endpoint is configured for dual-stack addressing, and the
     * client
     *        is using IPv6 for connectivity.
     * @param ?string $commonName The common name associated with the client. This is either the name of the client
     *        certificate, or the Active Directory user name.
     * @param ?ClientVpnConnectionStatus $status The current state of the client connection.
     * @param ?string $connectionEndTime The date and time the client connection was terminated.
     * @param list<string>|null $postureComplianceStatuses
     * @param ?string $authorizationPolicyLastEvaluatedTime The date and time the authorization policy was last evaluated
     *        for the client connection, if applicable.
     */
    public function __construct(
        public readonly ?string $clientVpnEndpointId = null,
        public readonly ?string $timestamp = null,
        public readonly ?string $connectionId = null,
        public readonly ?string $username = null,
        public readonly ?string $connectionEstablishedTime = null,
        public readonly ?string $ingressBytes = null,
        public readonly ?string $egressBytes = null,
        public readonly ?string $ingressPackets = null,
        public readonly ?string $egressPackets = null,
        public readonly ?string $clientIp = null,
        public readonly ?string $clientIpv6Address = null,
        public readonly ?string $commonName = null,
        public readonly ?ClientVpnConnectionStatus $status = null,
        public readonly ?string $connectionEndTime = null,
        public readonly ?array $postureComplianceStatuses = null,
        public readonly ?string $authorizationPolicyLastEvaluatedTime = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::clientVpnConnection();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CLIENT_VPN_ENDPOINT_ID = $m[0];
        self::$SCHEMA_TIMESTAMP = $m[1];
        self::$SCHEMA_CONNECTION_ID = $m[2];
        self::$SCHEMA_USERNAME = $m[3];
        self::$SCHEMA_CONNECTION_ESTABLISHED_TIME = $m[4];
        self::$SCHEMA_INGRESS_BYTES = $m[5];
        self::$SCHEMA_EGRESS_BYTES = $m[6];
        self::$SCHEMA_INGRESS_PACKETS = $m[7];
        self::$SCHEMA_EGRESS_PACKETS = $m[8];
        self::$SCHEMA_CLIENT_IP = $m[9];
        self::$SCHEMA_CLIENT_IPV6_ADDRESS = $m[10];
        self::$SCHEMA_COMMON_NAME = $m[11];
        self::$SCHEMA_STATUS = $m[12];
        self::$SCHEMA_CONNECTION_END_TIME = $m[13];
        self::$SCHEMA_POSTURE_COMPLIANCE_STATUSES = $m[14];
        self::$SCHEMA_AUTHORIZATION_POLICY_LAST_EVALUATED_TIME = $m[15];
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
        if (isset($this->timestamp)) {
            $serializer->serializeString(self::$SCHEMA_TIMESTAMP, $this->timestamp, 1);
        }
        if (isset($this->connectionId)) {
            $serializer->serializeString(self::$SCHEMA_CONNECTION_ID, $this->connectionId, 2);
        }
        if (isset($this->username)) {
            $serializer->serializeString(self::$SCHEMA_USERNAME, $this->username, 3);
        }
        if (isset($this->connectionEstablishedTime)) {
            $serializer->serializeString(self::$SCHEMA_CONNECTION_ESTABLISHED_TIME, $this->connectionEstablishedTime, 4);
        }
        if (isset($this->ingressBytes)) {
            $serializer->serializeString(self::$SCHEMA_INGRESS_BYTES, $this->ingressBytes, 5);
        }
        if (isset($this->egressBytes)) {
            $serializer->serializeString(self::$SCHEMA_EGRESS_BYTES, $this->egressBytes, 6);
        }
        if (isset($this->ingressPackets)) {
            $serializer->serializeString(self::$SCHEMA_INGRESS_PACKETS, $this->ingressPackets, 7);
        }
        if (isset($this->egressPackets)) {
            $serializer->serializeString(self::$SCHEMA_EGRESS_PACKETS, $this->egressPackets, 8);
        }
        if (isset($this->clientIp)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_IP, $this->clientIp, 9);
        }
        if (isset($this->clientIpv6Address)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_IPV6_ADDRESS, $this->clientIpv6Address, 10);
        }
        if (isset($this->commonName)) {
            $serializer->serializeString(self::$SCHEMA_COMMON_NAME, $this->commonName, 11);
        }
        if (isset($this->status)) {
            $serializer->serializeStruct(self::$SCHEMA_STATUS, $this->status, 12);
        }
        if (isset($this->connectionEndTime)) {
            $serializer->serializeString(self::$SCHEMA_CONNECTION_END_TIME, $this->connectionEndTime, 13);
        }
        if (isset($this->postureComplianceStatuses)) {
            $serializer->serializeList(self::$SCHEMA_POSTURE_COMPLIANCE_STATUSES, $this->postureComplianceStatuses, 14);
        }
        if (isset($this->authorizationPolicyLastEvaluatedTime)) {
            $serializer->serializeString(self::$SCHEMA_AUTHORIZATION_POLICY_LAST_EVALUATED_TIME, $this->authorizationPolicyLastEvaluatedTime, 15);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->clientVpnEndpointId,
            1 => $this->timestamp,
            2 => $this->connectionId,
            3 => $this->username,
            4 => $this->connectionEstablishedTime,
            5 => $this->ingressBytes,
            6 => $this->egressBytes,
            7 => $this->ingressPackets,
            8 => $this->egressPackets,
            9 => $this->clientIp,
            10 => $this->clientIpv6Address,
            11 => $this->commonName,
            12 => $this->status,
            13 => $this->connectionEndTime,
            14 => $this->postureComplianceStatuses,
            15 => $this->authorizationPolicyLastEvaluatedTime,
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
            $this->timestamp,
            $this->connectionId,
            $this->username,
            $this->connectionEstablishedTime,
            $this->ingressBytes,
            $this->egressBytes,
            $this->ingressPackets,
            $this->egressPackets,
            $this->clientIp,
            $this->clientIpv6Address,
            $this->commonName,
            $this->status,
            $this->connectionEndTime,
            $this->postureComplianceStatuses,
            $this->authorizationPolicyLastEvaluatedTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
