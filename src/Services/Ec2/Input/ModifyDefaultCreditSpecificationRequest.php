<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\UnlimitedSupportedInstanceFamily;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyDefaultCreditSpecificationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyDefaultCreditSpecificationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_FAMILY;
    private static Schema $SCHEMA_CPU_CREDITS;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?UnlimitedSupportedInstanceFamily $instanceFamily;

    /**
     * @param ?UnlimitedSupportedInstanceFamily $instanceFamily The instance family.
     * @param ?string $cpuCredits The credit option for CPU usage of the instance family. Valid Values: standard | unlimited
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        UnlimitedSupportedInstanceFamily|string|null $instanceFamily = null,
        public readonly ?string $cpuCredits = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->instanceFamily = $instanceFamily === null || $instanceFamily instanceof UnlimitedSupportedInstanceFamily ? $instanceFamily : UnlimitedSupportedInstanceFamily::fromValue($instanceFamily);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyDefaultCreditSpecificationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_FAMILY = $m[0];
        self::$SCHEMA_CPU_CREDITS = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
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
        if (isset($this->instanceFamily)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_FAMILY, $this->instanceFamily->value, 0);
        }
        if (isset($this->cpuCredits)) {
            $serializer->serializeString(self::$SCHEMA_CPU_CREDITS, $this->cpuCredits, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceFamily,
            1 => $this->cpuCredits,
            2 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceFamily,
            $this->cpuCredits,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
