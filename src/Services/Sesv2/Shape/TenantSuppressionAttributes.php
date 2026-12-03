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
 * An object that contains the suppression list preferences for a tenant.
 */
final class TenantSuppressionAttributes implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#TenantSuppressionAttributes';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUPPRESSED_REASONS;
    private static Schema $SCHEMA_SUPPRESSION_SCOPE;

    public readonly ?SuppressionListScope $suppressionScope;

    /**
     * @param list<\Aws\Services\Sesv2\Shape\SuppressionListReason>|null $suppressedReasons
     * @param ?SuppressionListScope $suppressionScope The suppression scope for the tenant. Can be one of the following:
     *        TENANT – The tenant uses its own suppression list. ACCOUNT – The tenant uses the account-level suppression
     * list.
     *        If you don't specify a suppression scope, the tenant defaults to ACCOUNT scope and uses the account-level
     * suppression
     *        list.
     */
    public function __construct(
        public readonly ?array $suppressedReasons = null,
        SuppressionListScope|string|null $suppressionScope = null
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
        $s = Schemas::tenantSuppressionAttributes();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUPPRESSED_REASONS = $m[0];
        self::$SCHEMA_SUPPRESSION_SCOPE = $m[1];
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
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->suppressedReasons,
            1 => $this->suppressionScope,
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
            $this->suppressionScope
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
