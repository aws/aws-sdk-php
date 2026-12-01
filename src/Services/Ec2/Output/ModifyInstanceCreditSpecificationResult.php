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
final class ModifyInstanceCreditSpecificationResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyInstanceCreditSpecificationResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUCCESSFUL_INSTANCE_CREDIT_SPECIFICATIONS;
    private static Schema $SCHEMA_UNSUCCESSFUL_INSTANCE_CREDIT_SPECIFICATIONS;

    /**
     * @param list<\Aws\Services\Ec2\Shape\SuccessfulInstanceCreditSpecificationItem>|null $successfulInstanceCreditSpecifications
     * @param list<\Aws\Services\Ec2\Shape\UnsuccessfulInstanceCreditSpecificationItem>|null $unsuccessfulInstanceCreditSpecifications
     */
    public function __construct(
        public readonly ?array $successfulInstanceCreditSpecifications = null,
        public readonly ?array $unsuccessfulInstanceCreditSpecifications = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyInstanceCreditSpecificationResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUCCESSFUL_INSTANCE_CREDIT_SPECIFICATIONS = $m[0];
        self::$SCHEMA_UNSUCCESSFUL_INSTANCE_CREDIT_SPECIFICATIONS = $m[1];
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
        if (isset($this->successfulInstanceCreditSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_SUCCESSFUL_INSTANCE_CREDIT_SPECIFICATIONS, $this->successfulInstanceCreditSpecifications, 0);
        }
        if (isset($this->unsuccessfulInstanceCreditSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_UNSUCCESSFUL_INSTANCE_CREDIT_SPECIFICATIONS, $this->unsuccessfulInstanceCreditSpecifications, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->successfulInstanceCreditSpecifications,
            1 => $this->unsuccessfulInstanceCreditSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->successfulInstanceCreditSpecifications,
            $this->unsuccessfulInstanceCreditSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
