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
 * Represents one level of an Organizations hierarchy—the organization root, an organizational unit (OU), or an
 * account—together with the service control policies (SCPs) that apply at that level. Each element in the list
 * represents one level of the hierarchy, ordered from the organization root down to the account. For more information
 * about SCPs, see Service control policies (SCPs) in the Organizations User Guide.
 */
final class OrderedOrganizationPolicyType implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#OrderedOrganizationPolicyType';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERVICE_CONTROL_POLICY_INPUT_LIST;

    /**
     * @param list<string>|null $serviceControlPolicyInputList
     */
    public function __construct(
        public readonly ?array $serviceControlPolicyInputList = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::orderedOrganizationPolicyType();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERVICE_CONTROL_POLICY_INPUT_LIST = $m[0];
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
        if (isset($this->serviceControlPolicyInputList)) {
            $serializer->serializeList(self::$SCHEMA_SERVICE_CONTROL_POLICY_INPUT_LIST, $this->serviceControlPolicyInputList, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serviceControlPolicyInputList,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->serviceControlPolicyInputList
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
