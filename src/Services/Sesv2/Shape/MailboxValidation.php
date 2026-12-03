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
 * Contains detailed validation information about an email address.
 */
final class MailboxValidation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#MailboxValidation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IS_VALID;
    private static Schema $SCHEMA_EVALUATIONS;

    /**
     * @param ?EmailAddressInsightsVerdict $isValid Overall validity assessment with a conﬁdence verdict.
     * @param ?EmailAddressInsightsMailboxEvaluations $evaluations Specific validation checks performed on the email
     *        address.
     */
    public function __construct(
        public readonly ?EmailAddressInsightsVerdict $isValid = null,
        public readonly ?EmailAddressInsightsMailboxEvaluations $evaluations = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::mailboxValidation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IS_VALID = $m[0];
        self::$SCHEMA_EVALUATIONS = $m[1];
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
        if (isset($this->isValid)) {
            $serializer->serializeStruct(self::$SCHEMA_IS_VALID, $this->isValid, 0);
        }
        if (isset($this->evaluations)) {
            $serializer->serializeStruct(self::$SCHEMA_EVALUATIONS, $this->evaluations, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->isValid,
            1 => $this->evaluations,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->isValid,
            $this->evaluations
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
