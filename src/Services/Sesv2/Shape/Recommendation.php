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
 * A recommendation generated for your account.
 */
final class Recommendation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#Recommendation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESOURCE_ARN;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_CREATED_TIMESTAMP;
    private static Schema $SCHEMA_LAST_UPDATED_TIMESTAMP;
    private static Schema $SCHEMA_IMPACT;

    public readonly ?RecommendationType $type;
    public readonly ?RecommendationStatus $status;
    public readonly ?RecommendationImpact $impact;

    /**
     * @param ?string $resourceArn The resource affected by the recommendation, with values like
     *        arn:aws:ses:us-east-1:123456789012:identity/example.com.
     * @param ?RecommendationType $type The recommendation type, with values like DKIM, SPF, DMARC, BIMI, or COMPLAINT.
     * @param ?string $description The recommendation description / disambiguator - e.g. DKIM1 and DKIM2 are different
     *        recommendations about your DKIM setup.
     * @param ?RecommendationStatus $status The recommendation status, with values like OPEN or FIXED.
     * @param ?float $createdTimestamp The first time this issue was encountered and the recommendation was generated.
     * @param ?float $lastUpdatedTimestamp The last time the recommendation was updated.
     * @param ?RecommendationImpact $impact The recommendation impact, with values like HIGH or LOW.
     */
    public function __construct(
        public readonly ?string $resourceArn = null,
        RecommendationType|string|null $type = null,
        public readonly ?string $description = null,
        RecommendationStatus|string|null $status = null,
        public readonly ?float $createdTimestamp = null,
        public readonly ?float $lastUpdatedTimestamp = null,
        RecommendationImpact|string|null $impact = null
    ) {
        $this->type = $type === null || $type instanceof RecommendationType ? $type : RecommendationType::fromValue($type);
        $this->status = $status === null || $status instanceof RecommendationStatus ? $status : RecommendationStatus::fromValue($status);
        $this->impact = $impact === null || $impact instanceof RecommendationImpact ? $impact : RecommendationImpact::fromValue($impact);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::recommendation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESOURCE_ARN = $m[0];
        self::$SCHEMA_TYPE = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_STATUS = $m[3];
        self::$SCHEMA_CREATED_TIMESTAMP = $m[4];
        self::$SCHEMA_LAST_UPDATED_TIMESTAMP = $m[5];
        self::$SCHEMA_IMPACT = $m[6];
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
        if (isset($this->resourceArn)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ARN, $this->resourceArn, 0);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 3);
        }
        if (isset($this->createdTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATED_TIMESTAMP, $this->createdTimestamp, 4);
        }
        if (isset($this->lastUpdatedTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_UPDATED_TIMESTAMP, $this->lastUpdatedTimestamp, 5);
        }
        if (isset($this->impact)) {
            $serializer->serializeString(self::$SCHEMA_IMPACT, $this->impact->value, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->resourceArn,
            1 => $this->type,
            2 => $this->description,
            3 => $this->status,
            4 => $this->createdTimestamp,
            5 => $this->lastUpdatedTimestamp,
            6 => $this->impact,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->resourceArn,
            $this->type,
            $this->description,
            $this->status,
            $this->createdTimestamp,
            $this->lastUpdatedTimestamp,
            $this->impact
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
