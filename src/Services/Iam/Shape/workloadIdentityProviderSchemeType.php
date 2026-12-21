<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

/**
 * <p>Contains the naming scheme of the identifiers minted under a workload identity
         provider.</p>
        
 * <ul>
            <li>
               <p>
                  <code>SPIFFE</code> – Renders the identifier in the form
 * defined by SPIFFE
               (Secure Production Identity Framework For Everyone), an open standard for workload
 
 * identity, rooted at the provider's <code>WorkloadIdentityDomain</code>.</p>
            </li>
            <li>
      
 * <p>
                  <code>NONE</code> – Renders the path alone, with neither the
                 
 * <code>spiffe://</code> prefix nor the domain.</p>
            </li>
         </ul>
 */
final class workloadIdentityProviderSchemeType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.iam#workloadIdentityProviderSchemeType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function none(): self
    {
        return self::$known['NONE'] ??= new self('NONE');
    }

    public static function spiffe(): self
    {
        return self::$known['SPIFFE'] ??= new self('SPIFFE');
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
            'NONE' => self::$known['NONE'] ??= new self('NONE'),
            'SPIFFE' => self::$known['SPIFFE'] ??= new self('SPIFFE'),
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
        return [self::none(), self::spiffe()];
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
        return Schemas::workloadIdentityProviderSchemeType();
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
