<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes a payer responsibility setting for a VPC endpoint.
 */
final class PayerResponsibilityEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PayerResponsibilityEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SCOPE;
    private static Schema $SCHEMA_PAYER_RESPONSIBILITY_TYPE;

    public readonly ?PayerResponsibilityScope $scope;
    public readonly ?PayerResponsibilityType $payerResponsibilityType;

    /**
     * @param ?PayerResponsibilityScope $scope The scope of usage/charges.
     * @param ?PayerResponsibilityType $payerResponsibilityType The Amazon Web Services account to which the usage is
     *        charged.
     */
    public function __construct(
        PayerResponsibilityScope|string|null $scope = null,
        PayerResponsibilityType|string|null $payerResponsibilityType = null
    ) {
        $this->scope = $scope === null || $scope instanceof PayerResponsibilityScope ? $scope : PayerResponsibilityScope::fromValue($scope);
        $this->payerResponsibilityType = $payerResponsibilityType === null || $payerResponsibilityType instanceof PayerResponsibilityType ? $payerResponsibilityType : PayerResponsibilityType::fromValue($payerResponsibilityType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::payerResponsibilityEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SCOPE = $m[0];
        self::$SCHEMA_PAYER_RESPONSIBILITY_TYPE = $m[1];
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
        if (isset($this->scope)) {
            $serializer->serializeString(self::$SCHEMA_SCOPE, $this->scope->value, 0);
        }
        if (isset($this->payerResponsibilityType)) {
            $serializer->serializeString(self::$SCHEMA_PAYER_RESPONSIBILITY_TYPE, $this->payerResponsibilityType->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->scope,
            1 => $this->payerResponsibilityType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->scope,
            $this->payerResponsibilityType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
