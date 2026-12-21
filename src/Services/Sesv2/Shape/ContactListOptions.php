<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ShapeType;
use Smithy\Core\Shape\UnionInterface;
use Smithy\Core\Shape\Utils\ArrayShapeSerializer;

/**
 * Specifies the contact list, and optionally the topic, that Amazon SES applies to emails that you send using a
 * configuration set. This is a union type, so you specify exactly one of its members. For each email that you send, the
 * SubscriptionManagement setting of the topic determines whether Amazon SES manages subscriptions for the email. While
 * a configuration set uses a contact list, a DeleteContactList request for that list fails with a BadRequestException.
 * While a configuration set uses a topic, an UpdateContactList request that removes that topic fails with a
 * BadRequestException. To release the list, set each configuration set that uses it to NoContactListOptions, or delete
 * the configuration set. To release the topic, set each configuration set that uses it to NoContactListOptions or to a
 * different topic, or delete the configuration set.
 */
abstract readonly class ContactListOptions implements UnionInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#ContactListOptions';

    abstract public function getMemberIndex(): int;

    abstract public function tag(): string;

    abstract public function value(): mixed;

    /**
     * Serialize the shape to the desired wire format.
     *
     * @return void
     */
    public function serialize(ShapeSerializerInterface $serializer, int $idx): void
    {
        $serializer->serializeUnion(self::schema(), $this, $idx);
    }

    /**
     * <p>Specifies that Amazon SES applies no contact list or topic to emails that you send using
            the
     * configuration set.</p>
     */
    public static function noContactListOptions(NoContactListOptions $value): self
    {
        return new ContactListOptionsNoContactListOptions($value);
    }

    /**
     * <p>The contact list, and optionally the topic, to apply to emails that you send using the
            configuration
     * set.</p>
     */
    public static function listManagementOptions(ConfigurationSetListManagementOptions $value): self
    {
        return new ContactListOptionsListManagementOptions($value);
    }

    /**
     * Create an unknown variant for forward-compatibility.
     */
    public static function unknown(string $tag, mixed $value): self
    {
        return new ContactListOptionsUnknown($tag, $value);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return Schemas::contactListOptions();
    }

    /**
     * Get the shape schema for this instance.
     */
    public function getSchema(): Schema
    {
        return self::schema();
    }


    /**
     * Create a union variant from a tag and value.
     *
     * @param string $tag The variant name
     * @param mixed $value The variant value
     * @return self
     */
    public static function create(string $tag, mixed $value): self
    {
        return match ($tag) {
            'NoContactListOptions' => new ContactListOptionsNoContactListOptions($value instanceof NoContactListOptions ? $value : ArrayShapeSerializer::fromArray(NoContactListOptions::class, $value)),
            'ListManagementOptions' => new ContactListOptionsListManagementOptions($value instanceof ConfigurationSetListManagementOptions ? $value : ArrayShapeSerializer::fromArray(ConfigurationSetListManagementOptions::class, $value)),
            default => new ContactListOptionsUnknown($tag, $value),
        };
    }

    /**
     * Create a known union variant from its schema member index.
     *
     * @param int $index The variant member index
     * @param mixed $value The variant value
     * @return self
     */
    public static function createByIndex(int $index, mixed $value): self
    {
        return match ($index) {
            0 => new ContactListOptionsNoContactListOptions($value instanceof NoContactListOptions ? $value : ArrayShapeSerializer::fromArray(NoContactListOptions::class, $value)),
            1 => new ContactListOptionsListManagementOptions($value instanceof ConfigurationSetListManagementOptions ? $value : ArrayShapeSerializer::fromArray(ConfigurationSetListManagementOptions::class, $value)),
            default => throw new \InvalidArgumentException('Unknown ContactListOptions variant index: ' . $index),
        };
    }
}
