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
 * A request to delete an event destination from a configuration set.
 */
final class DeleteConfigurationSetEventDestinationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#DeleteConfigurationSetEventDestinationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONFIGURATION_SET_NAME;
    private static Schema $SCHEMA_EVENT_DESTINATION_NAME;

    /**
     * @param ?string $configurationSetName The name of the configuration set that contains the event destination to delete.
     * @param ?string $eventDestinationName The name of the event destination to delete.
     */
    public function __construct(
        public readonly ?string $configurationSetName = null,
        public readonly ?string $eventDestinationName = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deleteConfigurationSetEventDestinationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONFIGURATION_SET_NAME = $m[0];
        self::$SCHEMA_EVENT_DESTINATION_NAME = $m[1];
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
        if (isset($this->configurationSetName)) {
            $serializer->serializeString(self::$SCHEMA_CONFIGURATION_SET_NAME, $this->configurationSetName, 0);
        }
        if (isset($this->eventDestinationName)) {
            $serializer->serializeString(self::$SCHEMA_EVENT_DESTINATION_NAME, $this->eventDestinationName, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->configurationSetName,
            1 => $this->eventDestinationName,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->configurationSetName,
            $this->eventDestinationName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
