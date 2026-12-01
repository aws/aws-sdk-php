<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class ModifyVpcEndpointPayerResponsibilityResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVpcEndpointPayerResponsibilityResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VPC_ENDPOINT_ID;
    private static Schema $SCHEMA_PAYER_RESPONSIBILITIES;

    /**
     * @param ?string $vpcEndpointId The ID of the VPC endpoint.
     * @param list<\Aws\Services\Ec2\Shape\PayerResponsibilityEntry>|null $payerResponsibilities
     */
    public function __construct(
        public readonly ?string $vpcEndpointId = null,
        public readonly ?array $payerResponsibilities = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyVpcEndpointPayerResponsibilityResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VPC_ENDPOINT_ID = $m[0];
        self::$SCHEMA_PAYER_RESPONSIBILITIES = $m[1];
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
        if (isset($this->vpcEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ENDPOINT_ID, $this->vpcEndpointId, 0);
        }
        if (isset($this->payerResponsibilities)) {
            $serializer->serializeList(self::$SCHEMA_PAYER_RESPONSIBILITIES, $this->payerResponsibilities, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vpcEndpointId,
            1 => $this->payerResponsibilities,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->vpcEndpointId,
            $this->payerResponsibilities
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
