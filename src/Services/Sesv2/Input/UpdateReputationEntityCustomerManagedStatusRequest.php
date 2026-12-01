<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\ReputationEntityType;
use Aws\Services\Sesv2\Shape\SendingStatus;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Represents a request to update the customer-managed sending status for a reputation entity.
 */
final class UpdateReputationEntityCustomerManagedStatusRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#UpdateReputationEntityCustomerManagedStatusRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REPUTATION_ENTITY_TYPE;
    private static Schema $SCHEMA_REPUTATION_ENTITY_REFERENCE;
    private static Schema $SCHEMA_SENDING_STATUS;

    public readonly ?ReputationEntityType $reputationEntityType;
    public readonly ?SendingStatus $sendingStatus;

    /**
     * @param ?ReputationEntityType $reputationEntityType The type of reputation entity. Currently, only RESOURCE type
     *        entities are supported.
     * @param ?string $reputationEntityReference The unique identifier for the reputation entity. For resource-type
     *        entities, this is the Amazon Resource Name (ARN) of the resource.
     * @param ?SendingStatus $sendingStatus The new customer-managed sending status for the reputation entity. This can be
     *        one of the following: ENABLED – Allow sending for this entity. DISABLED – Prevent sending for this entity.
     *        REINSTATED – Allow sending even if there are active reputation findings.
     */
    public function __construct(
        ReputationEntityType|string|null $reputationEntityType = null,
        public readonly ?string $reputationEntityReference = null,
        SendingStatus|string|null $sendingStatus = null
    ) {
        $this->reputationEntityType = $reputationEntityType === null || $reputationEntityType instanceof ReputationEntityType ? $reputationEntityType : ReputationEntityType::fromValue($reputationEntityType);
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
        $s = Schemas::updateReputationEntityCustomerManagedStatusRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REPUTATION_ENTITY_TYPE = $m[0];
        self::$SCHEMA_REPUTATION_ENTITY_REFERENCE = $m[1];
        self::$SCHEMA_SENDING_STATUS = $m[2];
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
        if (isset($this->reputationEntityType)) {
            $serializer->serializeString(self::$SCHEMA_REPUTATION_ENTITY_TYPE, $this->reputationEntityType->value, 0);
        }
        if (isset($this->reputationEntityReference)) {
            $serializer->serializeString(self::$SCHEMA_REPUTATION_ENTITY_REFERENCE, $this->reputationEntityReference, 1);
        }
        if (isset($this->sendingStatus)) {
            $serializer->serializeString(self::$SCHEMA_SENDING_STATUS, $this->sendingStatus->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->reputationEntityType,
            1 => $this->reputationEntityReference,
            2 => $this->sendingStatus,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->reputationEntityType,
            $this->reputationEntityReference,
            $this->sendingStatus
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
