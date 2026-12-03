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
 * An object that contains details about the action of suppression list.
 */
final class SuppressionListDestination implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#SuppressionListDestination';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUPPRESSION_LIST_IMPORT_ACTION;

    public readonly ?SuppressionListImportAction $suppressionListImportAction;

    /**
     * @param ?SuppressionListImportAction $suppressionListImportAction The type of action to perform on the address. The
     *        following are possible values: PUT: add the addresses to the suppression list. If the record already exists,
     * it will
     *        override it with the new value. DELETE: remove the addresses from the suppression list.
     */
    public function __construct(
        SuppressionListImportAction|string|null $suppressionListImportAction = null
    ) {
        $this->suppressionListImportAction = $suppressionListImportAction === null || $suppressionListImportAction instanceof SuppressionListImportAction ? $suppressionListImportAction : SuppressionListImportAction::fromValue($suppressionListImportAction);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::suppressionListDestination();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUPPRESSION_LIST_IMPORT_ACTION = $m[0];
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
        if (isset($this->suppressionListImportAction)) {
            $serializer->serializeString(self::$SCHEMA_SUPPRESSION_LIST_IMPORT_ACTION, $this->suppressionListImportAction->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->suppressionListImportAction,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->suppressionListImportAction
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
