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
 * An object that contains information about a reputation entity, including its reference, type, policy, status records,
 * and reputation impact.
 */
final class ReputationEntity implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ReputationEntity';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REPUTATION_ENTITY_REFERENCE;
    private static Schema $SCHEMA_REPUTATION_ENTITY_TYPE;
    private static Schema $SCHEMA_REPUTATION_MANAGEMENT_POLICY;
    private static Schema $SCHEMA_CUSTOMER_MANAGED_STATUS;
    private static Schema $SCHEMA_AWS_SES_MANAGED_STATUS;
    private static Schema $SCHEMA_SENDING_STATUS_AGGREGATE;
    private static Schema $SCHEMA_REPUTATION_IMPACT;

    public readonly ?ReputationEntityType $reputationEntityType;
    public readonly ?SendingStatus $sendingStatusAggregate;
    public readonly ?RecommendationImpact $reputationImpact;

    /**
     * @param ?string $reputationEntityReference The unique identifier for the reputation entity. For resource-type
     *        entities, this is the Amazon Resource Name (ARN) of the resource.
     * @param ?ReputationEntityType $reputationEntityType The type of reputation entity. Currently, only RESOURCE type
     *        entities are supported.
     * @param ?string $reputationManagementPolicy The Amazon Resource Name (ARN) of the reputation management policy applied
     *        to this entity. This is an Amazon Web Services Amazon SES-managed policy.
     * @param ?StatusRecord $customerManagedStatus The customer-managed status record for this reputation entity, including
     *        the current status, cause description, and last updated timestamp.
     * @param ?StatusRecord $awsSesManagedStatus The Amazon Web Services Amazon SES-managed status record for this
     *        reputation entity, including the current status, cause description, and last updated timestamp.
     * @param ?SendingStatus $sendingStatusAggregate The aggregate sending status that determines whether the entity is
     *        allowed to send emails. This status is derived from both the customer-managed and Amazon Web Services Amazon
     *        SES-managed statuses. If either the customer-managed status or the Amazon Web Services Amazon SES-managed
     * status is
     *        DISABLED, the aggregate status will be DISABLED and the entity will not be allowed to send emails. When the
     *        customer-managed status is set to REINSTATED, the entity can continue sending even if there are active
     * reputation
     *        findings, provided the Amazon Web Services Amazon SES-managed status also permits sending. The entity can only
     * send
     *        emails when both statuses permit sending.
     * @param ?RecommendationImpact $reputationImpact The reputation impact level for this entity, representing the highest
     *        impact reputation finding currently active. Reputation findings can be retrieved using the ListRecommendations
     *        operation.
     */
    public function __construct(
        public readonly ?string $reputationEntityReference = null,
        ReputationEntityType|string|null $reputationEntityType = null,
        public readonly ?string $reputationManagementPolicy = null,
        public readonly ?StatusRecord $customerManagedStatus = null,
        public readonly ?StatusRecord $awsSesManagedStatus = null,
        SendingStatus|string|null $sendingStatusAggregate = null,
        RecommendationImpact|string|null $reputationImpact = null
    ) {
        $this->reputationEntityType = $reputationEntityType === null || $reputationEntityType instanceof ReputationEntityType ? $reputationEntityType : ReputationEntityType::fromValue($reputationEntityType);
        $this->sendingStatusAggregate = $sendingStatusAggregate === null || $sendingStatusAggregate instanceof SendingStatus ? $sendingStatusAggregate : SendingStatus::fromValue($sendingStatusAggregate);
        $this->reputationImpact = $reputationImpact === null || $reputationImpact instanceof RecommendationImpact ? $reputationImpact : RecommendationImpact::fromValue($reputationImpact);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::reputationEntity();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REPUTATION_ENTITY_REFERENCE = $m[0];
        self::$SCHEMA_REPUTATION_ENTITY_TYPE = $m[1];
        self::$SCHEMA_REPUTATION_MANAGEMENT_POLICY = $m[2];
        self::$SCHEMA_CUSTOMER_MANAGED_STATUS = $m[3];
        self::$SCHEMA_AWS_SES_MANAGED_STATUS = $m[4];
        self::$SCHEMA_SENDING_STATUS_AGGREGATE = $m[5];
        self::$SCHEMA_REPUTATION_IMPACT = $m[6];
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
        if (isset($this->reputationEntityReference)) {
            $serializer->serializeString(self::$SCHEMA_REPUTATION_ENTITY_REFERENCE, $this->reputationEntityReference, 0);
        }
        if (isset($this->reputationEntityType)) {
            $serializer->serializeString(self::$SCHEMA_REPUTATION_ENTITY_TYPE, $this->reputationEntityType->value, 1);
        }
        if (isset($this->reputationManagementPolicy)) {
            $serializer->serializeString(self::$SCHEMA_REPUTATION_MANAGEMENT_POLICY, $this->reputationManagementPolicy, 2);
        }
        if (isset($this->customerManagedStatus)) {
            $serializer->serializeStruct(self::$SCHEMA_CUSTOMER_MANAGED_STATUS, $this->customerManagedStatus, 3);
        }
        if (isset($this->awsSesManagedStatus)) {
            $serializer->serializeStruct(self::$SCHEMA_AWS_SES_MANAGED_STATUS, $this->awsSesManagedStatus, 4);
        }
        if (isset($this->sendingStatusAggregate)) {
            $serializer->serializeString(self::$SCHEMA_SENDING_STATUS_AGGREGATE, $this->sendingStatusAggregate->value, 5);
        }
        if (isset($this->reputationImpact)) {
            $serializer->serializeString(self::$SCHEMA_REPUTATION_IMPACT, $this->reputationImpact->value, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->reputationEntityReference,
            1 => $this->reputationEntityType,
            2 => $this->reputationManagementPolicy,
            3 => $this->customerManagedStatus,
            4 => $this->awsSesManagedStatus,
            5 => $this->sendingStatusAggregate,
            6 => $this->reputationImpact,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->reputationEntityReference,
            $this->reputationEntityType,
            $this->reputationManagementPolicy,
            $this->customerManagedStatus,
            $this->awsSesManagedStatus,
            $this->sendingStatusAggregate,
            $this->reputationImpact
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
