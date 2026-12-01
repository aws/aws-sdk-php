<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

/**
 * <p>Indicates whether the authorization policy for a Client VPN endpoint is evaluated in shadow mode. Possible values
 * include:</p>
         <ul>
            <li>
               <p>
                  <code>enabled</code> - The
 * authorization policy is evaluated and the results are logged, but access is not enforced.</p>
            </li>
     
 * <li>
               <p>
                  <code>disabled</code> - The authorization policy is enforced.</p>
         
 * </li>
         </ul>
 */
final class ClientVpnAuthorizationPolicyShadowMode implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#ClientVpnAuthorizationPolicyShadowMode';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function enabled(): self
    {
        return self::$known['enabled'] ??= new self('enabled');
    }

    public static function disabled(): self
    {
        return self::$known['disabled'] ??= new self('disabled');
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
            'enabled' => self::$known['enabled'] ??= new self('enabled'),
            'disabled' => self::$known['disabled'] ??= new self('disabled'),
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
        return [self::enabled(), self::disabled()];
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
        return Schemas::clientVpnAuthorizationPolicyShadowMode();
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
