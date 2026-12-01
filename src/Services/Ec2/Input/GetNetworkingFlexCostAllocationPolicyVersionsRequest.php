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

final class GetNetworkingFlexCostAllocationPolicyVersionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetNetworkingFlexCostAllocationPolicyVersionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FCA_POLICY_ID;
    private static Schema $SCHEMA_VERSIONS_TO_INCLUDE;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $fcaPolicyId The ID of the flex cost allocation policy. This parameter is required.
     * @param list<int>|null $versionsToInclude
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $fcaPolicyId = null,
        public readonly ?array $versionsToInclude = null,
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
        $s = Schemas::getNetworkingFlexCostAllocationPolicyVersionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FCA_POLICY_ID = $m[0];
        self::$SCHEMA_VERSIONS_TO_INCLUDE = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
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
        if (isset($this->fcaPolicyId)) {
            $serializer->serializeString(self::$SCHEMA_FCA_POLICY_ID, $this->fcaPolicyId, 0);
        }
        if (isset($this->versionsToInclude)) {
            $serializer->serializeList(self::$SCHEMA_VERSIONS_TO_INCLUDE, $this->versionsToInclude, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->fcaPolicyId,
            1 => $this->versionsToInclude,
            2 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->fcaPolicyId,
            $this->versionsToInclude,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
