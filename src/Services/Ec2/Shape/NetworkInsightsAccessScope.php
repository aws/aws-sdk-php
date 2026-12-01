<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes a Network Access Scope.
 */
final class NetworkInsightsAccessScope implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#NetworkInsightsAccessScope';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ID;
    private static Schema $SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ARN;
    private static Schema $SCHEMA_CREATED_DATE;
    private static Schema $SCHEMA_UPDATED_DATE;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $networkInsightsAccessScopeId The ID of the Network Access Scope.
     * @param ?string $networkInsightsAccessScopeArn The Amazon Resource Name (ARN) of the Network Access Scope.
     * @param ?float $createdDate The creation date.
     * @param ?float $updatedDate The last updated date.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $networkInsightsAccessScopeId = null,
        public readonly ?string $networkInsightsAccessScopeArn = null,
        public readonly ?float $createdDate = null,
        public readonly ?float $updatedDate = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::networkInsightsAccessScope();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ID = $m[0];
        self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ARN = $m[1];
        self::$SCHEMA_CREATED_DATE = $m[2];
        self::$SCHEMA_UPDATED_DATE = $m[3];
        self::$SCHEMA_TAGS = $m[4];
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
        if (isset($this->networkInsightsAccessScopeId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ID, $this->networkInsightsAccessScopeId, 0);
        }
        if (isset($this->networkInsightsAccessScopeArn)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ARN, $this->networkInsightsAccessScopeArn, 1);
        }
        if (isset($this->createdDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATED_DATE, $this->createdDate, 2);
        }
        if (isset($this->updatedDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_UPDATED_DATE, $this->updatedDate, 3);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInsightsAccessScopeId,
            1 => $this->networkInsightsAccessScopeArn,
            2 => $this->createdDate,
            3 => $this->updatedDate,
            4 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkInsightsAccessScopeId,
            $this->networkInsightsAccessScopeArn,
            $this->createdDate,
            $this->updatedDate,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
