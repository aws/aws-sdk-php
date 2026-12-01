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
 * Describes a policy, association, or network resource that a Networking Flexible Cost Allocation operation failed to
 * process.
 */
final class FlexCostAllocationOperationFailure implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FlexCostAllocationOperationFailure';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESOURCE_ID;
    private static Schema $SCHEMA_FAILURE_CODE;
    private static Schema $SCHEMA_FAILURE_REASON;

    /**
     * @param ?string $resourceId The ID of the resource that could not be processed.
     * @param ?string $failureCode The code that identifies the type of failure. Possible values are: ResourceNotFound -
     *        (DeleteNetworkingFlexCostAllocationPolicies) The policy doesn't exist or isn't owned by your account.
     *        InvalidResourceState - (DeleteNetworkingFlexCostAllocationPolicies) The policy has active associations.
     *        InvalidResource - (AssociateNetworkingFlexCostAllocationPolicy) The resource ID is malformed, the resource
     * type
     *        doesn't match the policy, or the scope is an account other than yours.
     *        (DisassociateNetworkingFlexCostAllocationPolicy) The association doesn't exist or was already removed.
     *        ResourceAlreadyAssociated - (AssociateNetworkingFlexCostAllocationPolicy) The resource already has an active
     *        association. InternalError - An internal error occurred. Retry the request.
     * @param ?string $failureReason The reason for the failure.
     */
    public function __construct(
        public readonly ?string $resourceId = null,
        public readonly ?string $failureCode = null,
        public readonly ?string $failureReason = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::flexCostAllocationOperationFailure();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESOURCE_ID = $m[0];
        self::$SCHEMA_FAILURE_CODE = $m[1];
        self::$SCHEMA_FAILURE_REASON = $m[2];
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
        if (isset($this->resourceId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ID, $this->resourceId, 0);
        }
        if (isset($this->failureCode)) {
            $serializer->serializeString(self::$SCHEMA_FAILURE_CODE, $this->failureCode, 1);
        }
        if (isset($this->failureReason)) {
            $serializer->serializeString(self::$SCHEMA_FAILURE_REASON, $this->failureReason, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->resourceId,
            1 => $this->failureCode,
            2 => $this->failureReason,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->resourceId,
            $this->failureCode,
            $this->failureReason
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
