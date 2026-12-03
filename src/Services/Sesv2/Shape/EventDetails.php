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
 * Contains a Bounce object if the event type is BOUNCE. Contains a Complaint object if the event type is COMPLAINT.
 */
final class EventDetails implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#EventDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_BOUNCE;
    private static Schema $SCHEMA_COMPLAINT;

    /**
     * @param ?Bounce $bounce Information about a Bounce event.
     * @param ?Complaint $complaint Information about a Complaint event.
     */
    public function __construct(
        public readonly ?Bounce $bounce = null,
        public readonly ?Complaint $complaint = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::eventDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_BOUNCE = $m[0];
        self::$SCHEMA_COMPLAINT = $m[1];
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
        if (isset($this->bounce)) {
            $serializer->serializeStruct(self::$SCHEMA_BOUNCE, $this->bounce, 0);
        }
        if (isset($this->complaint)) {
            $serializer->serializeStruct(self::$SCHEMA_COMPLAINT, $this->complaint, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->bounce,
            1 => $this->complaint,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->bounce,
            $this->complaint
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
