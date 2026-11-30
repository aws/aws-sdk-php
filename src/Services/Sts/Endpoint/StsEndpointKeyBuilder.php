<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Endpoint;

/**
 * Generated cache-key builder for StsEndpointKeyBuilder.
 *
 * The returned closure matches resolver output,
 * but skips the reflective walk over the
 * ruleset's input-name list.
 *
 * @generated Do not edit.
 */
final class StsEndpointKeyBuilder
{
    private static ?\Closure $closure = null;

    /**
     * Return the memoized cache-key builder closure.
     *
     * @return \Closure(array<string, mixed>): string
     */
    public static function build(): \Closure
    {
        return self::$closure ??= static function (
            array $inputs
        ): string
        {
            $key = '';
            if (!\array_key_exists(
                'Region',
                $inputs
            )) {
                $key .= "\x00";
            } else {
                $value = $inputs['Region'];
                if ($value === null) {
                    $key .= "\x01";
                } elseif ($value === false) {
                    $key .= "\x02";
                } elseif ($value === true) {
                    $key .= "\x03";
                } elseif (\is_string($value)) {
                    $key .= "\x04"
                        . \strlen($value)
                        . ':' . $value;
                } elseif (\is_int($value)) {
                    $key .= "\x05" . $value . ';';
                } else {
                    $encoded = \serialize($value);
                    $key .= "\x06"
                        . \strlen($encoded)
                        . ':' . $encoded;
                }
            }
            if (!\array_key_exists(
                'UseDualStack',
                $inputs
            )) {
                $key .= "\x00";
            } else {
                $value = $inputs['UseDualStack'];
                if ($value === null) {
                    $key .= "\x01";
                } elseif ($value === false) {
                    $key .= "\x02";
                } elseif ($value === true) {
                    $key .= "\x03";
                } elseif (\is_string($value)) {
                    $key .= "\x04"
                        . \strlen($value)
                        . ':' . $value;
                } elseif (\is_int($value)) {
                    $key .= "\x05" . $value . ';';
                } else {
                    $encoded = \serialize($value);
                    $key .= "\x06"
                        . \strlen($encoded)
                        . ':' . $encoded;
                }
            }
            if (!\array_key_exists(
                'UseFIPS',
                $inputs
            )) {
                $key .= "\x00";
            } else {
                $value = $inputs['UseFIPS'];
                if ($value === null) {
                    $key .= "\x01";
                } elseif ($value === false) {
                    $key .= "\x02";
                } elseif ($value === true) {
                    $key .= "\x03";
                } elseif (\is_string($value)) {
                    $key .= "\x04"
                        . \strlen($value)
                        . ':' . $value;
                } elseif (\is_int($value)) {
                    $key .= "\x05" . $value . ';';
                } else {
                    $encoded = \serialize($value);
                    $key .= "\x06"
                        . \strlen($encoded)
                        . ':' . $encoded;
                }
            }
            if (!\array_key_exists(
                'Endpoint',
                $inputs
            )) {
                $key .= "\x00";
            } else {
                $value = $inputs['Endpoint'];
                if ($value === null) {
                    $key .= "\x01";
                } elseif ($value === false) {
                    $key .= "\x02";
                } elseif ($value === true) {
                    $key .= "\x03";
                } elseif (\is_string($value)) {
                    $key .= "\x04"
                        . \strlen($value)
                        . ':' . $value;
                } elseif (\is_int($value)) {
                    $key .= "\x05" . $value . ';';
                } else {
                    $encoded = \serialize($value);
                    $key .= "\x06"
                        . \strlen($encoded)
                        . ':' . $encoded;
                }
            }
            if (!\array_key_exists(
                'UseGlobalEndpoint',
                $inputs
            )) {
                $key .= "\x00";
            } else {
                $value = $inputs['UseGlobalEndpoint'];
                if ($value === null) {
                    $key .= "\x01";
                } elseif ($value === false) {
                    $key .= "\x02";
                } elseif ($value === true) {
                    $key .= "\x03";
                } elseif (\is_string($value)) {
                    $key .= "\x04"
                        . \strlen($value)
                        . ':' . $value;
                } elseif (\is_int($value)) {
                    $key .= "\x05" . $value . ';';
                } else {
                    $encoded = \serialize($value);
                    $key .= "\x06"
                        . \strlen($encoded)
                        . ':' . $encoded;
                }
            }
            return $key;
        };
    }
}
