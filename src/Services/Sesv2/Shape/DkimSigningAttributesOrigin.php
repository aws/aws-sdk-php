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

final class DkimSigningAttributesOrigin implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#DkimSigningAttributesOrigin';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function awsSes(): self
    {
        return self::$known['AWS_SES'] ??= new self('AWS_SES');
    }

    public static function external(): self
    {
        return self::$known['EXTERNAL'] ??= new self('EXTERNAL');
    }

    public static function awsSesAfSouth1(): self
    {
        return self::$known['AWS_SES_AF_SOUTH_1'] ??= new self('AWS_SES_AF_SOUTH_1');
    }

    public static function awsSesEuNorth1(): self
    {
        return self::$known['AWS_SES_EU_NORTH_1'] ??= new self('AWS_SES_EU_NORTH_1');
    }

    public static function awsSesApSouth1(): self
    {
        return self::$known['AWS_SES_AP_SOUTH_1'] ??= new self('AWS_SES_AP_SOUTH_1');
    }

    public static function awsSesEuWest3(): self
    {
        return self::$known['AWS_SES_EU_WEST_3'] ??= new self('AWS_SES_EU_WEST_3');
    }

    public static function awsSesEuWest2(): self
    {
        return self::$known['AWS_SES_EU_WEST_2'] ??= new self('AWS_SES_EU_WEST_2');
    }

    public static function awsSesEuSouth1(): self
    {
        return self::$known['AWS_SES_EU_SOUTH_1'] ??= new self('AWS_SES_EU_SOUTH_1');
    }

    public static function awsSesEuWest1(): self
    {
        return self::$known['AWS_SES_EU_WEST_1'] ??= new self('AWS_SES_EU_WEST_1');
    }

    public static function awsSesApNortheast3(): self
    {
        return self::$known['AWS_SES_AP_NORTHEAST_3'] ??= new self('AWS_SES_AP_NORTHEAST_3');
    }

    public static function awsSesApNortheast2(): self
    {
        return self::$known['AWS_SES_AP_NORTHEAST_2'] ??= new self('AWS_SES_AP_NORTHEAST_2');
    }

    public static function awsSesMeSouth1(): self
    {
        return self::$known['AWS_SES_ME_SOUTH_1'] ??= new self('AWS_SES_ME_SOUTH_1');
    }

    public static function awsSesApNortheast1(): self
    {
        return self::$known['AWS_SES_AP_NORTHEAST_1'] ??= new self('AWS_SES_AP_NORTHEAST_1');
    }

    public static function awsSesIlCentral1(): self
    {
        return self::$known['AWS_SES_IL_CENTRAL_1'] ??= new self('AWS_SES_IL_CENTRAL_1');
    }

    public static function awsSesSaEast1(): self
    {
        return self::$known['AWS_SES_SA_EAST_1'] ??= new self('AWS_SES_SA_EAST_1');
    }

    public static function awsSesCaCentral1(): self
    {
        return self::$known['AWS_SES_CA_CENTRAL_1'] ??= new self('AWS_SES_CA_CENTRAL_1');
    }

    public static function awsSesApSoutheast1(): self
    {
        return self::$known['AWS_SES_AP_SOUTHEAST_1'] ??= new self('AWS_SES_AP_SOUTHEAST_1');
    }

    public static function awsSesApSoutheast2(): self
    {
        return self::$known['AWS_SES_AP_SOUTHEAST_2'] ??= new self('AWS_SES_AP_SOUTHEAST_2');
    }

    public static function awsSesApSoutheast3(): self
    {
        return self::$known['AWS_SES_AP_SOUTHEAST_3'] ??= new self('AWS_SES_AP_SOUTHEAST_3');
    }

    public static function awsSesEuCentral1(): self
    {
        return self::$known['AWS_SES_EU_CENTRAL_1'] ??= new self('AWS_SES_EU_CENTRAL_1');
    }

    public static function awsSesUsEast1(): self
    {
        return self::$known['AWS_SES_US_EAST_1'] ??= new self('AWS_SES_US_EAST_1');
    }

    public static function awsSesUsEast2(): self
    {
        return self::$known['AWS_SES_US_EAST_2'] ??= new self('AWS_SES_US_EAST_2');
    }

    public static function awsSesUsWest1(): self
    {
        return self::$known['AWS_SES_US_WEST_1'] ??= new self('AWS_SES_US_WEST_1');
    }

    public static function awsSesUsWest2(): self
    {
        return self::$known['AWS_SES_US_WEST_2'] ??= new self('AWS_SES_US_WEST_2');
    }

    public static function awsSesMeCentral1(): self
    {
        return self::$known['AWS_SES_ME_CENTRAL_1'] ??= new self('AWS_SES_ME_CENTRAL_1');
    }

    public static function awsSesApSouth2(): self
    {
        return self::$known['AWS_SES_AP_SOUTH_2'] ??= new self('AWS_SES_AP_SOUTH_2');
    }

    public static function awsSesEuCentral2(): self
    {
        return self::$known['AWS_SES_EU_CENTRAL_2'] ??= new self('AWS_SES_EU_CENTRAL_2');
    }

    public static function awsSesApSoutheast5(): self
    {
        return self::$known['AWS_SES_AP_SOUTHEAST_5'] ??= new self('AWS_SES_AP_SOUTHEAST_5');
    }

    public static function awsSesCaWest1(): self
    {
        return self::$known['AWS_SES_CA_WEST_1'] ??= new self('AWS_SES_CA_WEST_1');
    }

    public static function awsSesUsGovEast1(): self
    {
        return self::$known['AWS_SES_US_GOV_EAST_1'] ??= new self('AWS_SES_US_GOV_EAST_1');
    }

    public static function awsSesUsGovWest1(): self
    {
        return self::$known['AWS_SES_US_GOV_WEST_1'] ??= new self('AWS_SES_US_GOV_WEST_1');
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
            'AWS_SES' => self::$known['AWS_SES'] ??= new self('AWS_SES'),
            'EXTERNAL' => self::$known['EXTERNAL'] ??= new self('EXTERNAL'),
            'AWS_SES_AF_SOUTH_1' => self::$known['AWS_SES_AF_SOUTH_1'] ??= new self('AWS_SES_AF_SOUTH_1'),
            'AWS_SES_EU_NORTH_1' => self::$known['AWS_SES_EU_NORTH_1'] ??= new self('AWS_SES_EU_NORTH_1'),
            'AWS_SES_AP_SOUTH_1' => self::$known['AWS_SES_AP_SOUTH_1'] ??= new self('AWS_SES_AP_SOUTH_1'),
            'AWS_SES_EU_WEST_3' => self::$known['AWS_SES_EU_WEST_3'] ??= new self('AWS_SES_EU_WEST_3'),
            'AWS_SES_EU_WEST_2' => self::$known['AWS_SES_EU_WEST_2'] ??= new self('AWS_SES_EU_WEST_2'),
            'AWS_SES_EU_SOUTH_1' => self::$known['AWS_SES_EU_SOUTH_1'] ??= new self('AWS_SES_EU_SOUTH_1'),
            'AWS_SES_EU_WEST_1' => self::$known['AWS_SES_EU_WEST_1'] ??= new self('AWS_SES_EU_WEST_1'),
            'AWS_SES_AP_NORTHEAST_3' => self::$known['AWS_SES_AP_NORTHEAST_3'] ??= new self('AWS_SES_AP_NORTHEAST_3'),
            'AWS_SES_AP_NORTHEAST_2' => self::$known['AWS_SES_AP_NORTHEAST_2'] ??= new self('AWS_SES_AP_NORTHEAST_2'),
            'AWS_SES_ME_SOUTH_1' => self::$known['AWS_SES_ME_SOUTH_1'] ??= new self('AWS_SES_ME_SOUTH_1'),
            'AWS_SES_AP_NORTHEAST_1' => self::$known['AWS_SES_AP_NORTHEAST_1'] ??= new self('AWS_SES_AP_NORTHEAST_1'),
            'AWS_SES_IL_CENTRAL_1' => self::$known['AWS_SES_IL_CENTRAL_1'] ??= new self('AWS_SES_IL_CENTRAL_1'),
            'AWS_SES_SA_EAST_1' => self::$known['AWS_SES_SA_EAST_1'] ??= new self('AWS_SES_SA_EAST_1'),
            'AWS_SES_CA_CENTRAL_1' => self::$known['AWS_SES_CA_CENTRAL_1'] ??= new self('AWS_SES_CA_CENTRAL_1'),
            'AWS_SES_AP_SOUTHEAST_1' => self::$known['AWS_SES_AP_SOUTHEAST_1'] ??= new self('AWS_SES_AP_SOUTHEAST_1'),
            'AWS_SES_AP_SOUTHEAST_2' => self::$known['AWS_SES_AP_SOUTHEAST_2'] ??= new self('AWS_SES_AP_SOUTHEAST_2'),
            'AWS_SES_AP_SOUTHEAST_3' => self::$known['AWS_SES_AP_SOUTHEAST_3'] ??= new self('AWS_SES_AP_SOUTHEAST_3'),
            'AWS_SES_EU_CENTRAL_1' => self::$known['AWS_SES_EU_CENTRAL_1'] ??= new self('AWS_SES_EU_CENTRAL_1'),
            'AWS_SES_US_EAST_1' => self::$known['AWS_SES_US_EAST_1'] ??= new self('AWS_SES_US_EAST_1'),
            'AWS_SES_US_EAST_2' => self::$known['AWS_SES_US_EAST_2'] ??= new self('AWS_SES_US_EAST_2'),
            'AWS_SES_US_WEST_1' => self::$known['AWS_SES_US_WEST_1'] ??= new self('AWS_SES_US_WEST_1'),
            'AWS_SES_US_WEST_2' => self::$known['AWS_SES_US_WEST_2'] ??= new self('AWS_SES_US_WEST_2'),
            'AWS_SES_ME_CENTRAL_1' => self::$known['AWS_SES_ME_CENTRAL_1'] ??= new self('AWS_SES_ME_CENTRAL_1'),
            'AWS_SES_AP_SOUTH_2' => self::$known['AWS_SES_AP_SOUTH_2'] ??= new self('AWS_SES_AP_SOUTH_2'),
            'AWS_SES_EU_CENTRAL_2' => self::$known['AWS_SES_EU_CENTRAL_2'] ??= new self('AWS_SES_EU_CENTRAL_2'),
            'AWS_SES_AP_SOUTHEAST_5' => self::$known['AWS_SES_AP_SOUTHEAST_5'] ??= new self('AWS_SES_AP_SOUTHEAST_5'),
            'AWS_SES_CA_WEST_1' => self::$known['AWS_SES_CA_WEST_1'] ??= new self('AWS_SES_CA_WEST_1'),
            'AWS_SES_US_GOV_EAST_1' => self::$known['AWS_SES_US_GOV_EAST_1'] ??= new self('AWS_SES_US_GOV_EAST_1'),
            'AWS_SES_US_GOV_WEST_1' => self::$known['AWS_SES_US_GOV_WEST_1'] ??= new self('AWS_SES_US_GOV_WEST_1'),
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
        return [self::awsSes(), self::external(), self::awsSesAfSouth1(), self::awsSesEuNorth1(), self::awsSesApSouth1(), self::awsSesEuWest3(), self::awsSesEuWest2(), self::awsSesEuSouth1(), self::awsSesEuWest1(), self::awsSesApNortheast3(), self::awsSesApNortheast2(), self::awsSesMeSouth1(), self::awsSesApNortheast1(), self::awsSesIlCentral1(), self::awsSesSaEast1(), self::awsSesCaCentral1(), self::awsSesApSoutheast1(), self::awsSesApSoutheast2(), self::awsSesApSoutheast3(), self::awsSesEuCentral1(), self::awsSesUsEast1(), self::awsSesUsEast2(), self::awsSesUsWest1(), self::awsSesUsWest2(), self::awsSesMeCentral1(), self::awsSesApSouth2(), self::awsSesEuCentral2(), self::awsSesApSoutheast5(), self::awsSesCaWest1(), self::awsSesUsGovEast1(), self::awsSesUsGovWest1()];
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
        return Schemas::dkimSigningAttributesOrigin();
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
