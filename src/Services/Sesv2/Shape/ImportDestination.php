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
 * An object that contains details about the resource destination the import job is going to target.
 */
final class ImportDestination implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ImportDestination';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUPPRESSION_LIST_DESTINATION;
    private static Schema $SCHEMA_CONTACT_LIST_DESTINATION;

    /**
     * @param ?SuppressionListDestination $suppressionListDestination An object that contains the action of the import job
     *        towards suppression list.
     * @param ?ContactListDestination $contactListDestination An object that contains the action of the import job towards a
     *        contact list.
     */
    public function __construct(
        public readonly ?SuppressionListDestination $suppressionListDestination = null,
        public readonly ?ContactListDestination $contactListDestination = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::importDestination();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUPPRESSION_LIST_DESTINATION = $m[0];
        self::$SCHEMA_CONTACT_LIST_DESTINATION = $m[1];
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
        if (isset($this->suppressionListDestination)) {
            $serializer->serializeStruct(self::$SCHEMA_SUPPRESSION_LIST_DESTINATION, $this->suppressionListDestination, 0);
        }
        if (isset($this->contactListDestination)) {
            $serializer->serializeStruct(self::$SCHEMA_CONTACT_LIST_DESTINATION, $this->contactListDestination, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->suppressionListDestination,
            1 => $this->contactListDestination,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->suppressionListDestination,
            $this->contactListDestination
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
