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

final class DeleteContactRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#DeleteContactRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONTACT_LIST_NAME;
    private static Schema $SCHEMA_EMAIL_ADDRESS;

    /**
     * @param ?string $contactListName The name of the contact list from which the contact should be removed.
     * @param ?string $emailAddress The contact's email address.
     */
    public function __construct(
        public readonly ?string $contactListName = null,
        public readonly ?string $emailAddress = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deleteContactRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONTACT_LIST_NAME = $m[0];
        self::$SCHEMA_EMAIL_ADDRESS = $m[1];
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
        if (isset($this->contactListName)) {
            $serializer->serializeString(self::$SCHEMA_CONTACT_LIST_NAME, $this->contactListName, 0);
        }
        if (isset($this->emailAddress)) {
            $serializer->serializeString(self::$SCHEMA_EMAIL_ADDRESS, $this->emailAddress, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->contactListName,
            1 => $this->emailAddress,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->contactListName,
            $this->emailAddress
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
