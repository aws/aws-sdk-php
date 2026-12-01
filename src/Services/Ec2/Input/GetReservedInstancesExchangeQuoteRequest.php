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

/**
 * Contains the parameters for GetReservedInstanceExchangeQuote.
 */
final class GetReservedInstancesExchangeQuoteRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetReservedInstancesExchangeQuoteRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESERVED_INSTANCE_IDS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_TARGET_CONFIGURATIONS;

    /**
     * @param list<string>|null $reservedInstanceIds
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\TargetConfigurationRequest>|null $targetConfigurations
     */
    public function __construct(
        public readonly ?array $reservedInstanceIds = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $targetConfigurations = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getReservedInstancesExchangeQuoteRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESERVED_INSTANCE_IDS = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_TARGET_CONFIGURATIONS = $m[2];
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
        if (isset($this->reservedInstanceIds)) {
            $serializer->serializeList(self::$SCHEMA_RESERVED_INSTANCE_IDS, $this->reservedInstanceIds, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->targetConfigurations)) {
            $serializer->serializeList(self::$SCHEMA_TARGET_CONFIGURATIONS, $this->targetConfigurations, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->reservedInstanceIds,
            1 => $this->dryRun,
            2 => $this->targetConfigurations,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->reservedInstanceIds,
            $this->dryRun,
            $this->targetConfigurations
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
