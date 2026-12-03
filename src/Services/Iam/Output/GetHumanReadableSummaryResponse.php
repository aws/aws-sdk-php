<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Output;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\summaryStateType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetHumanReadableSummaryResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GetHumanReadableSummaryResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUMMARY_CONTENT;
    private static Schema $SCHEMA_LOCALE;
    private static Schema $SCHEMA_SUMMARY_STATE;

    public readonly ?summaryStateType $summaryState;

    /**
     * @param ?string $summaryContent Summary content in the specified locale. Summary content is non-empty only if the
     *        SummaryState is AVAILABLE.
     * @param ?string $locale The locale that this response was generated for. This maps to the input locale.
     * @param ?summaryStateType $summaryState State of summary generation. This generation process is asynchronous and this
     *        attribute indicates the state of the generation process.
     */
    public function __construct(
        public readonly ?string $summaryContent = null,
        public readonly ?string $locale = null,
        summaryStateType|string|null $summaryState = null
    ) {
        $this->summaryState = $summaryState === null || $summaryState instanceof summaryStateType ? $summaryState : summaryStateType::fromValue($summaryState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getHumanReadableSummaryResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUMMARY_CONTENT = $m[0];
        self::$SCHEMA_LOCALE = $m[1];
        self::$SCHEMA_SUMMARY_STATE = $m[2];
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
        if (isset($this->summaryContent)) {
            $serializer->serializeString(self::$SCHEMA_SUMMARY_CONTENT, $this->summaryContent, 0);
        }
        if (isset($this->locale)) {
            $serializer->serializeString(self::$SCHEMA_LOCALE, $this->locale, 1);
        }
        if (isset($this->summaryState)) {
            $serializer->serializeString(self::$SCHEMA_SUMMARY_STATE, $this->summaryState->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->summaryContent,
            1 => $this->locale,
            2 => $this->summaryState,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->summaryContent,
            $this->locale,
            $this->summaryState
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
