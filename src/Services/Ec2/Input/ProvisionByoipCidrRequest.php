<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CidrAuthorizationContext;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ProvisionByoipCidrRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ProvisionByoipCidrRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_CIDR_AUTHORIZATION_CONTEXT;
    private static Schema $SCHEMA_PUBLICLY_ADVERTISABLE;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_POOL_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_MULTI_REGION;
    private static Schema $SCHEMA_NETWORK_BORDER_GROUP;

    /**
     * @param ?string $cidr The public IPv4 or IPv6 address range, in CIDR notation. The most specific IPv4 prefix that you
     *        can specify is /24. The most specific IPv6 address range that you can bring is /48 for CIDRs that are publicly
     *        advertisable and /56 for CIDRs that are not publicly advertisable. The address range cannot overlap with
     * another
     *        address range that you've brought to this or another Region.
     * @param ?CidrAuthorizationContext $cidrAuthorizationContext A signed document that proves that you are authorized to
     *        bring the specified IP address range to Amazon using BYOIP.
     * @param ?bool $publiclyAdvertisable (IPv6 only) Indicate whether the address range will be publicly advertised to the
     *        internet. Default: true
     * @param ?string $description A description for the address range and the address pool.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $poolTagSpecifications
     * @param ?bool $multiRegion Reserved.
     * @param ?string $networkBorderGroup If you have Local Zones enabled, you can choose a network border group for Local
     *        Zones when you provision and advertise a BYOIPv4 CIDR. Choose the network border group carefully as the EIP
     * and the
     *        Amazon Web Services resource it is associated with must reside in the same network border group. You can
     * provision
     *        BYOIP address ranges to and advertise them in the following Local Zone network border groups: us-east-1-dfw-2
     *        us-west-2-lax-1 us-west-2-phx-2 You cannot provision or advertise BYOIPv6 address ranges in Local Zones at
     * this time.
     */
    public function __construct(
        public readonly ?string $cidr = null,
        public readonly ?CidrAuthorizationContext $cidrAuthorizationContext = null,
        public readonly ?bool $publiclyAdvertisable = null,
        public readonly ?string $description = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $poolTagSpecifications = null,
        public readonly ?bool $multiRegion = null,
        public readonly ?string $networkBorderGroup = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::provisionByoipCidrRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CIDR = $m[0];
        self::$SCHEMA_CIDR_AUTHORIZATION_CONTEXT = $m[1];
        self::$SCHEMA_PUBLICLY_ADVERTISABLE = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
        self::$SCHEMA_POOL_TAG_SPECIFICATIONS = $m[5];
        self::$SCHEMA_MULTI_REGION = $m[6];
        self::$SCHEMA_NETWORK_BORDER_GROUP = $m[7];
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
        if (isset($this->cidrAuthorizationContext)) {
            $serializer->serializeStruct(self::$SCHEMA_CIDR_AUTHORIZATION_CONTEXT, $this->cidrAuthorizationContext, 1);
        }
        if (isset($this->publiclyAdvertisable)) {
            $serializer->serializeBoolean(self::$SCHEMA_PUBLICLY_ADVERTISABLE, $this->publiclyAdvertisable, 2);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
        if (isset($this->poolTagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_POOL_TAG_SPECIFICATIONS, $this->poolTagSpecifications, 5);
        }
        if (isset($this->multiRegion)) {
            $serializer->serializeBoolean(self::$SCHEMA_MULTI_REGION, $this->multiRegion, 6);
        }
        if (isset($this->networkBorderGroup)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_BORDER_GROUP, $this->networkBorderGroup, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->cidr,
            1 => $this->cidrAuthorizationContext,
            2 => $this->publiclyAdvertisable,
            3 => $this->description,
            4 => $this->dryRun,
            5 => $this->poolTagSpecifications,
            6 => $this->multiRegion,
            7 => $this->networkBorderGroup,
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
            $this->cidrAuthorizationContext,
            $this->publiclyAdvertisable,
            $this->description,
            $this->dryRun,
            $this->poolTagSpecifications,
            $this->multiRegion,
            $this->networkBorderGroup
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
