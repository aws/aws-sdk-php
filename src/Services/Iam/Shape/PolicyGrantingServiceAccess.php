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
 * Contains details about the permissions policies that are attached to the specified identity (user, group, or role).
 * This data type is an element of the ListPoliciesGrantingServiceAccessEntry object.
 */
final class PolicyGrantingServiceAccess implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#PolicyGrantingServiceAccess';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POLICY_NAME;
    private static Schema $SCHEMA_POLICY_TYPE;
    private static Schema $SCHEMA_POLICY_ARN;
    private static Schema $SCHEMA_ENTITY_TYPE;
    private static Schema $SCHEMA_ENTITY_NAME;

    public readonly ?policyType $policyType;
    public readonly ?policyOwnerEntityType $entityType;

    /**
     * @param ?string $policyName The policy name.
     * @param ?policyType $policyType The policy type. For more information about these policy types, see Managed policies
     *        and inline policies in the IAM User Guide.
     * @param ?policyOwnerEntityType $entityType The type of entity (user or role) that used the policy to access the
     *        service to which the inline policy is attached. This field is null for managed policies. For more information
     * about
     *        these policy types, see Managed policies and inline policies in the IAM User Guide.
     * @param ?string $entityName The name of the entity (user or role) to which the inline policy is attached. This field
     *        is null for managed policies. For more information about these policy types, see Managed policies and inline
     * policies
     *        in the IAM User Guide.
     */
    public function __construct(
        public readonly ?string $policyName = null,
        policyType|string|null $policyType = null,
        public readonly ?string $policyArn = null,
        policyOwnerEntityType|string|null $entityType = null,
        public readonly ?string $entityName = null
    ) {
        $this->policyType = $policyType === null || $policyType instanceof policyType ? $policyType : policyType::fromValue($policyType);
        $this->entityType = $entityType === null || $entityType instanceof policyOwnerEntityType ? $entityType : policyOwnerEntityType::fromValue($entityType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::policyGrantingServiceAccess();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POLICY_NAME = $m[0];
        self::$SCHEMA_POLICY_TYPE = $m[1];
        self::$SCHEMA_POLICY_ARN = $m[2];
        self::$SCHEMA_ENTITY_TYPE = $m[3];
        self::$SCHEMA_ENTITY_NAME = $m[4];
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
        if (isset($this->policyName)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_NAME, $this->policyName, 0);
        }
        if (isset($this->policyType)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_TYPE, $this->policyType->value, 1);
        }
        if (isset($this->policyArn)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_ARN, $this->policyArn, 2);
        }
        if (isset($this->entityType)) {
            $serializer->serializeString(self::$SCHEMA_ENTITY_TYPE, $this->entityType->value, 3);
        }
        if (isset($this->entityName)) {
            $serializer->serializeString(self::$SCHEMA_ENTITY_NAME, $this->entityName, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->policyName,
            1 => $this->policyType,
            2 => $this->policyArn,
            3 => $this->entityType,
            4 => $this->entityName,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->policyName,
            $this->policyType,
            $this->policyArn,
            $this->entityType,
            $this->entityName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
