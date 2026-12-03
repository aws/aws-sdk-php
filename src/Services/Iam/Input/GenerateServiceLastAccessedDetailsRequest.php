<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\AccessAdvisorUsageGranularityType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class GenerateServiceLastAccessedDetailsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GenerateServiceLastAccessedDetailsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ARN;
    private static Schema $SCHEMA_GRANULARITY;

    public readonly ?AccessAdvisorUsageGranularityType $granularity;

    /**
     * @param ?string $arn The ARN of the IAM resource (user, group, role, or managed policy) used to generate information
     *        about when the resource was last used in an attempt to access an Amazon Web Services service.
     * @param ?AccessAdvisorUsageGranularityType $granularity The level of detail that you want to generate. You can specify
     *        whether you want to generate information about the last attempt to access services or actions. If you specify
     *        service-level granularity, this operation generates only service data. If you specify action-level
     * granularity, it
     *        generates service and action data. If you don't include this optional parameter, the operation generates
     * service
     *        data.
     */
    public function __construct(
        public readonly ?string $arn = null,
        AccessAdvisorUsageGranularityType|string|null $granularity = null
    ) {
        $this->granularity = $granularity === null || $granularity instanceof AccessAdvisorUsageGranularityType ? $granularity : AccessAdvisorUsageGranularityType::fromValue($granularity);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::generateServiceLastAccessedDetailsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ARN = $m[0];
        self::$SCHEMA_GRANULARITY = $m[1];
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
        if (isset($this->arn)) {
            $serializer->serializeString(self::$SCHEMA_ARN, $this->arn, 0);
        }
        if (isset($this->granularity)) {
            $serializer->serializeString(self::$SCHEMA_GRANULARITY, $this->granularity->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->arn,
            1 => $this->granularity,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->arn,
            $this->granularity
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
