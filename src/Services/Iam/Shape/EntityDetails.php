<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * An object that contains details about when the IAM entities (users or roles) were last used in an attempt to access
 * the specified Amazon Web Services service. This data type is a response element in the
 * GetServiceLastAccessedDetailsWithEntities operation.
 */
final class EntityDetails implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#EntityDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENTITY_INFO;
    private static Schema $SCHEMA_LAST_AUTHENTICATED;

    /**
     * @param ?EntityInfo $entityInfo The EntityInfo object that contains details about the entity (user or role).
     * @param ?float $lastAuthenticated The date and time, in ISO 8601 date-time format, when the authenticated entity last
     *        attempted to access Amazon Web Services. Amazon Web Services does not report unauthenticated requests. This
     * field is
     *        null if no IAM entities attempted to access the service within the tracking period.
     */
    public function __construct(
        public readonly ?EntityInfo $entityInfo = null,
        public readonly ?float $lastAuthenticated = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::entityDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENTITY_INFO = $m[0];
        self::$SCHEMA_LAST_AUTHENTICATED = $m[1];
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
        if (isset($this->entityInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_ENTITY_INFO, $this->entityInfo, 0);
        }
        if (isset($this->lastAuthenticated)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_AUTHENTICATED, $this->lastAuthenticated, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->entityInfo,
            1 => $this->lastAuthenticated,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->entityInfo,
            $this->lastAuthenticated
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
