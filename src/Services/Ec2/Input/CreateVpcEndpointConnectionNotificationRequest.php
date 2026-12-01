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

final class CreateVpcEndpointConnectionNotificationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVpcEndpointConnectionNotificationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONNECTION_NOTIFICATION_ARN;
    private static Schema $SCHEMA_CONNECTION_EVENTS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_SERVICE_ID;
    private static Schema $SCHEMA_VPC_ENDPOINT_ID;
    private static Schema $SCHEMA_CLIENT_TOKEN;

    /**
     * @param ?string $connectionNotificationArn The ARN of the SNS topic for the notifications.
     * @param list<string>|null $connectionEvents
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $serviceId The ID of the endpoint service.
     * @param ?string $vpcEndpointId The ID of the endpoint.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see How to ensure idempotency.
     */
    public function __construct(
        public readonly ?string $connectionNotificationArn = null,
        public readonly ?array $connectionEvents = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $serviceId = null,
        public readonly ?string $vpcEndpointId = null,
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
        $s = Schemas::createVpcEndpointConnectionNotificationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONNECTION_NOTIFICATION_ARN = $m[0];
        self::$SCHEMA_CONNECTION_EVENTS = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_SERVICE_ID = $m[3];
        self::$SCHEMA_VPC_ENDPOINT_ID = $m[4];
        self::$SCHEMA_CLIENT_TOKEN = $m[5];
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
        if (isset($this->connectionNotificationArn)) {
            $serializer->serializeString(self::$SCHEMA_CONNECTION_NOTIFICATION_ARN, $this->connectionNotificationArn, 0);
        }
        if (isset($this->connectionEvents)) {
            $serializer->serializeList(self::$SCHEMA_CONNECTION_EVENTS, $this->connectionEvents, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->serviceId)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_ID, $this->serviceId, 3);
        }
        if (isset($this->vpcEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ENDPOINT_ID, $this->vpcEndpointId, 4);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->connectionNotificationArn,
            1 => $this->connectionEvents,
            2 => $this->dryRun,
            3 => $this->serviceId,
            4 => $this->vpcEndpointId,
            5 => $this->clientToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->connectionNotificationArn,
            $this->connectionEvents,
            $this->dryRun,
            $this->serviceId,
            $this->vpcEndpointId,
            $this->clientToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
