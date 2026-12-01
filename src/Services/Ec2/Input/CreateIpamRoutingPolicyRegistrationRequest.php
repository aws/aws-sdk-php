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

final class CreateIpamRoutingPolicyRegistrationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateIpamRoutingPolicyRegistrationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_ID;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_ASNS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_PERMIT_MORE_SPECIFIC_ANNOUNCEMENTS;
    private static Schema $SCHEMA_MAX_LENGTH;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_FORCE;
    private static Schema $SCHEMA_CLIENT_TOKEN;

    /**
     * @param ?string $ipamInternetRegistryAssociationId The ID of the IPAM internet registry association.
     * @param ?string $cidr The IP address prefix in CIDR notation to authorize in the ROA.
     * @param list<string>|null $asns
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?bool $permitMoreSpecificAnnouncements Specifies whether to permit more specific route announcements than the
     *        CIDR prefix. When enabled, ASNs can announce sub-prefixes of the authorized CIDR up to the specified maximum
     * length.
     *        Default: false.
     * @param ?int $maxLength The maximum prefix length that the ASNs are authorized to announce. Must be greater than or
     *        equal to the prefix length of the CIDR. If not specified, defaults to the prefix length of the CIDR (exact
     * match
     *        only).
     * @param ?string $description A description for the routing policy registration.
     * @param ?bool $force Forces the creation of the routing policy registration even if it conflicts with an announced
     *        route. Default: false.
     * @param ?string $clientToken A unique, case-sensitive identifier to ensure that the operation completes no more than
     *        one time. If this token matches a previous request, the operation ignores the request, but does not return an
     * error.
     */
    public function __construct(
        public readonly ?string $ipamInternetRegistryAssociationId = null,
        public readonly ?string $cidr = null,
        public readonly ?array $asns = null,
        public readonly ?bool $dryRun = null,
        public readonly ?bool $permitMoreSpecificAnnouncements = null,
        public readonly ?int $maxLength = null,
        public readonly ?string $description = null,
        public readonly ?bool $force = null,
        public readonly ?string $clientToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createIpamRoutingPolicyRegistrationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_ID = $m[0];
        self::$SCHEMA_CIDR = $m[1];
        self::$SCHEMA_ASNS = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_PERMIT_MORE_SPECIFIC_ANNOUNCEMENTS = $m[4];
        self::$SCHEMA_MAX_LENGTH = $m[5];
        self::$SCHEMA_DESCRIPTION = $m[6];
        self::$SCHEMA_FORCE = $m[7];
        self::$SCHEMA_CLIENT_TOKEN = $m[8];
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
        if (isset($this->ipamInternetRegistryAssociationId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_INTERNET_REGISTRY_ASSOCIATION_ID, $this->ipamInternetRegistryAssociationId, 0);
        }
        if (isset($this->cidr)) {
            $serializer->serializeString(self::$SCHEMA_CIDR, $this->cidr, 1);
        }
        if (isset($this->asns)) {
            $serializer->serializeList(self::$SCHEMA_ASNS, $this->asns, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->permitMoreSpecificAnnouncements)) {
            $serializer->serializeBoolean(self::$SCHEMA_PERMIT_MORE_SPECIFIC_ANNOUNCEMENTS, $this->permitMoreSpecificAnnouncements, 4);
        }
        if (isset($this->maxLength)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_LENGTH, $this->maxLength, 5);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 6);
        }
        if (isset($this->force)) {
            $serializer->serializeBoolean(self::$SCHEMA_FORCE, $this->force, 7);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamInternetRegistryAssociationId,
            1 => $this->cidr,
            2 => $this->asns,
            3 => $this->dryRun,
            4 => $this->permitMoreSpecificAnnouncements,
            5 => $this->maxLength,
            6 => $this->description,
            7 => $this->force,
            8 => $this->clientToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamInternetRegistryAssociationId,
            $this->cidr,
            $this->asns,
            $this->dryRun,
            $this->permitMoreSpecificAnnouncements,
            $this->maxLength,
            $this->description,
            $this->force,
            $this->clientToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
