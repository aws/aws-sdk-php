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
 * Information about an IPAM policy. An IPAM policy is a set of rules that define how public IPv4 addresses from IPAM
 * pools are allocated to Amazon Web Services resources. Each rule maps an Amazon Web Services service to IPAM pools
 * that the service will use to get IP addresses. A single policy can have multiple rules and be applied to multiple
 * Amazon Web Services Regions. If the IPAM pool run out of addresses then the services fallback to Amazon-provided IP
 * addresses. A policy can be applied to an individual Amazon Web Services account or an entity within Amazon Web
 * Services Organizations.
 */
final class IpamPolicy implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPolicy';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_IPAM_POLICY_ID;
    private static Schema $SCHEMA_IPAM_POLICY_ARN;
    private static Schema $SCHEMA_IPAM_POLICY_REGION;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_MESSAGE;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_IPAM_ID;

    public readonly ?IpamPolicyState $state;

    /**
     * @param ?string $ownerId The account ID that owns the IPAM policy.
     * @param ?string $ipamPolicyId The ID of the IPAM policy.
     * @param ?string $ipamPolicyArn The Amazon Resource Name (ARN) of the IPAM policy.
     * @param ?string $ipamPolicyRegion The Region of the IPAM policy.
     * @param ?IpamPolicyState $state The state of the IPAM policy.
     * @param ?string $stateMessage A message about the state of the IPAM policy.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $ipamId The ID of the IPAM this policy belongs to.
     */
    public function __construct(
        public readonly ?string $ownerId = null,
        public readonly ?string $ipamPolicyId = null,
        public readonly ?string $ipamPolicyArn = null,
        public readonly ?string $ipamPolicyRegion = null,
        IpamPolicyState|string|null $state = null,
        public readonly ?string $stateMessage = null,
        public readonly ?array $tags = null,
        public readonly ?string $ipamId = null
    ) {
        $this->state = $state === null || $state instanceof IpamPolicyState ? $state : IpamPolicyState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamPolicy();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OWNER_ID = $m[0];
        self::$SCHEMA_IPAM_POLICY_ID = $m[1];
        self::$SCHEMA_IPAM_POLICY_ARN = $m[2];
        self::$SCHEMA_IPAM_POLICY_REGION = $m[3];
        self::$SCHEMA_STATE = $m[4];
        self::$SCHEMA_STATE_MESSAGE = $m[5];
        self::$SCHEMA_TAGS = $m[6];
        self::$SCHEMA_IPAM_ID = $m[7];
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
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 0);
        }
        if (isset($this->ipamPolicyId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POLICY_ID, $this->ipamPolicyId, 1);
        }
        if (isset($this->ipamPolicyArn)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POLICY_ARN, $this->ipamPolicyArn, 2);
        }
        if (isset($this->ipamPolicyRegion)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POLICY_REGION, $this->ipamPolicyRegion, 3);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 4);
        }
        if (isset($this->stateMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATE_MESSAGE, $this->stateMessage, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
        if (isset($this->ipamId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_ID, $this->ipamId, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ownerId,
            1 => $this->ipamPolicyId,
            2 => $this->ipamPolicyArn,
            3 => $this->ipamPolicyRegion,
            4 => $this->state,
            5 => $this->stateMessage,
            6 => $this->tags,
            7 => $this->ipamId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ownerId,
            $this->ipamPolicyId,
            $this->ipamPolicyArn,
            $this->ipamPolicyRegion,
            $this->state,
            $this->stateMessage,
            $this->tags,
            $this->ipamId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
