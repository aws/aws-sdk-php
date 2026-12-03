<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains information about a delegation request, including its status, permissions, and associated metadata.
 */
final class DelegationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#DelegationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ONLY_SEND_BY_OWNER;
    private static Schema $SCHEMA_DELEGATION_REQUEST_ID;
    private static Schema $SCHEMA_OWNER_ACCOUNT_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_REQUEST_MESSAGE;
    private static Schema $SCHEMA_PERMISSIONS;
    private static Schema $SCHEMA_PERMISSION_POLICY;
    private static Schema $SCHEMA_ROLE_PERMISSION_RESTRICTION_ARNS;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_APPROVER_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_EXPIRATION_TIME;
    private static Schema $SCHEMA_REQUESTOR_ID;
    private static Schema $SCHEMA_REQUESTOR_NAME;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_SESSION_DURATION;
    private static Schema $SCHEMA_REDIRECT_URL;
    private static Schema $SCHEMA_NOTES;
    private static Schema $SCHEMA_REJECTION_REASON;
    private static Schema $SCHEMA_UPDATED_TIME;

    public readonly bool $onlySendByOwner;
    public readonly ?stateType $state;

    /**
     * @param ?bool $onlySendByOwner A flag indicating whether the SendDelegationToken must be called by the owner of this
     *        delegation request. This is set by the requesting partner.
     * @param ?string $delegationRequestId The unique identifier for the delegation request.
     * @param ?string $ownerAccountId Amazon Web Services account ID of the owner of the delegation request.
     * @param ?string $description Description of the delegation request. This is a message that is provided by the Amazon
     *        Web Services partner that filed the delegation request.
     * @param ?string $requestMessage A custom message that is added to the delegation request by the partner. This element
     *        is different from the Description element such that this is a request specific message injected by the
     * partner. The
     *        Description is typically a generic explanation of what the delegation request is targeted to do.
     * @param ?string $permissionPolicy JSON content of the associated permission policy of this delegation request.
     * @param list<string>|null $rolePermissionRestrictionArns
     * @param ?string $ownerId ARN of the owner of this delegation request.
     * @param ?stateType $state The state of this delegation request. See the Understanding the Request Lifecycle for an
     *        explanation of how these states are transitioned.
     * @param ?float $expirationTime The expiry time of this delegation request See the Understanding the Request Lifecycle
     *        for details on the life time of a delegation request at each state.
     * @param ?string $requestorId Identity of the requestor of this delegation request. This will be an Amazon Web Services
     *        account ID.
     * @param ?string $requestorName A friendly name of the requestor.
     * @param ?float $createDate Creation date (timestamp) of this delegation request.
     * @param ?int $sessionDuration The life-time of the requested session credential.
     * @param ?string $redirectUrl A URL to be redirected to once the delegation request is approved. Partners provide this
     *        URL when creating the delegation request.
     * @param ?string $notes Notes added to this delegation request, if this request was updated via the
     *        UpdateDelegationRequest API.
     * @param ?string $rejectionReason Reasons for rejecting this delegation request, if this request was rejected. See also
     *        RejectDelegationRequest API documentation.
     * @param ?float $updatedTime Last updated timestamp of the request.
     */
    public function __construct(
        ?bool $onlySendByOwner = null,
        public readonly ?string $delegationRequestId = null,
        public readonly ?string $ownerAccountId = null,
        public readonly ?string $description = null,
        public readonly ?string $requestMessage = null,
        public readonly ?DelegationPermission $permissions = null,
        public readonly ?string $permissionPolicy = null,
        public readonly ?array $rolePermissionRestrictionArns = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $approverId = null,
        stateType|string|null $state = null,
        public readonly ?float $expirationTime = null,
        public readonly ?string $requestorId = null,
        public readonly ?string $requestorName = null,
        public readonly ?float $createDate = null,
        public readonly ?int $sessionDuration = null,
        public readonly ?string $redirectUrl = null,
        public readonly ?string $notes = null,
        public readonly ?string $rejectionReason = null,
        public readonly ?float $updatedTime = null
    ) {
        $this->onlySendByOwner = $onlySendByOwner ?? false;
        $this->state = $state === null || $state instanceof stateType ? $state : stateType::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::delegationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ONLY_SEND_BY_OWNER = $m[0];
        self::$SCHEMA_DELEGATION_REQUEST_ID = $m[1];
        self::$SCHEMA_OWNER_ACCOUNT_ID = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
        self::$SCHEMA_REQUEST_MESSAGE = $m[4];
        self::$SCHEMA_PERMISSIONS = $m[5];
        self::$SCHEMA_PERMISSION_POLICY = $m[6];
        self::$SCHEMA_ROLE_PERMISSION_RESTRICTION_ARNS = $m[7];
        self::$SCHEMA_OWNER_ID = $m[8];
        self::$SCHEMA_APPROVER_ID = $m[9];
        self::$SCHEMA_STATE = $m[10];
        self::$SCHEMA_EXPIRATION_TIME = $m[11];
        self::$SCHEMA_REQUESTOR_ID = $m[12];
        self::$SCHEMA_REQUESTOR_NAME = $m[13];
        self::$SCHEMA_CREATE_DATE = $m[14];
        self::$SCHEMA_SESSION_DURATION = $m[15];
        self::$SCHEMA_REDIRECT_URL = $m[16];
        self::$SCHEMA_NOTES = $m[17];
        self::$SCHEMA_REJECTION_REASON = $m[18];
        self::$SCHEMA_UPDATED_TIME = $m[19];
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
        $serializer->serializeBoolean(self::$SCHEMA_ONLY_SEND_BY_OWNER, $this->onlySendByOwner, 0);
        if (isset($this->delegationRequestId)) {
            $serializer->serializeString(self::$SCHEMA_DELEGATION_REQUEST_ID, $this->delegationRequestId, 1);
        }
        if (isset($this->ownerAccountId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ACCOUNT_ID, $this->ownerAccountId, 2);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 3);
        }
        if (isset($this->requestMessage)) {
            $serializer->serializeString(self::$SCHEMA_REQUEST_MESSAGE, $this->requestMessage, 4);
        }
        if (isset($this->permissions)) {
            $serializer->serializeStruct(self::$SCHEMA_PERMISSIONS, $this->permissions, 5);
        }
        if (isset($this->permissionPolicy)) {
            $serializer->serializeString(self::$SCHEMA_PERMISSION_POLICY, $this->permissionPolicy, 6);
        }
        if (isset($this->rolePermissionRestrictionArns)) {
            $serializer->serializeList(self::$SCHEMA_ROLE_PERMISSION_RESTRICTION_ARNS, $this->rolePermissionRestrictionArns, 7);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 8);
        }
        if (isset($this->approverId)) {
            $serializer->serializeString(self::$SCHEMA_APPROVER_ID, $this->approverId, 9);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 10);
        }
        if (isset($this->expirationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EXPIRATION_TIME, $this->expirationTime, 11);
        }
        if (isset($this->requestorId)) {
            $serializer->serializeString(self::$SCHEMA_REQUESTOR_ID, $this->requestorId, 12);
        }
        if (isset($this->requestorName)) {
            $serializer->serializeString(self::$SCHEMA_REQUESTOR_NAME, $this->requestorName, 13);
        }
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 14);
        }
        if (isset($this->sessionDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_DURATION, $this->sessionDuration, 15);
        }
        if (isset($this->redirectUrl)) {
            $serializer->serializeString(self::$SCHEMA_REDIRECT_URL, $this->redirectUrl, 16);
        }
        if (isset($this->notes)) {
            $serializer->serializeString(self::$SCHEMA_NOTES, $this->notes, 17);
        }
        if (isset($this->rejectionReason)) {
            $serializer->serializeString(self::$SCHEMA_REJECTION_REASON, $this->rejectionReason, 18);
        }
        if (isset($this->updatedTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_UPDATED_TIME, $this->updatedTime, 19);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->onlySendByOwner,
            1 => $this->delegationRequestId,
            2 => $this->ownerAccountId,
            3 => $this->description,
            4 => $this->requestMessage,
            5 => $this->permissions,
            6 => $this->permissionPolicy,
            7 => $this->rolePermissionRestrictionArns,
            8 => $this->ownerId,
            9 => $this->approverId,
            10 => $this->state,
            11 => $this->expirationTime,
            12 => $this->requestorId,
            13 => $this->requestorName,
            14 => $this->createDate,
            15 => $this->sessionDuration,
            16 => $this->redirectUrl,
            17 => $this->notes,
            18 => $this->rejectionReason,
            19 => $this->updatedTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->onlySendByOwner,
            $this->delegationRequestId,
            $this->ownerAccountId,
            $this->description,
            $this->requestMessage,
            $this->permissions,
            $this->permissionPolicy,
            $this->rolePermissionRestrictionArns,
            $this->ownerId,
            $this->approverId,
            $this->state,
            $this->expirationTime,
            $this->requestorId,
            $this->requestorName,
            $this->createDate,
            $this->sessionDuration,
            $this->redirectUrl,
            $this->notes,
            $this->rejectionReason,
            $this->updatedTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
