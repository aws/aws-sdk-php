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
 * Describes the Traffic Mirror filter.
 */
final class TrafficMirrorFilter implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TrafficMirrorFilter';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRAFFIC_MIRROR_FILTER_ID;
    private static Schema $SCHEMA_INGRESS_FILTER_RULES;
    private static Schema $SCHEMA_EGRESS_FILTER_RULES;
    private static Schema $SCHEMA_NETWORK_SERVICES;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $trafficMirrorFilterId The ID of the Traffic Mirror filter.
     * @param list<\Aws\Services\Ec2\Shape\TrafficMirrorFilterRule>|null $ingressFilterRules
     * @param list<\Aws\Services\Ec2\Shape\TrafficMirrorFilterRule>|null $egressFilterRules
     * @param list<\Aws\Services\Ec2\Shape\TrafficMirrorNetworkService>|null $networkServices
     * @param ?string $description The description of the Traffic Mirror filter.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $trafficMirrorFilterId = null,
        public readonly ?array $ingressFilterRules = null,
        public readonly ?array $egressFilterRules = null,
        public readonly ?array $networkServices = null,
        public readonly ?string $description = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::trafficMirrorFilter();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRAFFIC_MIRROR_FILTER_ID = $m[0];
        self::$SCHEMA_INGRESS_FILTER_RULES = $m[1];
        self::$SCHEMA_EGRESS_FILTER_RULES = $m[2];
        self::$SCHEMA_NETWORK_SERVICES = $m[3];
        self::$SCHEMA_DESCRIPTION = $m[4];
        self::$SCHEMA_TAGS = $m[5];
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
        if (isset($this->trafficMirrorFilterId)) {
            $serializer->serializeString(self::$SCHEMA_TRAFFIC_MIRROR_FILTER_ID, $this->trafficMirrorFilterId, 0);
        }
        if (isset($this->ingressFilterRules)) {
            $serializer->serializeList(self::$SCHEMA_INGRESS_FILTER_RULES, $this->ingressFilterRules, 1);
        }
        if (isset($this->egressFilterRules)) {
            $serializer->serializeList(self::$SCHEMA_EGRESS_FILTER_RULES, $this->egressFilterRules, 2);
        }
        if (isset($this->networkServices)) {
            $serializer->serializeList(self::$SCHEMA_NETWORK_SERVICES, $this->networkServices, 3);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 4);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->trafficMirrorFilterId,
            1 => $this->ingressFilterRules,
            2 => $this->egressFilterRules,
            3 => $this->networkServices,
            4 => $this->description,
            5 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->trafficMirrorFilterId,
            $this->ingressFilterRules,
            $this->egressFilterRules,
            $this->networkServices,
            $this->description,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
