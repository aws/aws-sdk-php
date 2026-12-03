<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * The delivery attributes that apply to your Amazon SES account in the current Amazon Web Services Region.
 */
final class DeliveryAttributes implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#DeliveryAttributes';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SHARED_POOL_DELIVERY_MODE;

    public readonly ?AccountSharedPoolDeliveryMode $sharedPoolDeliveryMode;

    /**
     * @param ?AccountSharedPoolDeliveryMode $sharedPoolDeliveryMode The shared pool delivery mode for your Amazon SES
     *        account in the current Amazon Web Services Region. This mode applies to email that you send from shared IP
     * addresses.
     *        Can be one of the following: GLOBAL – Amazon SES delivers from your sending Region first and, when it
     * improves your
     *        deliverability, also uses Amazon SES shared IP addresses with established sending history in other Amazon Web
     *        Services Regions within the same Amazon Web Services partition. REGIONAL – Amazon SES delivers your email
     * only from
     *        shared IP addresses in your sending Region. Accounts that start sending in a Region on or after the launch of
     * Global
     *        Shared Delivery use GLOBAL in that Region.
     */
    public function __construct(
        AccountSharedPoolDeliveryMode|string|null $sharedPoolDeliveryMode = null
    ) {
        $this->sharedPoolDeliveryMode = $sharedPoolDeliveryMode === null || $sharedPoolDeliveryMode instanceof AccountSharedPoolDeliveryMode ? $sharedPoolDeliveryMode : AccountSharedPoolDeliveryMode::fromValue($sharedPoolDeliveryMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deliveryAttributes();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SHARED_POOL_DELIVERY_MODE = $m[0];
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
        if (isset($this->sharedPoolDeliveryMode)) {
            $serializer->serializeString(self::$SCHEMA_SHARED_POOL_DELIVERY_MODE, $this->sharedPoolDeliveryMode->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sharedPoolDeliveryMode,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sharedPoolDeliveryMode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
