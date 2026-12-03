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
 * Contains information about the permissions being delegated in a delegation request.
 */
final class DelegationPermission implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#DelegationPermission';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POLICY_TEMPLATE_ARN;
    private static Schema $SCHEMA_PARAMETERS;

    /**
     * @param ?string $policyTemplateArn This ARN maps to a pre-registered policy content for this partner. See the partner
     *        onboarding documentation to understand how to create a delegation template.
     * @param list<\Aws\Services\Iam\Shape\PolicyParameter>|null $parameters
     */
    public function __construct(
        public readonly ?string $policyTemplateArn = null,
        public readonly ?array $parameters = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::delegationPermission();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POLICY_TEMPLATE_ARN = $m[0];
        self::$SCHEMA_PARAMETERS = $m[1];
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
        if (isset($this->policyTemplateArn)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_TEMPLATE_ARN, $this->policyTemplateArn, 0);
        }
        if (isset($this->parameters)) {
            $serializer->serializeList(self::$SCHEMA_PARAMETERS, $this->parameters, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->policyTemplateArn,
            1 => $this->parameters,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->policyTemplateArn,
            $this->parameters
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
