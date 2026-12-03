<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Output;

use Aws\Services\Sns\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Response for Subscribe action.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class SubscribeResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#SubscribeResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUBSCRIPTION_ARN;

    /**
     * @param ?string $subscriptionArn The ARN of the subscription if it is confirmed, or the string "pending confirmation"
     *        if the subscription requires confirmation. However, if the API request parameter ReturnSubscriptionArn is
     * true, then
     *        the value is always the subscription ARN, even if the subscription requires confirmation.
     */
    public function __construct(
        public readonly ?string $subscriptionArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::subscribeResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUBSCRIPTION_ARN = $m[0];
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
        if (isset($this->subscriptionArn)) {
            $serializer->serializeString(self::$SCHEMA_SUBSCRIPTION_ARN, $this->subscriptionArn, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->subscriptionArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->subscriptionArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
