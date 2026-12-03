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
 * An object that contains information about the suppression list preferences for your account or for a specific tenant.
 */
final class SuppressionOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#SuppressionOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUPPRESSED_REASONS;
    private static Schema $SCHEMA_SUPPRESSION_SCOPE;
    private static Schema $SCHEMA_VALIDATION_OPTIONS;

    public readonly ?SuppressionListScope $suppressionScope;

    /**
     * @param list<\Aws\Services\Sesv2\Shape\SuppressionListReason>|null $suppressedReasons
     * @param ?SuppressionListScope $suppressionScope The suppression scope for the configuration set. This overrides the
     *        tenant or account suppression scope for emails sent using this configuration set. Can be one of the following:
     * TENANT
     *        – Use the tenant's suppression list. ACCOUNT – Use the account-level suppression list.
     */
    public function __construct(
        public readonly ?array $suppressedReasons = null,
        SuppressionListScope|string|null $suppressionScope = null,
        public readonly ?SuppressionValidationOptions $validationOptions = null
    ) {
        $this->suppressionScope = $suppressionScope === null || $suppressionScope instanceof SuppressionListScope ? $suppressionScope : SuppressionListScope::fromValue($suppressionScope);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::suppressionOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUPPRESSED_REASONS = $m[0];
        self::$SCHEMA_SUPPRESSION_SCOPE = $m[1];
        self::$SCHEMA_VALIDATION_OPTIONS = $m[2];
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
        if (isset($this->suppressedReasons)) {
            $serializer->serializeList(self::$SCHEMA_SUPPRESSED_REASONS, $this->suppressedReasons, 0);
        }
        if (isset($this->suppressionScope)) {
            $serializer->serializeString(self::$SCHEMA_SUPPRESSION_SCOPE, $this->suppressionScope->value, 1);
        }
        if (isset($this->validationOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_VALIDATION_OPTIONS, $this->validationOptions, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->suppressedReasons,
            1 => $this->suppressionScope,
            2 => $this->validationOptions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->suppressedReasons,
            $this->suppressionScope,
            $this->validationOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
