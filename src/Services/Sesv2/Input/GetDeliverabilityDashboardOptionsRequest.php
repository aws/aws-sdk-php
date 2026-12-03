<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Retrieve information about the status of the Deliverability dashboard for your Amazon Web Services account. When the
 * Deliverability dashboard is enabled, you gain access to reputation, deliverability, and other metrics for your
 * domains. You also gain the ability to perform predictive inbox placement tests. When you use the Deliverability
 * dashboard, you pay a monthly subscription charge, in addition to any other fees that you accrue by using Amazon SES
 * and other Amazon Web Services services. For more information about the features and cost of a Deliverability
 * dashboard subscription, see Amazon Pinpoint Pricing.
 */
final class GetDeliverabilityDashboardOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#GetDeliverabilityDashboardOptionsRequest';

    private static Schema $SCHEMA;

    public function __construct() {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return self::$SCHEMA ??= Schemas::getDeliverabilityDashboardOptionsRequest();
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
    public function serializeMembers(ShapeSerializerInterface $serializer): void {}

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            default => null,
        };
    }

}
