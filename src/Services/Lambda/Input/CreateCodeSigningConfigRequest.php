<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\AllowedPublishers;
use Aws\Services\Lambda\Shape\CodeSigningPolicies;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateCodeSigningConfigRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#CreateCodeSigningConfigRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ALLOWED_PUBLISHERS;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_CODE_SIGNING_POLICIES;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?AllowedPublishers $allowedPublishers Signing profiles for this code signing configuration.
     * @param ?string $description Descriptive name for this code signing configuration.
     * @param ?CodeSigningPolicies $codeSigningPolicies The code signing policies define the actions to take if the
     *        validation checks fail.
     * @param array<string, string>|null $tags
     */
    public function __construct(
        public readonly ?AllowedPublishers $allowedPublishers = null,
        public readonly ?string $description = null,
        public readonly ?CodeSigningPolicies $codeSigningPolicies = null,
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
        $s = Schemas::createCodeSigningConfigRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ALLOWED_PUBLISHERS = $m[0];
        self::$SCHEMA_DESCRIPTION = $m[1];
        self::$SCHEMA_CODE_SIGNING_POLICIES = $m[2];
        self::$SCHEMA_TAGS = $m[3];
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
        if (isset($this->allowedPublishers)) {
            $serializer->serializeStruct(self::$SCHEMA_ALLOWED_PUBLISHERS, $this->allowedPublishers, 0);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 1);
        }
        if (isset($this->codeSigningPolicies)) {
            $serializer->serializeStruct(self::$SCHEMA_CODE_SIGNING_POLICIES, $this->codeSigningPolicies, 2);
        }
        if (isset($this->tags)) {
            $serializer->serializeMap(self::$SCHEMA_TAGS, $this->tags, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->allowedPublishers,
            1 => $this->description,
            2 => $this->codeSigningPolicies,
            3 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->allowedPublishers,
            $this->description,
            $this->codeSigningPolicies,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
