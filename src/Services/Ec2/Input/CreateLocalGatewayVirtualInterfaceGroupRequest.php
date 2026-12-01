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

final class CreateLocalGatewayVirtualInterfaceGroupRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateLocalGatewayVirtualInterfaceGroupRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LOCAL_GATEWAY_ID;
    private static Schema $SCHEMA_LOCAL_BGP_ASN;
    private static Schema $SCHEMA_LOCAL_BGP_ASN_EXTENDED;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $localGatewayId The ID of the local gateway.
     * @param ?int $localBgpAsn The Autonomous System Number(ASN) for the local Border Gateway Protocol (BGP).
     * @param ?int $localBgpAsnExtended The extended 32-bit ASN for the local BGP configuration.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $localGatewayId = null,
        public readonly ?int $localBgpAsn = null,
        public readonly ?int $localBgpAsnExtended = null,
        public readonly ?array $tagSpecifications = null,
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
        $s = Schemas::createLocalGatewayVirtualInterfaceGroupRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LOCAL_GATEWAY_ID = $m[0];
        self::$SCHEMA_LOCAL_BGP_ASN = $m[1];
        self::$SCHEMA_LOCAL_BGP_ASN_EXTENDED = $m[2];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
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
        if (isset($this->localGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_ID, $this->localGatewayId, 0);
        }
        if (isset($this->localBgpAsn)) {
            $serializer->serializeInteger(self::$SCHEMA_LOCAL_BGP_ASN, $this->localBgpAsn, 1);
        }
        if (isset($this->localBgpAsnExtended)) {
            $serializer->serializeInteger(self::$SCHEMA_LOCAL_BGP_ASN_EXTENDED, $this->localBgpAsnExtended, 2);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->localGatewayId,
            1 => $this->localBgpAsn,
            2 => $this->localBgpAsnExtended,
            3 => $this->tagSpecifications,
            4 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->localGatewayId,
            $this->localBgpAsn,
            $this->localBgpAsnExtended,
            $this->tagSpecifications,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
