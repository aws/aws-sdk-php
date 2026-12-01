<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\PathRequestFilter;
use Aws\Services\Ec2\Shape\Protocol;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateNetworkInsightsPathRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateNetworkInsightsPathRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_SOURCE_IP;
    private static Schema $SCHEMA_DESTINATION_IP;
    private static Schema $SCHEMA_DESTINATION;
    private static Schema $SCHEMA_DESTINATION_PORT;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_FILTER_AT_SOURCE;
    private static Schema $SCHEMA_FILTER_AT_DESTINATION;

    public readonly ?Protocol $protocol;

    /**
     * @param ?string $source The ID or ARN of the source. If the resource is in another account, you must specify an ARN.
     * @param ?Protocol $protocol The protocol.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see How to ensure idempotency.
     * @param ?string $sourceIp The IP address of the source.
     * @param ?string $destinationIp The IP address of the destination.
     * @param ?string $destination The ID or ARN of the destination. If the resource is in another account, you must specify
     *        an ARN.
     * @param ?int $destinationPort The destination port.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?PathRequestFilter $filterAtSource Scopes the analysis to network paths that match specific filters at the
     *        source. If you specify this parameter, you can't specify the parameters for the source IP address or the
     * destination
     *        port.
     * @param ?PathRequestFilter $filterAtDestination Scopes the analysis to network paths that match specific filters at
     *        the destination. If you specify this parameter, you can't specify the parameter for the destination IP
     * address.
     */
    public function __construct(
        public readonly ?string $source = null,
        Protocol|string|null $protocol = null,
        public readonly ?string $clientToken = null,
        public readonly ?string $sourceIp = null,
        public readonly ?string $destinationIp = null,
        public readonly ?string $destination = null,
        public readonly ?int $destinationPort = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?bool $dryRun = null,
        public readonly ?PathRequestFilter $filterAtSource = null,
        public readonly ?PathRequestFilter $filterAtDestination = null
    ) {
        $this->protocol = $protocol === null || $protocol instanceof Protocol ? $protocol : Protocol::fromValue($protocol);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createNetworkInsightsPathRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE = $m[0];
        self::$SCHEMA_PROTOCOL = $m[1];
        self::$SCHEMA_CLIENT_TOKEN = $m[2];
        self::$SCHEMA_SOURCE_IP = $m[3];
        self::$SCHEMA_DESTINATION_IP = $m[4];
        self::$SCHEMA_DESTINATION = $m[5];
        self::$SCHEMA_DESTINATION_PORT = $m[6];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[7];
        self::$SCHEMA_DRY_RUN = $m[8];
        self::$SCHEMA_FILTER_AT_SOURCE = $m[9];
        self::$SCHEMA_FILTER_AT_DESTINATION = $m[10];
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
        if (isset($this->source)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE, $this->source, 0);
        }
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol->value, 1);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 2);
        }
        if (isset($this->sourceIp)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_IP, $this->sourceIp, 3);
        }
        if (isset($this->destinationIp)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_IP, $this->destinationIp, 4);
        }
        if (isset($this->destination)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION, $this->destination, 5);
        }
        if (isset($this->destinationPort)) {
            $serializer->serializeInteger(self::$SCHEMA_DESTINATION_PORT, $this->destinationPort, 6);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 7);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 8);
        }
        if (isset($this->filterAtSource)) {
            $serializer->serializeStruct(self::$SCHEMA_FILTER_AT_SOURCE, $this->filterAtSource, 9);
        }
        if (isset($this->filterAtDestination)) {
            $serializer->serializeStruct(self::$SCHEMA_FILTER_AT_DESTINATION, $this->filterAtDestination, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->source,
            1 => $this->protocol,
            2 => $this->clientToken,
            3 => $this->sourceIp,
            4 => $this->destinationIp,
            5 => $this->destination,
            6 => $this->destinationPort,
            7 => $this->tagSpecifications,
            8 => $this->dryRun,
            9 => $this->filterAtSource,
            10 => $this->filterAtDestination,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->source,
            $this->protocol,
            $this->clientToken,
            $this->sourceIp,
            $this->destinationIp,
            $this->destination,
            $this->destinationPort,
            $this->tagSpecifications,
            $this->dryRun,
            $this->filterAtSource,
            $this->filterAtDestination
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
