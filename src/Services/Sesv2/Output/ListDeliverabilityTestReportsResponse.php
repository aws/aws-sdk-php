<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Output;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * A list of the predictive inbox placement test reports that are available for your account, regardless of whether or
 * not those tests are complete.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class ListDeliverabilityTestReportsResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ListDeliverabilityTestReportsResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DELIVERABILITY_TEST_REPORTS;
    private static Schema $SCHEMA_NEXT_TOKEN;

    /**
     * @param list<\Aws\Services\Sesv2\Shape\DeliverabilityTestReport>|null $deliverabilityTestReports
     * @param ?string $nextToken A token that indicates that there are additional predictive inbox placement tests to list.
     *        To view additional predictive inbox placement tests, issue another request to ListDeliverabilityTestReports,
     * and pass
     *        this token in the NextToken parameter.
     */
    public function __construct(
        public readonly ?array $deliverabilityTestReports = null,
        public readonly ?string $nextToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listDeliverabilityTestReportsResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DELIVERABILITY_TEST_REPORTS = $m[0];
        self::$SCHEMA_NEXT_TOKEN = $m[1];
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
        if (isset($this->deliverabilityTestReports)) {
            $serializer->serializeList(self::$SCHEMA_DELIVERABILITY_TEST_REPORTS, $this->deliverabilityTestReports, 0);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->deliverabilityTestReports,
            1 => $this->nextToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->deliverabilityTestReports,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
