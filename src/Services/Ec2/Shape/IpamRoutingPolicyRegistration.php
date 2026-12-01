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
 * Contains information about a routing policy registration that represents a Route Origin Authorization (ROA) managed
 * through IPAM.
 */
final class IpamRoutingPolicyRegistration implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamRoutingPolicyRegistration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_ASNS;
    private static Schema $SCHEMA_PERMIT_MORE_SPECIFIC_ANNOUNCEMENTS;
    private static Schema $SCHEMA_MAX_LENGTH;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_LATEST_DELTA_ID;
    private static Schema $SCHEMA_STATE;

    public readonly ?IpamRoutingPolicyRegistrationState $state;

    /**
     * @param ?string $cidr The IP address prefix in CIDR notation authorized by the ROA.
     * @param list<string>|null $asns
     * @param ?bool $permitMoreSpecificAnnouncements Specifies whether to permit more specific route announcements than the
     *        CIDR prefix. When enabled, ASNs can announce sub-prefixes of the authorized CIDR up to the specified maximum
     * length.
     *        Default: false.
     * @param ?int $maxLength The maximum prefix length that the ASNs are authorized to announce.
     * @param ?string $description The description of the routing policy registration.
     * @param ?string $latestDeltaId The ID of the most recent delta that modified this registration.
     * @param ?IpamRoutingPolicyRegistrationState $state The state of the routing policy registration. Valid values:
     *        pending-activate | activate-failed | create-in-progress | create-complete | update-in-progress |
     * update-complete |
     *        delete-in-progress | delete-complete | disable-complete.
     */
    public function __construct(
        public readonly ?string $cidr = null,
        public readonly ?array $asns = null,
        public readonly ?bool $permitMoreSpecificAnnouncements = null,
        public readonly ?int $maxLength = null,
        public readonly ?string $description = null,
        public readonly ?string $latestDeltaId = null,
        IpamRoutingPolicyRegistrationState|string|null $state = null
    ) {
        $this->state = $state === null || $state instanceof IpamRoutingPolicyRegistrationState ? $state : IpamRoutingPolicyRegistrationState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamRoutingPolicyRegistration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CIDR = $m[0];
        self::$SCHEMA_ASNS = $m[1];
        self::$SCHEMA_PERMIT_MORE_SPECIFIC_ANNOUNCEMENTS = $m[2];
        self::$SCHEMA_MAX_LENGTH = $m[3];
        self::$SCHEMA_DESCRIPTION = $m[4];
        self::$SCHEMA_LATEST_DELTA_ID = $m[5];
        self::$SCHEMA_STATE = $m[6];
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
        if (isset($this->cidr)) {
            $serializer->serializeString(self::$SCHEMA_CIDR, $this->cidr, 0);
        }
        if (isset($this->asns)) {
            $serializer->serializeList(self::$SCHEMA_ASNS, $this->asns, 1);
        }
        if (isset($this->permitMoreSpecificAnnouncements)) {
            $serializer->serializeBoolean(self::$SCHEMA_PERMIT_MORE_SPECIFIC_ANNOUNCEMENTS, $this->permitMoreSpecificAnnouncements, 2);
        }
        if (isset($this->maxLength)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_LENGTH, $this->maxLength, 3);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 4);
        }
        if (isset($this->latestDeltaId)) {
            $serializer->serializeString(self::$SCHEMA_LATEST_DELTA_ID, $this->latestDeltaId, 5);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->cidr,
            1 => $this->asns,
            2 => $this->permitMoreSpecificAnnouncements,
            3 => $this->maxLength,
            4 => $this->description,
            5 => $this->latestDeltaId,
            6 => $this->state,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->cidr,
            $this->asns,
            $this->permitMoreSpecificAnnouncements,
            $this->maxLength,
            $this->description,
            $this->latestDeltaId,
            $this->state
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
