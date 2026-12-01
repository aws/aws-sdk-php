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

final class AssociateTrunkInterfaceRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AssociateTrunkInterfaceRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_BRANCH_INTERFACE_ID;
    private static Schema $SCHEMA_TRUNK_INTERFACE_ID;
    private static Schema $SCHEMA_VLAN_ID;
    private static Schema $SCHEMA_GRE_KEY;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $branchInterfaceId The ID of the branch network interface.
     * @param ?string $trunkInterfaceId The ID of the trunk network interface.
     * @param ?int $vlanId The ID of the VLAN. This applies to the VLAN protocol.
     * @param ?int $greKey The application key. This applies to the GRE protocol.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring idempotency.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $branchInterfaceId = null,
        public readonly ?string $trunkInterfaceId = null,
        public readonly ?int $vlanId = null,
        public readonly ?int $greKey = null,
        public readonly ?string $clientToken = null,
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
        $s = Schemas::associateTrunkInterfaceRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_BRANCH_INTERFACE_ID = $m[0];
        self::$SCHEMA_TRUNK_INTERFACE_ID = $m[1];
        self::$SCHEMA_VLAN_ID = $m[2];
        self::$SCHEMA_GRE_KEY = $m[3];
        self::$SCHEMA_CLIENT_TOKEN = $m[4];
        self::$SCHEMA_DRY_RUN = $m[5];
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
        if (isset($this->branchInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_BRANCH_INTERFACE_ID, $this->branchInterfaceId, 0);
        }
        if (isset($this->trunkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_TRUNK_INTERFACE_ID, $this->trunkInterfaceId, 1);
        }
        if (isset($this->vlanId)) {
            $serializer->serializeInteger(self::$SCHEMA_VLAN_ID, $this->vlanId, 2);
        }
        if (isset($this->greKey)) {
            $serializer->serializeInteger(self::$SCHEMA_GRE_KEY, $this->greKey, 3);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 4);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->branchInterfaceId,
            1 => $this->trunkInterfaceId,
            2 => $this->vlanId,
            3 => $this->greKey,
            4 => $this->clientToken,
            5 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->branchInterfaceId,
            $this->trunkInterfaceId,
            $this->vlanId,
            $this->greKey,
            $this->clientToken,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
