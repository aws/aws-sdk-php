<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Output;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\DelegationRequest;
use Aws\Services\Iam\Shape\permissionCheckResultType;
use Aws\Services\Iam\Shape\permissionCheckStatusType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetDelegationRequestResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GetDelegationRequestResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DELEGATION_REQUEST;
    private static Schema $SCHEMA_PERMISSION_CHECK_STATUS;
    private static Schema $SCHEMA_PERMISSION_CHECK_RESULT;

    public readonly ?permissionCheckStatusType $permissionCheckStatus;
    public readonly ?permissionCheckResultType $permissionCheckResult;

    /**
     * @param ?DelegationRequest $delegationRequest The delegation request object containing all details about the request.
     * @param ?permissionCheckStatusType $permissionCheckStatus The status of the permission check for the delegation
     *        request. This value indicates the status of the process to check whether the caller has sufficient permissions
     * to
     *        cover the requested actions in the delegation request. Since this is an asynchronous process, there are three
     *        potential values: IN_PROGRESS : The permission check process has started. COMPLETED : The permission check
     * process
     *        has completed. The PermissionCheckResult will include the result. FAILED : The permission check process has
     * failed.
     * @param ?permissionCheckResultType $permissionCheckResult The result of the permission check, indicating whether the
     *        caller has sufficient permissions to cover the requested permissions. This is an approximate result. ALLOWED :
     * The
     *        caller has sufficient permissions cover all the requested permissions. DENIED : The caller does not have
     * sufficient
     *        permissions to cover all the requested permissions. UNSURE : It is not possible to determine whether the
     * caller has
     *        all the permissions needed. This output is most likely for cases when the caller has permissions with
     * conditions.
     */
    public function __construct(
        public readonly ?DelegationRequest $delegationRequest = null,
        permissionCheckStatusType|string|null $permissionCheckStatus = null,
        permissionCheckResultType|string|null $permissionCheckResult = null
    ) {
        $this->permissionCheckStatus = $permissionCheckStatus === null || $permissionCheckStatus instanceof permissionCheckStatusType ? $permissionCheckStatus : permissionCheckStatusType::fromValue($permissionCheckStatus);
        $this->permissionCheckResult = $permissionCheckResult === null || $permissionCheckResult instanceof permissionCheckResultType ? $permissionCheckResult : permissionCheckResultType::fromValue($permissionCheckResult);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getDelegationRequestResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DELEGATION_REQUEST = $m[0];
        self::$SCHEMA_PERMISSION_CHECK_STATUS = $m[1];
        self::$SCHEMA_PERMISSION_CHECK_RESULT = $m[2];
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
        if (isset($this->delegationRequest)) {
            $serializer->serializeStruct(self::$SCHEMA_DELEGATION_REQUEST, $this->delegationRequest, 0);
        }
        if (isset($this->permissionCheckStatus)) {
            $serializer->serializeString(self::$SCHEMA_PERMISSION_CHECK_STATUS, $this->permissionCheckStatus->value, 1);
        }
        if (isset($this->permissionCheckResult)) {
            $serializer->serializeString(self::$SCHEMA_PERMISSION_CHECK_RESULT, $this->permissionCheckResult->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->delegationRequest,
            1 => $this->permissionCheckStatus,
            2 => $this->permissionCheckResult,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->delegationRequest,
            $this->permissionCheckStatus,
            $this->permissionCheckResult
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
