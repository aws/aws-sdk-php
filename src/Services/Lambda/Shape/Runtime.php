<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class Runtime implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.lambda#Runtime';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function nodejs(): self
    {
        return self::$known['nodejs'] ??= new self('nodejs');
    }

    public static function nodejs43(): self
    {
        return self::$known['nodejs4.3'] ??= new self('nodejs4.3');
    }

    public static function nodejs610(): self
    {
        return self::$known['nodejs6.10'] ??= new self('nodejs6.10');
    }

    public static function nodejs810(): self
    {
        return self::$known['nodejs8.10'] ??= new self('nodejs8.10');
    }

    public static function nodejs10x(): self
    {
        return self::$known['nodejs10.x'] ??= new self('nodejs10.x');
    }

    public static function nodejs12x(): self
    {
        return self::$known['nodejs12.x'] ??= new self('nodejs12.x');
    }

    public static function nodejs14x(): self
    {
        return self::$known['nodejs14.x'] ??= new self('nodejs14.x');
    }

    public static function nodejs16x(): self
    {
        return self::$known['nodejs16.x'] ??= new self('nodejs16.x');
    }

    public static function nodejs18x(): self
    {
        return self::$known['nodejs18.x'] ??= new self('nodejs18.x');
    }

    public static function nodejs20x(): self
    {
        return self::$known['nodejs20.x'] ??= new self('nodejs20.x');
    }

    public static function nodejs22x(): self
    {
        return self::$known['nodejs22.x'] ??= new self('nodejs22.x');
    }

    public static function nodejs24x(): self
    {
        return self::$known['nodejs24.x'] ??= new self('nodejs24.x');
    }

    public static function java8(): self
    {
        return self::$known['java8'] ??= new self('java8');
    }

    public static function java8al2(): self
    {
        return self::$known['java8.al2'] ??= new self('java8.al2');
    }

    public static function java11(): self
    {
        return self::$known['java11'] ??= new self('java11');
    }

    public static function java17(): self
    {
        return self::$known['java17'] ??= new self('java17');
    }

    public static function java21(): self
    {
        return self::$known['java21'] ??= new self('java21');
    }

    public static function java25(): self
    {
        return self::$known['java25'] ??= new self('java25');
    }

    public static function python27(): self
    {
        return self::$known['python2.7'] ??= new self('python2.7');
    }

    public static function python36(): self
    {
        return self::$known['python3.6'] ??= new self('python3.6');
    }

    public static function python37(): self
    {
        return self::$known['python3.7'] ??= new self('python3.7');
    }

    public static function python38(): self
    {
        return self::$known['python3.8'] ??= new self('python3.8');
    }

    public static function python39(): self
    {
        return self::$known['python3.9'] ??= new self('python3.9');
    }

    public static function python310(): self
    {
        return self::$known['python3.10'] ??= new self('python3.10');
    }

    public static function python311(): self
    {
        return self::$known['python3.11'] ??= new self('python3.11');
    }

    public static function python312(): self
    {
        return self::$known['python3.12'] ??= new self('python3.12');
    }

    public static function python313(): self
    {
        return self::$known['python3.13'] ??= new self('python3.13');
    }

    public static function python314(): self
    {
        return self::$known['python3.14'] ??= new self('python3.14');
    }

    public static function dotnetcore10(): self
    {
        return self::$known['dotnetcore1.0'] ??= new self('dotnetcore1.0');
    }

    public static function dotnetcore20(): self
    {
        return self::$known['dotnetcore2.0'] ??= new self('dotnetcore2.0');
    }

    public static function dotnetcore21(): self
    {
        return self::$known['dotnetcore2.1'] ??= new self('dotnetcore2.1');
    }

    public static function dotnetcore31(): self
    {
        return self::$known['dotnetcore3.1'] ??= new self('dotnetcore3.1');
    }

    public static function dotnet6(): self
    {
        return self::$known['dotnet6'] ??= new self('dotnet6');
    }

    public static function dotnet8(): self
    {
        return self::$known['dotnet8'] ??= new self('dotnet8');
    }

    public static function dotnet10(): self
    {
        return self::$known['dotnet10'] ??= new self('dotnet10');
    }

    public static function nodejs43edge(): self
    {
        return self::$known['nodejs4.3-edge'] ??= new self('nodejs4.3-edge');
    }

    public static function go1x(): self
    {
        return self::$known['go1.x'] ??= new self('go1.x');
    }

    public static function ruby25(): self
    {
        return self::$known['ruby2.5'] ??= new self('ruby2.5');
    }

    public static function ruby27(): self
    {
        return self::$known['ruby2.7'] ??= new self('ruby2.7');
    }

    public static function ruby32(): self
    {
        return self::$known['ruby3.2'] ??= new self('ruby3.2');
    }

    public static function ruby33(): self
    {
        return self::$known['ruby3.3'] ??= new self('ruby3.3');
    }

    public static function ruby34(): self
    {
        return self::$known['ruby3.4'] ??= new self('ruby3.4');
    }

    public static function ruby40(): self
    {
        return self::$known['ruby4.0'] ??= new self('ruby4.0');
    }

    public static function provided(): self
    {
        return self::$known['provided'] ??= new self('provided');
    }

    public static function providedal2(): self
    {
        return self::$known['provided.al2'] ??= new self('provided.al2');
    }

    public static function providedal2023(): self
    {
        return self::$known['provided.al2023'] ??= new self('provided.al2023');
    }

    public static function nodejs26x(): self
    {
        return self::$known['nodejs26.x'] ??= new self('nodejs26.x');
    }

    public static function python315(): self
    {
        return self::$known['python3.15'] ??= new self('python3.15');
    }

    public static function java8al2023(): self
    {
        return self::$known['java8.al2023'] ??= new self('java8.al2023');
    }

    public static function java11al2023(): self
    {
        return self::$known['java11.al2023'] ??= new self('java11.al2023');
    }

    public static function java17al2023(): self
    {
        return self::$known['java17.al2023'] ??= new self('java17.al2023');
    }

    public static function custom(): self
    {
        return self::$known['custom'] ??= new self('custom');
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
            'nodejs' => self::$known['nodejs'] ??= new self('nodejs'),
            'nodejs4.3' => self::$known['nodejs4.3'] ??= new self('nodejs4.3'),
            'nodejs6.10' => self::$known['nodejs6.10'] ??= new self('nodejs6.10'),
            'nodejs8.10' => self::$known['nodejs8.10'] ??= new self('nodejs8.10'),
            'nodejs10.x' => self::$known['nodejs10.x'] ??= new self('nodejs10.x'),
            'nodejs12.x' => self::$known['nodejs12.x'] ??= new self('nodejs12.x'),
            'nodejs14.x' => self::$known['nodejs14.x'] ??= new self('nodejs14.x'),
            'nodejs16.x' => self::$known['nodejs16.x'] ??= new self('nodejs16.x'),
            'nodejs18.x' => self::$known['nodejs18.x'] ??= new self('nodejs18.x'),
            'nodejs20.x' => self::$known['nodejs20.x'] ??= new self('nodejs20.x'),
            'nodejs22.x' => self::$known['nodejs22.x'] ??= new self('nodejs22.x'),
            'nodejs24.x' => self::$known['nodejs24.x'] ??= new self('nodejs24.x'),
            'java8' => self::$known['java8'] ??= new self('java8'),
            'java8.al2' => self::$known['java8.al2'] ??= new self('java8.al2'),
            'java11' => self::$known['java11'] ??= new self('java11'),
            'java17' => self::$known['java17'] ??= new self('java17'),
            'java21' => self::$known['java21'] ??= new self('java21'),
            'java25' => self::$known['java25'] ??= new self('java25'),
            'python2.7' => self::$known['python2.7'] ??= new self('python2.7'),
            'python3.6' => self::$known['python3.6'] ??= new self('python3.6'),
            'python3.7' => self::$known['python3.7'] ??= new self('python3.7'),
            'python3.8' => self::$known['python3.8'] ??= new self('python3.8'),
            'python3.9' => self::$known['python3.9'] ??= new self('python3.9'),
            'python3.10' => self::$known['python3.10'] ??= new self('python3.10'),
            'python3.11' => self::$known['python3.11'] ??= new self('python3.11'),
            'python3.12' => self::$known['python3.12'] ??= new self('python3.12'),
            'python3.13' => self::$known['python3.13'] ??= new self('python3.13'),
            'python3.14' => self::$known['python3.14'] ??= new self('python3.14'),
            'dotnetcore1.0' => self::$known['dotnetcore1.0'] ??= new self('dotnetcore1.0'),
            'dotnetcore2.0' => self::$known['dotnetcore2.0'] ??= new self('dotnetcore2.0'),
            'dotnetcore2.1' => self::$known['dotnetcore2.1'] ??= new self('dotnetcore2.1'),
            'dotnetcore3.1' => self::$known['dotnetcore3.1'] ??= new self('dotnetcore3.1'),
            'dotnet6' => self::$known['dotnet6'] ??= new self('dotnet6'),
            'dotnet8' => self::$known['dotnet8'] ??= new self('dotnet8'),
            'dotnet10' => self::$known['dotnet10'] ??= new self('dotnet10'),
            'nodejs4.3-edge' => self::$known['nodejs4.3-edge'] ??= new self('nodejs4.3-edge'),
            'go1.x' => self::$known['go1.x'] ??= new self('go1.x'),
            'ruby2.5' => self::$known['ruby2.5'] ??= new self('ruby2.5'),
            'ruby2.7' => self::$known['ruby2.7'] ??= new self('ruby2.7'),
            'ruby3.2' => self::$known['ruby3.2'] ??= new self('ruby3.2'),
            'ruby3.3' => self::$known['ruby3.3'] ??= new self('ruby3.3'),
            'ruby3.4' => self::$known['ruby3.4'] ??= new self('ruby3.4'),
            'ruby4.0' => self::$known['ruby4.0'] ??= new self('ruby4.0'),
            'provided' => self::$known['provided'] ??= new self('provided'),
            'provided.al2' => self::$known['provided.al2'] ??= new self('provided.al2'),
            'provided.al2023' => self::$known['provided.al2023'] ??= new self('provided.al2023'),
            'nodejs26.x' => self::$known['nodejs26.x'] ??= new self('nodejs26.x'),
            'python3.15' => self::$known['python3.15'] ??= new self('python3.15'),
            'java8.al2023' => self::$known['java8.al2023'] ??= new self('java8.al2023'),
            'java11.al2023' => self::$known['java11.al2023'] ??= new self('java11.al2023'),
            'java17.al2023' => self::$known['java17.al2023'] ??= new self('java17.al2023'),
            'custom' => self::$known['custom'] ??= new self('custom'),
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
        return [self::nodejs(), self::nodejs43(), self::nodejs610(), self::nodejs810(), self::nodejs10x(), self::nodejs12x(), self::nodejs14x(), self::nodejs16x(), self::nodejs18x(), self::nodejs20x(), self::nodejs22x(), self::nodejs24x(), self::java8(), self::java8al2(), self::java11(), self::java17(), self::java21(), self::java25(), self::python27(), self::python36(), self::python37(), self::python38(), self::python39(), self::python310(), self::python311(), self::python312(), self::python313(), self::python314(), self::dotnetcore10(), self::dotnetcore20(), self::dotnetcore21(), self::dotnetcore31(), self::dotnet6(), self::dotnet8(), self::dotnet10(), self::nodejs43edge(), self::go1x(), self::ruby25(), self::ruby27(), self::ruby32(), self::ruby33(), self::ruby34(), self::ruby40(), self::provided(), self::providedal2(), self::providedal2023(), self::nodejs26x(), self::python315(), self::java8al2023(), self::java11al2023(), self::java17al2023(), self::custom()];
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
        return Schemas::runtime();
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
