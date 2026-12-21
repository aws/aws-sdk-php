<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

/**
 * <p>The reason a requested record set was skipped. The value can be one of the
            following:</p>
        
 * <ul>
            <li>
               <p>
                  <code>EXISTING_RECORD</code> – The name already holds a
 * record,
                which Amazon SES keeps.</p>
            </li>
            <li>
               <p>
           
 * <code>CONFLICT</code> – Amazon SES can't include this record set.
                Check the conditions documented
 * for the requested record set. Correct the
                conflicting configuration or resolve the DNS lookup
 * problem, then try again.</p>
            </li>
            <li>
               <p>
                 
 * <code>NOT_CONFIGURED</code> – The identity has nothing to publish
                for this set, for example when it
 * has no custom MAIL FROM domain.</p>
            </li>
            <li>
               <p>
                 
 * <code>EXTERNAL_KEY</code> – The identity doesn't use Easy DKIM
                for signing, and you manage its DKIM
 * records yourself.</p>
            </li>
         </ul>
 */
final class DnsSetupSkipReason implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#DnsSetupSkipReason';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function existingRecord(): self
    {
        return self::$known['EXISTING_RECORD'] ??= new self('EXISTING_RECORD');
    }

    public static function conflict(): self
    {
        return self::$known['CONFLICT'] ??= new self('CONFLICT');
    }

    public static function notConfigured(): self
    {
        return self::$known['NOT_CONFIGURED'] ??= new self('NOT_CONFIGURED');
    }

    public static function externalKey(): self
    {
        return self::$known['EXTERNAL_KEY'] ??= new self('EXTERNAL_KEY');
    }

    /**
     * Create an instance from a string value.
     *
     * Known values are cached as singletons.
     * Unknown values create a fresh instance
     * for forward-compatibility with newer service versions.
     *
     * @param string $value
     * @return self
     */
    public static function fromValue(string $value): self
    {
        return match ($value) {
            'EXISTING_RECORD' => self::$known['EXISTING_RECORD'] ??= new self('EXISTING_RECORD'),
            'CONFLICT' => self::$known['CONFLICT'] ??= new self('CONFLICT'),
            'NOT_CONFIGURED' => self::$known['NOT_CONFIGURED'] ??= new self('NOT_CONFIGURED'),
            'EXTERNAL_KEY' => self::$known['EXTERNAL_KEY'] ??= new self('EXTERNAL_KEY'),
            default => new self($value),
        };
    }

    /**
     * Returns all known enum values.
     *
     * @return list<self>
     */
    public static function cases(): array
    {
        return [self::existingRecord(), self::conflict(), self::notConfigured(), self::externalKey()];
    }

    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return Schemas::dnsSetupSkipReason();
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
        $serializer->serializeString(self::schema(), $this->value, $idx);
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
