<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\SuppressionListScope;
use Aws\Services\Sesv2\Shape\SuppressionValidationOptions;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A request to change the suppression list preferences for a specific configuration set.
 */
final class PutConfigurationSetSuppressionOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#PutConfigurationSetSuppressionOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONFIGURATION_SET_NAME;
    private static Schema $SCHEMA_SUPPRESSION_SCOPE;
    private static Schema $SCHEMA_SUPPRESSED_REASONS;
    private static Schema $SCHEMA_VALIDATION_OPTIONS;

    public readonly ?SuppressionListScope $suppressionScope;

    /**
     * @param ?string $configurationSetName The name of the configuration set to change the suppression list preferences
     *        for.
     * @param ?SuppressionListScope $suppressionScope The suppression scope for the configuration set. This overrides the
     *        tenant or account suppression scope for emails sent using this configuration set. Can be one of the following:
     * TENANT
     *        – Use the tenant's suppression list. ACCOUNT – Use the account-level suppression list.
     * @param list<\Aws\Services\Sesv2\Shape\SuppressionListReason>|null $suppressedReasons
     * @param ?SuppressionValidationOptions $validationOptions An object that contains information about the email address
     *        suppression preferences for the configuration set in the current Amazon Web Services Region.
     */
    public function __construct(
        public readonly ?string $configurationSetName = null,
        SuppressionListScope|string|null $suppressionScope = null,
        public readonly ?array $suppressedReasons = null,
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
        $s = Schemas::putConfigurationSetSuppressionOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONFIGURATION_SET_NAME = $m[0];
        self::$SCHEMA_SUPPRESSION_SCOPE = $m[1];
        self::$SCHEMA_SUPPRESSED_REASONS = $m[2];
        self::$SCHEMA_VALIDATION_OPTIONS = $m[3];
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
        if (isset($this->suppressionScope)) {
            $serializer->serializeString(self::$SCHEMA_SUPPRESSION_SCOPE, $this->suppressionScope->value, 1);
        }
        if (isset($this->suppressedReasons)) {
            $serializer->serializeList(self::$SCHEMA_SUPPRESSED_REASONS, $this->suppressedReasons, 2);
        }
        if (isset($this->validationOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_VALIDATION_OPTIONS, $this->validationOptions, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->configurationSetName,
            1 => $this->suppressionScope,
            2 => $this->suppressedReasons,
            3 => $this->validationOptions,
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
            $this->suppressionScope,
            $this->suppressedReasons,
            $this->validationOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
