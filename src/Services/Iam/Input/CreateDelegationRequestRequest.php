<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\DelegationPermission;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateDelegationRequestRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#CreateDelegationRequestRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_PERMISSIONS;
    private static Schema $SCHEMA_REQUESTOR_WORKFLOW_ID;
    private static Schema $SCHEMA_NOTIFICATION_CHANNEL;
    private static Schema $SCHEMA_SESSION_DURATION;
    private static Schema $SCHEMA_OWNER_ACCOUNT_ID;
    private static Schema $SCHEMA_REQUEST_MESSAGE;
    private static Schema $SCHEMA_REDIRECT_URL;
    private static Schema $SCHEMA_ONLY_SEND_BY_OWNER;

    /**
     * @param ?string $description A description of the delegation request.
     * @param ?DelegationPermission $permissions The permissions to be delegated in this delegation request.
     * @param ?string $requestorWorkflowId The workflow ID associated with the requestor. This is the unique identifier on
     *        the partner side that can be used to track the progress of the request. IAM maintains a uniqueness check on
     * this
     *        workflow id for each request - if a workflow id for an existing request is passed, this API call will fail.
     * @param ?string $notificationChannel The notification channel for updates about the delegation request. At this
     *        time,only SNS topic ARNs are accepted for notification. This topic ARN must have a resource policy granting
     *        SNS:Publish permission to the IAM service principal (iam.amazonaws.com). See partner onboarding documentation
     * for
     *        more details.
     * @param ?int $sessionDuration The duration for which the delegated session should remain active, in seconds. The
     *        active time window for the session starts when the customer calls the SendDelegationToken API.
     * @param ?string $ownerAccountId The Amazon Web Services account ID this delegation request is targeted to. If the
     *        account ID is not known, this parameter can be omitted, resulting in a request that can be associated by any
     * account.
     *        If the account ID passed, then the created delegation request can only be associated with an identity of that
     * target
     *        account.
     * @param ?string $requestMessage A message explaining the reason for the delegation request. Requesters can utilize
     *        this field to add a custom note to the delegation request. This field is different from the description such
     * that
     *        this is to be utilized for a custom messaging on a case-by-case basis. For example, if the current delegation
     * request
     *        is in response to a previous request being rejected, this explanation can be added to the request via this
     * field.
     * @param ?string $redirectUrl The URL to redirect to after the delegation request is processed. This URL is used by the
     *        IAM console to show a link to the customer to re-load the partner workflow.
     * @param ?bool $onlySendByOwner Specifies whether the delegation token should only be sent by the owner. This flag
     *        prevents any party other than the owner from calling SendDelegationToken API for this delegation request. This
     *        behavior becomes useful when the delegation request owner needs to be present for subsequent partner
     * interactions,
     *        but the delegation request was sent to a more privileged user for approval due to the owner lacking sufficient
     *        delegation permissions.
     */
    public function __construct(
        public readonly ?string $description = null,
        public readonly ?DelegationPermission $permissions = null,
        public readonly ?string $requestorWorkflowId = null,
        public readonly ?string $notificationChannel = null,
        public readonly ?int $sessionDuration = null,
        public readonly ?string $ownerAccountId = null,
        public readonly ?string $requestMessage = null,
        public readonly ?string $redirectUrl = null,
        public readonly ?bool $onlySendByOwner = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createDelegationRequestRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESCRIPTION = $m[0];
        self::$SCHEMA_PERMISSIONS = $m[1];
        self::$SCHEMA_REQUESTOR_WORKFLOW_ID = $m[2];
        self::$SCHEMA_NOTIFICATION_CHANNEL = $m[3];
        self::$SCHEMA_SESSION_DURATION = $m[4];
        self::$SCHEMA_OWNER_ACCOUNT_ID = $m[5];
        self::$SCHEMA_REQUEST_MESSAGE = $m[6];
        self::$SCHEMA_REDIRECT_URL = $m[7];
        self::$SCHEMA_ONLY_SEND_BY_OWNER = $m[8];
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
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 0);
        }
        if (isset($this->permissions)) {
            $serializer->serializeStruct(self::$SCHEMA_PERMISSIONS, $this->permissions, 1);
        }
        if (isset($this->requestorWorkflowId)) {
            $serializer->serializeString(self::$SCHEMA_REQUESTOR_WORKFLOW_ID, $this->requestorWorkflowId, 2);
        }
        if (isset($this->notificationChannel)) {
            $serializer->serializeString(self::$SCHEMA_NOTIFICATION_CHANNEL, $this->notificationChannel, 3);
        }
        if (isset($this->sessionDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_DURATION, $this->sessionDuration, 4);
        }
        if (isset($this->ownerAccountId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ACCOUNT_ID, $this->ownerAccountId, 5);
        }
        if (isset($this->requestMessage)) {
            $serializer->serializeString(self::$SCHEMA_REQUEST_MESSAGE, $this->requestMessage, 6);
        }
        if (isset($this->redirectUrl)) {
            $serializer->serializeString(self::$SCHEMA_REDIRECT_URL, $this->redirectUrl, 7);
        }
        if (isset($this->onlySendByOwner)) {
            $serializer->serializeBoolean(self::$SCHEMA_ONLY_SEND_BY_OWNER, $this->onlySendByOwner, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->description,
            1 => $this->permissions,
            2 => $this->requestorWorkflowId,
            3 => $this->notificationChannel,
            4 => $this->sessionDuration,
            5 => $this->ownerAccountId,
            6 => $this->requestMessage,
            7 => $this->redirectUrl,
            8 => $this->onlySendByOwner,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->description,
            $this->permissions,
            $this->requestorWorkflowId,
            $this->notificationChannel,
            $this->sessionDuration,
            $this->ownerAccountId,
            $this->requestMessage,
            $this->redirectUrl,
            $this->onlySendByOwner
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
