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
 * Contains individual validation checks performed on an email address.
 */
final class EmailAddressInsightsMailboxEvaluations implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#EmailAddressInsightsMailboxEvaluations';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_HAS_VALID_SYNTAX;
    private static Schema $SCHEMA_HAS_VALID_DNS_RECORDS;
    private static Schema $SCHEMA_MAILBOX_EXISTS;
    private static Schema $SCHEMA_IS_ROLE_ADDRESS;
    private static Schema $SCHEMA_IS_DISPOSABLE;
    private static Schema $SCHEMA_IS_RANDOM_INPUT;

    /**
     * @param ?EmailAddressInsightsVerdict $hasValidSyntax Checks that the email address follows proper RFC standards and
     *        contains valid characters in the correct format.
     * @param ?EmailAddressInsightsVerdict $hasValidDnsRecords Checks that the domain exists, has valid DNS records, and is
     *        conﬁgured to receive email.
     * @param ?EmailAddressInsightsVerdict $mailboxExists Checks that the mailbox exists and can receive messages without
     *        actually sending an email.
     * @param ?EmailAddressInsightsVerdict $isRoleAddress Identiﬁes role-based addresses (such as admin@, support@, or
     *        info@) that may have lower engagement rates.
     * @param ?EmailAddressInsightsVerdict $isDisposable Checks disposable or temporary email addresses that could
     *        negatively impact your sender reputation.
     * @param ?EmailAddressInsightsVerdict $isRandomInput Checks if the input appears to be random text.
     */
    public function __construct(
        public readonly ?EmailAddressInsightsVerdict $hasValidSyntax = null,
        public readonly ?EmailAddressInsightsVerdict $hasValidDnsRecords = null,
        public readonly ?EmailAddressInsightsVerdict $mailboxExists = null,
        public readonly ?EmailAddressInsightsVerdict $isRoleAddress = null,
        public readonly ?EmailAddressInsightsVerdict $isDisposable = null,
        public readonly ?EmailAddressInsightsVerdict $isRandomInput = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::emailAddressInsightsMailboxEvaluations();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_HAS_VALID_SYNTAX = $m[0];
        self::$SCHEMA_HAS_VALID_DNS_RECORDS = $m[1];
        self::$SCHEMA_MAILBOX_EXISTS = $m[2];
        self::$SCHEMA_IS_ROLE_ADDRESS = $m[3];
        self::$SCHEMA_IS_DISPOSABLE = $m[4];
        self::$SCHEMA_IS_RANDOM_INPUT = $m[5];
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
        if (isset($this->hasValidSyntax)) {
            $serializer->serializeStruct(self::$SCHEMA_HAS_VALID_SYNTAX, $this->hasValidSyntax, 0);
        }
        if (isset($this->hasValidDnsRecords)) {
            $serializer->serializeStruct(self::$SCHEMA_HAS_VALID_DNS_RECORDS, $this->hasValidDnsRecords, 1);
        }
        if (isset($this->mailboxExists)) {
            $serializer->serializeStruct(self::$SCHEMA_MAILBOX_EXISTS, $this->mailboxExists, 2);
        }
        if (isset($this->isRoleAddress)) {
            $serializer->serializeStruct(self::$SCHEMA_IS_ROLE_ADDRESS, $this->isRoleAddress, 3);
        }
        if (isset($this->isDisposable)) {
            $serializer->serializeStruct(self::$SCHEMA_IS_DISPOSABLE, $this->isDisposable, 4);
        }
        if (isset($this->isRandomInput)) {
            $serializer->serializeStruct(self::$SCHEMA_IS_RANDOM_INPUT, $this->isRandomInput, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->hasValidSyntax,
            1 => $this->hasValidDnsRecords,
            2 => $this->mailboxExists,
            3 => $this->isRoleAddress,
            4 => $this->isDisposable,
            5 => $this->isRandomInput,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->hasValidSyntax,
            $this->hasValidDnsRecords,
            $this->mailboxExists,
            $this->isRoleAddress,
            $this->isDisposable,
            $this->isRandomInput
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
