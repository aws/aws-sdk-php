<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A structure that contains details about a tenant.
 */
final class Tenant implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#Tenant';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TENANT_NAME;
    private static Schema $SCHEMA_TENANT_ID;
    private static Schema $SCHEMA_TENANT_ARN;
    private static Schema $SCHEMA_CREATED_TIMESTAMP;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_SENDING_STATUS;
    private static Schema $SCHEMA_SUPPRESSION_ATTRIBUTES;

    public readonly ?SendingStatus $sendingStatus;

    /**
     * @param ?string $tenantName The name of the tenant.
     * @param ?string $tenantId A unique identifier for the tenant.
     * @param ?string $tenantArn The Amazon Resource Name (ARN) of the tenant.
     * @param ?float $createdTimestamp The date and time when the tenant was created.
     * @param list<\Aws\Services\Sesv2\Shape\Tag>|null $tags
     * @param ?SendingStatus $sendingStatus The status of sending capability for the tenant: ENABLED – Sending is allowed
     *        for the tenant. DISABLED – Sending is prevented for the tenant. REINSTATED – Sending is allowed even if
     * there are
     *        active reputation findings.
     * @param ?TenantSuppressionAttributes $suppressionAttributes An object that contains information about the suppression
     *        list preferences for the tenant.
     */
    public function __construct(
        public readonly ?string $tenantName = null,
        public readonly ?string $tenantId = null,
        public readonly ?string $tenantArn = null,
        public readonly ?float $createdTimestamp = null,
        public readonly ?array $tags = null,
        SendingStatus|string|null $sendingStatus = null,
        public readonly ?TenantSuppressionAttributes $suppressionAttributes = null
    ) {
        $this->sendingStatus = $sendingStatus === null || $sendingStatus instanceof SendingStatus ? $sendingStatus : SendingStatus::fromValue($sendingStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::tenant();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TENANT_NAME = $m[0];
        self::$SCHEMA_TENANT_ID = $m[1];
        self::$SCHEMA_TENANT_ARN = $m[2];
        self::$SCHEMA_CREATED_TIMESTAMP = $m[3];
        self::$SCHEMA_TAGS = $m[4];
        self::$SCHEMA_SENDING_STATUS = $m[5];
        self::$SCHEMA_SUPPRESSION_ATTRIBUTES = $m[6];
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
        if (isset($this->tenantName)) {
            $serializer->serializeString(self::$SCHEMA_TENANT_NAME, $this->tenantName, 0);
        }
        if (isset($this->tenantId)) {
            $serializer->serializeString(self::$SCHEMA_TENANT_ID, $this->tenantId, 1);
        }
        if (isset($this->tenantArn)) {
            $serializer->serializeString(self::$SCHEMA_TENANT_ARN, $this->tenantArn, 2);
        }
        if (isset($this->createdTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATED_TIMESTAMP, $this->createdTimestamp, 3);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 4);
        }
        if (isset($this->sendingStatus)) {
            $serializer->serializeString(self::$SCHEMA_SENDING_STATUS, $this->sendingStatus->value, 5);
        }
        if (isset($this->suppressionAttributes)) {
            $serializer->serializeStruct(self::$SCHEMA_SUPPRESSION_ATTRIBUTES, $this->suppressionAttributes, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->tenantName,
            1 => $this->tenantId,
            2 => $this->tenantArn,
            3 => $this->createdTimestamp,
            4 => $this->tags,
            5 => $this->sendingStatus,
            6 => $this->suppressionAttributes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->tenantName,
            $this->tenantId,
            $this->tenantArn,
            $this->createdTimestamp,
            $this->tags,
            $this->sendingStatus,
            $this->suppressionAttributes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
