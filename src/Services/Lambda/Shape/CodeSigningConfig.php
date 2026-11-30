<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Details about a Code signing configuration.
 */
final class CodeSigningConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#CodeSigningConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CODE_SIGNING_CONFIG_ID;
    private static Schema $SCHEMA_CODE_SIGNING_CONFIG_ARN;
    private static Schema $SCHEMA_ALLOWED_PUBLISHERS;
    private static Schema $SCHEMA_CODE_SIGNING_POLICIES;
    private static Schema $SCHEMA_LAST_MODIFIED;
    private static Schema $SCHEMA_DESCRIPTION;

    /**
     * @param ?string $codeSigningConfigId Unique identifer for the Code signing configuration.
     * @param ?string $codeSigningConfigArn The Amazon Resource Name (ARN) of the Code signing configuration.
     * @param ?AllowedPublishers $allowedPublishers List of allowed publishers.
     * @param ?CodeSigningPolicies $codeSigningPolicies The code signing policy controls the validation failure action for
     *        signature mismatch or expiry.
     * @param ?string $lastModified The date and time that the Code signing configuration was last modified, in ISO-8601
     *        format (YYYY-MM-DDThh:mm:ss.sTZD).
     * @param ?string $description Code signing configuration description.
     */
    public function __construct(
        public readonly ?string $codeSigningConfigId = null,
        public readonly ?string $codeSigningConfigArn = null,
        public readonly ?AllowedPublishers $allowedPublishers = null,
        public readonly ?CodeSigningPolicies $codeSigningPolicies = null,
        public readonly ?string $lastModified = null,
        public readonly ?string $description = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::codeSigningConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CODE_SIGNING_CONFIG_ID = $m[0];
        self::$SCHEMA_CODE_SIGNING_CONFIG_ARN = $m[1];
        self::$SCHEMA_ALLOWED_PUBLISHERS = $m[2];
        self::$SCHEMA_CODE_SIGNING_POLICIES = $m[3];
        self::$SCHEMA_LAST_MODIFIED = $m[4];
        self::$SCHEMA_DESCRIPTION = $m[5];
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
        if (isset($this->codeSigningConfigId)) {
            $serializer->serializeString(self::$SCHEMA_CODE_SIGNING_CONFIG_ID, $this->codeSigningConfigId, 0);
        }
        if (isset($this->codeSigningConfigArn)) {
            $serializer->serializeString(self::$SCHEMA_CODE_SIGNING_CONFIG_ARN, $this->codeSigningConfigArn, 1);
        }
        if (isset($this->allowedPublishers)) {
            $serializer->serializeStruct(self::$SCHEMA_ALLOWED_PUBLISHERS, $this->allowedPublishers, 2);
        }
        if (isset($this->codeSigningPolicies)) {
            $serializer->serializeStruct(self::$SCHEMA_CODE_SIGNING_POLICIES, $this->codeSigningPolicies, 3);
        }
        if (isset($this->lastModified)) {
            $serializer->serializeString(self::$SCHEMA_LAST_MODIFIED, $this->lastModified, 4);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->codeSigningConfigId,
            1 => $this->codeSigningConfigArn,
            2 => $this->allowedPublishers,
            3 => $this->codeSigningPolicies,
            4 => $this->lastModified,
            5 => $this->description,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->codeSigningConfigId,
            $this->codeSigningConfigArn,
            $this->allowedPublishers,
            $this->codeSigningPolicies,
            $this->lastModified,
            $this->description
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
