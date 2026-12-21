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
 * An object that contains details about the action of a contact list.
 */
final class ContactListDestination implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ContactListDestination';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONTACT_LIST_NAME;
    private static Schema $SCHEMA_CONTACT_LIST_IMPORT_ACTION;
    private static Schema $SCHEMA_EMAIL_ADDRESS_VALIDATION;

    public readonly ?ContactListImportAction $contactListImportAction;

    /**
     * @param ?string $contactListName The name of the contact list.
     * @param ?ContactListImportAction $contactListImportAction >The type of action to perform on the addresses. The
     *        following are the possible values: PUT: add the addresses to the contact list. If the record already exists,
     * it will
     *        override it with the new value. DELETE: remove the addresses from the contact list.
     * @param ?EmailAddressValidation $emailAddressValidation The email address validation options for the import job. Use
     *        these options to import only the contacts whose email addresses meet a confidence threshold. You can specify
     * these
     *        options only when ContactListImportAction is PUT. Otherwise, Amazon SES API v2 rejects the request with a
     *        BadRequestException.
     */
    public function __construct(
        public readonly ?string $contactListName = null,
        ContactListImportAction|string|null $contactListImportAction = null,
        public readonly ?EmailAddressValidation $emailAddressValidation = null
    ) {
        $this->contactListImportAction = $contactListImportAction === null || $contactListImportAction instanceof ContactListImportAction ? $contactListImportAction : ContactListImportAction::fromValue($contactListImportAction);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::contactListDestination();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONTACT_LIST_NAME = $m[0];
        self::$SCHEMA_CONTACT_LIST_IMPORT_ACTION = $m[1];
        self::$SCHEMA_EMAIL_ADDRESS_VALIDATION = $m[2];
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
        if (isset($this->contactListImportAction)) {
            $serializer->serializeString(self::$SCHEMA_CONTACT_LIST_IMPORT_ACTION, $this->contactListImportAction->value, 1);
        }
        if (isset($this->emailAddressValidation)) {
            $serializer->serializeStruct(self::$SCHEMA_EMAIL_ADDRESS_VALIDATION, $this->emailAddressValidation, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->contactListName,
            1 => $this->contactListImportAction,
            2 => $this->emailAddressValidation,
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
            $this->contactListImportAction,
            $this->emailAddressValidation
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
