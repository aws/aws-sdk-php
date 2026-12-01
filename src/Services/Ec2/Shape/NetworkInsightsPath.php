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
 * Describes a path.
 */
final class NetworkInsightsPath implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#NetworkInsightsPath';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INSIGHTS_PATH_ID;
    private static Schema $SCHEMA_NETWORK_INSIGHTS_PATH_ARN;
    private static Schema $SCHEMA_CREATED_DATE;
    private static Schema $SCHEMA_SOURCE;
    private static Schema $SCHEMA_DESTINATION;
    private static Schema $SCHEMA_SOURCE_ARN;
    private static Schema $SCHEMA_DESTINATION_ARN;
    private static Schema $SCHEMA_SOURCE_IP;
    private static Schema $SCHEMA_DESTINATION_IP;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_DESTINATION_PORT;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_FILTER_AT_SOURCE;
    private static Schema $SCHEMA_FILTER_AT_DESTINATION;

    public readonly ?Protocol $protocol;

    /**
     * @param ?string $networkInsightsPathId The ID of the path.
     * @param ?string $networkInsightsPathArn The Amazon Resource Name (ARN) of the path.
     * @param ?float $createdDate The time stamp when the path was created.
     * @param ?string $source The ID of the source.
     * @param ?string $destination The ID of the destination.
     * @param ?string $sourceArn The Amazon Resource Name (ARN) of the source.
     * @param ?string $destinationArn The Amazon Resource Name (ARN) of the destination.
     * @param ?string $sourceIp The IP address of the source.
     * @param ?string $destinationIp The IP address of the destination.
     * @param ?Protocol $protocol The protocol.
     * @param ?int $destinationPort The destination port.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?PathFilter $filterAtSource Scopes the analysis to network paths that match specific filters at the source.
     * @param ?PathFilter $filterAtDestination Scopes the analysis to network paths that match specific filters at the
     *        destination.
     */
    public function __construct(
        public readonly ?string $networkInsightsPathId = null,
        public readonly ?string $networkInsightsPathArn = null,
        public readonly ?float $createdDate = null,
        public readonly ?string $source = null,
        public readonly ?string $destination = null,
        public readonly ?string $sourceArn = null,
        public readonly ?string $destinationArn = null,
        public readonly ?string $sourceIp = null,
        public readonly ?string $destinationIp = null,
        Protocol|string|null $protocol = null,
        public readonly ?int $destinationPort = null,
        public readonly ?array $tags = null,
        public readonly ?PathFilter $filterAtSource = null,
        public readonly ?PathFilter $filterAtDestination = null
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
        $s = Schemas::networkInsightsPath();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INSIGHTS_PATH_ID = $m[0];
        self::$SCHEMA_NETWORK_INSIGHTS_PATH_ARN = $m[1];
        self::$SCHEMA_CREATED_DATE = $m[2];
        self::$SCHEMA_SOURCE = $m[3];
        self::$SCHEMA_DESTINATION = $m[4];
        self::$SCHEMA_SOURCE_ARN = $m[5];
        self::$SCHEMA_DESTINATION_ARN = $m[6];
        self::$SCHEMA_SOURCE_IP = $m[7];
        self::$SCHEMA_DESTINATION_IP = $m[8];
        self::$SCHEMA_PROTOCOL = $m[9];
        self::$SCHEMA_DESTINATION_PORT = $m[10];
        self::$SCHEMA_TAGS = $m[11];
        self::$SCHEMA_FILTER_AT_SOURCE = $m[12];
        self::$SCHEMA_FILTER_AT_DESTINATION = $m[13];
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
        if (isset($this->networkInsightsPathId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INSIGHTS_PATH_ID, $this->networkInsightsPathId, 0);
        }
        if (isset($this->networkInsightsPathArn)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INSIGHTS_PATH_ARN, $this->networkInsightsPathArn, 1);
        }
        if (isset($this->createdDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATED_DATE, $this->createdDate, 2);
        }
        if (isset($this->source)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE, $this->source, 3);
        }
        if (isset($this->destination)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION, $this->destination, 4);
        }
        if (isset($this->sourceArn)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_ARN, $this->sourceArn, 5);
        }
        if (isset($this->destinationArn)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_ARN, $this->destinationArn, 6);
        }
        if (isset($this->sourceIp)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_IP, $this->sourceIp, 7);
        }
        if (isset($this->destinationIp)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_IP, $this->destinationIp, 8);
        }
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol->value, 9);
        }
        if (isset($this->destinationPort)) {
            $serializer->serializeInteger(self::$SCHEMA_DESTINATION_PORT, $this->destinationPort, 10);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 11);
        }
        if (isset($this->filterAtSource)) {
            $serializer->serializeStruct(self::$SCHEMA_FILTER_AT_SOURCE, $this->filterAtSource, 12);
        }
        if (isset($this->filterAtDestination)) {
            $serializer->serializeStruct(self::$SCHEMA_FILTER_AT_DESTINATION, $this->filterAtDestination, 13);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInsightsPathId,
            1 => $this->networkInsightsPathArn,
            2 => $this->createdDate,
            3 => $this->source,
            4 => $this->destination,
            5 => $this->sourceArn,
            6 => $this->destinationArn,
            7 => $this->sourceIp,
            8 => $this->destinationIp,
            9 => $this->protocol,
            10 => $this->destinationPort,
            11 => $this->tags,
            12 => $this->filterAtSource,
            13 => $this->filterAtDestination,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkInsightsPathId,
            $this->networkInsightsPathArn,
            $this->createdDate,
            $this->source,
            $this->destination,
            $this->sourceArn,
            $this->destinationArn,
            $this->sourceIp,
            $this->destinationIp,
            $this->protocol,
            $this->destinationPort,
            $this->tags,
            $this->filterAtSource,
            $this->filterAtDestination
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
