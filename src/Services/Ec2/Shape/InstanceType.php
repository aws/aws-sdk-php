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

final class InstanceType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function a1_medium(): self
    {
        return self::$known['a1.medium'] ??= new self('a1.medium');
    }

    public static function a1_large(): self
    {
        return self::$known['a1.large'] ??= new self('a1.large');
    }

    public static function a1_xlarge(): self
    {
        return self::$known['a1.xlarge'] ??= new self('a1.xlarge');
    }

    public static function a1_2xlarge(): self
    {
        return self::$known['a1.2xlarge'] ??= new self('a1.2xlarge');
    }

    public static function a1_4xlarge(): self
    {
        return self::$known['a1.4xlarge'] ??= new self('a1.4xlarge');
    }

    public static function a1_metal(): self
    {
        return self::$known['a1.metal'] ??= new self('a1.metal');
    }

    public static function c1_medium(): self
    {
        return self::$known['c1.medium'] ??= new self('c1.medium');
    }

    public static function c1_xlarge(): self
    {
        return self::$known['c1.xlarge'] ??= new self('c1.xlarge');
    }

    public static function c3_large(): self
    {
        return self::$known['c3.large'] ??= new self('c3.large');
    }

    public static function c3_xlarge(): self
    {
        return self::$known['c3.xlarge'] ??= new self('c3.xlarge');
    }

    public static function c3_2xlarge(): self
    {
        return self::$known['c3.2xlarge'] ??= new self('c3.2xlarge');
    }

    public static function c3_4xlarge(): self
    {
        return self::$known['c3.4xlarge'] ??= new self('c3.4xlarge');
    }

    public static function c3_8xlarge(): self
    {
        return self::$known['c3.8xlarge'] ??= new self('c3.8xlarge');
    }

    public static function c4_large(): self
    {
        return self::$known['c4.large'] ??= new self('c4.large');
    }

    public static function c4_xlarge(): self
    {
        return self::$known['c4.xlarge'] ??= new self('c4.xlarge');
    }

    public static function c4_2xlarge(): self
    {
        return self::$known['c4.2xlarge'] ??= new self('c4.2xlarge');
    }

    public static function c4_4xlarge(): self
    {
        return self::$known['c4.4xlarge'] ??= new self('c4.4xlarge');
    }

    public static function c4_8xlarge(): self
    {
        return self::$known['c4.8xlarge'] ??= new self('c4.8xlarge');
    }

    public static function c5_large(): self
    {
        return self::$known['c5.large'] ??= new self('c5.large');
    }

    public static function c5_xlarge(): self
    {
        return self::$known['c5.xlarge'] ??= new self('c5.xlarge');
    }

    public static function c5_2xlarge(): self
    {
        return self::$known['c5.2xlarge'] ??= new self('c5.2xlarge');
    }

    public static function c5_4xlarge(): self
    {
        return self::$known['c5.4xlarge'] ??= new self('c5.4xlarge');
    }

    public static function c5_9xlarge(): self
    {
        return self::$known['c5.9xlarge'] ??= new self('c5.9xlarge');
    }

    public static function c5_12xlarge(): self
    {
        return self::$known['c5.12xlarge'] ??= new self('c5.12xlarge');
    }

    public static function c5_18xlarge(): self
    {
        return self::$known['c5.18xlarge'] ??= new self('c5.18xlarge');
    }

    public static function c5_24xlarge(): self
    {
        return self::$known['c5.24xlarge'] ??= new self('c5.24xlarge');
    }

    public static function c5_metal(): self
    {
        return self::$known['c5.metal'] ??= new self('c5.metal');
    }

    public static function c5a_large(): self
    {
        return self::$known['c5a.large'] ??= new self('c5a.large');
    }

    public static function c5a_xlarge(): self
    {
        return self::$known['c5a.xlarge'] ??= new self('c5a.xlarge');
    }

    public static function c5a_2xlarge(): self
    {
        return self::$known['c5a.2xlarge'] ??= new self('c5a.2xlarge');
    }

    public static function c5a_4xlarge(): self
    {
        return self::$known['c5a.4xlarge'] ??= new self('c5a.4xlarge');
    }

    public static function c5a_8xlarge(): self
    {
        return self::$known['c5a.8xlarge'] ??= new self('c5a.8xlarge');
    }

    public static function c5a_12xlarge(): self
    {
        return self::$known['c5a.12xlarge'] ??= new self('c5a.12xlarge');
    }

    public static function c5a_16xlarge(): self
    {
        return self::$known['c5a.16xlarge'] ??= new self('c5a.16xlarge');
    }

    public static function c5a_24xlarge(): self
    {
        return self::$known['c5a.24xlarge'] ??= new self('c5a.24xlarge');
    }

    public static function c5ad_large(): self
    {
        return self::$known['c5ad.large'] ??= new self('c5ad.large');
    }

    public static function c5ad_xlarge(): self
    {
        return self::$known['c5ad.xlarge'] ??= new self('c5ad.xlarge');
    }

    public static function c5ad_2xlarge(): self
    {
        return self::$known['c5ad.2xlarge'] ??= new self('c5ad.2xlarge');
    }

    public static function c5ad_4xlarge(): self
    {
        return self::$known['c5ad.4xlarge'] ??= new self('c5ad.4xlarge');
    }

    public static function c5ad_8xlarge(): self
    {
        return self::$known['c5ad.8xlarge'] ??= new self('c5ad.8xlarge');
    }

    public static function c5ad_12xlarge(): self
    {
        return self::$known['c5ad.12xlarge'] ??= new self('c5ad.12xlarge');
    }

    public static function c5ad_16xlarge(): self
    {
        return self::$known['c5ad.16xlarge'] ??= new self('c5ad.16xlarge');
    }

    public static function c5ad_24xlarge(): self
    {
        return self::$known['c5ad.24xlarge'] ??= new self('c5ad.24xlarge');
    }

    public static function c5d_large(): self
    {
        return self::$known['c5d.large'] ??= new self('c5d.large');
    }

    public static function c5d_xlarge(): self
    {
        return self::$known['c5d.xlarge'] ??= new self('c5d.xlarge');
    }

    public static function c5d_2xlarge(): self
    {
        return self::$known['c5d.2xlarge'] ??= new self('c5d.2xlarge');
    }

    public static function c5d_4xlarge(): self
    {
        return self::$known['c5d.4xlarge'] ??= new self('c5d.4xlarge');
    }

    public static function c5d_9xlarge(): self
    {
        return self::$known['c5d.9xlarge'] ??= new self('c5d.9xlarge');
    }

    public static function c5d_12xlarge(): self
    {
        return self::$known['c5d.12xlarge'] ??= new self('c5d.12xlarge');
    }

    public static function c5d_18xlarge(): self
    {
        return self::$known['c5d.18xlarge'] ??= new self('c5d.18xlarge');
    }

    public static function c5d_24xlarge(): self
    {
        return self::$known['c5d.24xlarge'] ??= new self('c5d.24xlarge');
    }

    public static function c5d_metal(): self
    {
        return self::$known['c5d.metal'] ??= new self('c5d.metal');
    }

    public static function c5n_large(): self
    {
        return self::$known['c5n.large'] ??= new self('c5n.large');
    }

    public static function c5n_xlarge(): self
    {
        return self::$known['c5n.xlarge'] ??= new self('c5n.xlarge');
    }

    public static function c5n_2xlarge(): self
    {
        return self::$known['c5n.2xlarge'] ??= new self('c5n.2xlarge');
    }

    public static function c5n_4xlarge(): self
    {
        return self::$known['c5n.4xlarge'] ??= new self('c5n.4xlarge');
    }

    public static function c5n_9xlarge(): self
    {
        return self::$known['c5n.9xlarge'] ??= new self('c5n.9xlarge');
    }

    public static function c5n_18xlarge(): self
    {
        return self::$known['c5n.18xlarge'] ??= new self('c5n.18xlarge');
    }

    public static function c5n_metal(): self
    {
        return self::$known['c5n.metal'] ??= new self('c5n.metal');
    }

    public static function c6g_medium(): self
    {
        return self::$known['c6g.medium'] ??= new self('c6g.medium');
    }

    public static function c6g_large(): self
    {
        return self::$known['c6g.large'] ??= new self('c6g.large');
    }

    public static function c6g_xlarge(): self
    {
        return self::$known['c6g.xlarge'] ??= new self('c6g.xlarge');
    }

    public static function c6g_2xlarge(): self
    {
        return self::$known['c6g.2xlarge'] ??= new self('c6g.2xlarge');
    }

    public static function c6g_4xlarge(): self
    {
        return self::$known['c6g.4xlarge'] ??= new self('c6g.4xlarge');
    }

    public static function c6g_8xlarge(): self
    {
        return self::$known['c6g.8xlarge'] ??= new self('c6g.8xlarge');
    }

    public static function c6g_12xlarge(): self
    {
        return self::$known['c6g.12xlarge'] ??= new self('c6g.12xlarge');
    }

    public static function c6g_16xlarge(): self
    {
        return self::$known['c6g.16xlarge'] ??= new self('c6g.16xlarge');
    }

    public static function c6g_metal(): self
    {
        return self::$known['c6g.metal'] ??= new self('c6g.metal');
    }

    public static function c6gd_medium(): self
    {
        return self::$known['c6gd.medium'] ??= new self('c6gd.medium');
    }

    public static function c6gd_large(): self
    {
        return self::$known['c6gd.large'] ??= new self('c6gd.large');
    }

    public static function c6gd_xlarge(): self
    {
        return self::$known['c6gd.xlarge'] ??= new self('c6gd.xlarge');
    }

    public static function c6gd_2xlarge(): self
    {
        return self::$known['c6gd.2xlarge'] ??= new self('c6gd.2xlarge');
    }

    public static function c6gd_4xlarge(): self
    {
        return self::$known['c6gd.4xlarge'] ??= new self('c6gd.4xlarge');
    }

    public static function c6gd_8xlarge(): self
    {
        return self::$known['c6gd.8xlarge'] ??= new self('c6gd.8xlarge');
    }

    public static function c6gd_12xlarge(): self
    {
        return self::$known['c6gd.12xlarge'] ??= new self('c6gd.12xlarge');
    }

    public static function c6gd_16xlarge(): self
    {
        return self::$known['c6gd.16xlarge'] ??= new self('c6gd.16xlarge');
    }

    public static function c6gd_metal(): self
    {
        return self::$known['c6gd.metal'] ??= new self('c6gd.metal');
    }

    public static function c6gn_medium(): self
    {
        return self::$known['c6gn.medium'] ??= new self('c6gn.medium');
    }

    public static function c6gn_large(): self
    {
        return self::$known['c6gn.large'] ??= new self('c6gn.large');
    }

    public static function c6gn_xlarge(): self
    {
        return self::$known['c6gn.xlarge'] ??= new self('c6gn.xlarge');
    }

    public static function c6gn_2xlarge(): self
    {
        return self::$known['c6gn.2xlarge'] ??= new self('c6gn.2xlarge');
    }

    public static function c6gn_4xlarge(): self
    {
        return self::$known['c6gn.4xlarge'] ??= new self('c6gn.4xlarge');
    }

    public static function c6gn_8xlarge(): self
    {
        return self::$known['c6gn.8xlarge'] ??= new self('c6gn.8xlarge');
    }

    public static function c6gn_12xlarge(): self
    {
        return self::$known['c6gn.12xlarge'] ??= new self('c6gn.12xlarge');
    }

    public static function c6gn_16xlarge(): self
    {
        return self::$known['c6gn.16xlarge'] ??= new self('c6gn.16xlarge');
    }

    public static function c6i_large(): self
    {
        return self::$known['c6i.large'] ??= new self('c6i.large');
    }

    public static function c6i_xlarge(): self
    {
        return self::$known['c6i.xlarge'] ??= new self('c6i.xlarge');
    }

    public static function c6i_2xlarge(): self
    {
        return self::$known['c6i.2xlarge'] ??= new self('c6i.2xlarge');
    }

    public static function c6i_4xlarge(): self
    {
        return self::$known['c6i.4xlarge'] ??= new self('c6i.4xlarge');
    }

    public static function c6i_8xlarge(): self
    {
        return self::$known['c6i.8xlarge'] ??= new self('c6i.8xlarge');
    }

    public static function c6i_12xlarge(): self
    {
        return self::$known['c6i.12xlarge'] ??= new self('c6i.12xlarge');
    }

    public static function c6i_16xlarge(): self
    {
        return self::$known['c6i.16xlarge'] ??= new self('c6i.16xlarge');
    }

    public static function c6i_24xlarge(): self
    {
        return self::$known['c6i.24xlarge'] ??= new self('c6i.24xlarge');
    }

    public static function c6i_32xlarge(): self
    {
        return self::$known['c6i.32xlarge'] ??= new self('c6i.32xlarge');
    }

    public static function c6i_metal(): self
    {
        return self::$known['c6i.metal'] ??= new self('c6i.metal');
    }

    public static function cc1_4xlarge(): self
    {
        return self::$known['cc1.4xlarge'] ??= new self('cc1.4xlarge');
    }

    public static function cc2_8xlarge(): self
    {
        return self::$known['cc2.8xlarge'] ??= new self('cc2.8xlarge');
    }

    public static function cg1_4xlarge(): self
    {
        return self::$known['cg1.4xlarge'] ??= new self('cg1.4xlarge');
    }

    public static function cr1_8xlarge(): self
    {
        return self::$known['cr1.8xlarge'] ??= new self('cr1.8xlarge');
    }

    public static function d2_xlarge(): self
    {
        return self::$known['d2.xlarge'] ??= new self('d2.xlarge');
    }

    public static function d2_2xlarge(): self
    {
        return self::$known['d2.2xlarge'] ??= new self('d2.2xlarge');
    }

    public static function d2_4xlarge(): self
    {
        return self::$known['d2.4xlarge'] ??= new self('d2.4xlarge');
    }

    public static function d2_8xlarge(): self
    {
        return self::$known['d2.8xlarge'] ??= new self('d2.8xlarge');
    }

    public static function d3_xlarge(): self
    {
        return self::$known['d3.xlarge'] ??= new self('d3.xlarge');
    }

    public static function d3_2xlarge(): self
    {
        return self::$known['d3.2xlarge'] ??= new self('d3.2xlarge');
    }

    public static function d3_4xlarge(): self
    {
        return self::$known['d3.4xlarge'] ??= new self('d3.4xlarge');
    }

    public static function d3_8xlarge(): self
    {
        return self::$known['d3.8xlarge'] ??= new self('d3.8xlarge');
    }

    public static function d3en_xlarge(): self
    {
        return self::$known['d3en.xlarge'] ??= new self('d3en.xlarge');
    }

    public static function d3en_2xlarge(): self
    {
        return self::$known['d3en.2xlarge'] ??= new self('d3en.2xlarge');
    }

    public static function d3en_4xlarge(): self
    {
        return self::$known['d3en.4xlarge'] ??= new self('d3en.4xlarge');
    }

    public static function d3en_6xlarge(): self
    {
        return self::$known['d3en.6xlarge'] ??= new self('d3en.6xlarge');
    }

    public static function d3en_8xlarge(): self
    {
        return self::$known['d3en.8xlarge'] ??= new self('d3en.8xlarge');
    }

    public static function d3en_12xlarge(): self
    {
        return self::$known['d3en.12xlarge'] ??= new self('d3en.12xlarge');
    }

    public static function dl1_24xlarge(): self
    {
        return self::$known['dl1.24xlarge'] ??= new self('dl1.24xlarge');
    }

    public static function f1_2xlarge(): self
    {
        return self::$known['f1.2xlarge'] ??= new self('f1.2xlarge');
    }

    public static function f1_4xlarge(): self
    {
        return self::$known['f1.4xlarge'] ??= new self('f1.4xlarge');
    }

    public static function f1_16xlarge(): self
    {
        return self::$known['f1.16xlarge'] ??= new self('f1.16xlarge');
    }

    public static function g2_2xlarge(): self
    {
        return self::$known['g2.2xlarge'] ??= new self('g2.2xlarge');
    }

    public static function g2_8xlarge(): self
    {
        return self::$known['g2.8xlarge'] ??= new self('g2.8xlarge');
    }

    public static function g3_4xlarge(): self
    {
        return self::$known['g3.4xlarge'] ??= new self('g3.4xlarge');
    }

    public static function g3_8xlarge(): self
    {
        return self::$known['g3.8xlarge'] ??= new self('g3.8xlarge');
    }

    public static function g3_16xlarge(): self
    {
        return self::$known['g3.16xlarge'] ??= new self('g3.16xlarge');
    }

    public static function g3s_xlarge(): self
    {
        return self::$known['g3s.xlarge'] ??= new self('g3s.xlarge');
    }

    public static function g4ad_xlarge(): self
    {
        return self::$known['g4ad.xlarge'] ??= new self('g4ad.xlarge');
    }

    public static function g4ad_2xlarge(): self
    {
        return self::$known['g4ad.2xlarge'] ??= new self('g4ad.2xlarge');
    }

    public static function g4ad_4xlarge(): self
    {
        return self::$known['g4ad.4xlarge'] ??= new self('g4ad.4xlarge');
    }

    public static function g4ad_8xlarge(): self
    {
        return self::$known['g4ad.8xlarge'] ??= new self('g4ad.8xlarge');
    }

    public static function g4ad_16xlarge(): self
    {
        return self::$known['g4ad.16xlarge'] ??= new self('g4ad.16xlarge');
    }

    public static function g4dn_xlarge(): self
    {
        return self::$known['g4dn.xlarge'] ??= new self('g4dn.xlarge');
    }

    public static function g4dn_2xlarge(): self
    {
        return self::$known['g4dn.2xlarge'] ??= new self('g4dn.2xlarge');
    }

    public static function g4dn_4xlarge(): self
    {
        return self::$known['g4dn.4xlarge'] ??= new self('g4dn.4xlarge');
    }

    public static function g4dn_8xlarge(): self
    {
        return self::$known['g4dn.8xlarge'] ??= new self('g4dn.8xlarge');
    }

    public static function g4dn_12xlarge(): self
    {
        return self::$known['g4dn.12xlarge'] ??= new self('g4dn.12xlarge');
    }

    public static function g4dn_16xlarge(): self
    {
        return self::$known['g4dn.16xlarge'] ??= new self('g4dn.16xlarge');
    }

    public static function g4dn_metal(): self
    {
        return self::$known['g4dn.metal'] ??= new self('g4dn.metal');
    }

    public static function g5_xlarge(): self
    {
        return self::$known['g5.xlarge'] ??= new self('g5.xlarge');
    }

    public static function g5_2xlarge(): self
    {
        return self::$known['g5.2xlarge'] ??= new self('g5.2xlarge');
    }

    public static function g5_4xlarge(): self
    {
        return self::$known['g5.4xlarge'] ??= new self('g5.4xlarge');
    }

    public static function g5_8xlarge(): self
    {
        return self::$known['g5.8xlarge'] ??= new self('g5.8xlarge');
    }

    public static function g5_12xlarge(): self
    {
        return self::$known['g5.12xlarge'] ??= new self('g5.12xlarge');
    }

    public static function g5_16xlarge(): self
    {
        return self::$known['g5.16xlarge'] ??= new self('g5.16xlarge');
    }

    public static function g5_24xlarge(): self
    {
        return self::$known['g5.24xlarge'] ??= new self('g5.24xlarge');
    }

    public static function g5_48xlarge(): self
    {
        return self::$known['g5.48xlarge'] ??= new self('g5.48xlarge');
    }

    public static function g5g_xlarge(): self
    {
        return self::$known['g5g.xlarge'] ??= new self('g5g.xlarge');
    }

    public static function g5g_2xlarge(): self
    {
        return self::$known['g5g.2xlarge'] ??= new self('g5g.2xlarge');
    }

    public static function g5g_4xlarge(): self
    {
        return self::$known['g5g.4xlarge'] ??= new self('g5g.4xlarge');
    }

    public static function g5g_8xlarge(): self
    {
        return self::$known['g5g.8xlarge'] ??= new self('g5g.8xlarge');
    }

    public static function g5g_16xlarge(): self
    {
        return self::$known['g5g.16xlarge'] ??= new self('g5g.16xlarge');
    }

    public static function g5g_metal(): self
    {
        return self::$known['g5g.metal'] ??= new self('g5g.metal');
    }

    public static function hi1_4xlarge(): self
    {
        return self::$known['hi1.4xlarge'] ??= new self('hi1.4xlarge');
    }

    public static function hpc6a_48xlarge(): self
    {
        return self::$known['hpc6a.48xlarge'] ??= new self('hpc6a.48xlarge');
    }

    public static function hs1_8xlarge(): self
    {
        return self::$known['hs1.8xlarge'] ??= new self('hs1.8xlarge');
    }

    public static function h1_2xlarge(): self
    {
        return self::$known['h1.2xlarge'] ??= new self('h1.2xlarge');
    }

    public static function h1_4xlarge(): self
    {
        return self::$known['h1.4xlarge'] ??= new self('h1.4xlarge');
    }

    public static function h1_8xlarge(): self
    {
        return self::$known['h1.8xlarge'] ??= new self('h1.8xlarge');
    }

    public static function h1_16xlarge(): self
    {
        return self::$known['h1.16xlarge'] ??= new self('h1.16xlarge');
    }

    public static function i2_xlarge(): self
    {
        return self::$known['i2.xlarge'] ??= new self('i2.xlarge');
    }

    public static function i2_2xlarge(): self
    {
        return self::$known['i2.2xlarge'] ??= new self('i2.2xlarge');
    }

    public static function i2_4xlarge(): self
    {
        return self::$known['i2.4xlarge'] ??= new self('i2.4xlarge');
    }

    public static function i2_8xlarge(): self
    {
        return self::$known['i2.8xlarge'] ??= new self('i2.8xlarge');
    }

    public static function i3_large(): self
    {
        return self::$known['i3.large'] ??= new self('i3.large');
    }

    public static function i3_xlarge(): self
    {
        return self::$known['i3.xlarge'] ??= new self('i3.xlarge');
    }

    public static function i3_2xlarge(): self
    {
        return self::$known['i3.2xlarge'] ??= new self('i3.2xlarge');
    }

    public static function i3_4xlarge(): self
    {
        return self::$known['i3.4xlarge'] ??= new self('i3.4xlarge');
    }

    public static function i3_8xlarge(): self
    {
        return self::$known['i3.8xlarge'] ??= new self('i3.8xlarge');
    }

    public static function i3_16xlarge(): self
    {
        return self::$known['i3.16xlarge'] ??= new self('i3.16xlarge');
    }

    public static function i3_metal(): self
    {
        return self::$known['i3.metal'] ??= new self('i3.metal');
    }

    public static function i3en_large(): self
    {
        return self::$known['i3en.large'] ??= new self('i3en.large');
    }

    public static function i3en_xlarge(): self
    {
        return self::$known['i3en.xlarge'] ??= new self('i3en.xlarge');
    }

    public static function i3en_2xlarge(): self
    {
        return self::$known['i3en.2xlarge'] ??= new self('i3en.2xlarge');
    }

    public static function i3en_3xlarge(): self
    {
        return self::$known['i3en.3xlarge'] ??= new self('i3en.3xlarge');
    }

    public static function i3en_6xlarge(): self
    {
        return self::$known['i3en.6xlarge'] ??= new self('i3en.6xlarge');
    }

    public static function i3en_12xlarge(): self
    {
        return self::$known['i3en.12xlarge'] ??= new self('i3en.12xlarge');
    }

    public static function i3en_24xlarge(): self
    {
        return self::$known['i3en.24xlarge'] ??= new self('i3en.24xlarge');
    }

    public static function i3en_metal(): self
    {
        return self::$known['i3en.metal'] ??= new self('i3en.metal');
    }

    public static function im4gn_large(): self
    {
        return self::$known['im4gn.large'] ??= new self('im4gn.large');
    }

    public static function im4gn_xlarge(): self
    {
        return self::$known['im4gn.xlarge'] ??= new self('im4gn.xlarge');
    }

    public static function im4gn_2xlarge(): self
    {
        return self::$known['im4gn.2xlarge'] ??= new self('im4gn.2xlarge');
    }

    public static function im4gn_4xlarge(): self
    {
        return self::$known['im4gn.4xlarge'] ??= new self('im4gn.4xlarge');
    }

    public static function im4gn_8xlarge(): self
    {
        return self::$known['im4gn.8xlarge'] ??= new self('im4gn.8xlarge');
    }

    public static function im4gn_16xlarge(): self
    {
        return self::$known['im4gn.16xlarge'] ??= new self('im4gn.16xlarge');
    }

    public static function inf1_xlarge(): self
    {
        return self::$known['inf1.xlarge'] ??= new self('inf1.xlarge');
    }

    public static function inf1_2xlarge(): self
    {
        return self::$known['inf1.2xlarge'] ??= new self('inf1.2xlarge');
    }

    public static function inf1_6xlarge(): self
    {
        return self::$known['inf1.6xlarge'] ??= new self('inf1.6xlarge');
    }

    public static function inf1_24xlarge(): self
    {
        return self::$known['inf1.24xlarge'] ??= new self('inf1.24xlarge');
    }

    public static function is4gen_medium(): self
    {
        return self::$known['is4gen.medium'] ??= new self('is4gen.medium');
    }

    public static function is4gen_large(): self
    {
        return self::$known['is4gen.large'] ??= new self('is4gen.large');
    }

    public static function is4gen_xlarge(): self
    {
        return self::$known['is4gen.xlarge'] ??= new self('is4gen.xlarge');
    }

    public static function is4gen_2xlarge(): self
    {
        return self::$known['is4gen.2xlarge'] ??= new self('is4gen.2xlarge');
    }

    public static function is4gen_4xlarge(): self
    {
        return self::$known['is4gen.4xlarge'] ??= new self('is4gen.4xlarge');
    }

    public static function is4gen_8xlarge(): self
    {
        return self::$known['is4gen.8xlarge'] ??= new self('is4gen.8xlarge');
    }

    public static function m1_small(): self
    {
        return self::$known['m1.small'] ??= new self('m1.small');
    }

    public static function m1_medium(): self
    {
        return self::$known['m1.medium'] ??= new self('m1.medium');
    }

    public static function m1_large(): self
    {
        return self::$known['m1.large'] ??= new self('m1.large');
    }

    public static function m1_xlarge(): self
    {
        return self::$known['m1.xlarge'] ??= new self('m1.xlarge');
    }

    public static function m2_xlarge(): self
    {
        return self::$known['m2.xlarge'] ??= new self('m2.xlarge');
    }

    public static function m2_2xlarge(): self
    {
        return self::$known['m2.2xlarge'] ??= new self('m2.2xlarge');
    }

    public static function m2_4xlarge(): self
    {
        return self::$known['m2.4xlarge'] ??= new self('m2.4xlarge');
    }

    public static function m3_medium(): self
    {
        return self::$known['m3.medium'] ??= new self('m3.medium');
    }

    public static function m3_large(): self
    {
        return self::$known['m3.large'] ??= new self('m3.large');
    }

    public static function m3_xlarge(): self
    {
        return self::$known['m3.xlarge'] ??= new self('m3.xlarge');
    }

    public static function m3_2xlarge(): self
    {
        return self::$known['m3.2xlarge'] ??= new self('m3.2xlarge');
    }

    public static function m4_large(): self
    {
        return self::$known['m4.large'] ??= new self('m4.large');
    }

    public static function m4_xlarge(): self
    {
        return self::$known['m4.xlarge'] ??= new self('m4.xlarge');
    }

    public static function m4_2xlarge(): self
    {
        return self::$known['m4.2xlarge'] ??= new self('m4.2xlarge');
    }

    public static function m4_4xlarge(): self
    {
        return self::$known['m4.4xlarge'] ??= new self('m4.4xlarge');
    }

    public static function m4_10xlarge(): self
    {
        return self::$known['m4.10xlarge'] ??= new self('m4.10xlarge');
    }

    public static function m4_16xlarge(): self
    {
        return self::$known['m4.16xlarge'] ??= new self('m4.16xlarge');
    }

    public static function m5_large(): self
    {
        return self::$known['m5.large'] ??= new self('m5.large');
    }

    public static function m5_xlarge(): self
    {
        return self::$known['m5.xlarge'] ??= new self('m5.xlarge');
    }

    public static function m5_2xlarge(): self
    {
        return self::$known['m5.2xlarge'] ??= new self('m5.2xlarge');
    }

    public static function m5_4xlarge(): self
    {
        return self::$known['m5.4xlarge'] ??= new self('m5.4xlarge');
    }

    public static function m5_8xlarge(): self
    {
        return self::$known['m5.8xlarge'] ??= new self('m5.8xlarge');
    }

    public static function m5_12xlarge(): self
    {
        return self::$known['m5.12xlarge'] ??= new self('m5.12xlarge');
    }

    public static function m5_16xlarge(): self
    {
        return self::$known['m5.16xlarge'] ??= new self('m5.16xlarge');
    }

    public static function m5_24xlarge(): self
    {
        return self::$known['m5.24xlarge'] ??= new self('m5.24xlarge');
    }

    public static function m5_metal(): self
    {
        return self::$known['m5.metal'] ??= new self('m5.metal');
    }

    public static function m5a_large(): self
    {
        return self::$known['m5a.large'] ??= new self('m5a.large');
    }

    public static function m5a_xlarge(): self
    {
        return self::$known['m5a.xlarge'] ??= new self('m5a.xlarge');
    }

    public static function m5a_2xlarge(): self
    {
        return self::$known['m5a.2xlarge'] ??= new self('m5a.2xlarge');
    }

    public static function m5a_4xlarge(): self
    {
        return self::$known['m5a.4xlarge'] ??= new self('m5a.4xlarge');
    }

    public static function m5a_8xlarge(): self
    {
        return self::$known['m5a.8xlarge'] ??= new self('m5a.8xlarge');
    }

    public static function m5a_12xlarge(): self
    {
        return self::$known['m5a.12xlarge'] ??= new self('m5a.12xlarge');
    }

    public static function m5a_16xlarge(): self
    {
        return self::$known['m5a.16xlarge'] ??= new self('m5a.16xlarge');
    }

    public static function m5a_24xlarge(): self
    {
        return self::$known['m5a.24xlarge'] ??= new self('m5a.24xlarge');
    }

    public static function m5ad_large(): self
    {
        return self::$known['m5ad.large'] ??= new self('m5ad.large');
    }

    public static function m5ad_xlarge(): self
    {
        return self::$known['m5ad.xlarge'] ??= new self('m5ad.xlarge');
    }

    public static function m5ad_2xlarge(): self
    {
        return self::$known['m5ad.2xlarge'] ??= new self('m5ad.2xlarge');
    }

    public static function m5ad_4xlarge(): self
    {
        return self::$known['m5ad.4xlarge'] ??= new self('m5ad.4xlarge');
    }

    public static function m5ad_8xlarge(): self
    {
        return self::$known['m5ad.8xlarge'] ??= new self('m5ad.8xlarge');
    }

    public static function m5ad_12xlarge(): self
    {
        return self::$known['m5ad.12xlarge'] ??= new self('m5ad.12xlarge');
    }

    public static function m5ad_16xlarge(): self
    {
        return self::$known['m5ad.16xlarge'] ??= new self('m5ad.16xlarge');
    }

    public static function m5ad_24xlarge(): self
    {
        return self::$known['m5ad.24xlarge'] ??= new self('m5ad.24xlarge');
    }

    public static function m5d_large(): self
    {
        return self::$known['m5d.large'] ??= new self('m5d.large');
    }

    public static function m5d_xlarge(): self
    {
        return self::$known['m5d.xlarge'] ??= new self('m5d.xlarge');
    }

    public static function m5d_2xlarge(): self
    {
        return self::$known['m5d.2xlarge'] ??= new self('m5d.2xlarge');
    }

    public static function m5d_4xlarge(): self
    {
        return self::$known['m5d.4xlarge'] ??= new self('m5d.4xlarge');
    }

    public static function m5d_8xlarge(): self
    {
        return self::$known['m5d.8xlarge'] ??= new self('m5d.8xlarge');
    }

    public static function m5d_12xlarge(): self
    {
        return self::$known['m5d.12xlarge'] ??= new self('m5d.12xlarge');
    }

    public static function m5d_16xlarge(): self
    {
        return self::$known['m5d.16xlarge'] ??= new self('m5d.16xlarge');
    }

    public static function m5d_24xlarge(): self
    {
        return self::$known['m5d.24xlarge'] ??= new self('m5d.24xlarge');
    }

    public static function m5d_metal(): self
    {
        return self::$known['m5d.metal'] ??= new self('m5d.metal');
    }

    public static function m5dn_large(): self
    {
        return self::$known['m5dn.large'] ??= new self('m5dn.large');
    }

    public static function m5dn_xlarge(): self
    {
        return self::$known['m5dn.xlarge'] ??= new self('m5dn.xlarge');
    }

    public static function m5dn_2xlarge(): self
    {
        return self::$known['m5dn.2xlarge'] ??= new self('m5dn.2xlarge');
    }

    public static function m5dn_4xlarge(): self
    {
        return self::$known['m5dn.4xlarge'] ??= new self('m5dn.4xlarge');
    }

    public static function m5dn_8xlarge(): self
    {
        return self::$known['m5dn.8xlarge'] ??= new self('m5dn.8xlarge');
    }

    public static function m5dn_12xlarge(): self
    {
        return self::$known['m5dn.12xlarge'] ??= new self('m5dn.12xlarge');
    }

    public static function m5dn_16xlarge(): self
    {
        return self::$known['m5dn.16xlarge'] ??= new self('m5dn.16xlarge');
    }

    public static function m5dn_24xlarge(): self
    {
        return self::$known['m5dn.24xlarge'] ??= new self('m5dn.24xlarge');
    }

    public static function m5dn_metal(): self
    {
        return self::$known['m5dn.metal'] ??= new self('m5dn.metal');
    }

    public static function m5n_large(): self
    {
        return self::$known['m5n.large'] ??= new self('m5n.large');
    }

    public static function m5n_xlarge(): self
    {
        return self::$known['m5n.xlarge'] ??= new self('m5n.xlarge');
    }

    public static function m5n_2xlarge(): self
    {
        return self::$known['m5n.2xlarge'] ??= new self('m5n.2xlarge');
    }

    public static function m5n_4xlarge(): self
    {
        return self::$known['m5n.4xlarge'] ??= new self('m5n.4xlarge');
    }

    public static function m5n_8xlarge(): self
    {
        return self::$known['m5n.8xlarge'] ??= new self('m5n.8xlarge');
    }

    public static function m5n_12xlarge(): self
    {
        return self::$known['m5n.12xlarge'] ??= new self('m5n.12xlarge');
    }

    public static function m5n_16xlarge(): self
    {
        return self::$known['m5n.16xlarge'] ??= new self('m5n.16xlarge');
    }

    public static function m5n_24xlarge(): self
    {
        return self::$known['m5n.24xlarge'] ??= new self('m5n.24xlarge');
    }

    public static function m5n_metal(): self
    {
        return self::$known['m5n.metal'] ??= new self('m5n.metal');
    }

    public static function m5zn_large(): self
    {
        return self::$known['m5zn.large'] ??= new self('m5zn.large');
    }

    public static function m5zn_xlarge(): self
    {
        return self::$known['m5zn.xlarge'] ??= new self('m5zn.xlarge');
    }

    public static function m5zn_2xlarge(): self
    {
        return self::$known['m5zn.2xlarge'] ??= new self('m5zn.2xlarge');
    }

    public static function m5zn_3xlarge(): self
    {
        return self::$known['m5zn.3xlarge'] ??= new self('m5zn.3xlarge');
    }

    public static function m5zn_6xlarge(): self
    {
        return self::$known['m5zn.6xlarge'] ??= new self('m5zn.6xlarge');
    }

    public static function m5zn_12xlarge(): self
    {
        return self::$known['m5zn.12xlarge'] ??= new self('m5zn.12xlarge');
    }

    public static function m5zn_metal(): self
    {
        return self::$known['m5zn.metal'] ??= new self('m5zn.metal');
    }

    public static function m6a_large(): self
    {
        return self::$known['m6a.large'] ??= new self('m6a.large');
    }

    public static function m6a_xlarge(): self
    {
        return self::$known['m6a.xlarge'] ??= new self('m6a.xlarge');
    }

    public static function m6a_2xlarge(): self
    {
        return self::$known['m6a.2xlarge'] ??= new self('m6a.2xlarge');
    }

    public static function m6a_4xlarge(): self
    {
        return self::$known['m6a.4xlarge'] ??= new self('m6a.4xlarge');
    }

    public static function m6a_8xlarge(): self
    {
        return self::$known['m6a.8xlarge'] ??= new self('m6a.8xlarge');
    }

    public static function m6a_12xlarge(): self
    {
        return self::$known['m6a.12xlarge'] ??= new self('m6a.12xlarge');
    }

    public static function m6a_16xlarge(): self
    {
        return self::$known['m6a.16xlarge'] ??= new self('m6a.16xlarge');
    }

    public static function m6a_24xlarge(): self
    {
        return self::$known['m6a.24xlarge'] ??= new self('m6a.24xlarge');
    }

    public static function m6a_32xlarge(): self
    {
        return self::$known['m6a.32xlarge'] ??= new self('m6a.32xlarge');
    }

    public static function m6a_48xlarge(): self
    {
        return self::$known['m6a.48xlarge'] ??= new self('m6a.48xlarge');
    }

    public static function m6g_metal(): self
    {
        return self::$known['m6g.metal'] ??= new self('m6g.metal');
    }

    public static function m6g_medium(): self
    {
        return self::$known['m6g.medium'] ??= new self('m6g.medium');
    }

    public static function m6g_large(): self
    {
        return self::$known['m6g.large'] ??= new self('m6g.large');
    }

    public static function m6g_xlarge(): self
    {
        return self::$known['m6g.xlarge'] ??= new self('m6g.xlarge');
    }

    public static function m6g_2xlarge(): self
    {
        return self::$known['m6g.2xlarge'] ??= new self('m6g.2xlarge');
    }

    public static function m6g_4xlarge(): self
    {
        return self::$known['m6g.4xlarge'] ??= new self('m6g.4xlarge');
    }

    public static function m6g_8xlarge(): self
    {
        return self::$known['m6g.8xlarge'] ??= new self('m6g.8xlarge');
    }

    public static function m6g_12xlarge(): self
    {
        return self::$known['m6g.12xlarge'] ??= new self('m6g.12xlarge');
    }

    public static function m6g_16xlarge(): self
    {
        return self::$known['m6g.16xlarge'] ??= new self('m6g.16xlarge');
    }

    public static function m6gd_metal(): self
    {
        return self::$known['m6gd.metal'] ??= new self('m6gd.metal');
    }

    public static function m6gd_medium(): self
    {
        return self::$known['m6gd.medium'] ??= new self('m6gd.medium');
    }

    public static function m6gd_large(): self
    {
        return self::$known['m6gd.large'] ??= new self('m6gd.large');
    }

    public static function m6gd_xlarge(): self
    {
        return self::$known['m6gd.xlarge'] ??= new self('m6gd.xlarge');
    }

    public static function m6gd_2xlarge(): self
    {
        return self::$known['m6gd.2xlarge'] ??= new self('m6gd.2xlarge');
    }

    public static function m6gd_4xlarge(): self
    {
        return self::$known['m6gd.4xlarge'] ??= new self('m6gd.4xlarge');
    }

    public static function m6gd_8xlarge(): self
    {
        return self::$known['m6gd.8xlarge'] ??= new self('m6gd.8xlarge');
    }

    public static function m6gd_12xlarge(): self
    {
        return self::$known['m6gd.12xlarge'] ??= new self('m6gd.12xlarge');
    }

    public static function m6gd_16xlarge(): self
    {
        return self::$known['m6gd.16xlarge'] ??= new self('m6gd.16xlarge');
    }

    public static function m6i_large(): self
    {
        return self::$known['m6i.large'] ??= new self('m6i.large');
    }

    public static function m6i_xlarge(): self
    {
        return self::$known['m6i.xlarge'] ??= new self('m6i.xlarge');
    }

    public static function m6i_2xlarge(): self
    {
        return self::$known['m6i.2xlarge'] ??= new self('m6i.2xlarge');
    }

    public static function m6i_4xlarge(): self
    {
        return self::$known['m6i.4xlarge'] ??= new self('m6i.4xlarge');
    }

    public static function m6i_8xlarge(): self
    {
        return self::$known['m6i.8xlarge'] ??= new self('m6i.8xlarge');
    }

    public static function m6i_12xlarge(): self
    {
        return self::$known['m6i.12xlarge'] ??= new self('m6i.12xlarge');
    }

    public static function m6i_16xlarge(): self
    {
        return self::$known['m6i.16xlarge'] ??= new self('m6i.16xlarge');
    }

    public static function m6i_24xlarge(): self
    {
        return self::$known['m6i.24xlarge'] ??= new self('m6i.24xlarge');
    }

    public static function m6i_32xlarge(): self
    {
        return self::$known['m6i.32xlarge'] ??= new self('m6i.32xlarge');
    }

    public static function m6i_metal(): self
    {
        return self::$known['m6i.metal'] ??= new self('m6i.metal');
    }

    public static function mac1_metal(): self
    {
        return self::$known['mac1.metal'] ??= new self('mac1.metal');
    }

    public static function p2_xlarge(): self
    {
        return self::$known['p2.xlarge'] ??= new self('p2.xlarge');
    }

    public static function p2_8xlarge(): self
    {
        return self::$known['p2.8xlarge'] ??= new self('p2.8xlarge');
    }

    public static function p2_16xlarge(): self
    {
        return self::$known['p2.16xlarge'] ??= new self('p2.16xlarge');
    }

    public static function p3_2xlarge(): self
    {
        return self::$known['p3.2xlarge'] ??= new self('p3.2xlarge');
    }

    public static function p3_8xlarge(): self
    {
        return self::$known['p3.8xlarge'] ??= new self('p3.8xlarge');
    }

    public static function p3_16xlarge(): self
    {
        return self::$known['p3.16xlarge'] ??= new self('p3.16xlarge');
    }

    public static function p3dn_24xlarge(): self
    {
        return self::$known['p3dn.24xlarge'] ??= new self('p3dn.24xlarge');
    }

    public static function p4d_24xlarge(): self
    {
        return self::$known['p4d.24xlarge'] ??= new self('p4d.24xlarge');
    }

    public static function r3_large(): self
    {
        return self::$known['r3.large'] ??= new self('r3.large');
    }

    public static function r3_xlarge(): self
    {
        return self::$known['r3.xlarge'] ??= new self('r3.xlarge');
    }

    public static function r3_2xlarge(): self
    {
        return self::$known['r3.2xlarge'] ??= new self('r3.2xlarge');
    }

    public static function r3_4xlarge(): self
    {
        return self::$known['r3.4xlarge'] ??= new self('r3.4xlarge');
    }

    public static function r3_8xlarge(): self
    {
        return self::$known['r3.8xlarge'] ??= new self('r3.8xlarge');
    }

    public static function r4_large(): self
    {
        return self::$known['r4.large'] ??= new self('r4.large');
    }

    public static function r4_xlarge(): self
    {
        return self::$known['r4.xlarge'] ??= new self('r4.xlarge');
    }

    public static function r4_2xlarge(): self
    {
        return self::$known['r4.2xlarge'] ??= new self('r4.2xlarge');
    }

    public static function r4_4xlarge(): self
    {
        return self::$known['r4.4xlarge'] ??= new self('r4.4xlarge');
    }

    public static function r4_8xlarge(): self
    {
        return self::$known['r4.8xlarge'] ??= new self('r4.8xlarge');
    }

    public static function r4_16xlarge(): self
    {
        return self::$known['r4.16xlarge'] ??= new self('r4.16xlarge');
    }

    public static function r5_large(): self
    {
        return self::$known['r5.large'] ??= new self('r5.large');
    }

    public static function r5_xlarge(): self
    {
        return self::$known['r5.xlarge'] ??= new self('r5.xlarge');
    }

    public static function r5_2xlarge(): self
    {
        return self::$known['r5.2xlarge'] ??= new self('r5.2xlarge');
    }

    public static function r5_4xlarge(): self
    {
        return self::$known['r5.4xlarge'] ??= new self('r5.4xlarge');
    }

    public static function r5_8xlarge(): self
    {
        return self::$known['r5.8xlarge'] ??= new self('r5.8xlarge');
    }

    public static function r5_12xlarge(): self
    {
        return self::$known['r5.12xlarge'] ??= new self('r5.12xlarge');
    }

    public static function r5_16xlarge(): self
    {
        return self::$known['r5.16xlarge'] ??= new self('r5.16xlarge');
    }

    public static function r5_24xlarge(): self
    {
        return self::$known['r5.24xlarge'] ??= new self('r5.24xlarge');
    }

    public static function r5_metal(): self
    {
        return self::$known['r5.metal'] ??= new self('r5.metal');
    }

    public static function r5a_large(): self
    {
        return self::$known['r5a.large'] ??= new self('r5a.large');
    }

    public static function r5a_xlarge(): self
    {
        return self::$known['r5a.xlarge'] ??= new self('r5a.xlarge');
    }

    public static function r5a_2xlarge(): self
    {
        return self::$known['r5a.2xlarge'] ??= new self('r5a.2xlarge');
    }

    public static function r5a_4xlarge(): self
    {
        return self::$known['r5a.4xlarge'] ??= new self('r5a.4xlarge');
    }

    public static function r5a_8xlarge(): self
    {
        return self::$known['r5a.8xlarge'] ??= new self('r5a.8xlarge');
    }

    public static function r5a_12xlarge(): self
    {
        return self::$known['r5a.12xlarge'] ??= new self('r5a.12xlarge');
    }

    public static function r5a_16xlarge(): self
    {
        return self::$known['r5a.16xlarge'] ??= new self('r5a.16xlarge');
    }

    public static function r5a_24xlarge(): self
    {
        return self::$known['r5a.24xlarge'] ??= new self('r5a.24xlarge');
    }

    public static function r5ad_large(): self
    {
        return self::$known['r5ad.large'] ??= new self('r5ad.large');
    }

    public static function r5ad_xlarge(): self
    {
        return self::$known['r5ad.xlarge'] ??= new self('r5ad.xlarge');
    }

    public static function r5ad_2xlarge(): self
    {
        return self::$known['r5ad.2xlarge'] ??= new self('r5ad.2xlarge');
    }

    public static function r5ad_4xlarge(): self
    {
        return self::$known['r5ad.4xlarge'] ??= new self('r5ad.4xlarge');
    }

    public static function r5ad_8xlarge(): self
    {
        return self::$known['r5ad.8xlarge'] ??= new self('r5ad.8xlarge');
    }

    public static function r5ad_12xlarge(): self
    {
        return self::$known['r5ad.12xlarge'] ??= new self('r5ad.12xlarge');
    }

    public static function r5ad_16xlarge(): self
    {
        return self::$known['r5ad.16xlarge'] ??= new self('r5ad.16xlarge');
    }

    public static function r5ad_24xlarge(): self
    {
        return self::$known['r5ad.24xlarge'] ??= new self('r5ad.24xlarge');
    }

    public static function r5b_large(): self
    {
        return self::$known['r5b.large'] ??= new self('r5b.large');
    }

    public static function r5b_xlarge(): self
    {
        return self::$known['r5b.xlarge'] ??= new self('r5b.xlarge');
    }

    public static function r5b_2xlarge(): self
    {
        return self::$known['r5b.2xlarge'] ??= new self('r5b.2xlarge');
    }

    public static function r5b_4xlarge(): self
    {
        return self::$known['r5b.4xlarge'] ??= new self('r5b.4xlarge');
    }

    public static function r5b_8xlarge(): self
    {
        return self::$known['r5b.8xlarge'] ??= new self('r5b.8xlarge');
    }

    public static function r5b_12xlarge(): self
    {
        return self::$known['r5b.12xlarge'] ??= new self('r5b.12xlarge');
    }

    public static function r5b_16xlarge(): self
    {
        return self::$known['r5b.16xlarge'] ??= new self('r5b.16xlarge');
    }

    public static function r5b_24xlarge(): self
    {
        return self::$known['r5b.24xlarge'] ??= new self('r5b.24xlarge');
    }

    public static function r5b_metal(): self
    {
        return self::$known['r5b.metal'] ??= new self('r5b.metal');
    }

    public static function r5d_large(): self
    {
        return self::$known['r5d.large'] ??= new self('r5d.large');
    }

    public static function r5d_xlarge(): self
    {
        return self::$known['r5d.xlarge'] ??= new self('r5d.xlarge');
    }

    public static function r5d_2xlarge(): self
    {
        return self::$known['r5d.2xlarge'] ??= new self('r5d.2xlarge');
    }

    public static function r5d_4xlarge(): self
    {
        return self::$known['r5d.4xlarge'] ??= new self('r5d.4xlarge');
    }

    public static function r5d_8xlarge(): self
    {
        return self::$known['r5d.8xlarge'] ??= new self('r5d.8xlarge');
    }

    public static function r5d_12xlarge(): self
    {
        return self::$known['r5d.12xlarge'] ??= new self('r5d.12xlarge');
    }

    public static function r5d_16xlarge(): self
    {
        return self::$known['r5d.16xlarge'] ??= new self('r5d.16xlarge');
    }

    public static function r5d_24xlarge(): self
    {
        return self::$known['r5d.24xlarge'] ??= new self('r5d.24xlarge');
    }

    public static function r5d_metal(): self
    {
        return self::$known['r5d.metal'] ??= new self('r5d.metal');
    }

    public static function r5dn_large(): self
    {
        return self::$known['r5dn.large'] ??= new self('r5dn.large');
    }

    public static function r5dn_xlarge(): self
    {
        return self::$known['r5dn.xlarge'] ??= new self('r5dn.xlarge');
    }

    public static function r5dn_2xlarge(): self
    {
        return self::$known['r5dn.2xlarge'] ??= new self('r5dn.2xlarge');
    }

    public static function r5dn_4xlarge(): self
    {
        return self::$known['r5dn.4xlarge'] ??= new self('r5dn.4xlarge');
    }

    public static function r5dn_8xlarge(): self
    {
        return self::$known['r5dn.8xlarge'] ??= new self('r5dn.8xlarge');
    }

    public static function r5dn_12xlarge(): self
    {
        return self::$known['r5dn.12xlarge'] ??= new self('r5dn.12xlarge');
    }

    public static function r5dn_16xlarge(): self
    {
        return self::$known['r5dn.16xlarge'] ??= new self('r5dn.16xlarge');
    }

    public static function r5dn_24xlarge(): self
    {
        return self::$known['r5dn.24xlarge'] ??= new self('r5dn.24xlarge');
    }

    public static function r5dn_metal(): self
    {
        return self::$known['r5dn.metal'] ??= new self('r5dn.metal');
    }

    public static function r5n_large(): self
    {
        return self::$known['r5n.large'] ??= new self('r5n.large');
    }

    public static function r5n_xlarge(): self
    {
        return self::$known['r5n.xlarge'] ??= new self('r5n.xlarge');
    }

    public static function r5n_2xlarge(): self
    {
        return self::$known['r5n.2xlarge'] ??= new self('r5n.2xlarge');
    }

    public static function r5n_4xlarge(): self
    {
        return self::$known['r5n.4xlarge'] ??= new self('r5n.4xlarge');
    }

    public static function r5n_8xlarge(): self
    {
        return self::$known['r5n.8xlarge'] ??= new self('r5n.8xlarge');
    }

    public static function r5n_12xlarge(): self
    {
        return self::$known['r5n.12xlarge'] ??= new self('r5n.12xlarge');
    }

    public static function r5n_16xlarge(): self
    {
        return self::$known['r5n.16xlarge'] ??= new self('r5n.16xlarge');
    }

    public static function r5n_24xlarge(): self
    {
        return self::$known['r5n.24xlarge'] ??= new self('r5n.24xlarge');
    }

    public static function r5n_metal(): self
    {
        return self::$known['r5n.metal'] ??= new self('r5n.metal');
    }

    public static function r6g_medium(): self
    {
        return self::$known['r6g.medium'] ??= new self('r6g.medium');
    }

    public static function r6g_large(): self
    {
        return self::$known['r6g.large'] ??= new self('r6g.large');
    }

    public static function r6g_xlarge(): self
    {
        return self::$known['r6g.xlarge'] ??= new self('r6g.xlarge');
    }

    public static function r6g_2xlarge(): self
    {
        return self::$known['r6g.2xlarge'] ??= new self('r6g.2xlarge');
    }

    public static function r6g_4xlarge(): self
    {
        return self::$known['r6g.4xlarge'] ??= new self('r6g.4xlarge');
    }

    public static function r6g_8xlarge(): self
    {
        return self::$known['r6g.8xlarge'] ??= new self('r6g.8xlarge');
    }

    public static function r6g_12xlarge(): self
    {
        return self::$known['r6g.12xlarge'] ??= new self('r6g.12xlarge');
    }

    public static function r6g_16xlarge(): self
    {
        return self::$known['r6g.16xlarge'] ??= new self('r6g.16xlarge');
    }

    public static function r6g_metal(): self
    {
        return self::$known['r6g.metal'] ??= new self('r6g.metal');
    }

    public static function r6gd_medium(): self
    {
        return self::$known['r6gd.medium'] ??= new self('r6gd.medium');
    }

    public static function r6gd_large(): self
    {
        return self::$known['r6gd.large'] ??= new self('r6gd.large');
    }

    public static function r6gd_xlarge(): self
    {
        return self::$known['r6gd.xlarge'] ??= new self('r6gd.xlarge');
    }

    public static function r6gd_2xlarge(): self
    {
        return self::$known['r6gd.2xlarge'] ??= new self('r6gd.2xlarge');
    }

    public static function r6gd_4xlarge(): self
    {
        return self::$known['r6gd.4xlarge'] ??= new self('r6gd.4xlarge');
    }

    public static function r6gd_8xlarge(): self
    {
        return self::$known['r6gd.8xlarge'] ??= new self('r6gd.8xlarge');
    }

    public static function r6gd_12xlarge(): self
    {
        return self::$known['r6gd.12xlarge'] ??= new self('r6gd.12xlarge');
    }

    public static function r6gd_16xlarge(): self
    {
        return self::$known['r6gd.16xlarge'] ??= new self('r6gd.16xlarge');
    }

    public static function r6gd_metal(): self
    {
        return self::$known['r6gd.metal'] ??= new self('r6gd.metal');
    }

    public static function r6i_large(): self
    {
        return self::$known['r6i.large'] ??= new self('r6i.large');
    }

    public static function r6i_xlarge(): self
    {
        return self::$known['r6i.xlarge'] ??= new self('r6i.xlarge');
    }

    public static function r6i_2xlarge(): self
    {
        return self::$known['r6i.2xlarge'] ??= new self('r6i.2xlarge');
    }

    public static function r6i_4xlarge(): self
    {
        return self::$known['r6i.4xlarge'] ??= new self('r6i.4xlarge');
    }

    public static function r6i_8xlarge(): self
    {
        return self::$known['r6i.8xlarge'] ??= new self('r6i.8xlarge');
    }

    public static function r6i_12xlarge(): self
    {
        return self::$known['r6i.12xlarge'] ??= new self('r6i.12xlarge');
    }

    public static function r6i_16xlarge(): self
    {
        return self::$known['r6i.16xlarge'] ??= new self('r6i.16xlarge');
    }

    public static function r6i_24xlarge(): self
    {
        return self::$known['r6i.24xlarge'] ??= new self('r6i.24xlarge');
    }

    public static function r6i_32xlarge(): self
    {
        return self::$known['r6i.32xlarge'] ??= new self('r6i.32xlarge');
    }

    public static function r6i_metal(): self
    {
        return self::$known['r6i.metal'] ??= new self('r6i.metal');
    }

    public static function t1_micro(): self
    {
        return self::$known['t1.micro'] ??= new self('t1.micro');
    }

    public static function t2_nano(): self
    {
        return self::$known['t2.nano'] ??= new self('t2.nano');
    }

    public static function t2_micro(): self
    {
        return self::$known['t2.micro'] ??= new self('t2.micro');
    }

    public static function t2_small(): self
    {
        return self::$known['t2.small'] ??= new self('t2.small');
    }

    public static function t2_medium(): self
    {
        return self::$known['t2.medium'] ??= new self('t2.medium');
    }

    public static function t2_large(): self
    {
        return self::$known['t2.large'] ??= new self('t2.large');
    }

    public static function t2_xlarge(): self
    {
        return self::$known['t2.xlarge'] ??= new self('t2.xlarge');
    }

    public static function t2_2xlarge(): self
    {
        return self::$known['t2.2xlarge'] ??= new self('t2.2xlarge');
    }

    public static function t3_nano(): self
    {
        return self::$known['t3.nano'] ??= new self('t3.nano');
    }

    public static function t3_micro(): self
    {
        return self::$known['t3.micro'] ??= new self('t3.micro');
    }

    public static function t3_small(): self
    {
        return self::$known['t3.small'] ??= new self('t3.small');
    }

    public static function t3_medium(): self
    {
        return self::$known['t3.medium'] ??= new self('t3.medium');
    }

    public static function t3_large(): self
    {
        return self::$known['t3.large'] ??= new self('t3.large');
    }

    public static function t3_xlarge(): self
    {
        return self::$known['t3.xlarge'] ??= new self('t3.xlarge');
    }

    public static function t3_2xlarge(): self
    {
        return self::$known['t3.2xlarge'] ??= new self('t3.2xlarge');
    }

    public static function t3a_nano(): self
    {
        return self::$known['t3a.nano'] ??= new self('t3a.nano');
    }

    public static function t3a_micro(): self
    {
        return self::$known['t3a.micro'] ??= new self('t3a.micro');
    }

    public static function t3a_small(): self
    {
        return self::$known['t3a.small'] ??= new self('t3a.small');
    }

    public static function t3a_medium(): self
    {
        return self::$known['t3a.medium'] ??= new self('t3a.medium');
    }

    public static function t3a_large(): self
    {
        return self::$known['t3a.large'] ??= new self('t3a.large');
    }

    public static function t3a_xlarge(): self
    {
        return self::$known['t3a.xlarge'] ??= new self('t3a.xlarge');
    }

    public static function t3a_2xlarge(): self
    {
        return self::$known['t3a.2xlarge'] ??= new self('t3a.2xlarge');
    }

    public static function t4g_nano(): self
    {
        return self::$known['t4g.nano'] ??= new self('t4g.nano');
    }

    public static function t4g_micro(): self
    {
        return self::$known['t4g.micro'] ??= new self('t4g.micro');
    }

    public static function t4g_small(): self
    {
        return self::$known['t4g.small'] ??= new self('t4g.small');
    }

    public static function t4g_medium(): self
    {
        return self::$known['t4g.medium'] ??= new self('t4g.medium');
    }

    public static function t4g_large(): self
    {
        return self::$known['t4g.large'] ??= new self('t4g.large');
    }

    public static function t4g_xlarge(): self
    {
        return self::$known['t4g.xlarge'] ??= new self('t4g.xlarge');
    }

    public static function t4g_2xlarge(): self
    {
        return self::$known['t4g.2xlarge'] ??= new self('t4g.2xlarge');
    }

    public static function u_6tb1_56xlarge(): self
    {
        return self::$known['u-6tb1.56xlarge'] ??= new self('u-6tb1.56xlarge');
    }

    public static function u_6tb1_112xlarge(): self
    {
        return self::$known['u-6tb1.112xlarge'] ??= new self('u-6tb1.112xlarge');
    }

    public static function u_9tb1_112xlarge(): self
    {
        return self::$known['u-9tb1.112xlarge'] ??= new self('u-9tb1.112xlarge');
    }

    public static function u_12tb1_112xlarge(): self
    {
        return self::$known['u-12tb1.112xlarge'] ??= new self('u-12tb1.112xlarge');
    }

    public static function u_6tb1_metal(): self
    {
        return self::$known['u-6tb1.metal'] ??= new self('u-6tb1.metal');
    }

    public static function u_9tb1_metal(): self
    {
        return self::$known['u-9tb1.metal'] ??= new self('u-9tb1.metal');
    }

    public static function u_12tb1_metal(): self
    {
        return self::$known['u-12tb1.metal'] ??= new self('u-12tb1.metal');
    }

    public static function u_18tb1_metal(): self
    {
        return self::$known['u-18tb1.metal'] ??= new self('u-18tb1.metal');
    }

    public static function u_24tb1_metal(): self
    {
        return self::$known['u-24tb1.metal'] ??= new self('u-24tb1.metal');
    }

    public static function vt1_3xlarge(): self
    {
        return self::$known['vt1.3xlarge'] ??= new self('vt1.3xlarge');
    }

    public static function vt1_6xlarge(): self
    {
        return self::$known['vt1.6xlarge'] ??= new self('vt1.6xlarge');
    }

    public static function vt1_24xlarge(): self
    {
        return self::$known['vt1.24xlarge'] ??= new self('vt1.24xlarge');
    }

    public static function x1_16xlarge(): self
    {
        return self::$known['x1.16xlarge'] ??= new self('x1.16xlarge');
    }

    public static function x1_32xlarge(): self
    {
        return self::$known['x1.32xlarge'] ??= new self('x1.32xlarge');
    }

    public static function x1e_xlarge(): self
    {
        return self::$known['x1e.xlarge'] ??= new self('x1e.xlarge');
    }

    public static function x1e_2xlarge(): self
    {
        return self::$known['x1e.2xlarge'] ??= new self('x1e.2xlarge');
    }

    public static function x1e_4xlarge(): self
    {
        return self::$known['x1e.4xlarge'] ??= new self('x1e.4xlarge');
    }

    public static function x1e_8xlarge(): self
    {
        return self::$known['x1e.8xlarge'] ??= new self('x1e.8xlarge');
    }

    public static function x1e_16xlarge(): self
    {
        return self::$known['x1e.16xlarge'] ??= new self('x1e.16xlarge');
    }

    public static function x1e_32xlarge(): self
    {
        return self::$known['x1e.32xlarge'] ??= new self('x1e.32xlarge');
    }

    public static function x2iezn_2xlarge(): self
    {
        return self::$known['x2iezn.2xlarge'] ??= new self('x2iezn.2xlarge');
    }

    public static function x2iezn_4xlarge(): self
    {
        return self::$known['x2iezn.4xlarge'] ??= new self('x2iezn.4xlarge');
    }

    public static function x2iezn_6xlarge(): self
    {
        return self::$known['x2iezn.6xlarge'] ??= new self('x2iezn.6xlarge');
    }

    public static function x2iezn_8xlarge(): self
    {
        return self::$known['x2iezn.8xlarge'] ??= new self('x2iezn.8xlarge');
    }

    public static function x2iezn_12xlarge(): self
    {
        return self::$known['x2iezn.12xlarge'] ??= new self('x2iezn.12xlarge');
    }

    public static function x2iezn_metal(): self
    {
        return self::$known['x2iezn.metal'] ??= new self('x2iezn.metal');
    }

    public static function x2gd_medium(): self
    {
        return self::$known['x2gd.medium'] ??= new self('x2gd.medium');
    }

    public static function x2gd_large(): self
    {
        return self::$known['x2gd.large'] ??= new self('x2gd.large');
    }

    public static function x2gd_xlarge(): self
    {
        return self::$known['x2gd.xlarge'] ??= new self('x2gd.xlarge');
    }

    public static function x2gd_2xlarge(): self
    {
        return self::$known['x2gd.2xlarge'] ??= new self('x2gd.2xlarge');
    }

    public static function x2gd_4xlarge(): self
    {
        return self::$known['x2gd.4xlarge'] ??= new self('x2gd.4xlarge');
    }

    public static function x2gd_8xlarge(): self
    {
        return self::$known['x2gd.8xlarge'] ??= new self('x2gd.8xlarge');
    }

    public static function x2gd_12xlarge(): self
    {
        return self::$known['x2gd.12xlarge'] ??= new self('x2gd.12xlarge');
    }

    public static function x2gd_16xlarge(): self
    {
        return self::$known['x2gd.16xlarge'] ??= new self('x2gd.16xlarge');
    }

    public static function x2gd_metal(): self
    {
        return self::$known['x2gd.metal'] ??= new self('x2gd.metal');
    }

    public static function z1d_large(): self
    {
        return self::$known['z1d.large'] ??= new self('z1d.large');
    }

    public static function z1d_xlarge(): self
    {
        return self::$known['z1d.xlarge'] ??= new self('z1d.xlarge');
    }

    public static function z1d_2xlarge(): self
    {
        return self::$known['z1d.2xlarge'] ??= new self('z1d.2xlarge');
    }

    public static function z1d_3xlarge(): self
    {
        return self::$known['z1d.3xlarge'] ??= new self('z1d.3xlarge');
    }

    public static function z1d_6xlarge(): self
    {
        return self::$known['z1d.6xlarge'] ??= new self('z1d.6xlarge');
    }

    public static function z1d_12xlarge(): self
    {
        return self::$known['z1d.12xlarge'] ??= new self('z1d.12xlarge');
    }

    public static function z1d_metal(): self
    {
        return self::$known['z1d.metal'] ??= new self('z1d.metal');
    }

    public static function x2idn_16xlarge(): self
    {
        return self::$known['x2idn.16xlarge'] ??= new self('x2idn.16xlarge');
    }

    public static function x2idn_24xlarge(): self
    {
        return self::$known['x2idn.24xlarge'] ??= new self('x2idn.24xlarge');
    }

    public static function x2idn_32xlarge(): self
    {
        return self::$known['x2idn.32xlarge'] ??= new self('x2idn.32xlarge');
    }

    public static function x2iedn_xlarge(): self
    {
        return self::$known['x2iedn.xlarge'] ??= new self('x2iedn.xlarge');
    }

    public static function x2iedn_2xlarge(): self
    {
        return self::$known['x2iedn.2xlarge'] ??= new self('x2iedn.2xlarge');
    }

    public static function x2iedn_4xlarge(): self
    {
        return self::$known['x2iedn.4xlarge'] ??= new self('x2iedn.4xlarge');
    }

    public static function x2iedn_8xlarge(): self
    {
        return self::$known['x2iedn.8xlarge'] ??= new self('x2iedn.8xlarge');
    }

    public static function x2iedn_16xlarge(): self
    {
        return self::$known['x2iedn.16xlarge'] ??= new self('x2iedn.16xlarge');
    }

    public static function x2iedn_24xlarge(): self
    {
        return self::$known['x2iedn.24xlarge'] ??= new self('x2iedn.24xlarge');
    }

    public static function x2iedn_32xlarge(): self
    {
        return self::$known['x2iedn.32xlarge'] ??= new self('x2iedn.32xlarge');
    }

    public static function c6a_large(): self
    {
        return self::$known['c6a.large'] ??= new self('c6a.large');
    }

    public static function c6a_xlarge(): self
    {
        return self::$known['c6a.xlarge'] ??= new self('c6a.xlarge');
    }

    public static function c6a_2xlarge(): self
    {
        return self::$known['c6a.2xlarge'] ??= new self('c6a.2xlarge');
    }

    public static function c6a_4xlarge(): self
    {
        return self::$known['c6a.4xlarge'] ??= new self('c6a.4xlarge');
    }

    public static function c6a_8xlarge(): self
    {
        return self::$known['c6a.8xlarge'] ??= new self('c6a.8xlarge');
    }

    public static function c6a_12xlarge(): self
    {
        return self::$known['c6a.12xlarge'] ??= new self('c6a.12xlarge');
    }

    public static function c6a_16xlarge(): self
    {
        return self::$known['c6a.16xlarge'] ??= new self('c6a.16xlarge');
    }

    public static function c6a_24xlarge(): self
    {
        return self::$known['c6a.24xlarge'] ??= new self('c6a.24xlarge');
    }

    public static function c6a_32xlarge(): self
    {
        return self::$known['c6a.32xlarge'] ??= new self('c6a.32xlarge');
    }

    public static function c6a_48xlarge(): self
    {
        return self::$known['c6a.48xlarge'] ??= new self('c6a.48xlarge');
    }

    public static function c6a_metal(): self
    {
        return self::$known['c6a.metal'] ??= new self('c6a.metal');
    }

    public static function m6a_metal(): self
    {
        return self::$known['m6a.metal'] ??= new self('m6a.metal');
    }

    public static function i4i_large(): self
    {
        return self::$known['i4i.large'] ??= new self('i4i.large');
    }

    public static function i4i_xlarge(): self
    {
        return self::$known['i4i.xlarge'] ??= new self('i4i.xlarge');
    }

    public static function i4i_2xlarge(): self
    {
        return self::$known['i4i.2xlarge'] ??= new self('i4i.2xlarge');
    }

    public static function i4i_4xlarge(): self
    {
        return self::$known['i4i.4xlarge'] ??= new self('i4i.4xlarge');
    }

    public static function i4i_8xlarge(): self
    {
        return self::$known['i4i.8xlarge'] ??= new self('i4i.8xlarge');
    }

    public static function i4i_16xlarge(): self
    {
        return self::$known['i4i.16xlarge'] ??= new self('i4i.16xlarge');
    }

    public static function i4i_32xlarge(): self
    {
        return self::$known['i4i.32xlarge'] ??= new self('i4i.32xlarge');
    }

    public static function i4i_metal(): self
    {
        return self::$known['i4i.metal'] ??= new self('i4i.metal');
    }

    public static function x2idn_metal(): self
    {
        return self::$known['x2idn.metal'] ??= new self('x2idn.metal');
    }

    public static function x2iedn_metal(): self
    {
        return self::$known['x2iedn.metal'] ??= new self('x2iedn.metal');
    }

    public static function c7g_medium(): self
    {
        return self::$known['c7g.medium'] ??= new self('c7g.medium');
    }

    public static function c7g_large(): self
    {
        return self::$known['c7g.large'] ??= new self('c7g.large');
    }

    public static function c7g_xlarge(): self
    {
        return self::$known['c7g.xlarge'] ??= new self('c7g.xlarge');
    }

    public static function c7g_2xlarge(): self
    {
        return self::$known['c7g.2xlarge'] ??= new self('c7g.2xlarge');
    }

    public static function c7g_4xlarge(): self
    {
        return self::$known['c7g.4xlarge'] ??= new self('c7g.4xlarge');
    }

    public static function c7g_8xlarge(): self
    {
        return self::$known['c7g.8xlarge'] ??= new self('c7g.8xlarge');
    }

    public static function c7g_12xlarge(): self
    {
        return self::$known['c7g.12xlarge'] ??= new self('c7g.12xlarge');
    }

    public static function c7g_16xlarge(): self
    {
        return self::$known['c7g.16xlarge'] ??= new self('c7g.16xlarge');
    }

    public static function mac2_metal(): self
    {
        return self::$known['mac2.metal'] ??= new self('mac2.metal');
    }

    public static function c6id_large(): self
    {
        return self::$known['c6id.large'] ??= new self('c6id.large');
    }

    public static function c6id_xlarge(): self
    {
        return self::$known['c6id.xlarge'] ??= new self('c6id.xlarge');
    }

    public static function c6id_2xlarge(): self
    {
        return self::$known['c6id.2xlarge'] ??= new self('c6id.2xlarge');
    }

    public static function c6id_4xlarge(): self
    {
        return self::$known['c6id.4xlarge'] ??= new self('c6id.4xlarge');
    }

    public static function c6id_8xlarge(): self
    {
        return self::$known['c6id.8xlarge'] ??= new self('c6id.8xlarge');
    }

    public static function c6id_12xlarge(): self
    {
        return self::$known['c6id.12xlarge'] ??= new self('c6id.12xlarge');
    }

    public static function c6id_16xlarge(): self
    {
        return self::$known['c6id.16xlarge'] ??= new self('c6id.16xlarge');
    }

    public static function c6id_24xlarge(): self
    {
        return self::$known['c6id.24xlarge'] ??= new self('c6id.24xlarge');
    }

    public static function c6id_32xlarge(): self
    {
        return self::$known['c6id.32xlarge'] ??= new self('c6id.32xlarge');
    }

    public static function c6id_metal(): self
    {
        return self::$known['c6id.metal'] ??= new self('c6id.metal');
    }

    public static function m6id_large(): self
    {
        return self::$known['m6id.large'] ??= new self('m6id.large');
    }

    public static function m6id_xlarge(): self
    {
        return self::$known['m6id.xlarge'] ??= new self('m6id.xlarge');
    }

    public static function m6id_2xlarge(): self
    {
        return self::$known['m6id.2xlarge'] ??= new self('m6id.2xlarge');
    }

    public static function m6id_4xlarge(): self
    {
        return self::$known['m6id.4xlarge'] ??= new self('m6id.4xlarge');
    }

    public static function m6id_8xlarge(): self
    {
        return self::$known['m6id.8xlarge'] ??= new self('m6id.8xlarge');
    }

    public static function m6id_12xlarge(): self
    {
        return self::$known['m6id.12xlarge'] ??= new self('m6id.12xlarge');
    }

    public static function m6id_16xlarge(): self
    {
        return self::$known['m6id.16xlarge'] ??= new self('m6id.16xlarge');
    }

    public static function m6id_24xlarge(): self
    {
        return self::$known['m6id.24xlarge'] ??= new self('m6id.24xlarge');
    }

    public static function m6id_32xlarge(): self
    {
        return self::$known['m6id.32xlarge'] ??= new self('m6id.32xlarge');
    }

    public static function m6id_metal(): self
    {
        return self::$known['m6id.metal'] ??= new self('m6id.metal');
    }

    public static function r6id_large(): self
    {
        return self::$known['r6id.large'] ??= new self('r6id.large');
    }

    public static function r6id_xlarge(): self
    {
        return self::$known['r6id.xlarge'] ??= new self('r6id.xlarge');
    }

    public static function r6id_2xlarge(): self
    {
        return self::$known['r6id.2xlarge'] ??= new self('r6id.2xlarge');
    }

    public static function r6id_4xlarge(): self
    {
        return self::$known['r6id.4xlarge'] ??= new self('r6id.4xlarge');
    }

    public static function r6id_8xlarge(): self
    {
        return self::$known['r6id.8xlarge'] ??= new self('r6id.8xlarge');
    }

    public static function r6id_12xlarge(): self
    {
        return self::$known['r6id.12xlarge'] ??= new self('r6id.12xlarge');
    }

    public static function r6id_16xlarge(): self
    {
        return self::$known['r6id.16xlarge'] ??= new self('r6id.16xlarge');
    }

    public static function r6id_24xlarge(): self
    {
        return self::$known['r6id.24xlarge'] ??= new self('r6id.24xlarge');
    }

    public static function r6id_32xlarge(): self
    {
        return self::$known['r6id.32xlarge'] ??= new self('r6id.32xlarge');
    }

    public static function r6id_metal(): self
    {
        return self::$known['r6id.metal'] ??= new self('r6id.metal');
    }

    public static function r6a_large(): self
    {
        return self::$known['r6a.large'] ??= new self('r6a.large');
    }

    public static function r6a_xlarge(): self
    {
        return self::$known['r6a.xlarge'] ??= new self('r6a.xlarge');
    }

    public static function r6a_2xlarge(): self
    {
        return self::$known['r6a.2xlarge'] ??= new self('r6a.2xlarge');
    }

    public static function r6a_4xlarge(): self
    {
        return self::$known['r6a.4xlarge'] ??= new self('r6a.4xlarge');
    }

    public static function r6a_8xlarge(): self
    {
        return self::$known['r6a.8xlarge'] ??= new self('r6a.8xlarge');
    }

    public static function r6a_12xlarge(): self
    {
        return self::$known['r6a.12xlarge'] ??= new self('r6a.12xlarge');
    }

    public static function r6a_16xlarge(): self
    {
        return self::$known['r6a.16xlarge'] ??= new self('r6a.16xlarge');
    }

    public static function r6a_24xlarge(): self
    {
        return self::$known['r6a.24xlarge'] ??= new self('r6a.24xlarge');
    }

    public static function r6a_32xlarge(): self
    {
        return self::$known['r6a.32xlarge'] ??= new self('r6a.32xlarge');
    }

    public static function r6a_48xlarge(): self
    {
        return self::$known['r6a.48xlarge'] ??= new self('r6a.48xlarge');
    }

    public static function r6a_metal(): self
    {
        return self::$known['r6a.metal'] ??= new self('r6a.metal');
    }

    public static function p4de_24xlarge(): self
    {
        return self::$known['p4de.24xlarge'] ??= new self('p4de.24xlarge');
    }

    public static function u_3tb1_56xlarge(): self
    {
        return self::$known['u-3tb1.56xlarge'] ??= new self('u-3tb1.56xlarge');
    }

    public static function u_18tb1_112xlarge(): self
    {
        return self::$known['u-18tb1.112xlarge'] ??= new self('u-18tb1.112xlarge');
    }

    public static function u_24tb1_112xlarge(): self
    {
        return self::$known['u-24tb1.112xlarge'] ??= new self('u-24tb1.112xlarge');
    }

    public static function trn1_2xlarge(): self
    {
        return self::$known['trn1.2xlarge'] ??= new self('trn1.2xlarge');
    }

    public static function trn1_32xlarge(): self
    {
        return self::$known['trn1.32xlarge'] ??= new self('trn1.32xlarge');
    }

    public static function hpc6id_32xlarge(): self
    {
        return self::$known['hpc6id.32xlarge'] ??= new self('hpc6id.32xlarge');
    }

    public static function c6in_large(): self
    {
        return self::$known['c6in.large'] ??= new self('c6in.large');
    }

    public static function c6in_xlarge(): self
    {
        return self::$known['c6in.xlarge'] ??= new self('c6in.xlarge');
    }

    public static function c6in_2xlarge(): self
    {
        return self::$known['c6in.2xlarge'] ??= new self('c6in.2xlarge');
    }

    public static function c6in_4xlarge(): self
    {
        return self::$known['c6in.4xlarge'] ??= new self('c6in.4xlarge');
    }

    public static function c6in_8xlarge(): self
    {
        return self::$known['c6in.8xlarge'] ??= new self('c6in.8xlarge');
    }

    public static function c6in_12xlarge(): self
    {
        return self::$known['c6in.12xlarge'] ??= new self('c6in.12xlarge');
    }

    public static function c6in_16xlarge(): self
    {
        return self::$known['c6in.16xlarge'] ??= new self('c6in.16xlarge');
    }

    public static function c6in_24xlarge(): self
    {
        return self::$known['c6in.24xlarge'] ??= new self('c6in.24xlarge');
    }

    public static function c6in_32xlarge(): self
    {
        return self::$known['c6in.32xlarge'] ??= new self('c6in.32xlarge');
    }

    public static function m6in_large(): self
    {
        return self::$known['m6in.large'] ??= new self('m6in.large');
    }

    public static function m6in_xlarge(): self
    {
        return self::$known['m6in.xlarge'] ??= new self('m6in.xlarge');
    }

    public static function m6in_2xlarge(): self
    {
        return self::$known['m6in.2xlarge'] ??= new self('m6in.2xlarge');
    }

    public static function m6in_4xlarge(): self
    {
        return self::$known['m6in.4xlarge'] ??= new self('m6in.4xlarge');
    }

    public static function m6in_8xlarge(): self
    {
        return self::$known['m6in.8xlarge'] ??= new self('m6in.8xlarge');
    }

    public static function m6in_12xlarge(): self
    {
        return self::$known['m6in.12xlarge'] ??= new self('m6in.12xlarge');
    }

    public static function m6in_16xlarge(): self
    {
        return self::$known['m6in.16xlarge'] ??= new self('m6in.16xlarge');
    }

    public static function m6in_24xlarge(): self
    {
        return self::$known['m6in.24xlarge'] ??= new self('m6in.24xlarge');
    }

    public static function m6in_32xlarge(): self
    {
        return self::$known['m6in.32xlarge'] ??= new self('m6in.32xlarge');
    }

    public static function m6idn_large(): self
    {
        return self::$known['m6idn.large'] ??= new self('m6idn.large');
    }

    public static function m6idn_xlarge(): self
    {
        return self::$known['m6idn.xlarge'] ??= new self('m6idn.xlarge');
    }

    public static function m6idn_2xlarge(): self
    {
        return self::$known['m6idn.2xlarge'] ??= new self('m6idn.2xlarge');
    }

    public static function m6idn_4xlarge(): self
    {
        return self::$known['m6idn.4xlarge'] ??= new self('m6idn.4xlarge');
    }

    public static function m6idn_8xlarge(): self
    {
        return self::$known['m6idn.8xlarge'] ??= new self('m6idn.8xlarge');
    }

    public static function m6idn_12xlarge(): self
    {
        return self::$known['m6idn.12xlarge'] ??= new self('m6idn.12xlarge');
    }

    public static function m6idn_16xlarge(): self
    {
        return self::$known['m6idn.16xlarge'] ??= new self('m6idn.16xlarge');
    }

    public static function m6idn_24xlarge(): self
    {
        return self::$known['m6idn.24xlarge'] ??= new self('m6idn.24xlarge');
    }

    public static function m6idn_32xlarge(): self
    {
        return self::$known['m6idn.32xlarge'] ??= new self('m6idn.32xlarge');
    }

    public static function r6in_large(): self
    {
        return self::$known['r6in.large'] ??= new self('r6in.large');
    }

    public static function r6in_xlarge(): self
    {
        return self::$known['r6in.xlarge'] ??= new self('r6in.xlarge');
    }

    public static function r6in_2xlarge(): self
    {
        return self::$known['r6in.2xlarge'] ??= new self('r6in.2xlarge');
    }

    public static function r6in_4xlarge(): self
    {
        return self::$known['r6in.4xlarge'] ??= new self('r6in.4xlarge');
    }

    public static function r6in_8xlarge(): self
    {
        return self::$known['r6in.8xlarge'] ??= new self('r6in.8xlarge');
    }

    public static function r6in_12xlarge(): self
    {
        return self::$known['r6in.12xlarge'] ??= new self('r6in.12xlarge');
    }

    public static function r6in_16xlarge(): self
    {
        return self::$known['r6in.16xlarge'] ??= new self('r6in.16xlarge');
    }

    public static function r6in_24xlarge(): self
    {
        return self::$known['r6in.24xlarge'] ??= new self('r6in.24xlarge');
    }

    public static function r6in_32xlarge(): self
    {
        return self::$known['r6in.32xlarge'] ??= new self('r6in.32xlarge');
    }

    public static function r6idn_large(): self
    {
        return self::$known['r6idn.large'] ??= new self('r6idn.large');
    }

    public static function r6idn_xlarge(): self
    {
        return self::$known['r6idn.xlarge'] ??= new self('r6idn.xlarge');
    }

    public static function r6idn_2xlarge(): self
    {
        return self::$known['r6idn.2xlarge'] ??= new self('r6idn.2xlarge');
    }

    public static function r6idn_4xlarge(): self
    {
        return self::$known['r6idn.4xlarge'] ??= new self('r6idn.4xlarge');
    }

    public static function r6idn_8xlarge(): self
    {
        return self::$known['r6idn.8xlarge'] ??= new self('r6idn.8xlarge');
    }

    public static function r6idn_12xlarge(): self
    {
        return self::$known['r6idn.12xlarge'] ??= new self('r6idn.12xlarge');
    }

    public static function r6idn_16xlarge(): self
    {
        return self::$known['r6idn.16xlarge'] ??= new self('r6idn.16xlarge');
    }

    public static function r6idn_24xlarge(): self
    {
        return self::$known['r6idn.24xlarge'] ??= new self('r6idn.24xlarge');
    }

    public static function r6idn_32xlarge(): self
    {
        return self::$known['r6idn.32xlarge'] ??= new self('r6idn.32xlarge');
    }

    public static function c7g_metal(): self
    {
        return self::$known['c7g.metal'] ??= new self('c7g.metal');
    }

    public static function m7g_medium(): self
    {
        return self::$known['m7g.medium'] ??= new self('m7g.medium');
    }

    public static function m7g_large(): self
    {
        return self::$known['m7g.large'] ??= new self('m7g.large');
    }

    public static function m7g_xlarge(): self
    {
        return self::$known['m7g.xlarge'] ??= new self('m7g.xlarge');
    }

    public static function m7g_2xlarge(): self
    {
        return self::$known['m7g.2xlarge'] ??= new self('m7g.2xlarge');
    }

    public static function m7g_4xlarge(): self
    {
        return self::$known['m7g.4xlarge'] ??= new self('m7g.4xlarge');
    }

    public static function m7g_8xlarge(): self
    {
        return self::$known['m7g.8xlarge'] ??= new self('m7g.8xlarge');
    }

    public static function m7g_12xlarge(): self
    {
        return self::$known['m7g.12xlarge'] ??= new self('m7g.12xlarge');
    }

    public static function m7g_16xlarge(): self
    {
        return self::$known['m7g.16xlarge'] ??= new self('m7g.16xlarge');
    }

    public static function m7g_metal(): self
    {
        return self::$known['m7g.metal'] ??= new self('m7g.metal');
    }

    public static function r7g_medium(): self
    {
        return self::$known['r7g.medium'] ??= new self('r7g.medium');
    }

    public static function r7g_large(): self
    {
        return self::$known['r7g.large'] ??= new self('r7g.large');
    }

    public static function r7g_xlarge(): self
    {
        return self::$known['r7g.xlarge'] ??= new self('r7g.xlarge');
    }

    public static function r7g_2xlarge(): self
    {
        return self::$known['r7g.2xlarge'] ??= new self('r7g.2xlarge');
    }

    public static function r7g_4xlarge(): self
    {
        return self::$known['r7g.4xlarge'] ??= new self('r7g.4xlarge');
    }

    public static function r7g_8xlarge(): self
    {
        return self::$known['r7g.8xlarge'] ??= new self('r7g.8xlarge');
    }

    public static function r7g_12xlarge(): self
    {
        return self::$known['r7g.12xlarge'] ??= new self('r7g.12xlarge');
    }

    public static function r7g_16xlarge(): self
    {
        return self::$known['r7g.16xlarge'] ??= new self('r7g.16xlarge');
    }

    public static function r7g_metal(): self
    {
        return self::$known['r7g.metal'] ??= new self('r7g.metal');
    }

    public static function c6in_metal(): self
    {
        return self::$known['c6in.metal'] ??= new self('c6in.metal');
    }

    public static function m6in_metal(): self
    {
        return self::$known['m6in.metal'] ??= new self('m6in.metal');
    }

    public static function m6idn_metal(): self
    {
        return self::$known['m6idn.metal'] ??= new self('m6idn.metal');
    }

    public static function r6in_metal(): self
    {
        return self::$known['r6in.metal'] ??= new self('r6in.metal');
    }

    public static function r6idn_metal(): self
    {
        return self::$known['r6idn.metal'] ??= new self('r6idn.metal');
    }

    public static function inf2_xlarge(): self
    {
        return self::$known['inf2.xlarge'] ??= new self('inf2.xlarge');
    }

    public static function inf2_8xlarge(): self
    {
        return self::$known['inf2.8xlarge'] ??= new self('inf2.8xlarge');
    }

    public static function inf2_24xlarge(): self
    {
        return self::$known['inf2.24xlarge'] ??= new self('inf2.24xlarge');
    }

    public static function inf2_48xlarge(): self
    {
        return self::$known['inf2.48xlarge'] ??= new self('inf2.48xlarge');
    }

    public static function trn1n_32xlarge(): self
    {
        return self::$known['trn1n.32xlarge'] ??= new self('trn1n.32xlarge');
    }

    public static function i4g_large(): self
    {
        return self::$known['i4g.large'] ??= new self('i4g.large');
    }

    public static function i4g_xlarge(): self
    {
        return self::$known['i4g.xlarge'] ??= new self('i4g.xlarge');
    }

    public static function i4g_2xlarge(): self
    {
        return self::$known['i4g.2xlarge'] ??= new self('i4g.2xlarge');
    }

    public static function i4g_4xlarge(): self
    {
        return self::$known['i4g.4xlarge'] ??= new self('i4g.4xlarge');
    }

    public static function i4g_8xlarge(): self
    {
        return self::$known['i4g.8xlarge'] ??= new self('i4g.8xlarge');
    }

    public static function i4g_16xlarge(): self
    {
        return self::$known['i4g.16xlarge'] ??= new self('i4g.16xlarge');
    }

    public static function hpc7g_4xlarge(): self
    {
        return self::$known['hpc7g.4xlarge'] ??= new self('hpc7g.4xlarge');
    }

    public static function hpc7g_8xlarge(): self
    {
        return self::$known['hpc7g.8xlarge'] ??= new self('hpc7g.8xlarge');
    }

    public static function hpc7g_16xlarge(): self
    {
        return self::$known['hpc7g.16xlarge'] ??= new self('hpc7g.16xlarge');
    }

    public static function c7gn_medium(): self
    {
        return self::$known['c7gn.medium'] ??= new self('c7gn.medium');
    }

    public static function c7gn_large(): self
    {
        return self::$known['c7gn.large'] ??= new self('c7gn.large');
    }

    public static function c7gn_xlarge(): self
    {
        return self::$known['c7gn.xlarge'] ??= new self('c7gn.xlarge');
    }

    public static function c7gn_2xlarge(): self
    {
        return self::$known['c7gn.2xlarge'] ??= new self('c7gn.2xlarge');
    }

    public static function c7gn_4xlarge(): self
    {
        return self::$known['c7gn.4xlarge'] ??= new self('c7gn.4xlarge');
    }

    public static function c7gn_8xlarge(): self
    {
        return self::$known['c7gn.8xlarge'] ??= new self('c7gn.8xlarge');
    }

    public static function c7gn_12xlarge(): self
    {
        return self::$known['c7gn.12xlarge'] ??= new self('c7gn.12xlarge');
    }

    public static function c7gn_16xlarge(): self
    {
        return self::$known['c7gn.16xlarge'] ??= new self('c7gn.16xlarge');
    }

    public static function p5_48xlarge(): self
    {
        return self::$known['p5.48xlarge'] ??= new self('p5.48xlarge');
    }

    public static function m7i_large(): self
    {
        return self::$known['m7i.large'] ??= new self('m7i.large');
    }

    public static function m7i_xlarge(): self
    {
        return self::$known['m7i.xlarge'] ??= new self('m7i.xlarge');
    }

    public static function m7i_2xlarge(): self
    {
        return self::$known['m7i.2xlarge'] ??= new self('m7i.2xlarge');
    }

    public static function m7i_4xlarge(): self
    {
        return self::$known['m7i.4xlarge'] ??= new self('m7i.4xlarge');
    }

    public static function m7i_8xlarge(): self
    {
        return self::$known['m7i.8xlarge'] ??= new self('m7i.8xlarge');
    }

    public static function m7i_12xlarge(): self
    {
        return self::$known['m7i.12xlarge'] ??= new self('m7i.12xlarge');
    }

    public static function m7i_16xlarge(): self
    {
        return self::$known['m7i.16xlarge'] ??= new self('m7i.16xlarge');
    }

    public static function m7i_24xlarge(): self
    {
        return self::$known['m7i.24xlarge'] ??= new self('m7i.24xlarge');
    }

    public static function m7i_48xlarge(): self
    {
        return self::$known['m7i.48xlarge'] ??= new self('m7i.48xlarge');
    }

    public static function m7i_flex_large(): self
    {
        return self::$known['m7i-flex.large'] ??= new self('m7i-flex.large');
    }

    public static function m7i_flex_xlarge(): self
    {
        return self::$known['m7i-flex.xlarge'] ??= new self('m7i-flex.xlarge');
    }

    public static function m7i_flex_2xlarge(): self
    {
        return self::$known['m7i-flex.2xlarge'] ??= new self('m7i-flex.2xlarge');
    }

    public static function m7i_flex_4xlarge(): self
    {
        return self::$known['m7i-flex.4xlarge'] ??= new self('m7i-flex.4xlarge');
    }

    public static function m7i_flex_8xlarge(): self
    {
        return self::$known['m7i-flex.8xlarge'] ??= new self('m7i-flex.8xlarge');
    }

    public static function m7a_medium(): self
    {
        return self::$known['m7a.medium'] ??= new self('m7a.medium');
    }

    public static function m7a_large(): self
    {
        return self::$known['m7a.large'] ??= new self('m7a.large');
    }

    public static function m7a_xlarge(): self
    {
        return self::$known['m7a.xlarge'] ??= new self('m7a.xlarge');
    }

    public static function m7a_2xlarge(): self
    {
        return self::$known['m7a.2xlarge'] ??= new self('m7a.2xlarge');
    }

    public static function m7a_4xlarge(): self
    {
        return self::$known['m7a.4xlarge'] ??= new self('m7a.4xlarge');
    }

    public static function m7a_8xlarge(): self
    {
        return self::$known['m7a.8xlarge'] ??= new self('m7a.8xlarge');
    }

    public static function m7a_12xlarge(): self
    {
        return self::$known['m7a.12xlarge'] ??= new self('m7a.12xlarge');
    }

    public static function m7a_16xlarge(): self
    {
        return self::$known['m7a.16xlarge'] ??= new self('m7a.16xlarge');
    }

    public static function m7a_24xlarge(): self
    {
        return self::$known['m7a.24xlarge'] ??= new self('m7a.24xlarge');
    }

    public static function m7a_32xlarge(): self
    {
        return self::$known['m7a.32xlarge'] ??= new self('m7a.32xlarge');
    }

    public static function m7a_48xlarge(): self
    {
        return self::$known['m7a.48xlarge'] ??= new self('m7a.48xlarge');
    }

    public static function m7a_metal_48xl(): self
    {
        return self::$known['m7a.metal-48xl'] ??= new self('m7a.metal-48xl');
    }

    public static function hpc7a_12xlarge(): self
    {
        return self::$known['hpc7a.12xlarge'] ??= new self('hpc7a.12xlarge');
    }

    public static function hpc7a_24xlarge(): self
    {
        return self::$known['hpc7a.24xlarge'] ??= new self('hpc7a.24xlarge');
    }

    public static function hpc7a_48xlarge(): self
    {
        return self::$known['hpc7a.48xlarge'] ??= new self('hpc7a.48xlarge');
    }

    public static function hpc7a_96xlarge(): self
    {
        return self::$known['hpc7a.96xlarge'] ??= new self('hpc7a.96xlarge');
    }

    public static function c7gd_medium(): self
    {
        return self::$known['c7gd.medium'] ??= new self('c7gd.medium');
    }

    public static function c7gd_large(): self
    {
        return self::$known['c7gd.large'] ??= new self('c7gd.large');
    }

    public static function c7gd_xlarge(): self
    {
        return self::$known['c7gd.xlarge'] ??= new self('c7gd.xlarge');
    }

    public static function c7gd_2xlarge(): self
    {
        return self::$known['c7gd.2xlarge'] ??= new self('c7gd.2xlarge');
    }

    public static function c7gd_4xlarge(): self
    {
        return self::$known['c7gd.4xlarge'] ??= new self('c7gd.4xlarge');
    }

    public static function c7gd_8xlarge(): self
    {
        return self::$known['c7gd.8xlarge'] ??= new self('c7gd.8xlarge');
    }

    public static function c7gd_12xlarge(): self
    {
        return self::$known['c7gd.12xlarge'] ??= new self('c7gd.12xlarge');
    }

    public static function c7gd_16xlarge(): self
    {
        return self::$known['c7gd.16xlarge'] ??= new self('c7gd.16xlarge');
    }

    public static function m7gd_medium(): self
    {
        return self::$known['m7gd.medium'] ??= new self('m7gd.medium');
    }

    public static function m7gd_large(): self
    {
        return self::$known['m7gd.large'] ??= new self('m7gd.large');
    }

    public static function m7gd_xlarge(): self
    {
        return self::$known['m7gd.xlarge'] ??= new self('m7gd.xlarge');
    }

    public static function m7gd_2xlarge(): self
    {
        return self::$known['m7gd.2xlarge'] ??= new self('m7gd.2xlarge');
    }

    public static function m7gd_4xlarge(): self
    {
        return self::$known['m7gd.4xlarge'] ??= new self('m7gd.4xlarge');
    }

    public static function m7gd_8xlarge(): self
    {
        return self::$known['m7gd.8xlarge'] ??= new self('m7gd.8xlarge');
    }

    public static function m7gd_12xlarge(): self
    {
        return self::$known['m7gd.12xlarge'] ??= new self('m7gd.12xlarge');
    }

    public static function m7gd_16xlarge(): self
    {
        return self::$known['m7gd.16xlarge'] ??= new self('m7gd.16xlarge');
    }

    public static function r7gd_medium(): self
    {
        return self::$known['r7gd.medium'] ??= new self('r7gd.medium');
    }

    public static function r7gd_large(): self
    {
        return self::$known['r7gd.large'] ??= new self('r7gd.large');
    }

    public static function r7gd_xlarge(): self
    {
        return self::$known['r7gd.xlarge'] ??= new self('r7gd.xlarge');
    }

    public static function r7gd_2xlarge(): self
    {
        return self::$known['r7gd.2xlarge'] ??= new self('r7gd.2xlarge');
    }

    public static function r7gd_4xlarge(): self
    {
        return self::$known['r7gd.4xlarge'] ??= new self('r7gd.4xlarge');
    }

    public static function r7gd_8xlarge(): self
    {
        return self::$known['r7gd.8xlarge'] ??= new self('r7gd.8xlarge');
    }

    public static function r7gd_12xlarge(): self
    {
        return self::$known['r7gd.12xlarge'] ??= new self('r7gd.12xlarge');
    }

    public static function r7gd_16xlarge(): self
    {
        return self::$known['r7gd.16xlarge'] ??= new self('r7gd.16xlarge');
    }

    public static function r7a_medium(): self
    {
        return self::$known['r7a.medium'] ??= new self('r7a.medium');
    }

    public static function r7a_large(): self
    {
        return self::$known['r7a.large'] ??= new self('r7a.large');
    }

    public static function r7a_xlarge(): self
    {
        return self::$known['r7a.xlarge'] ??= new self('r7a.xlarge');
    }

    public static function r7a_2xlarge(): self
    {
        return self::$known['r7a.2xlarge'] ??= new self('r7a.2xlarge');
    }

    public static function r7a_4xlarge(): self
    {
        return self::$known['r7a.4xlarge'] ??= new self('r7a.4xlarge');
    }

    public static function r7a_8xlarge(): self
    {
        return self::$known['r7a.8xlarge'] ??= new self('r7a.8xlarge');
    }

    public static function r7a_12xlarge(): self
    {
        return self::$known['r7a.12xlarge'] ??= new self('r7a.12xlarge');
    }

    public static function r7a_16xlarge(): self
    {
        return self::$known['r7a.16xlarge'] ??= new self('r7a.16xlarge');
    }

    public static function r7a_24xlarge(): self
    {
        return self::$known['r7a.24xlarge'] ??= new self('r7a.24xlarge');
    }

    public static function r7a_32xlarge(): self
    {
        return self::$known['r7a.32xlarge'] ??= new self('r7a.32xlarge');
    }

    public static function r7a_48xlarge(): self
    {
        return self::$known['r7a.48xlarge'] ??= new self('r7a.48xlarge');
    }

    public static function c7i_large(): self
    {
        return self::$known['c7i.large'] ??= new self('c7i.large');
    }

    public static function c7i_xlarge(): self
    {
        return self::$known['c7i.xlarge'] ??= new self('c7i.xlarge');
    }

    public static function c7i_2xlarge(): self
    {
        return self::$known['c7i.2xlarge'] ??= new self('c7i.2xlarge');
    }

    public static function c7i_4xlarge(): self
    {
        return self::$known['c7i.4xlarge'] ??= new self('c7i.4xlarge');
    }

    public static function c7i_8xlarge(): self
    {
        return self::$known['c7i.8xlarge'] ??= new self('c7i.8xlarge');
    }

    public static function c7i_12xlarge(): self
    {
        return self::$known['c7i.12xlarge'] ??= new self('c7i.12xlarge');
    }

    public static function c7i_16xlarge(): self
    {
        return self::$known['c7i.16xlarge'] ??= new self('c7i.16xlarge');
    }

    public static function c7i_24xlarge(): self
    {
        return self::$known['c7i.24xlarge'] ??= new self('c7i.24xlarge');
    }

    public static function c7i_48xlarge(): self
    {
        return self::$known['c7i.48xlarge'] ??= new self('c7i.48xlarge');
    }

    public static function mac2_m2pro_metal(): self
    {
        return self::$known['mac2-m2pro.metal'] ??= new self('mac2-m2pro.metal');
    }

    public static function r7iz_large(): self
    {
        return self::$known['r7iz.large'] ??= new self('r7iz.large');
    }

    public static function r7iz_xlarge(): self
    {
        return self::$known['r7iz.xlarge'] ??= new self('r7iz.xlarge');
    }

    public static function r7iz_2xlarge(): self
    {
        return self::$known['r7iz.2xlarge'] ??= new self('r7iz.2xlarge');
    }

    public static function r7iz_4xlarge(): self
    {
        return self::$known['r7iz.4xlarge'] ??= new self('r7iz.4xlarge');
    }

    public static function r7iz_8xlarge(): self
    {
        return self::$known['r7iz.8xlarge'] ??= new self('r7iz.8xlarge');
    }

    public static function r7iz_12xlarge(): self
    {
        return self::$known['r7iz.12xlarge'] ??= new self('r7iz.12xlarge');
    }

    public static function r7iz_16xlarge(): self
    {
        return self::$known['r7iz.16xlarge'] ??= new self('r7iz.16xlarge');
    }

    public static function r7iz_32xlarge(): self
    {
        return self::$known['r7iz.32xlarge'] ??= new self('r7iz.32xlarge');
    }

    public static function c7a_medium(): self
    {
        return self::$known['c7a.medium'] ??= new self('c7a.medium');
    }

    public static function c7a_large(): self
    {
        return self::$known['c7a.large'] ??= new self('c7a.large');
    }

    public static function c7a_xlarge(): self
    {
        return self::$known['c7a.xlarge'] ??= new self('c7a.xlarge');
    }

    public static function c7a_2xlarge(): self
    {
        return self::$known['c7a.2xlarge'] ??= new self('c7a.2xlarge');
    }

    public static function c7a_4xlarge(): self
    {
        return self::$known['c7a.4xlarge'] ??= new self('c7a.4xlarge');
    }

    public static function c7a_8xlarge(): self
    {
        return self::$known['c7a.8xlarge'] ??= new self('c7a.8xlarge');
    }

    public static function c7a_12xlarge(): self
    {
        return self::$known['c7a.12xlarge'] ??= new self('c7a.12xlarge');
    }

    public static function c7a_16xlarge(): self
    {
        return self::$known['c7a.16xlarge'] ??= new self('c7a.16xlarge');
    }

    public static function c7a_24xlarge(): self
    {
        return self::$known['c7a.24xlarge'] ??= new self('c7a.24xlarge');
    }

    public static function c7a_32xlarge(): self
    {
        return self::$known['c7a.32xlarge'] ??= new self('c7a.32xlarge');
    }

    public static function c7a_48xlarge(): self
    {
        return self::$known['c7a.48xlarge'] ??= new self('c7a.48xlarge');
    }

    public static function c7a_metal_48xl(): self
    {
        return self::$known['c7a.metal-48xl'] ??= new self('c7a.metal-48xl');
    }

    public static function r7a_metal_48xl(): self
    {
        return self::$known['r7a.metal-48xl'] ??= new self('r7a.metal-48xl');
    }

    public static function r7i_large(): self
    {
        return self::$known['r7i.large'] ??= new self('r7i.large');
    }

    public static function r7i_xlarge(): self
    {
        return self::$known['r7i.xlarge'] ??= new self('r7i.xlarge');
    }

    public static function r7i_2xlarge(): self
    {
        return self::$known['r7i.2xlarge'] ??= new self('r7i.2xlarge');
    }

    public static function r7i_4xlarge(): self
    {
        return self::$known['r7i.4xlarge'] ??= new self('r7i.4xlarge');
    }

    public static function r7i_8xlarge(): self
    {
        return self::$known['r7i.8xlarge'] ??= new self('r7i.8xlarge');
    }

    public static function r7i_12xlarge(): self
    {
        return self::$known['r7i.12xlarge'] ??= new self('r7i.12xlarge');
    }

    public static function r7i_16xlarge(): self
    {
        return self::$known['r7i.16xlarge'] ??= new self('r7i.16xlarge');
    }

    public static function r7i_24xlarge(): self
    {
        return self::$known['r7i.24xlarge'] ??= new self('r7i.24xlarge');
    }

    public static function r7i_48xlarge(): self
    {
        return self::$known['r7i.48xlarge'] ??= new self('r7i.48xlarge');
    }

    public static function dl2q_24xlarge(): self
    {
        return self::$known['dl2q.24xlarge'] ??= new self('dl2q.24xlarge');
    }

    public static function mac2_m2_metal(): self
    {
        return self::$known['mac2-m2.metal'] ??= new self('mac2-m2.metal');
    }

    public static function i4i_12xlarge(): self
    {
        return self::$known['i4i.12xlarge'] ??= new self('i4i.12xlarge');
    }

    public static function i4i_24xlarge(): self
    {
        return self::$known['i4i.24xlarge'] ??= new self('i4i.24xlarge');
    }

    public static function c7i_metal_24xl(): self
    {
        return self::$known['c7i.metal-24xl'] ??= new self('c7i.metal-24xl');
    }

    public static function c7i_metal_48xl(): self
    {
        return self::$known['c7i.metal-48xl'] ??= new self('c7i.metal-48xl');
    }

    public static function m7i_metal_24xl(): self
    {
        return self::$known['m7i.metal-24xl'] ??= new self('m7i.metal-24xl');
    }

    public static function m7i_metal_48xl(): self
    {
        return self::$known['m7i.metal-48xl'] ??= new self('m7i.metal-48xl');
    }

    public static function r7i_metal_24xl(): self
    {
        return self::$known['r7i.metal-24xl'] ??= new self('r7i.metal-24xl');
    }

    public static function r7i_metal_48xl(): self
    {
        return self::$known['r7i.metal-48xl'] ??= new self('r7i.metal-48xl');
    }

    public static function r7iz_metal_16xl(): self
    {
        return self::$known['r7iz.metal-16xl'] ??= new self('r7iz.metal-16xl');
    }

    public static function r7iz_metal_32xl(): self
    {
        return self::$known['r7iz.metal-32xl'] ??= new self('r7iz.metal-32xl');
    }

    public static function c7gd_metal(): self
    {
        return self::$known['c7gd.metal'] ??= new self('c7gd.metal');
    }

    public static function m7gd_metal(): self
    {
        return self::$known['m7gd.metal'] ??= new self('m7gd.metal');
    }

    public static function r7gd_metal(): self
    {
        return self::$known['r7gd.metal'] ??= new self('r7gd.metal');
    }

    public static function g6_xlarge(): self
    {
        return self::$known['g6.xlarge'] ??= new self('g6.xlarge');
    }

    public static function g6_2xlarge(): self
    {
        return self::$known['g6.2xlarge'] ??= new self('g6.2xlarge');
    }

    public static function g6_4xlarge(): self
    {
        return self::$known['g6.4xlarge'] ??= new self('g6.4xlarge');
    }

    public static function g6_8xlarge(): self
    {
        return self::$known['g6.8xlarge'] ??= new self('g6.8xlarge');
    }

    public static function g6_12xlarge(): self
    {
        return self::$known['g6.12xlarge'] ??= new self('g6.12xlarge');
    }

    public static function g6_16xlarge(): self
    {
        return self::$known['g6.16xlarge'] ??= new self('g6.16xlarge');
    }

    public static function g6_24xlarge(): self
    {
        return self::$known['g6.24xlarge'] ??= new self('g6.24xlarge');
    }

    public static function g6_48xlarge(): self
    {
        return self::$known['g6.48xlarge'] ??= new self('g6.48xlarge');
    }

    public static function gr6_4xlarge(): self
    {
        return self::$known['gr6.4xlarge'] ??= new self('gr6.4xlarge');
    }

    public static function gr6_8xlarge(): self
    {
        return self::$known['gr6.8xlarge'] ??= new self('gr6.8xlarge');
    }

    public static function c7i_flex_large(): self
    {
        return self::$known['c7i-flex.large'] ??= new self('c7i-flex.large');
    }

    public static function c7i_flex_xlarge(): self
    {
        return self::$known['c7i-flex.xlarge'] ??= new self('c7i-flex.xlarge');
    }

    public static function c7i_flex_2xlarge(): self
    {
        return self::$known['c7i-flex.2xlarge'] ??= new self('c7i-flex.2xlarge');
    }

    public static function c7i_flex_4xlarge(): self
    {
        return self::$known['c7i-flex.4xlarge'] ??= new self('c7i-flex.4xlarge');
    }

    public static function c7i_flex_8xlarge(): self
    {
        return self::$known['c7i-flex.8xlarge'] ??= new self('c7i-flex.8xlarge');
    }

    public static function u7i_12tb_224xlarge(): self
    {
        return self::$known['u7i-12tb.224xlarge'] ??= new self('u7i-12tb.224xlarge');
    }

    public static function u7in_16tb_224xlarge(): self
    {
        return self::$known['u7in-16tb.224xlarge'] ??= new self('u7in-16tb.224xlarge');
    }

    public static function u7in_24tb_224xlarge(): self
    {
        return self::$known['u7in-24tb.224xlarge'] ??= new self('u7in-24tb.224xlarge');
    }

    public static function u7in_32tb_224xlarge(): self
    {
        return self::$known['u7in-32tb.224xlarge'] ??= new self('u7in-32tb.224xlarge');
    }

    public static function u7ib_12tb_224xlarge(): self
    {
        return self::$known['u7ib-12tb.224xlarge'] ??= new self('u7ib-12tb.224xlarge');
    }

    public static function c7gn_metal(): self
    {
        return self::$known['c7gn.metal'] ??= new self('c7gn.metal');
    }

    public static function r8g_medium(): self
    {
        return self::$known['r8g.medium'] ??= new self('r8g.medium');
    }

    public static function r8g_large(): self
    {
        return self::$known['r8g.large'] ??= new self('r8g.large');
    }

    public static function r8g_xlarge(): self
    {
        return self::$known['r8g.xlarge'] ??= new self('r8g.xlarge');
    }

    public static function r8g_2xlarge(): self
    {
        return self::$known['r8g.2xlarge'] ??= new self('r8g.2xlarge');
    }

    public static function r8g_4xlarge(): self
    {
        return self::$known['r8g.4xlarge'] ??= new self('r8g.4xlarge');
    }

    public static function r8g_8xlarge(): self
    {
        return self::$known['r8g.8xlarge'] ??= new self('r8g.8xlarge');
    }

    public static function r8g_12xlarge(): self
    {
        return self::$known['r8g.12xlarge'] ??= new self('r8g.12xlarge');
    }

    public static function r8g_16xlarge(): self
    {
        return self::$known['r8g.16xlarge'] ??= new self('r8g.16xlarge');
    }

    public static function r8g_24xlarge(): self
    {
        return self::$known['r8g.24xlarge'] ??= new self('r8g.24xlarge');
    }

    public static function r8g_48xlarge(): self
    {
        return self::$known['r8g.48xlarge'] ??= new self('r8g.48xlarge');
    }

    public static function r8g_metal_24xl(): self
    {
        return self::$known['r8g.metal-24xl'] ??= new self('r8g.metal-24xl');
    }

    public static function r8g_metal_48xl(): self
    {
        return self::$known['r8g.metal-48xl'] ??= new self('r8g.metal-48xl');
    }

    public static function mac2_m1ultra_metal(): self
    {
        return self::$known['mac2-m1ultra.metal'] ??= new self('mac2-m1ultra.metal');
    }

    public static function g6e_xlarge(): self
    {
        return self::$known['g6e.xlarge'] ??= new self('g6e.xlarge');
    }

    public static function g6e_2xlarge(): self
    {
        return self::$known['g6e.2xlarge'] ??= new self('g6e.2xlarge');
    }

    public static function g6e_4xlarge(): self
    {
        return self::$known['g6e.4xlarge'] ??= new self('g6e.4xlarge');
    }

    public static function g6e_8xlarge(): self
    {
        return self::$known['g6e.8xlarge'] ??= new self('g6e.8xlarge');
    }

    public static function g6e_12xlarge(): self
    {
        return self::$known['g6e.12xlarge'] ??= new self('g6e.12xlarge');
    }

    public static function g6e_16xlarge(): self
    {
        return self::$known['g6e.16xlarge'] ??= new self('g6e.16xlarge');
    }

    public static function g6e_24xlarge(): self
    {
        return self::$known['g6e.24xlarge'] ??= new self('g6e.24xlarge');
    }

    public static function g6e_48xlarge(): self
    {
        return self::$known['g6e.48xlarge'] ??= new self('g6e.48xlarge');
    }

    public static function c8g_medium(): self
    {
        return self::$known['c8g.medium'] ??= new self('c8g.medium');
    }

    public static function c8g_large(): self
    {
        return self::$known['c8g.large'] ??= new self('c8g.large');
    }

    public static function c8g_xlarge(): self
    {
        return self::$known['c8g.xlarge'] ??= new self('c8g.xlarge');
    }

    public static function c8g_2xlarge(): self
    {
        return self::$known['c8g.2xlarge'] ??= new self('c8g.2xlarge');
    }

    public static function c8g_4xlarge(): self
    {
        return self::$known['c8g.4xlarge'] ??= new self('c8g.4xlarge');
    }

    public static function c8g_8xlarge(): self
    {
        return self::$known['c8g.8xlarge'] ??= new self('c8g.8xlarge');
    }

    public static function c8g_12xlarge(): self
    {
        return self::$known['c8g.12xlarge'] ??= new self('c8g.12xlarge');
    }

    public static function c8g_16xlarge(): self
    {
        return self::$known['c8g.16xlarge'] ??= new self('c8g.16xlarge');
    }

    public static function c8g_24xlarge(): self
    {
        return self::$known['c8g.24xlarge'] ??= new self('c8g.24xlarge');
    }

    public static function c8g_48xlarge(): self
    {
        return self::$known['c8g.48xlarge'] ??= new self('c8g.48xlarge');
    }

    public static function c8g_metal_24xl(): self
    {
        return self::$known['c8g.metal-24xl'] ??= new self('c8g.metal-24xl');
    }

    public static function c8g_metal_48xl(): self
    {
        return self::$known['c8g.metal-48xl'] ??= new self('c8g.metal-48xl');
    }

    public static function m8g_medium(): self
    {
        return self::$known['m8g.medium'] ??= new self('m8g.medium');
    }

    public static function m8g_large(): self
    {
        return self::$known['m8g.large'] ??= new self('m8g.large');
    }

    public static function m8g_xlarge(): self
    {
        return self::$known['m8g.xlarge'] ??= new self('m8g.xlarge');
    }

    public static function m8g_2xlarge(): self
    {
        return self::$known['m8g.2xlarge'] ??= new self('m8g.2xlarge');
    }

    public static function m8g_4xlarge(): self
    {
        return self::$known['m8g.4xlarge'] ??= new self('m8g.4xlarge');
    }

    public static function m8g_8xlarge(): self
    {
        return self::$known['m8g.8xlarge'] ??= new self('m8g.8xlarge');
    }

    public static function m8g_12xlarge(): self
    {
        return self::$known['m8g.12xlarge'] ??= new self('m8g.12xlarge');
    }

    public static function m8g_16xlarge(): self
    {
        return self::$known['m8g.16xlarge'] ??= new self('m8g.16xlarge');
    }

    public static function m8g_24xlarge(): self
    {
        return self::$known['m8g.24xlarge'] ??= new self('m8g.24xlarge');
    }

    public static function m8g_48xlarge(): self
    {
        return self::$known['m8g.48xlarge'] ??= new self('m8g.48xlarge');
    }

    public static function m8g_metal_24xl(): self
    {
        return self::$known['m8g.metal-24xl'] ??= new self('m8g.metal-24xl');
    }

    public static function m8g_metal_48xl(): self
    {
        return self::$known['m8g.metal-48xl'] ??= new self('m8g.metal-48xl');
    }

    public static function x8g_medium(): self
    {
        return self::$known['x8g.medium'] ??= new self('x8g.medium');
    }

    public static function x8g_large(): self
    {
        return self::$known['x8g.large'] ??= new self('x8g.large');
    }

    public static function x8g_xlarge(): self
    {
        return self::$known['x8g.xlarge'] ??= new self('x8g.xlarge');
    }

    public static function x8g_2xlarge(): self
    {
        return self::$known['x8g.2xlarge'] ??= new self('x8g.2xlarge');
    }

    public static function x8g_4xlarge(): self
    {
        return self::$known['x8g.4xlarge'] ??= new self('x8g.4xlarge');
    }

    public static function x8g_8xlarge(): self
    {
        return self::$known['x8g.8xlarge'] ??= new self('x8g.8xlarge');
    }

    public static function x8g_12xlarge(): self
    {
        return self::$known['x8g.12xlarge'] ??= new self('x8g.12xlarge');
    }

    public static function x8g_16xlarge(): self
    {
        return self::$known['x8g.16xlarge'] ??= new self('x8g.16xlarge');
    }

    public static function x8g_24xlarge(): self
    {
        return self::$known['x8g.24xlarge'] ??= new self('x8g.24xlarge');
    }

    public static function x8g_48xlarge(): self
    {
        return self::$known['x8g.48xlarge'] ??= new self('x8g.48xlarge');
    }

    public static function x8g_metal_24xl(): self
    {
        return self::$known['x8g.metal-24xl'] ??= new self('x8g.metal-24xl');
    }

    public static function x8g_metal_48xl(): self
    {
        return self::$known['x8g.metal-48xl'] ??= new self('x8g.metal-48xl');
    }

    public static function i7ie_large(): self
    {
        return self::$known['i7ie.large'] ??= new self('i7ie.large');
    }

    public static function i7ie_xlarge(): self
    {
        return self::$known['i7ie.xlarge'] ??= new self('i7ie.xlarge');
    }

    public static function i7ie_2xlarge(): self
    {
        return self::$known['i7ie.2xlarge'] ??= new self('i7ie.2xlarge');
    }

    public static function i7ie_3xlarge(): self
    {
        return self::$known['i7ie.3xlarge'] ??= new self('i7ie.3xlarge');
    }

    public static function i7ie_6xlarge(): self
    {
        return self::$known['i7ie.6xlarge'] ??= new self('i7ie.6xlarge');
    }

    public static function i7ie_12xlarge(): self
    {
        return self::$known['i7ie.12xlarge'] ??= new self('i7ie.12xlarge');
    }

    public static function i7ie_18xlarge(): self
    {
        return self::$known['i7ie.18xlarge'] ??= new self('i7ie.18xlarge');
    }

    public static function i7ie_24xlarge(): self
    {
        return self::$known['i7ie.24xlarge'] ??= new self('i7ie.24xlarge');
    }

    public static function i7ie_48xlarge(): self
    {
        return self::$known['i7ie.48xlarge'] ??= new self('i7ie.48xlarge');
    }

    public static function i8g_large(): self
    {
        return self::$known['i8g.large'] ??= new self('i8g.large');
    }

    public static function i8g_xlarge(): self
    {
        return self::$known['i8g.xlarge'] ??= new self('i8g.xlarge');
    }

    public static function i8g_2xlarge(): self
    {
        return self::$known['i8g.2xlarge'] ??= new self('i8g.2xlarge');
    }

    public static function i8g_4xlarge(): self
    {
        return self::$known['i8g.4xlarge'] ??= new self('i8g.4xlarge');
    }

    public static function i8g_8xlarge(): self
    {
        return self::$known['i8g.8xlarge'] ??= new self('i8g.8xlarge');
    }

    public static function i8g_12xlarge(): self
    {
        return self::$known['i8g.12xlarge'] ??= new self('i8g.12xlarge');
    }

    public static function i8g_16xlarge(): self
    {
        return self::$known['i8g.16xlarge'] ??= new self('i8g.16xlarge');
    }

    public static function i8g_24xlarge(): self
    {
        return self::$known['i8g.24xlarge'] ??= new self('i8g.24xlarge');
    }

    public static function i8g_metal_24xl(): self
    {
        return self::$known['i8g.metal-24xl'] ??= new self('i8g.metal-24xl');
    }

    public static function u7i_6tb_112xlarge(): self
    {
        return self::$known['u7i-6tb.112xlarge'] ??= new self('u7i-6tb.112xlarge');
    }

    public static function u7i_8tb_112xlarge(): self
    {
        return self::$known['u7i-8tb.112xlarge'] ??= new self('u7i-8tb.112xlarge');
    }

    public static function u7inh_32tb_480xlarge(): self
    {
        return self::$known['u7inh-32tb.480xlarge'] ??= new self('u7inh-32tb.480xlarge');
    }

    public static function p5e_48xlarge(): self
    {
        return self::$known['p5e.48xlarge'] ??= new self('p5e.48xlarge');
    }

    public static function p5en_48xlarge(): self
    {
        return self::$known['p5en.48xlarge'] ??= new self('p5en.48xlarge');
    }

    public static function f2_12xlarge(): self
    {
        return self::$known['f2.12xlarge'] ??= new self('f2.12xlarge');
    }

    public static function f2_48xlarge(): self
    {
        return self::$known['f2.48xlarge'] ??= new self('f2.48xlarge');
    }

    public static function trn2_48xlarge(): self
    {
        return self::$known['trn2.48xlarge'] ??= new self('trn2.48xlarge');
    }

    public static function c7i_flex_12xlarge(): self
    {
        return self::$known['c7i-flex.12xlarge'] ??= new self('c7i-flex.12xlarge');
    }

    public static function c7i_flex_16xlarge(): self
    {
        return self::$known['c7i-flex.16xlarge'] ??= new self('c7i-flex.16xlarge');
    }

    public static function m7i_flex_12xlarge(): self
    {
        return self::$known['m7i-flex.12xlarge'] ??= new self('m7i-flex.12xlarge');
    }

    public static function m7i_flex_16xlarge(): self
    {
        return self::$known['m7i-flex.16xlarge'] ??= new self('m7i-flex.16xlarge');
    }

    public static function i7ie_metal_24xl(): self
    {
        return self::$known['i7ie.metal-24xl'] ??= new self('i7ie.metal-24xl');
    }

    public static function i7ie_metal_48xl(): self
    {
        return self::$known['i7ie.metal-48xl'] ??= new self('i7ie.metal-48xl');
    }

    public static function i8g_48xlarge(): self
    {
        return self::$known['i8g.48xlarge'] ??= new self('i8g.48xlarge');
    }

    public static function c8gd_medium(): self
    {
        return self::$known['c8gd.medium'] ??= new self('c8gd.medium');
    }

    public static function c8gd_large(): self
    {
        return self::$known['c8gd.large'] ??= new self('c8gd.large');
    }

    public static function c8gd_xlarge(): self
    {
        return self::$known['c8gd.xlarge'] ??= new self('c8gd.xlarge');
    }

    public static function c8gd_2xlarge(): self
    {
        return self::$known['c8gd.2xlarge'] ??= new self('c8gd.2xlarge');
    }

    public static function c8gd_4xlarge(): self
    {
        return self::$known['c8gd.4xlarge'] ??= new self('c8gd.4xlarge');
    }

    public static function c8gd_8xlarge(): self
    {
        return self::$known['c8gd.8xlarge'] ??= new self('c8gd.8xlarge');
    }

    public static function c8gd_12xlarge(): self
    {
        return self::$known['c8gd.12xlarge'] ??= new self('c8gd.12xlarge');
    }

    public static function c8gd_16xlarge(): self
    {
        return self::$known['c8gd.16xlarge'] ??= new self('c8gd.16xlarge');
    }

    public static function c8gd_24xlarge(): self
    {
        return self::$known['c8gd.24xlarge'] ??= new self('c8gd.24xlarge');
    }

    public static function c8gd_48xlarge(): self
    {
        return self::$known['c8gd.48xlarge'] ??= new self('c8gd.48xlarge');
    }

    public static function c8gd_metal_24xl(): self
    {
        return self::$known['c8gd.metal-24xl'] ??= new self('c8gd.metal-24xl');
    }

    public static function c8gd_metal_48xl(): self
    {
        return self::$known['c8gd.metal-48xl'] ??= new self('c8gd.metal-48xl');
    }

    public static function i7i_large(): self
    {
        return self::$known['i7i.large'] ??= new self('i7i.large');
    }

    public static function i7i_xlarge(): self
    {
        return self::$known['i7i.xlarge'] ??= new self('i7i.xlarge');
    }

    public static function i7i_2xlarge(): self
    {
        return self::$known['i7i.2xlarge'] ??= new self('i7i.2xlarge');
    }

    public static function i7i_4xlarge(): self
    {
        return self::$known['i7i.4xlarge'] ??= new self('i7i.4xlarge');
    }

    public static function i7i_8xlarge(): self
    {
        return self::$known['i7i.8xlarge'] ??= new self('i7i.8xlarge');
    }

    public static function i7i_12xlarge(): self
    {
        return self::$known['i7i.12xlarge'] ??= new self('i7i.12xlarge');
    }

    public static function i7i_16xlarge(): self
    {
        return self::$known['i7i.16xlarge'] ??= new self('i7i.16xlarge');
    }

    public static function i7i_24xlarge(): self
    {
        return self::$known['i7i.24xlarge'] ??= new self('i7i.24xlarge');
    }

    public static function i7i_48xlarge(): self
    {
        return self::$known['i7i.48xlarge'] ??= new self('i7i.48xlarge');
    }

    public static function i7i_metal_24xl(): self
    {
        return self::$known['i7i.metal-24xl'] ??= new self('i7i.metal-24xl');
    }

    public static function i7i_metal_48xl(): self
    {
        return self::$known['i7i.metal-48xl'] ??= new self('i7i.metal-48xl');
    }

    public static function p6_b200_48xlarge(): self
    {
        return self::$known['p6-b200.48xlarge'] ??= new self('p6-b200.48xlarge');
    }

    public static function m8gd_medium(): self
    {
        return self::$known['m8gd.medium'] ??= new self('m8gd.medium');
    }

    public static function m8gd_large(): self
    {
        return self::$known['m8gd.large'] ??= new self('m8gd.large');
    }

    public static function m8gd_xlarge(): self
    {
        return self::$known['m8gd.xlarge'] ??= new self('m8gd.xlarge');
    }

    public static function m8gd_2xlarge(): self
    {
        return self::$known['m8gd.2xlarge'] ??= new self('m8gd.2xlarge');
    }

    public static function m8gd_4xlarge(): self
    {
        return self::$known['m8gd.4xlarge'] ??= new self('m8gd.4xlarge');
    }

    public static function m8gd_8xlarge(): self
    {
        return self::$known['m8gd.8xlarge'] ??= new self('m8gd.8xlarge');
    }

    public static function m8gd_12xlarge(): self
    {
        return self::$known['m8gd.12xlarge'] ??= new self('m8gd.12xlarge');
    }

    public static function m8gd_16xlarge(): self
    {
        return self::$known['m8gd.16xlarge'] ??= new self('m8gd.16xlarge');
    }

    public static function m8gd_24xlarge(): self
    {
        return self::$known['m8gd.24xlarge'] ??= new self('m8gd.24xlarge');
    }

    public static function m8gd_48xlarge(): self
    {
        return self::$known['m8gd.48xlarge'] ??= new self('m8gd.48xlarge');
    }

    public static function m8gd_metal_24xl(): self
    {
        return self::$known['m8gd.metal-24xl'] ??= new self('m8gd.metal-24xl');
    }

    public static function m8gd_metal_48xl(): self
    {
        return self::$known['m8gd.metal-48xl'] ??= new self('m8gd.metal-48xl');
    }

    public static function r8gd_medium(): self
    {
        return self::$known['r8gd.medium'] ??= new self('r8gd.medium');
    }

    public static function r8gd_large(): self
    {
        return self::$known['r8gd.large'] ??= new self('r8gd.large');
    }

    public static function r8gd_xlarge(): self
    {
        return self::$known['r8gd.xlarge'] ??= new self('r8gd.xlarge');
    }

    public static function r8gd_2xlarge(): self
    {
        return self::$known['r8gd.2xlarge'] ??= new self('r8gd.2xlarge');
    }

    public static function r8gd_4xlarge(): self
    {
        return self::$known['r8gd.4xlarge'] ??= new self('r8gd.4xlarge');
    }

    public static function r8gd_8xlarge(): self
    {
        return self::$known['r8gd.8xlarge'] ??= new self('r8gd.8xlarge');
    }

    public static function r8gd_12xlarge(): self
    {
        return self::$known['r8gd.12xlarge'] ??= new self('r8gd.12xlarge');
    }

    public static function r8gd_16xlarge(): self
    {
        return self::$known['r8gd.16xlarge'] ??= new self('r8gd.16xlarge');
    }

    public static function r8gd_24xlarge(): self
    {
        return self::$known['r8gd.24xlarge'] ??= new self('r8gd.24xlarge');
    }

    public static function r8gd_48xlarge(): self
    {
        return self::$known['r8gd.48xlarge'] ??= new self('r8gd.48xlarge');
    }

    public static function r8gd_metal_24xl(): self
    {
        return self::$known['r8gd.metal-24xl'] ??= new self('r8gd.metal-24xl');
    }

    public static function r8gd_metal_48xl(): self
    {
        return self::$known['r8gd.metal-48xl'] ??= new self('r8gd.metal-48xl');
    }

    public static function c8gn_medium(): self
    {
        return self::$known['c8gn.medium'] ??= new self('c8gn.medium');
    }

    public static function c8gn_large(): self
    {
        return self::$known['c8gn.large'] ??= new self('c8gn.large');
    }

    public static function c8gn_xlarge(): self
    {
        return self::$known['c8gn.xlarge'] ??= new self('c8gn.xlarge');
    }

    public static function c8gn_2xlarge(): self
    {
        return self::$known['c8gn.2xlarge'] ??= new self('c8gn.2xlarge');
    }

    public static function c8gn_4xlarge(): self
    {
        return self::$known['c8gn.4xlarge'] ??= new self('c8gn.4xlarge');
    }

    public static function c8gn_8xlarge(): self
    {
        return self::$known['c8gn.8xlarge'] ??= new self('c8gn.8xlarge');
    }

    public static function c8gn_12xlarge(): self
    {
        return self::$known['c8gn.12xlarge'] ??= new self('c8gn.12xlarge');
    }

    public static function c8gn_16xlarge(): self
    {
        return self::$known['c8gn.16xlarge'] ??= new self('c8gn.16xlarge');
    }

    public static function c8gn_24xlarge(): self
    {
        return self::$known['c8gn.24xlarge'] ??= new self('c8gn.24xlarge');
    }

    public static function c8gn_48xlarge(): self
    {
        return self::$known['c8gn.48xlarge'] ??= new self('c8gn.48xlarge');
    }

    public static function c8gn_metal_24xl(): self
    {
        return self::$known['c8gn.metal-24xl'] ??= new self('c8gn.metal-24xl');
    }

    public static function c8gn_metal_48xl(): self
    {
        return self::$known['c8gn.metal-48xl'] ??= new self('c8gn.metal-48xl');
    }

    public static function f2_6xlarge(): self
    {
        return self::$known['f2.6xlarge'] ??= new self('f2.6xlarge');
    }

    public static function p6e_gb200_36xlarge(): self
    {
        return self::$known['p6e-gb200.36xlarge'] ??= new self('p6e-gb200.36xlarge');
    }

    public static function g6f_large(): self
    {
        return self::$known['g6f.large'] ??= new self('g6f.large');
    }

    public static function g6f_xlarge(): self
    {
        return self::$known['g6f.xlarge'] ??= new self('g6f.xlarge');
    }

    public static function g6f_2xlarge(): self
    {
        return self::$known['g6f.2xlarge'] ??= new self('g6f.2xlarge');
    }

    public static function g6f_4xlarge(): self
    {
        return self::$known['g6f.4xlarge'] ??= new self('g6f.4xlarge');
    }

    public static function gr6f_4xlarge(): self
    {
        return self::$known['gr6f.4xlarge'] ??= new self('gr6f.4xlarge');
    }

    public static function p5_4xlarge(): self
    {
        return self::$known['p5.4xlarge'] ??= new self('p5.4xlarge');
    }

    public static function r8i_large(): self
    {
        return self::$known['r8i.large'] ??= new self('r8i.large');
    }

    public static function r8i_xlarge(): self
    {
        return self::$known['r8i.xlarge'] ??= new self('r8i.xlarge');
    }

    public static function r8i_2xlarge(): self
    {
        return self::$known['r8i.2xlarge'] ??= new self('r8i.2xlarge');
    }

    public static function r8i_4xlarge(): self
    {
        return self::$known['r8i.4xlarge'] ??= new self('r8i.4xlarge');
    }

    public static function r8i_8xlarge(): self
    {
        return self::$known['r8i.8xlarge'] ??= new self('r8i.8xlarge');
    }

    public static function r8i_12xlarge(): self
    {
        return self::$known['r8i.12xlarge'] ??= new self('r8i.12xlarge');
    }

    public static function r8i_16xlarge(): self
    {
        return self::$known['r8i.16xlarge'] ??= new self('r8i.16xlarge');
    }

    public static function r8i_24xlarge(): self
    {
        return self::$known['r8i.24xlarge'] ??= new self('r8i.24xlarge');
    }

    public static function r8i_32xlarge(): self
    {
        return self::$known['r8i.32xlarge'] ??= new self('r8i.32xlarge');
    }

    public static function r8i_48xlarge(): self
    {
        return self::$known['r8i.48xlarge'] ??= new self('r8i.48xlarge');
    }

    public static function r8i_96xlarge(): self
    {
        return self::$known['r8i.96xlarge'] ??= new self('r8i.96xlarge');
    }

    public static function r8i_metal_48xl(): self
    {
        return self::$known['r8i.metal-48xl'] ??= new self('r8i.metal-48xl');
    }

    public static function r8i_metal_96xl(): self
    {
        return self::$known['r8i.metal-96xl'] ??= new self('r8i.metal-96xl');
    }

    public static function r8i_flex_large(): self
    {
        return self::$known['r8i-flex.large'] ??= new self('r8i-flex.large');
    }

    public static function r8i_flex_xlarge(): self
    {
        return self::$known['r8i-flex.xlarge'] ??= new self('r8i-flex.xlarge');
    }

    public static function r8i_flex_2xlarge(): self
    {
        return self::$known['r8i-flex.2xlarge'] ??= new self('r8i-flex.2xlarge');
    }

    public static function r8i_flex_4xlarge(): self
    {
        return self::$known['r8i-flex.4xlarge'] ??= new self('r8i-flex.4xlarge');
    }

    public static function r8i_flex_8xlarge(): self
    {
        return self::$known['r8i-flex.8xlarge'] ??= new self('r8i-flex.8xlarge');
    }

    public static function r8i_flex_12xlarge(): self
    {
        return self::$known['r8i-flex.12xlarge'] ??= new self('r8i-flex.12xlarge');
    }

    public static function r8i_flex_16xlarge(): self
    {
        return self::$known['r8i-flex.16xlarge'] ??= new self('r8i-flex.16xlarge');
    }

    public static function m8i_large(): self
    {
        return self::$known['m8i.large'] ??= new self('m8i.large');
    }

    public static function m8i_xlarge(): self
    {
        return self::$known['m8i.xlarge'] ??= new self('m8i.xlarge');
    }

    public static function m8i_2xlarge(): self
    {
        return self::$known['m8i.2xlarge'] ??= new self('m8i.2xlarge');
    }

    public static function m8i_4xlarge(): self
    {
        return self::$known['m8i.4xlarge'] ??= new self('m8i.4xlarge');
    }

    public static function m8i_8xlarge(): self
    {
        return self::$known['m8i.8xlarge'] ??= new self('m8i.8xlarge');
    }

    public static function m8i_12xlarge(): self
    {
        return self::$known['m8i.12xlarge'] ??= new self('m8i.12xlarge');
    }

    public static function m8i_16xlarge(): self
    {
        return self::$known['m8i.16xlarge'] ??= new self('m8i.16xlarge');
    }

    public static function m8i_24xlarge(): self
    {
        return self::$known['m8i.24xlarge'] ??= new self('m8i.24xlarge');
    }

    public static function m8i_32xlarge(): self
    {
        return self::$known['m8i.32xlarge'] ??= new self('m8i.32xlarge');
    }

    public static function m8i_48xlarge(): self
    {
        return self::$known['m8i.48xlarge'] ??= new self('m8i.48xlarge');
    }

    public static function m8i_96xlarge(): self
    {
        return self::$known['m8i.96xlarge'] ??= new self('m8i.96xlarge');
    }

    public static function m8i_metal_48xl(): self
    {
        return self::$known['m8i.metal-48xl'] ??= new self('m8i.metal-48xl');
    }

    public static function m8i_metal_96xl(): self
    {
        return self::$known['m8i.metal-96xl'] ??= new self('m8i.metal-96xl');
    }

    public static function m8i_flex_large(): self
    {
        return self::$known['m8i-flex.large'] ??= new self('m8i-flex.large');
    }

    public static function m8i_flex_xlarge(): self
    {
        return self::$known['m8i-flex.xlarge'] ??= new self('m8i-flex.xlarge');
    }

    public static function m8i_flex_2xlarge(): self
    {
        return self::$known['m8i-flex.2xlarge'] ??= new self('m8i-flex.2xlarge');
    }

    public static function m8i_flex_4xlarge(): self
    {
        return self::$known['m8i-flex.4xlarge'] ??= new self('m8i-flex.4xlarge');
    }

    public static function m8i_flex_8xlarge(): self
    {
        return self::$known['m8i-flex.8xlarge'] ??= new self('m8i-flex.8xlarge');
    }

    public static function m8i_flex_12xlarge(): self
    {
        return self::$known['m8i-flex.12xlarge'] ??= new self('m8i-flex.12xlarge');
    }

    public static function m8i_flex_16xlarge(): self
    {
        return self::$known['m8i-flex.16xlarge'] ??= new self('m8i-flex.16xlarge');
    }

    public static function i8ge_large(): self
    {
        return self::$known['i8ge.large'] ??= new self('i8ge.large');
    }

    public static function i8ge_xlarge(): self
    {
        return self::$known['i8ge.xlarge'] ??= new self('i8ge.xlarge');
    }

    public static function i8ge_2xlarge(): self
    {
        return self::$known['i8ge.2xlarge'] ??= new self('i8ge.2xlarge');
    }

    public static function i8ge_3xlarge(): self
    {
        return self::$known['i8ge.3xlarge'] ??= new self('i8ge.3xlarge');
    }

    public static function i8ge_6xlarge(): self
    {
        return self::$known['i8ge.6xlarge'] ??= new self('i8ge.6xlarge');
    }

    public static function i8ge_12xlarge(): self
    {
        return self::$known['i8ge.12xlarge'] ??= new self('i8ge.12xlarge');
    }

    public static function i8ge_18xlarge(): self
    {
        return self::$known['i8ge.18xlarge'] ??= new self('i8ge.18xlarge');
    }

    public static function i8ge_24xlarge(): self
    {
        return self::$known['i8ge.24xlarge'] ??= new self('i8ge.24xlarge');
    }

    public static function i8ge_48xlarge(): self
    {
        return self::$known['i8ge.48xlarge'] ??= new self('i8ge.48xlarge');
    }

    public static function i8ge_metal_24xl(): self
    {
        return self::$known['i8ge.metal-24xl'] ??= new self('i8ge.metal-24xl');
    }

    public static function i8ge_metal_48xl(): self
    {
        return self::$known['i8ge.metal-48xl'] ??= new self('i8ge.metal-48xl');
    }

    public static function mac_m4_metal(): self
    {
        return self::$known['mac-m4.metal'] ??= new self('mac-m4.metal');
    }

    public static function mac_m4pro_metal(): self
    {
        return self::$known['mac-m4pro.metal'] ??= new self('mac-m4pro.metal');
    }

    public static function r8gn_medium(): self
    {
        return self::$known['r8gn.medium'] ??= new self('r8gn.medium');
    }

    public static function r8gn_large(): self
    {
        return self::$known['r8gn.large'] ??= new self('r8gn.large');
    }

    public static function r8gn_xlarge(): self
    {
        return self::$known['r8gn.xlarge'] ??= new self('r8gn.xlarge');
    }

    public static function r8gn_2xlarge(): self
    {
        return self::$known['r8gn.2xlarge'] ??= new self('r8gn.2xlarge');
    }

    public static function r8gn_4xlarge(): self
    {
        return self::$known['r8gn.4xlarge'] ??= new self('r8gn.4xlarge');
    }

    public static function r8gn_8xlarge(): self
    {
        return self::$known['r8gn.8xlarge'] ??= new self('r8gn.8xlarge');
    }

    public static function r8gn_12xlarge(): self
    {
        return self::$known['r8gn.12xlarge'] ??= new self('r8gn.12xlarge');
    }

    public static function r8gn_16xlarge(): self
    {
        return self::$known['r8gn.16xlarge'] ??= new self('r8gn.16xlarge');
    }

    public static function r8gn_24xlarge(): self
    {
        return self::$known['r8gn.24xlarge'] ??= new self('r8gn.24xlarge');
    }

    public static function r8gn_48xlarge(): self
    {
        return self::$known['r8gn.48xlarge'] ??= new self('r8gn.48xlarge');
    }

    public static function r8gn_metal_24xl(): self
    {
        return self::$known['r8gn.metal-24xl'] ??= new self('r8gn.metal-24xl');
    }

    public static function r8gn_metal_48xl(): self
    {
        return self::$known['r8gn.metal-48xl'] ??= new self('r8gn.metal-48xl');
    }

    public static function c8i_large(): self
    {
        return self::$known['c8i.large'] ??= new self('c8i.large');
    }

    public static function c8i_xlarge(): self
    {
        return self::$known['c8i.xlarge'] ??= new self('c8i.xlarge');
    }

    public static function c8i_2xlarge(): self
    {
        return self::$known['c8i.2xlarge'] ??= new self('c8i.2xlarge');
    }

    public static function c8i_4xlarge(): self
    {
        return self::$known['c8i.4xlarge'] ??= new self('c8i.4xlarge');
    }

    public static function c8i_8xlarge(): self
    {
        return self::$known['c8i.8xlarge'] ??= new self('c8i.8xlarge');
    }

    public static function c8i_12xlarge(): self
    {
        return self::$known['c8i.12xlarge'] ??= new self('c8i.12xlarge');
    }

    public static function c8i_16xlarge(): self
    {
        return self::$known['c8i.16xlarge'] ??= new self('c8i.16xlarge');
    }

    public static function c8i_24xlarge(): self
    {
        return self::$known['c8i.24xlarge'] ??= new self('c8i.24xlarge');
    }

    public static function c8i_32xlarge(): self
    {
        return self::$known['c8i.32xlarge'] ??= new self('c8i.32xlarge');
    }

    public static function c8i_48xlarge(): self
    {
        return self::$known['c8i.48xlarge'] ??= new self('c8i.48xlarge');
    }

    public static function c8i_96xlarge(): self
    {
        return self::$known['c8i.96xlarge'] ??= new self('c8i.96xlarge');
    }

    public static function c8i_metal_48xl(): self
    {
        return self::$known['c8i.metal-48xl'] ??= new self('c8i.metal-48xl');
    }

    public static function c8i_metal_96xl(): self
    {
        return self::$known['c8i.metal-96xl'] ??= new self('c8i.metal-96xl');
    }

    public static function c8i_flex_large(): self
    {
        return self::$known['c8i-flex.large'] ??= new self('c8i-flex.large');
    }

    public static function c8i_flex_xlarge(): self
    {
        return self::$known['c8i-flex.xlarge'] ??= new self('c8i-flex.xlarge');
    }

    public static function c8i_flex_2xlarge(): self
    {
        return self::$known['c8i-flex.2xlarge'] ??= new self('c8i-flex.2xlarge');
    }

    public static function c8i_flex_4xlarge(): self
    {
        return self::$known['c8i-flex.4xlarge'] ??= new self('c8i-flex.4xlarge');
    }

    public static function c8i_flex_8xlarge(): self
    {
        return self::$known['c8i-flex.8xlarge'] ??= new self('c8i-flex.8xlarge');
    }

    public static function c8i_flex_12xlarge(): self
    {
        return self::$known['c8i-flex.12xlarge'] ??= new self('c8i-flex.12xlarge');
    }

    public static function c8i_flex_16xlarge(): self
    {
        return self::$known['c8i-flex.16xlarge'] ??= new self('c8i-flex.16xlarge');
    }

    public static function r8gb_medium(): self
    {
        return self::$known['r8gb.medium'] ??= new self('r8gb.medium');
    }

    public static function r8gb_large(): self
    {
        return self::$known['r8gb.large'] ??= new self('r8gb.large');
    }

    public static function r8gb_xlarge(): self
    {
        return self::$known['r8gb.xlarge'] ??= new self('r8gb.xlarge');
    }

    public static function r8gb_2xlarge(): self
    {
        return self::$known['r8gb.2xlarge'] ??= new self('r8gb.2xlarge');
    }

    public static function r8gb_4xlarge(): self
    {
        return self::$known['r8gb.4xlarge'] ??= new self('r8gb.4xlarge');
    }

    public static function r8gb_8xlarge(): self
    {
        return self::$known['r8gb.8xlarge'] ??= new self('r8gb.8xlarge');
    }

    public static function r8gb_12xlarge(): self
    {
        return self::$known['r8gb.12xlarge'] ??= new self('r8gb.12xlarge');
    }

    public static function r8gb_16xlarge(): self
    {
        return self::$known['r8gb.16xlarge'] ??= new self('r8gb.16xlarge');
    }

    public static function r8gb_24xlarge(): self
    {
        return self::$known['r8gb.24xlarge'] ??= new self('r8gb.24xlarge');
    }

    public static function r8gb_metal_24xl(): self
    {
        return self::$known['r8gb.metal-24xl'] ??= new self('r8gb.metal-24xl');
    }

    public static function m8a_medium(): self
    {
        return self::$known['m8a.medium'] ??= new self('m8a.medium');
    }

    public static function m8a_large(): self
    {
        return self::$known['m8a.large'] ??= new self('m8a.large');
    }

    public static function m8a_xlarge(): self
    {
        return self::$known['m8a.xlarge'] ??= new self('m8a.xlarge');
    }

    public static function m8a_2xlarge(): self
    {
        return self::$known['m8a.2xlarge'] ??= new self('m8a.2xlarge');
    }

    public static function m8a_4xlarge(): self
    {
        return self::$known['m8a.4xlarge'] ??= new self('m8a.4xlarge');
    }

    public static function m8a_8xlarge(): self
    {
        return self::$known['m8a.8xlarge'] ??= new self('m8a.8xlarge');
    }

    public static function m8a_12xlarge(): self
    {
        return self::$known['m8a.12xlarge'] ??= new self('m8a.12xlarge');
    }

    public static function m8a_16xlarge(): self
    {
        return self::$known['m8a.16xlarge'] ??= new self('m8a.16xlarge');
    }

    public static function m8a_24xlarge(): self
    {
        return self::$known['m8a.24xlarge'] ??= new self('m8a.24xlarge');
    }

    public static function m8a_48xlarge(): self
    {
        return self::$known['m8a.48xlarge'] ??= new self('m8a.48xlarge');
    }

    public static function m8a_metal_24xl(): self
    {
        return self::$known['m8a.metal-24xl'] ??= new self('m8a.metal-24xl');
    }

    public static function m8a_metal_48xl(): self
    {
        return self::$known['m8a.metal-48xl'] ??= new self('m8a.metal-48xl');
    }

    public static function trn2_3xlarge(): self
    {
        return self::$known['trn2.3xlarge'] ??= new self('trn2.3xlarge');
    }

    public static function r8a_medium(): self
    {
        return self::$known['r8a.medium'] ??= new self('r8a.medium');
    }

    public static function r8a_large(): self
    {
        return self::$known['r8a.large'] ??= new self('r8a.large');
    }

    public static function r8a_xlarge(): self
    {
        return self::$known['r8a.xlarge'] ??= new self('r8a.xlarge');
    }

    public static function r8a_2xlarge(): self
    {
        return self::$known['r8a.2xlarge'] ??= new self('r8a.2xlarge');
    }

    public static function r8a_4xlarge(): self
    {
        return self::$known['r8a.4xlarge'] ??= new self('r8a.4xlarge');
    }

    public static function r8a_8xlarge(): self
    {
        return self::$known['r8a.8xlarge'] ??= new self('r8a.8xlarge');
    }

    public static function r8a_12xlarge(): self
    {
        return self::$known['r8a.12xlarge'] ??= new self('r8a.12xlarge');
    }

    public static function r8a_16xlarge(): self
    {
        return self::$known['r8a.16xlarge'] ??= new self('r8a.16xlarge');
    }

    public static function r8a_24xlarge(): self
    {
        return self::$known['r8a.24xlarge'] ??= new self('r8a.24xlarge');
    }

    public static function r8a_48xlarge(): self
    {
        return self::$known['r8a.48xlarge'] ??= new self('r8a.48xlarge');
    }

    public static function r8a_metal_24xl(): self
    {
        return self::$known['r8a.metal-24xl'] ??= new self('r8a.metal-24xl');
    }

    public static function r8a_metal_48xl(): self
    {
        return self::$known['r8a.metal-48xl'] ??= new self('r8a.metal-48xl');
    }

    public static function p6_b300_48xlarge(): self
    {
        return self::$known['p6-b300.48xlarge'] ??= new self('p6-b300.48xlarge');
    }

    public static function c8a_medium(): self
    {
        return self::$known['c8a.medium'] ??= new self('c8a.medium');
    }

    public static function c8a_large(): self
    {
        return self::$known['c8a.large'] ??= new self('c8a.large');
    }

    public static function c8a_xlarge(): self
    {
        return self::$known['c8a.xlarge'] ??= new self('c8a.xlarge');
    }

    public static function c8a_2xlarge(): self
    {
        return self::$known['c8a.2xlarge'] ??= new self('c8a.2xlarge');
    }

    public static function c8a_4xlarge(): self
    {
        return self::$known['c8a.4xlarge'] ??= new self('c8a.4xlarge');
    }

    public static function c8a_8xlarge(): self
    {
        return self::$known['c8a.8xlarge'] ??= new self('c8a.8xlarge');
    }

    public static function c8a_12xlarge(): self
    {
        return self::$known['c8a.12xlarge'] ??= new self('c8a.12xlarge');
    }

    public static function c8a_16xlarge(): self
    {
        return self::$known['c8a.16xlarge'] ??= new self('c8a.16xlarge');
    }

    public static function c8a_24xlarge(): self
    {
        return self::$known['c8a.24xlarge'] ??= new self('c8a.24xlarge');
    }

    public static function c8a_48xlarge(): self
    {
        return self::$known['c8a.48xlarge'] ??= new self('c8a.48xlarge');
    }

    public static function c8a_metal_24xl(): self
    {
        return self::$known['c8a.metal-24xl'] ??= new self('c8a.metal-24xl');
    }

    public static function c8a_metal_48xl(): self
    {
        return self::$known['c8a.metal-48xl'] ??= new self('c8a.metal-48xl');
    }

    public static function c8gb_12xlarge(): self
    {
        return self::$known['c8gb.12xlarge'] ??= new self('c8gb.12xlarge');
    }

    public static function c8gb_16xlarge(): self
    {
        return self::$known['c8gb.16xlarge'] ??= new self('c8gb.16xlarge');
    }

    public static function c8gb_24xlarge(): self
    {
        return self::$known['c8gb.24xlarge'] ??= new self('c8gb.24xlarge');
    }

    public static function c8gb_2xlarge(): self
    {
        return self::$known['c8gb.2xlarge'] ??= new self('c8gb.2xlarge');
    }

    public static function c8gb_4xlarge(): self
    {
        return self::$known['c8gb.4xlarge'] ??= new self('c8gb.4xlarge');
    }

    public static function c8gb_8xlarge(): self
    {
        return self::$known['c8gb.8xlarge'] ??= new self('c8gb.8xlarge');
    }

    public static function c8gb_large(): self
    {
        return self::$known['c8gb.large'] ??= new self('c8gb.large');
    }

    public static function c8gb_medium(): self
    {
        return self::$known['c8gb.medium'] ??= new self('c8gb.medium');
    }

    public static function c8gb_metal_24xl(): self
    {
        return self::$known['c8gb.metal-24xl'] ??= new self('c8gb.metal-24xl');
    }

    public static function c8gb_xlarge(): self
    {
        return self::$known['c8gb.xlarge'] ??= new self('c8gb.xlarge');
    }

    public static function c8gb_48xlarge(): self
    {
        return self::$known['c8gb.48xlarge'] ??= new self('c8gb.48xlarge');
    }

    public static function c8gb_metal_48xl(): self
    {
        return self::$known['c8gb.metal-48xl'] ??= new self('c8gb.metal-48xl');
    }

    public static function m8gb_12xlarge(): self
    {
        return self::$known['m8gb.12xlarge'] ??= new self('m8gb.12xlarge');
    }

    public static function m8gb_16xlarge(): self
    {
        return self::$known['m8gb.16xlarge'] ??= new self('m8gb.16xlarge');
    }

    public static function m8gb_24xlarge(): self
    {
        return self::$known['m8gb.24xlarge'] ??= new self('m8gb.24xlarge');
    }

    public static function m8gb_2xlarge(): self
    {
        return self::$known['m8gb.2xlarge'] ??= new self('m8gb.2xlarge');
    }

    public static function m8gb_4xlarge(): self
    {
        return self::$known['m8gb.4xlarge'] ??= new self('m8gb.4xlarge');
    }

    public static function m8gb_8xlarge(): self
    {
        return self::$known['m8gb.8xlarge'] ??= new self('m8gb.8xlarge');
    }

    public static function m8gb_large(): self
    {
        return self::$known['m8gb.large'] ??= new self('m8gb.large');
    }

    public static function m8gb_medium(): self
    {
        return self::$known['m8gb.medium'] ??= new self('m8gb.medium');
    }

    public static function m8gb_xlarge(): self
    {
        return self::$known['m8gb.xlarge'] ??= new self('m8gb.xlarge');
    }

    public static function m8gb_48xlarge(): self
    {
        return self::$known['m8gb.48xlarge'] ??= new self('m8gb.48xlarge');
    }

    public static function m8gb_metal_24xl(): self
    {
        return self::$known['m8gb.metal-24xl'] ??= new self('m8gb.metal-24xl');
    }

    public static function m8gb_metal_48xl(): self
    {
        return self::$known['m8gb.metal-48xl'] ??= new self('m8gb.metal-48xl');
    }

    public static function m8gn_12xlarge(): self
    {
        return self::$known['m8gn.12xlarge'] ??= new self('m8gn.12xlarge');
    }

    public static function m8gn_16xlarge(): self
    {
        return self::$known['m8gn.16xlarge'] ??= new self('m8gn.16xlarge');
    }

    public static function m8gn_24xlarge(): self
    {
        return self::$known['m8gn.24xlarge'] ??= new self('m8gn.24xlarge');
    }

    public static function m8gn_2xlarge(): self
    {
        return self::$known['m8gn.2xlarge'] ??= new self('m8gn.2xlarge');
    }

    public static function m8gn_48xlarge(): self
    {
        return self::$known['m8gn.48xlarge'] ??= new self('m8gn.48xlarge');
    }

    public static function m8gn_4xlarge(): self
    {
        return self::$known['m8gn.4xlarge'] ??= new self('m8gn.4xlarge');
    }

    public static function m8gn_8xlarge(): self
    {
        return self::$known['m8gn.8xlarge'] ??= new self('m8gn.8xlarge');
    }

    public static function m8gn_large(): self
    {
        return self::$known['m8gn.large'] ??= new self('m8gn.large');
    }

    public static function m8gn_medium(): self
    {
        return self::$known['m8gn.medium'] ??= new self('m8gn.medium');
    }

    public static function m8gn_xlarge(): self
    {
        return self::$known['m8gn.xlarge'] ??= new self('m8gn.xlarge');
    }

    public static function m8gn_metal_24xl(): self
    {
        return self::$known['m8gn.metal-24xl'] ??= new self('m8gn.metal-24xl');
    }

    public static function m8gn_metal_48xl(): self
    {
        return self::$known['m8gn.metal-48xl'] ??= new self('m8gn.metal-48xl');
    }

    public static function x8aedz_12xlarge(): self
    {
        return self::$known['x8aedz.12xlarge'] ??= new self('x8aedz.12xlarge');
    }

    public static function x8aedz_24xlarge(): self
    {
        return self::$known['x8aedz.24xlarge'] ??= new self('x8aedz.24xlarge');
    }

    public static function x8aedz_3xlarge(): self
    {
        return self::$known['x8aedz.3xlarge'] ??= new self('x8aedz.3xlarge');
    }

    public static function x8aedz_6xlarge(): self
    {
        return self::$known['x8aedz.6xlarge'] ??= new self('x8aedz.6xlarge');
    }

    public static function x8aedz_large(): self
    {
        return self::$known['x8aedz.large'] ??= new self('x8aedz.large');
    }

    public static function x8aedz_metal_12xl(): self
    {
        return self::$known['x8aedz.metal-12xl'] ??= new self('x8aedz.metal-12xl');
    }

    public static function x8aedz_metal_24xl(): self
    {
        return self::$known['x8aedz.metal-24xl'] ??= new self('x8aedz.metal-24xl');
    }

    public static function x8aedz_xlarge(): self
    {
        return self::$known['x8aedz.xlarge'] ??= new self('x8aedz.xlarge');
    }

    public static function m8azn_medium(): self
    {
        return self::$known['m8azn.medium'] ??= new self('m8azn.medium');
    }

    public static function m8azn_large(): self
    {
        return self::$known['m8azn.large'] ??= new self('m8azn.large');
    }

    public static function m8azn_xlarge(): self
    {
        return self::$known['m8azn.xlarge'] ??= new self('m8azn.xlarge');
    }

    public static function m8azn_3xlarge(): self
    {
        return self::$known['m8azn.3xlarge'] ??= new self('m8azn.3xlarge');
    }

    public static function m8azn_6xlarge(): self
    {
        return self::$known['m8azn.6xlarge'] ??= new self('m8azn.6xlarge');
    }

    public static function m8azn_12xlarge(): self
    {
        return self::$known['m8azn.12xlarge'] ??= new self('m8azn.12xlarge');
    }

    public static function m8azn_24xlarge(): self
    {
        return self::$known['m8azn.24xlarge'] ??= new self('m8azn.24xlarge');
    }

    public static function m8azn_metal_12xl(): self
    {
        return self::$known['m8azn.metal-12xl'] ??= new self('m8azn.metal-12xl');
    }

    public static function m8azn_metal_24xl(): self
    {
        return self::$known['m8azn.metal-24xl'] ??= new self('m8azn.metal-24xl');
    }

    public static function x8i_large(): self
    {
        return self::$known['x8i.large'] ??= new self('x8i.large');
    }

    public static function x8i_xlarge(): self
    {
        return self::$known['x8i.xlarge'] ??= new self('x8i.xlarge');
    }

    public static function x8i_2xlarge(): self
    {
        return self::$known['x8i.2xlarge'] ??= new self('x8i.2xlarge');
    }

    public static function x8i_4xlarge(): self
    {
        return self::$known['x8i.4xlarge'] ??= new self('x8i.4xlarge');
    }

    public static function x8i_8xlarge(): self
    {
        return self::$known['x8i.8xlarge'] ??= new self('x8i.8xlarge');
    }

    public static function x8i_12xlarge(): self
    {
        return self::$known['x8i.12xlarge'] ??= new self('x8i.12xlarge');
    }

    public static function x8i_16xlarge(): self
    {
        return self::$known['x8i.16xlarge'] ??= new self('x8i.16xlarge');
    }

    public static function x8i_24xlarge(): self
    {
        return self::$known['x8i.24xlarge'] ??= new self('x8i.24xlarge');
    }

    public static function x8i_32xlarge(): self
    {
        return self::$known['x8i.32xlarge'] ??= new self('x8i.32xlarge');
    }

    public static function x8i_48xlarge(): self
    {
        return self::$known['x8i.48xlarge'] ??= new self('x8i.48xlarge');
    }

    public static function x8i_64xlarge(): self
    {
        return self::$known['x8i.64xlarge'] ??= new self('x8i.64xlarge');
    }

    public static function x8i_96xlarge(): self
    {
        return self::$known['x8i.96xlarge'] ??= new self('x8i.96xlarge');
    }

    public static function x8i_metal_48xl(): self
    {
        return self::$known['x8i.metal-48xl'] ??= new self('x8i.metal-48xl');
    }

    public static function x8i_metal_96xl(): self
    {
        return self::$known['x8i.metal-96xl'] ??= new self('x8i.metal-96xl');
    }

    public static function mac_m4max_metal(): self
    {
        return self::$known['mac-m4max.metal'] ??= new self('mac-m4max.metal');
    }

    public static function g7e_2xlarge(): self
    {
        return self::$known['g7e.2xlarge'] ??= new self('g7e.2xlarge');
    }

    public static function g7e_4xlarge(): self
    {
        return self::$known['g7e.4xlarge'] ??= new self('g7e.4xlarge');
    }

    public static function g7e_8xlarge(): self
    {
        return self::$known['g7e.8xlarge'] ??= new self('g7e.8xlarge');
    }

    public static function g7e_12xlarge(): self
    {
        return self::$known['g7e.12xlarge'] ??= new self('g7e.12xlarge');
    }

    public static function g7e_24xlarge(): self
    {
        return self::$known['g7e.24xlarge'] ??= new self('g7e.24xlarge');
    }

    public static function g7e_48xlarge(): self
    {
        return self::$known['g7e.48xlarge'] ??= new self('g7e.48xlarge');
    }

    public static function r8id_large(): self
    {
        return self::$known['r8id.large'] ??= new self('r8id.large');
    }

    public static function r8id_xlarge(): self
    {
        return self::$known['r8id.xlarge'] ??= new self('r8id.xlarge');
    }

    public static function r8id_2xlarge(): self
    {
        return self::$known['r8id.2xlarge'] ??= new self('r8id.2xlarge');
    }

    public static function r8id_4xlarge(): self
    {
        return self::$known['r8id.4xlarge'] ??= new self('r8id.4xlarge');
    }

    public static function r8id_8xlarge(): self
    {
        return self::$known['r8id.8xlarge'] ??= new self('r8id.8xlarge');
    }

    public static function r8id_12xlarge(): self
    {
        return self::$known['r8id.12xlarge'] ??= new self('r8id.12xlarge');
    }

    public static function r8id_16xlarge(): self
    {
        return self::$known['r8id.16xlarge'] ??= new self('r8id.16xlarge');
    }

    public static function r8id_24xlarge(): self
    {
        return self::$known['r8id.24xlarge'] ??= new self('r8id.24xlarge');
    }

    public static function r8id_32xlarge(): self
    {
        return self::$known['r8id.32xlarge'] ??= new self('r8id.32xlarge');
    }

    public static function r8id_48xlarge(): self
    {
        return self::$known['r8id.48xlarge'] ??= new self('r8id.48xlarge');
    }

    public static function r8id_96xlarge(): self
    {
        return self::$known['r8id.96xlarge'] ??= new self('r8id.96xlarge');
    }

    public static function r8id_metal_48xl(): self
    {
        return self::$known['r8id.metal-48xl'] ??= new self('r8id.metal-48xl');
    }

    public static function r8id_metal_96xl(): self
    {
        return self::$known['r8id.metal-96xl'] ??= new self('r8id.metal-96xl');
    }

    public static function c8id_large(): self
    {
        return self::$known['c8id.large'] ??= new self('c8id.large');
    }

    public static function c8id_xlarge(): self
    {
        return self::$known['c8id.xlarge'] ??= new self('c8id.xlarge');
    }

    public static function c8id_2xlarge(): self
    {
        return self::$known['c8id.2xlarge'] ??= new self('c8id.2xlarge');
    }

    public static function c8id_4xlarge(): self
    {
        return self::$known['c8id.4xlarge'] ??= new self('c8id.4xlarge');
    }

    public static function c8id_8xlarge(): self
    {
        return self::$known['c8id.8xlarge'] ??= new self('c8id.8xlarge');
    }

    public static function c8id_12xlarge(): self
    {
        return self::$known['c8id.12xlarge'] ??= new self('c8id.12xlarge');
    }

    public static function c8id_16xlarge(): self
    {
        return self::$known['c8id.16xlarge'] ??= new self('c8id.16xlarge');
    }

    public static function c8id_24xlarge(): self
    {
        return self::$known['c8id.24xlarge'] ??= new self('c8id.24xlarge');
    }

    public static function c8id_32xlarge(): self
    {
        return self::$known['c8id.32xlarge'] ??= new self('c8id.32xlarge');
    }

    public static function c8id_48xlarge(): self
    {
        return self::$known['c8id.48xlarge'] ??= new self('c8id.48xlarge');
    }

    public static function c8id_96xlarge(): self
    {
        return self::$known['c8id.96xlarge'] ??= new self('c8id.96xlarge');
    }

    public static function c8id_metal_48xl(): self
    {
        return self::$known['c8id.metal-48xl'] ??= new self('c8id.metal-48xl');
    }

    public static function c8id_metal_96xl(): self
    {
        return self::$known['c8id.metal-96xl'] ??= new self('c8id.metal-96xl');
    }

    public static function m8id_large(): self
    {
        return self::$known['m8id.large'] ??= new self('m8id.large');
    }

    public static function m8id_xlarge(): self
    {
        return self::$known['m8id.xlarge'] ??= new self('m8id.xlarge');
    }

    public static function m8id_2xlarge(): self
    {
        return self::$known['m8id.2xlarge'] ??= new self('m8id.2xlarge');
    }

    public static function m8id_4xlarge(): self
    {
        return self::$known['m8id.4xlarge'] ??= new self('m8id.4xlarge');
    }

    public static function m8id_8xlarge(): self
    {
        return self::$known['m8id.8xlarge'] ??= new self('m8id.8xlarge');
    }

    public static function m8id_12xlarge(): self
    {
        return self::$known['m8id.12xlarge'] ??= new self('m8id.12xlarge');
    }

    public static function m8id_16xlarge(): self
    {
        return self::$known['m8id.16xlarge'] ??= new self('m8id.16xlarge');
    }

    public static function m8id_24xlarge(): self
    {
        return self::$known['m8id.24xlarge'] ??= new self('m8id.24xlarge');
    }

    public static function m8id_32xlarge(): self
    {
        return self::$known['m8id.32xlarge'] ??= new self('m8id.32xlarge');
    }

    public static function m8id_48xlarge(): self
    {
        return self::$known['m8id.48xlarge'] ??= new self('m8id.48xlarge');
    }

    public static function m8id_96xlarge(): self
    {
        return self::$known['m8id.96xlarge'] ??= new self('m8id.96xlarge');
    }

    public static function m8id_metal_48xl(): self
    {
        return self::$known['m8id.metal-48xl'] ??= new self('m8id.metal-48xl');
    }

    public static function m8id_metal_96xl(): self
    {
        return self::$known['m8id.metal-96xl'] ??= new self('m8id.metal-96xl');
    }

    public static function hpc8a_96xlarge(): self
    {
        return self::$known['hpc8a.96xlarge'] ??= new self('hpc8a.96xlarge');
    }

    public static function c8in_large(): self
    {
        return self::$known['c8in.large'] ??= new self('c8in.large');
    }

    public static function c8in_xlarge(): self
    {
        return self::$known['c8in.xlarge'] ??= new self('c8in.xlarge');
    }

    public static function c8in_2xlarge(): self
    {
        return self::$known['c8in.2xlarge'] ??= new self('c8in.2xlarge');
    }

    public static function c8in_4xlarge(): self
    {
        return self::$known['c8in.4xlarge'] ??= new self('c8in.4xlarge');
    }

    public static function c8in_8xlarge(): self
    {
        return self::$known['c8in.8xlarge'] ??= new self('c8in.8xlarge');
    }

    public static function c8in_12xlarge(): self
    {
        return self::$known['c8in.12xlarge'] ??= new self('c8in.12xlarge');
    }

    public static function c8in_16xlarge(): self
    {
        return self::$known['c8in.16xlarge'] ??= new self('c8in.16xlarge');
    }

    public static function c8in_24xlarge(): self
    {
        return self::$known['c8in.24xlarge'] ??= new self('c8in.24xlarge');
    }

    public static function c8in_32xlarge(): self
    {
        return self::$known['c8in.32xlarge'] ??= new self('c8in.32xlarge');
    }

    public static function c8in_48xlarge(): self
    {
        return self::$known['c8in.48xlarge'] ??= new self('c8in.48xlarge');
    }

    public static function c8in_96xlarge(): self
    {
        return self::$known['c8in.96xlarge'] ??= new self('c8in.96xlarge');
    }

    public static function c8in_metal_48xl(): self
    {
        return self::$known['c8in.metal-48xl'] ??= new self('c8in.metal-48xl');
    }

    public static function c8in_metal_96xl(): self
    {
        return self::$known['c8in.metal-96xl'] ??= new self('c8in.metal-96xl');
    }

    public static function c8ib_large(): self
    {
        return self::$known['c8ib.large'] ??= new self('c8ib.large');
    }

    public static function c8ib_xlarge(): self
    {
        return self::$known['c8ib.xlarge'] ??= new self('c8ib.xlarge');
    }

    public static function c8ib_2xlarge(): self
    {
        return self::$known['c8ib.2xlarge'] ??= new self('c8ib.2xlarge');
    }

    public static function c8ib_4xlarge(): self
    {
        return self::$known['c8ib.4xlarge'] ??= new self('c8ib.4xlarge');
    }

    public static function c8ib_8xlarge(): self
    {
        return self::$known['c8ib.8xlarge'] ??= new self('c8ib.8xlarge');
    }

    public static function c8ib_12xlarge(): self
    {
        return self::$known['c8ib.12xlarge'] ??= new self('c8ib.12xlarge');
    }

    public static function c8ib_16xlarge(): self
    {
        return self::$known['c8ib.16xlarge'] ??= new self('c8ib.16xlarge');
    }

    public static function c8ib_24xlarge(): self
    {
        return self::$known['c8ib.24xlarge'] ??= new self('c8ib.24xlarge');
    }

    public static function c8ib_32xlarge(): self
    {
        return self::$known['c8ib.32xlarge'] ??= new self('c8ib.32xlarge');
    }

    public static function c8ib_48xlarge(): self
    {
        return self::$known['c8ib.48xlarge'] ??= new self('c8ib.48xlarge');
    }

    public static function c8ib_96xlarge(): self
    {
        return self::$known['c8ib.96xlarge'] ??= new self('c8ib.96xlarge');
    }

    public static function c8ib_metal_48xl(): self
    {
        return self::$known['c8ib.metal-48xl'] ??= new self('c8ib.metal-48xl');
    }

    public static function c8ib_metal_96xl(): self
    {
        return self::$known['c8ib.metal-96xl'] ??= new self('c8ib.metal-96xl');
    }

    public static function r8in_large(): self
    {
        return self::$known['r8in.large'] ??= new self('r8in.large');
    }

    public static function r8in_xlarge(): self
    {
        return self::$known['r8in.xlarge'] ??= new self('r8in.xlarge');
    }

    public static function r8in_2xlarge(): self
    {
        return self::$known['r8in.2xlarge'] ??= new self('r8in.2xlarge');
    }

    public static function r8in_4xlarge(): self
    {
        return self::$known['r8in.4xlarge'] ??= new self('r8in.4xlarge');
    }

    public static function r8in_8xlarge(): self
    {
        return self::$known['r8in.8xlarge'] ??= new self('r8in.8xlarge');
    }

    public static function r8in_12xlarge(): self
    {
        return self::$known['r8in.12xlarge'] ??= new self('r8in.12xlarge');
    }

    public static function r8in_16xlarge(): self
    {
        return self::$known['r8in.16xlarge'] ??= new self('r8in.16xlarge');
    }

    public static function r8in_24xlarge(): self
    {
        return self::$known['r8in.24xlarge'] ??= new self('r8in.24xlarge');
    }

    public static function r8in_32xlarge(): self
    {
        return self::$known['r8in.32xlarge'] ??= new self('r8in.32xlarge');
    }

    public static function r8in_48xlarge(): self
    {
        return self::$known['r8in.48xlarge'] ??= new self('r8in.48xlarge');
    }

    public static function r8in_96xlarge(): self
    {
        return self::$known['r8in.96xlarge'] ??= new self('r8in.96xlarge');
    }

    public static function r8ib_large(): self
    {
        return self::$known['r8ib.large'] ??= new self('r8ib.large');
    }

    public static function r8ib_xlarge(): self
    {
        return self::$known['r8ib.xlarge'] ??= new self('r8ib.xlarge');
    }

    public static function r8ib_2xlarge(): self
    {
        return self::$known['r8ib.2xlarge'] ??= new self('r8ib.2xlarge');
    }

    public static function r8ib_4xlarge(): self
    {
        return self::$known['r8ib.4xlarge'] ??= new self('r8ib.4xlarge');
    }

    public static function r8ib_8xlarge(): self
    {
        return self::$known['r8ib.8xlarge'] ??= new self('r8ib.8xlarge');
    }

    public static function r8ib_12xlarge(): self
    {
        return self::$known['r8ib.12xlarge'] ??= new self('r8ib.12xlarge');
    }

    public static function r8ib_16xlarge(): self
    {
        return self::$known['r8ib.16xlarge'] ??= new self('r8ib.16xlarge');
    }

    public static function r8ib_24xlarge(): self
    {
        return self::$known['r8ib.24xlarge'] ??= new self('r8ib.24xlarge');
    }

    public static function r8ib_32xlarge(): self
    {
        return self::$known['r8ib.32xlarge'] ??= new self('r8ib.32xlarge');
    }

    public static function r8ib_48xlarge(): self
    {
        return self::$known['r8ib.48xlarge'] ??= new self('r8ib.48xlarge');
    }

    public static function r8ib_96xlarge(): self
    {
        return self::$known['r8ib.96xlarge'] ??= new self('r8ib.96xlarge');
    }

    public static function m8in_large(): self
    {
        return self::$known['m8in.large'] ??= new self('m8in.large');
    }

    public static function m8in_xlarge(): self
    {
        return self::$known['m8in.xlarge'] ??= new self('m8in.xlarge');
    }

    public static function m8in_2xlarge(): self
    {
        return self::$known['m8in.2xlarge'] ??= new self('m8in.2xlarge');
    }

    public static function m8in_4xlarge(): self
    {
        return self::$known['m8in.4xlarge'] ??= new self('m8in.4xlarge');
    }

    public static function m8in_8xlarge(): self
    {
        return self::$known['m8in.8xlarge'] ??= new self('m8in.8xlarge');
    }

    public static function m8in_12xlarge(): self
    {
        return self::$known['m8in.12xlarge'] ??= new self('m8in.12xlarge');
    }

    public static function m8in_16xlarge(): self
    {
        return self::$known['m8in.16xlarge'] ??= new self('m8in.16xlarge');
    }

    public static function m8in_24xlarge(): self
    {
        return self::$known['m8in.24xlarge'] ??= new self('m8in.24xlarge');
    }

    public static function m8in_32xlarge(): self
    {
        return self::$known['m8in.32xlarge'] ??= new self('m8in.32xlarge');
    }

    public static function m8in_48xlarge(): self
    {
        return self::$known['m8in.48xlarge'] ??= new self('m8in.48xlarge');
    }

    public static function m8in_96xlarge(): self
    {
        return self::$known['m8in.96xlarge'] ??= new self('m8in.96xlarge');
    }

    public static function m8ib_large(): self
    {
        return self::$known['m8ib.large'] ??= new self('m8ib.large');
    }

    public static function m8ib_xlarge(): self
    {
        return self::$known['m8ib.xlarge'] ??= new self('m8ib.xlarge');
    }

    public static function m8ib_2xlarge(): self
    {
        return self::$known['m8ib.2xlarge'] ??= new self('m8ib.2xlarge');
    }

    public static function m8ib_4xlarge(): self
    {
        return self::$known['m8ib.4xlarge'] ??= new self('m8ib.4xlarge');
    }

    public static function m8ib_8xlarge(): self
    {
        return self::$known['m8ib.8xlarge'] ??= new self('m8ib.8xlarge');
    }

    public static function m8ib_12xlarge(): self
    {
        return self::$known['m8ib.12xlarge'] ??= new self('m8ib.12xlarge');
    }

    public static function m8ib_16xlarge(): self
    {
        return self::$known['m8ib.16xlarge'] ??= new self('m8ib.16xlarge');
    }

    public static function m8ib_24xlarge(): self
    {
        return self::$known['m8ib.24xlarge'] ??= new self('m8ib.24xlarge');
    }

    public static function m8ib_32xlarge(): self
    {
        return self::$known['m8ib.32xlarge'] ??= new self('m8ib.32xlarge');
    }

    public static function m8ib_48xlarge(): self
    {
        return self::$known['m8ib.48xlarge'] ??= new self('m8ib.48xlarge');
    }

    public static function m8ib_96xlarge(): self
    {
        return self::$known['m8ib.96xlarge'] ??= new self('m8ib.96xlarge');
    }

    public static function m8ine_large(): self
    {
        return self::$known['m8ine.large'] ??= new self('m8ine.large');
    }

    public static function m8ine_xlarge(): self
    {
        return self::$known['m8ine.xlarge'] ??= new self('m8ine.xlarge');
    }

    public static function m8ine_2xlarge(): self
    {
        return self::$known['m8ine.2xlarge'] ??= new self('m8ine.2xlarge');
    }

    public static function m8ine_4xlarge(): self
    {
        return self::$known['m8ine.4xlarge'] ??= new self('m8ine.4xlarge');
    }

    public static function m8ine_8xlarge(): self
    {
        return self::$known['m8ine.8xlarge'] ??= new self('m8ine.8xlarge');
    }

    public static function m8ine_12xlarge(): self
    {
        return self::$known['m8ine.12xlarge'] ??= new self('m8ine.12xlarge');
    }

    public static function c8ine_large(): self
    {
        return self::$known['c8ine.large'] ??= new self('c8ine.large');
    }

    public static function c8ine_xlarge(): self
    {
        return self::$known['c8ine.xlarge'] ??= new self('c8ine.xlarge');
    }

    public static function c8ine_2xlarge(): self
    {
        return self::$known['c8ine.2xlarge'] ??= new self('c8ine.2xlarge');
    }

    public static function c8ine_4xlarge(): self
    {
        return self::$known['c8ine.4xlarge'] ??= new self('c8ine.4xlarge');
    }

    public static function c8ine_8xlarge(): self
    {
        return self::$known['c8ine.8xlarge'] ??= new self('c8ine.8xlarge');
    }

    public static function c8ine_12xlarge(): self
    {
        return self::$known['c8ine.12xlarge'] ??= new self('c8ine.12xlarge');
    }

    public static function m8idn_large(): self
    {
        return self::$known['m8idn.large'] ??= new self('m8idn.large');
    }

    public static function m8idn_xlarge(): self
    {
        return self::$known['m8idn.xlarge'] ??= new self('m8idn.xlarge');
    }

    public static function m8idn_2xlarge(): self
    {
        return self::$known['m8idn.2xlarge'] ??= new self('m8idn.2xlarge');
    }

    public static function m8idn_4xlarge(): self
    {
        return self::$known['m8idn.4xlarge'] ??= new self('m8idn.4xlarge');
    }

    public static function m8idn_8xlarge(): self
    {
        return self::$known['m8idn.8xlarge'] ??= new self('m8idn.8xlarge');
    }

    public static function m8idn_12xlarge(): self
    {
        return self::$known['m8idn.12xlarge'] ??= new self('m8idn.12xlarge');
    }

    public static function m8idn_16xlarge(): self
    {
        return self::$known['m8idn.16xlarge'] ??= new self('m8idn.16xlarge');
    }

    public static function m8idn_24xlarge(): self
    {
        return self::$known['m8idn.24xlarge'] ??= new self('m8idn.24xlarge');
    }

    public static function m8idn_32xlarge(): self
    {
        return self::$known['m8idn.32xlarge'] ??= new self('m8idn.32xlarge');
    }

    public static function m8idn_48xlarge(): self
    {
        return self::$known['m8idn.48xlarge'] ??= new self('m8idn.48xlarge');
    }

    public static function m8idn_96xlarge(): self
    {
        return self::$known['m8idn.96xlarge'] ??= new self('m8idn.96xlarge');
    }

    public static function r8idn_large(): self
    {
        return self::$known['r8idn.large'] ??= new self('r8idn.large');
    }

    public static function r8idn_xlarge(): self
    {
        return self::$known['r8idn.xlarge'] ??= new self('r8idn.xlarge');
    }

    public static function r8idn_2xlarge(): self
    {
        return self::$known['r8idn.2xlarge'] ??= new self('r8idn.2xlarge');
    }

    public static function r8idn_4xlarge(): self
    {
        return self::$known['r8idn.4xlarge'] ??= new self('r8idn.4xlarge');
    }

    public static function r8idn_8xlarge(): self
    {
        return self::$known['r8idn.8xlarge'] ??= new self('r8idn.8xlarge');
    }

    public static function r8idn_12xlarge(): self
    {
        return self::$known['r8idn.12xlarge'] ??= new self('r8idn.12xlarge');
    }

    public static function r8idn_16xlarge(): self
    {
        return self::$known['r8idn.16xlarge'] ??= new self('r8idn.16xlarge');
    }

    public static function r8idn_24xlarge(): self
    {
        return self::$known['r8idn.24xlarge'] ??= new self('r8idn.24xlarge');
    }

    public static function r8idn_32xlarge(): self
    {
        return self::$known['r8idn.32xlarge'] ??= new self('r8idn.32xlarge');
    }

    public static function r8idn_48xlarge(): self
    {
        return self::$known['r8idn.48xlarge'] ??= new self('r8idn.48xlarge');
    }

    public static function r8idn_96xlarge(): self
    {
        return self::$known['r8idn.96xlarge'] ??= new self('r8idn.96xlarge');
    }

    public static function m8idb_large(): self
    {
        return self::$known['m8idb.large'] ??= new self('m8idb.large');
    }

    public static function m8idb_xlarge(): self
    {
        return self::$known['m8idb.xlarge'] ??= new self('m8idb.xlarge');
    }

    public static function m8idb_2xlarge(): self
    {
        return self::$known['m8idb.2xlarge'] ??= new self('m8idb.2xlarge');
    }

    public static function m8idb_4xlarge(): self
    {
        return self::$known['m8idb.4xlarge'] ??= new self('m8idb.4xlarge');
    }

    public static function m8idb_8xlarge(): self
    {
        return self::$known['m8idb.8xlarge'] ??= new self('m8idb.8xlarge');
    }

    public static function m8idb_12xlarge(): self
    {
        return self::$known['m8idb.12xlarge'] ??= new self('m8idb.12xlarge');
    }

    public static function m8idb_16xlarge(): self
    {
        return self::$known['m8idb.16xlarge'] ??= new self('m8idb.16xlarge');
    }

    public static function m8idb_24xlarge(): self
    {
        return self::$known['m8idb.24xlarge'] ??= new self('m8idb.24xlarge');
    }

    public static function m8idb_32xlarge(): self
    {
        return self::$known['m8idb.32xlarge'] ??= new self('m8idb.32xlarge');
    }

    public static function m8idb_48xlarge(): self
    {
        return self::$known['m8idb.48xlarge'] ??= new self('m8idb.48xlarge');
    }

    public static function m8idb_96xlarge(): self
    {
        return self::$known['m8idb.96xlarge'] ??= new self('m8idb.96xlarge');
    }

    public static function r8idb_large(): self
    {
        return self::$known['r8idb.large'] ??= new self('r8idb.large');
    }

    public static function r8idb_xlarge(): self
    {
        return self::$known['r8idb.xlarge'] ??= new self('r8idb.xlarge');
    }

    public static function r8idb_2xlarge(): self
    {
        return self::$known['r8idb.2xlarge'] ??= new self('r8idb.2xlarge');
    }

    public static function r8idb_4xlarge(): self
    {
        return self::$known['r8idb.4xlarge'] ??= new self('r8idb.4xlarge');
    }

    public static function r8idb_8xlarge(): self
    {
        return self::$known['r8idb.8xlarge'] ??= new self('r8idb.8xlarge');
    }

    public static function r8idb_12xlarge(): self
    {
        return self::$known['r8idb.12xlarge'] ??= new self('r8idb.12xlarge');
    }

    public static function r8idb_16xlarge(): self
    {
        return self::$known['r8idb.16xlarge'] ??= new self('r8idb.16xlarge');
    }

    public static function r8idb_24xlarge(): self
    {
        return self::$known['r8idb.24xlarge'] ??= new self('r8idb.24xlarge');
    }

    public static function r8idb_32xlarge(): self
    {
        return self::$known['r8idb.32xlarge'] ??= new self('r8idb.32xlarge');
    }

    public static function r8idb_48xlarge(): self
    {
        return self::$known['r8idb.48xlarge'] ??= new self('r8idb.48xlarge');
    }

    public static function r8idb_96xlarge(): self
    {
        return self::$known['r8idb.96xlarge'] ??= new self('r8idb.96xlarge');
    }

    public static function mac_m3ultra_metal(): self
    {
        return self::$known['mac-m3ultra.metal'] ??= new self('mac-m3ultra.metal');
    }

    public static function m9g_large(): self
    {
        return self::$known['m9g.large'] ??= new self('m9g.large');
    }

    public static function m9g_xlarge(): self
    {
        return self::$known['m9g.xlarge'] ??= new self('m9g.xlarge');
    }

    public static function m9g_2xlarge(): self
    {
        return self::$known['m9g.2xlarge'] ??= new self('m9g.2xlarge');
    }

    public static function m9g_4xlarge(): self
    {
        return self::$known['m9g.4xlarge'] ??= new self('m9g.4xlarge');
    }

    public static function m9g_8xlarge(): self
    {
        return self::$known['m9g.8xlarge'] ??= new self('m9g.8xlarge');
    }

    public static function m9g_12xlarge(): self
    {
        return self::$known['m9g.12xlarge'] ??= new self('m9g.12xlarge');
    }

    public static function m9g_16xlarge(): self
    {
        return self::$known['m9g.16xlarge'] ??= new self('m9g.16xlarge');
    }

    public static function m9g_24xlarge(): self
    {
        return self::$known['m9g.24xlarge'] ??= new self('m9g.24xlarge');
    }

    public static function m9g_48xlarge(): self
    {
        return self::$known['m9g.48xlarge'] ??= new self('m9g.48xlarge');
    }

    public static function m9g_metal_24xl(): self
    {
        return self::$known['m9g.metal-24xl'] ??= new self('m9g.metal-24xl');
    }

    public static function m9g_metal_48xl(): self
    {
        return self::$known['m9g.metal-48xl'] ??= new self('m9g.metal-48xl');
    }

    public static function m9gd_large(): self
    {
        return self::$known['m9gd.large'] ??= new self('m9gd.large');
    }

    public static function m9gd_xlarge(): self
    {
        return self::$known['m9gd.xlarge'] ??= new self('m9gd.xlarge');
    }

    public static function m9gd_2xlarge(): self
    {
        return self::$known['m9gd.2xlarge'] ??= new self('m9gd.2xlarge');
    }

    public static function m9gd_4xlarge(): self
    {
        return self::$known['m9gd.4xlarge'] ??= new self('m9gd.4xlarge');
    }

    public static function m9gd_8xlarge(): self
    {
        return self::$known['m9gd.8xlarge'] ??= new self('m9gd.8xlarge');
    }

    public static function m9gd_12xlarge(): self
    {
        return self::$known['m9gd.12xlarge'] ??= new self('m9gd.12xlarge');
    }

    public static function m9gd_16xlarge(): self
    {
        return self::$known['m9gd.16xlarge'] ??= new self('m9gd.16xlarge');
    }

    public static function m9gd_24xlarge(): self
    {
        return self::$known['m9gd.24xlarge'] ??= new self('m9gd.24xlarge');
    }

    public static function m9gd_48xlarge(): self
    {
        return self::$known['m9gd.48xlarge'] ??= new self('m9gd.48xlarge');
    }

    public static function m9gd_metal_24xl(): self
    {
        return self::$known['m9gd.metal-24xl'] ??= new self('m9gd.metal-24xl');
    }

    public static function m9gd_metal_48xl(): self
    {
        return self::$known['m9gd.metal-48xl'] ??= new self('m9gd.metal-48xl');
    }

    public static function r8in_metal_48xl(): self
    {
        return self::$known['r8in.metal-48xl'] ??= new self('r8in.metal-48xl');
    }

    public static function r8in_metal_96xl(): self
    {
        return self::$known['r8in.metal-96xl'] ??= new self('r8in.metal-96xl');
    }

    public static function r8ib_metal_48xl(): self
    {
        return self::$known['r8ib.metal-48xl'] ??= new self('r8ib.metal-48xl');
    }

    public static function r8ib_metal_96xl(): self
    {
        return self::$known['r8ib.metal-96xl'] ??= new self('r8ib.metal-96xl');
    }

    public static function r8idn_metal_48xl(): self
    {
        return self::$known['r8idn.metal-48xl'] ??= new self('r8idn.metal-48xl');
    }

    public static function r8idn_metal_96xl(): self
    {
        return self::$known['r8idn.metal-96xl'] ??= new self('r8idn.metal-96xl');
    }

    public static function r8idb_metal_48xl(): self
    {
        return self::$known['r8idb.metal-48xl'] ??= new self('r8idb.metal-48xl');
    }

    public static function r8idb_metal_96xl(): self
    {
        return self::$known['r8idb.metal-96xl'] ??= new self('r8idb.metal-96xl');
    }

    public static function m8in_metal_48xl(): self
    {
        return self::$known['m8in.metal-48xl'] ??= new self('m8in.metal-48xl');
    }

    public static function m8in_metal_96xl(): self
    {
        return self::$known['m8in.metal-96xl'] ??= new self('m8in.metal-96xl');
    }

    public static function m8ib_metal_48xl(): self
    {
        return self::$known['m8ib.metal-48xl'] ??= new self('m8ib.metal-48xl');
    }

    public static function m8ib_metal_96xl(): self
    {
        return self::$known['m8ib.metal-96xl'] ??= new self('m8ib.metal-96xl');
    }

    public static function m8idn_metal_48xl(): self
    {
        return self::$known['m8idn.metal-48xl'] ??= new self('m8idn.metal-48xl');
    }

    public static function m8idn_metal_96xl(): self
    {
        return self::$known['m8idn.metal-96xl'] ??= new self('m8idn.metal-96xl');
    }

    public static function m8idb_metal_48xl(): self
    {
        return self::$known['m8idb.metal-48xl'] ??= new self('m8idb.metal-48xl');
    }

    public static function m8idb_metal_96xl(): self
    {
        return self::$known['m8idb.metal-96xl'] ??= new self('m8idb.metal-96xl');
    }

    public static function g7_2xlarge(): self
    {
        return self::$known['g7.2xlarge'] ??= new self('g7.2xlarge');
    }

    public static function g7_4xlarge(): self
    {
        return self::$known['g7.4xlarge'] ??= new self('g7.4xlarge');
    }

    public static function g7_8xlarge(): self
    {
        return self::$known['g7.8xlarge'] ??= new self('g7.8xlarge');
    }

    public static function g7_12xlarge(): self
    {
        return self::$known['g7.12xlarge'] ??= new self('g7.12xlarge');
    }

    public static function g7_24xlarge(): self
    {
        return self::$known['g7.24xlarge'] ??= new self('g7.24xlarge');
    }

    public static function g7_48xlarge(): self
    {
        return self::$known['g7.48xlarge'] ??= new self('g7.48xlarge');
    }

    public static function c9g_medium(): self
    {
        return self::$known['c9g.medium'] ??= new self('c9g.medium');
    }

    public static function c9g_large(): self
    {
        return self::$known['c9g.large'] ??= new self('c9g.large');
    }

    public static function c9g_xlarge(): self
    {
        return self::$known['c9g.xlarge'] ??= new self('c9g.xlarge');
    }

    public static function c9g_2xlarge(): self
    {
        return self::$known['c9g.2xlarge'] ??= new self('c9g.2xlarge');
    }

    public static function c9g_4xlarge(): self
    {
        return self::$known['c9g.4xlarge'] ??= new self('c9g.4xlarge');
    }

    public static function c9g_8xlarge(): self
    {
        return self::$known['c9g.8xlarge'] ??= new self('c9g.8xlarge');
    }

    public static function c9g_12xlarge(): self
    {
        return self::$known['c9g.12xlarge'] ??= new self('c9g.12xlarge');
    }

    public static function c9g_16xlarge(): self
    {
        return self::$known['c9g.16xlarge'] ??= new self('c9g.16xlarge');
    }

    public static function c9g_24xlarge(): self
    {
        return self::$known['c9g.24xlarge'] ??= new self('c9g.24xlarge');
    }

    public static function c9g_48xlarge(): self
    {
        return self::$known['c9g.48xlarge'] ??= new self('c9g.48xlarge');
    }

    public static function c9g_metal_48xl(): self
    {
        return self::$known['c9g.metal-48xl'] ??= new self('c9g.metal-48xl');
    }

    public static function c9gd_medium(): self
    {
        return self::$known['c9gd.medium'] ??= new self('c9gd.medium');
    }

    public static function c9gd_large(): self
    {
        return self::$known['c9gd.large'] ??= new self('c9gd.large');
    }

    public static function c9gd_xlarge(): self
    {
        return self::$known['c9gd.xlarge'] ??= new self('c9gd.xlarge');
    }

    public static function c9gd_2xlarge(): self
    {
        return self::$known['c9gd.2xlarge'] ??= new self('c9gd.2xlarge');
    }

    public static function c9gd_4xlarge(): self
    {
        return self::$known['c9gd.4xlarge'] ??= new self('c9gd.4xlarge');
    }

    public static function c9gd_8xlarge(): self
    {
        return self::$known['c9gd.8xlarge'] ??= new self('c9gd.8xlarge');
    }

    public static function c9gd_12xlarge(): self
    {
        return self::$known['c9gd.12xlarge'] ??= new self('c9gd.12xlarge');
    }

    public static function c9gd_16xlarge(): self
    {
        return self::$known['c9gd.16xlarge'] ??= new self('c9gd.16xlarge');
    }

    public static function c9gd_24xlarge(): self
    {
        return self::$known['c9gd.24xlarge'] ??= new self('c9gd.24xlarge');
    }

    public static function c9gd_48xlarge(): self
    {
        return self::$known['c9gd.48xlarge'] ??= new self('c9gd.48xlarge');
    }

    public static function c9gd_metal_48xl(): self
    {
        return self::$known['c9gd.metal-48xl'] ??= new self('c9gd.metal-48xl');
    }

    public static function r9g_medium(): self
    {
        return self::$known['r9g.medium'] ??= new self('r9g.medium');
    }

    public static function r9g_large(): self
    {
        return self::$known['r9g.large'] ??= new self('r9g.large');
    }

    public static function r9g_xlarge(): self
    {
        return self::$known['r9g.xlarge'] ??= new self('r9g.xlarge');
    }

    public static function r9g_2xlarge(): self
    {
        return self::$known['r9g.2xlarge'] ??= new self('r9g.2xlarge');
    }

    public static function r9g_4xlarge(): self
    {
        return self::$known['r9g.4xlarge'] ??= new self('r9g.4xlarge');
    }

    public static function r9g_8xlarge(): self
    {
        return self::$known['r9g.8xlarge'] ??= new self('r9g.8xlarge');
    }

    public static function r9g_12xlarge(): self
    {
        return self::$known['r9g.12xlarge'] ??= new self('r9g.12xlarge');
    }

    public static function r9g_16xlarge(): self
    {
        return self::$known['r9g.16xlarge'] ??= new self('r9g.16xlarge');
    }

    public static function r9g_24xlarge(): self
    {
        return self::$known['r9g.24xlarge'] ??= new self('r9g.24xlarge');
    }

    public static function r9g_48xlarge(): self
    {
        return self::$known['r9g.48xlarge'] ??= new self('r9g.48xlarge');
    }

    public static function r9g_metal_48xl(): self
    {
        return self::$known['r9g.metal-48xl'] ??= new self('r9g.metal-48xl');
    }

    public static function r9gd_medium(): self
    {
        return self::$known['r9gd.medium'] ??= new self('r9gd.medium');
    }

    public static function r9gd_large(): self
    {
        return self::$known['r9gd.large'] ??= new self('r9gd.large');
    }

    public static function r9gd_xlarge(): self
    {
        return self::$known['r9gd.xlarge'] ??= new self('r9gd.xlarge');
    }

    public static function r9gd_2xlarge(): self
    {
        return self::$known['r9gd.2xlarge'] ??= new self('r9gd.2xlarge');
    }

    public static function r9gd_4xlarge(): self
    {
        return self::$known['r9gd.4xlarge'] ??= new self('r9gd.4xlarge');
    }

    public static function r9gd_8xlarge(): self
    {
        return self::$known['r9gd.8xlarge'] ??= new self('r9gd.8xlarge');
    }

    public static function r9gd_12xlarge(): self
    {
        return self::$known['r9gd.12xlarge'] ??= new self('r9gd.12xlarge');
    }

    public static function r9gd_16xlarge(): self
    {
        return self::$known['r9gd.16xlarge'] ??= new self('r9gd.16xlarge');
    }

    public static function r9gd_24xlarge(): self
    {
        return self::$known['r9gd.24xlarge'] ??= new self('r9gd.24xlarge');
    }

    public static function r9gd_48xlarge(): self
    {
        return self::$known['r9gd.48xlarge'] ??= new self('r9gd.48xlarge');
    }

    public static function r9gd_metal_48xl(): self
    {
        return self::$known['r9gd.metal-48xl'] ??= new self('r9gd.metal-48xl');
    }

    public static function m9g_medium(): self
    {
        return self::$known['m9g.medium'] ??= new self('m9g.medium');
    }

    public static function t8i_nano(): self
    {
        return self::$known['t8i.nano'] ??= new self('t8i.nano');
    }

    public static function t8i_micro(): self
    {
        return self::$known['t8i.micro'] ??= new self('t8i.micro');
    }

    public static function t8i_small(): self
    {
        return self::$known['t8i.small'] ??= new self('t8i.small');
    }

    public static function t8i_medium(): self
    {
        return self::$known['t8i.medium'] ??= new self('t8i.medium');
    }

    public static function i8g_metal_48xl(): self
    {
        return self::$known['i8g.metal-48xl'] ??= new self('i8g.metal-48xl');
    }

    public static function r8gb_48xlarge(): self
    {
        return self::$known['r8gb.48xlarge'] ??= new self('r8gb.48xlarge');
    }

    public static function r8gb_metal_48xl(): self
    {
        return self::$known['r8gb.metal-48xl'] ??= new self('r8gb.metal-48xl');
    }

    public static function m9gd_medium(): self
    {
        return self::$known['m9gd.medium'] ??= new self('m9gd.medium');
    }

    public static function trn2u_48xlarge(): self
    {
        return self::$known['trn2u.48xlarge'] ??= new self('trn2u.48xlarge');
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
            'a1.medium' => self::$known['a1.medium'] ??= new self('a1.medium'),
            'a1.large' => self::$known['a1.large'] ??= new self('a1.large'),
            'a1.xlarge' => self::$known['a1.xlarge'] ??= new self('a1.xlarge'),
            'a1.2xlarge' => self::$known['a1.2xlarge'] ??= new self('a1.2xlarge'),
            'a1.4xlarge' => self::$known['a1.4xlarge'] ??= new self('a1.4xlarge'),
            'a1.metal' => self::$known['a1.metal'] ??= new self('a1.metal'),
            'c1.medium' => self::$known['c1.medium'] ??= new self('c1.medium'),
            'c1.xlarge' => self::$known['c1.xlarge'] ??= new self('c1.xlarge'),
            'c3.large' => self::$known['c3.large'] ??= new self('c3.large'),
            'c3.xlarge' => self::$known['c3.xlarge'] ??= new self('c3.xlarge'),
            'c3.2xlarge' => self::$known['c3.2xlarge'] ??= new self('c3.2xlarge'),
            'c3.4xlarge' => self::$known['c3.4xlarge'] ??= new self('c3.4xlarge'),
            'c3.8xlarge' => self::$known['c3.8xlarge'] ??= new self('c3.8xlarge'),
            'c4.large' => self::$known['c4.large'] ??= new self('c4.large'),
            'c4.xlarge' => self::$known['c4.xlarge'] ??= new self('c4.xlarge'),
            'c4.2xlarge' => self::$known['c4.2xlarge'] ??= new self('c4.2xlarge'),
            'c4.4xlarge' => self::$known['c4.4xlarge'] ??= new self('c4.4xlarge'),
            'c4.8xlarge' => self::$known['c4.8xlarge'] ??= new self('c4.8xlarge'),
            'c5.large' => self::$known['c5.large'] ??= new self('c5.large'),
            'c5.xlarge' => self::$known['c5.xlarge'] ??= new self('c5.xlarge'),
            'c5.2xlarge' => self::$known['c5.2xlarge'] ??= new self('c5.2xlarge'),
            'c5.4xlarge' => self::$known['c5.4xlarge'] ??= new self('c5.4xlarge'),
            'c5.9xlarge' => self::$known['c5.9xlarge'] ??= new self('c5.9xlarge'),
            'c5.12xlarge' => self::$known['c5.12xlarge'] ??= new self('c5.12xlarge'),
            'c5.18xlarge' => self::$known['c5.18xlarge'] ??= new self('c5.18xlarge'),
            'c5.24xlarge' => self::$known['c5.24xlarge'] ??= new self('c5.24xlarge'),
            'c5.metal' => self::$known['c5.metal'] ??= new self('c5.metal'),
            'c5a.large' => self::$known['c5a.large'] ??= new self('c5a.large'),
            'c5a.xlarge' => self::$known['c5a.xlarge'] ??= new self('c5a.xlarge'),
            'c5a.2xlarge' => self::$known['c5a.2xlarge'] ??= new self('c5a.2xlarge'),
            'c5a.4xlarge' => self::$known['c5a.4xlarge'] ??= new self('c5a.4xlarge'),
            'c5a.8xlarge' => self::$known['c5a.8xlarge'] ??= new self('c5a.8xlarge'),
            'c5a.12xlarge' => self::$known['c5a.12xlarge'] ??= new self('c5a.12xlarge'),
            'c5a.16xlarge' => self::$known['c5a.16xlarge'] ??= new self('c5a.16xlarge'),
            'c5a.24xlarge' => self::$known['c5a.24xlarge'] ??= new self('c5a.24xlarge'),
            'c5ad.large' => self::$known['c5ad.large'] ??= new self('c5ad.large'),
            'c5ad.xlarge' => self::$known['c5ad.xlarge'] ??= new self('c5ad.xlarge'),
            'c5ad.2xlarge' => self::$known['c5ad.2xlarge'] ??= new self('c5ad.2xlarge'),
            'c5ad.4xlarge' => self::$known['c5ad.4xlarge'] ??= new self('c5ad.4xlarge'),
            'c5ad.8xlarge' => self::$known['c5ad.8xlarge'] ??= new self('c5ad.8xlarge'),
            'c5ad.12xlarge' => self::$known['c5ad.12xlarge'] ??= new self('c5ad.12xlarge'),
            'c5ad.16xlarge' => self::$known['c5ad.16xlarge'] ??= new self('c5ad.16xlarge'),
            'c5ad.24xlarge' => self::$known['c5ad.24xlarge'] ??= new self('c5ad.24xlarge'),
            'c5d.large' => self::$known['c5d.large'] ??= new self('c5d.large'),
            'c5d.xlarge' => self::$known['c5d.xlarge'] ??= new self('c5d.xlarge'),
            'c5d.2xlarge' => self::$known['c5d.2xlarge'] ??= new self('c5d.2xlarge'),
            'c5d.4xlarge' => self::$known['c5d.4xlarge'] ??= new self('c5d.4xlarge'),
            'c5d.9xlarge' => self::$known['c5d.9xlarge'] ??= new self('c5d.9xlarge'),
            'c5d.12xlarge' => self::$known['c5d.12xlarge'] ??= new self('c5d.12xlarge'),
            'c5d.18xlarge' => self::$known['c5d.18xlarge'] ??= new self('c5d.18xlarge'),
            'c5d.24xlarge' => self::$known['c5d.24xlarge'] ??= new self('c5d.24xlarge'),
            'c5d.metal' => self::$known['c5d.metal'] ??= new self('c5d.metal'),
            'c5n.large' => self::$known['c5n.large'] ??= new self('c5n.large'),
            'c5n.xlarge' => self::$known['c5n.xlarge'] ??= new self('c5n.xlarge'),
            'c5n.2xlarge' => self::$known['c5n.2xlarge'] ??= new self('c5n.2xlarge'),
            'c5n.4xlarge' => self::$known['c5n.4xlarge'] ??= new self('c5n.4xlarge'),
            'c5n.9xlarge' => self::$known['c5n.9xlarge'] ??= new self('c5n.9xlarge'),
            'c5n.18xlarge' => self::$known['c5n.18xlarge'] ??= new self('c5n.18xlarge'),
            'c5n.metal' => self::$known['c5n.metal'] ??= new self('c5n.metal'),
            'c6g.medium' => self::$known['c6g.medium'] ??= new self('c6g.medium'),
            'c6g.large' => self::$known['c6g.large'] ??= new self('c6g.large'),
            'c6g.xlarge' => self::$known['c6g.xlarge'] ??= new self('c6g.xlarge'),
            'c6g.2xlarge' => self::$known['c6g.2xlarge'] ??= new self('c6g.2xlarge'),
            'c6g.4xlarge' => self::$known['c6g.4xlarge'] ??= new self('c6g.4xlarge'),
            'c6g.8xlarge' => self::$known['c6g.8xlarge'] ??= new self('c6g.8xlarge'),
            'c6g.12xlarge' => self::$known['c6g.12xlarge'] ??= new self('c6g.12xlarge'),
            'c6g.16xlarge' => self::$known['c6g.16xlarge'] ??= new self('c6g.16xlarge'),
            'c6g.metal' => self::$known['c6g.metal'] ??= new self('c6g.metal'),
            'c6gd.medium' => self::$known['c6gd.medium'] ??= new self('c6gd.medium'),
            'c6gd.large' => self::$known['c6gd.large'] ??= new self('c6gd.large'),
            'c6gd.xlarge' => self::$known['c6gd.xlarge'] ??= new self('c6gd.xlarge'),
            'c6gd.2xlarge' => self::$known['c6gd.2xlarge'] ??= new self('c6gd.2xlarge'),
            'c6gd.4xlarge' => self::$known['c6gd.4xlarge'] ??= new self('c6gd.4xlarge'),
            'c6gd.8xlarge' => self::$known['c6gd.8xlarge'] ??= new self('c6gd.8xlarge'),
            'c6gd.12xlarge' => self::$known['c6gd.12xlarge'] ??= new self('c6gd.12xlarge'),
            'c6gd.16xlarge' => self::$known['c6gd.16xlarge'] ??= new self('c6gd.16xlarge'),
            'c6gd.metal' => self::$known['c6gd.metal'] ??= new self('c6gd.metal'),
            'c6gn.medium' => self::$known['c6gn.medium'] ??= new self('c6gn.medium'),
            'c6gn.large' => self::$known['c6gn.large'] ??= new self('c6gn.large'),
            'c6gn.xlarge' => self::$known['c6gn.xlarge'] ??= new self('c6gn.xlarge'),
            'c6gn.2xlarge' => self::$known['c6gn.2xlarge'] ??= new self('c6gn.2xlarge'),
            'c6gn.4xlarge' => self::$known['c6gn.4xlarge'] ??= new self('c6gn.4xlarge'),
            'c6gn.8xlarge' => self::$known['c6gn.8xlarge'] ??= new self('c6gn.8xlarge'),
            'c6gn.12xlarge' => self::$known['c6gn.12xlarge'] ??= new self('c6gn.12xlarge'),
            'c6gn.16xlarge' => self::$known['c6gn.16xlarge'] ??= new self('c6gn.16xlarge'),
            'c6i.large' => self::$known['c6i.large'] ??= new self('c6i.large'),
            'c6i.xlarge' => self::$known['c6i.xlarge'] ??= new self('c6i.xlarge'),
            'c6i.2xlarge' => self::$known['c6i.2xlarge'] ??= new self('c6i.2xlarge'),
            'c6i.4xlarge' => self::$known['c6i.4xlarge'] ??= new self('c6i.4xlarge'),
            'c6i.8xlarge' => self::$known['c6i.8xlarge'] ??= new self('c6i.8xlarge'),
            'c6i.12xlarge' => self::$known['c6i.12xlarge'] ??= new self('c6i.12xlarge'),
            'c6i.16xlarge' => self::$known['c6i.16xlarge'] ??= new self('c6i.16xlarge'),
            'c6i.24xlarge' => self::$known['c6i.24xlarge'] ??= new self('c6i.24xlarge'),
            'c6i.32xlarge' => self::$known['c6i.32xlarge'] ??= new self('c6i.32xlarge'),
            'c6i.metal' => self::$known['c6i.metal'] ??= new self('c6i.metal'),
            'cc1.4xlarge' => self::$known['cc1.4xlarge'] ??= new self('cc1.4xlarge'),
            'cc2.8xlarge' => self::$known['cc2.8xlarge'] ??= new self('cc2.8xlarge'),
            'cg1.4xlarge' => self::$known['cg1.4xlarge'] ??= new self('cg1.4xlarge'),
            'cr1.8xlarge' => self::$known['cr1.8xlarge'] ??= new self('cr1.8xlarge'),
            'd2.xlarge' => self::$known['d2.xlarge'] ??= new self('d2.xlarge'),
            'd2.2xlarge' => self::$known['d2.2xlarge'] ??= new self('d2.2xlarge'),
            'd2.4xlarge' => self::$known['d2.4xlarge'] ??= new self('d2.4xlarge'),
            'd2.8xlarge' => self::$known['d2.8xlarge'] ??= new self('d2.8xlarge'),
            'd3.xlarge' => self::$known['d3.xlarge'] ??= new self('d3.xlarge'),
            'd3.2xlarge' => self::$known['d3.2xlarge'] ??= new self('d3.2xlarge'),
            'd3.4xlarge' => self::$known['d3.4xlarge'] ??= new self('d3.4xlarge'),
            'd3.8xlarge' => self::$known['d3.8xlarge'] ??= new self('d3.8xlarge'),
            'd3en.xlarge' => self::$known['d3en.xlarge'] ??= new self('d3en.xlarge'),
            'd3en.2xlarge' => self::$known['d3en.2xlarge'] ??= new self('d3en.2xlarge'),
            'd3en.4xlarge' => self::$known['d3en.4xlarge'] ??= new self('d3en.4xlarge'),
            'd3en.6xlarge' => self::$known['d3en.6xlarge'] ??= new self('d3en.6xlarge'),
            'd3en.8xlarge' => self::$known['d3en.8xlarge'] ??= new self('d3en.8xlarge'),
            'd3en.12xlarge' => self::$known['d3en.12xlarge'] ??= new self('d3en.12xlarge'),
            'dl1.24xlarge' => self::$known['dl1.24xlarge'] ??= new self('dl1.24xlarge'),
            'f1.2xlarge' => self::$known['f1.2xlarge'] ??= new self('f1.2xlarge'),
            'f1.4xlarge' => self::$known['f1.4xlarge'] ??= new self('f1.4xlarge'),
            'f1.16xlarge' => self::$known['f1.16xlarge'] ??= new self('f1.16xlarge'),
            'g2.2xlarge' => self::$known['g2.2xlarge'] ??= new self('g2.2xlarge'),
            'g2.8xlarge' => self::$known['g2.8xlarge'] ??= new self('g2.8xlarge'),
            'g3.4xlarge' => self::$known['g3.4xlarge'] ??= new self('g3.4xlarge'),
            'g3.8xlarge' => self::$known['g3.8xlarge'] ??= new self('g3.8xlarge'),
            'g3.16xlarge' => self::$known['g3.16xlarge'] ??= new self('g3.16xlarge'),
            'g3s.xlarge' => self::$known['g3s.xlarge'] ??= new self('g3s.xlarge'),
            'g4ad.xlarge' => self::$known['g4ad.xlarge'] ??= new self('g4ad.xlarge'),
            'g4ad.2xlarge' => self::$known['g4ad.2xlarge'] ??= new self('g4ad.2xlarge'),
            'g4ad.4xlarge' => self::$known['g4ad.4xlarge'] ??= new self('g4ad.4xlarge'),
            'g4ad.8xlarge' => self::$known['g4ad.8xlarge'] ??= new self('g4ad.8xlarge'),
            'g4ad.16xlarge' => self::$known['g4ad.16xlarge'] ??= new self('g4ad.16xlarge'),
            'g4dn.xlarge' => self::$known['g4dn.xlarge'] ??= new self('g4dn.xlarge'),
            'g4dn.2xlarge' => self::$known['g4dn.2xlarge'] ??= new self('g4dn.2xlarge'),
            'g4dn.4xlarge' => self::$known['g4dn.4xlarge'] ??= new self('g4dn.4xlarge'),
            'g4dn.8xlarge' => self::$known['g4dn.8xlarge'] ??= new self('g4dn.8xlarge'),
            'g4dn.12xlarge' => self::$known['g4dn.12xlarge'] ??= new self('g4dn.12xlarge'),
            'g4dn.16xlarge' => self::$known['g4dn.16xlarge'] ??= new self('g4dn.16xlarge'),
            'g4dn.metal' => self::$known['g4dn.metal'] ??= new self('g4dn.metal'),
            'g5.xlarge' => self::$known['g5.xlarge'] ??= new self('g5.xlarge'),
            'g5.2xlarge' => self::$known['g5.2xlarge'] ??= new self('g5.2xlarge'),
            'g5.4xlarge' => self::$known['g5.4xlarge'] ??= new self('g5.4xlarge'),
            'g5.8xlarge' => self::$known['g5.8xlarge'] ??= new self('g5.8xlarge'),
            'g5.12xlarge' => self::$known['g5.12xlarge'] ??= new self('g5.12xlarge'),
            'g5.16xlarge' => self::$known['g5.16xlarge'] ??= new self('g5.16xlarge'),
            'g5.24xlarge' => self::$known['g5.24xlarge'] ??= new self('g5.24xlarge'),
            'g5.48xlarge' => self::$known['g5.48xlarge'] ??= new self('g5.48xlarge'),
            'g5g.xlarge' => self::$known['g5g.xlarge'] ??= new self('g5g.xlarge'),
            'g5g.2xlarge' => self::$known['g5g.2xlarge'] ??= new self('g5g.2xlarge'),
            'g5g.4xlarge' => self::$known['g5g.4xlarge'] ??= new self('g5g.4xlarge'),
            'g5g.8xlarge' => self::$known['g5g.8xlarge'] ??= new self('g5g.8xlarge'),
            'g5g.16xlarge' => self::$known['g5g.16xlarge'] ??= new self('g5g.16xlarge'),
            'g5g.metal' => self::$known['g5g.metal'] ??= new self('g5g.metal'),
            'hi1.4xlarge' => self::$known['hi1.4xlarge'] ??= new self('hi1.4xlarge'),
            'hpc6a.48xlarge' => self::$known['hpc6a.48xlarge'] ??= new self('hpc6a.48xlarge'),
            'hs1.8xlarge' => self::$known['hs1.8xlarge'] ??= new self('hs1.8xlarge'),
            'h1.2xlarge' => self::$known['h1.2xlarge'] ??= new self('h1.2xlarge'),
            'h1.4xlarge' => self::$known['h1.4xlarge'] ??= new self('h1.4xlarge'),
            'h1.8xlarge' => self::$known['h1.8xlarge'] ??= new self('h1.8xlarge'),
            'h1.16xlarge' => self::$known['h1.16xlarge'] ??= new self('h1.16xlarge'),
            'i2.xlarge' => self::$known['i2.xlarge'] ??= new self('i2.xlarge'),
            'i2.2xlarge' => self::$known['i2.2xlarge'] ??= new self('i2.2xlarge'),
            'i2.4xlarge' => self::$known['i2.4xlarge'] ??= new self('i2.4xlarge'),
            'i2.8xlarge' => self::$known['i2.8xlarge'] ??= new self('i2.8xlarge'),
            'i3.large' => self::$known['i3.large'] ??= new self('i3.large'),
            'i3.xlarge' => self::$known['i3.xlarge'] ??= new self('i3.xlarge'),
            'i3.2xlarge' => self::$known['i3.2xlarge'] ??= new self('i3.2xlarge'),
            'i3.4xlarge' => self::$known['i3.4xlarge'] ??= new self('i3.4xlarge'),
            'i3.8xlarge' => self::$known['i3.8xlarge'] ??= new self('i3.8xlarge'),
            'i3.16xlarge' => self::$known['i3.16xlarge'] ??= new self('i3.16xlarge'),
            'i3.metal' => self::$known['i3.metal'] ??= new self('i3.metal'),
            'i3en.large' => self::$known['i3en.large'] ??= new self('i3en.large'),
            'i3en.xlarge' => self::$known['i3en.xlarge'] ??= new self('i3en.xlarge'),
            'i3en.2xlarge' => self::$known['i3en.2xlarge'] ??= new self('i3en.2xlarge'),
            'i3en.3xlarge' => self::$known['i3en.3xlarge'] ??= new self('i3en.3xlarge'),
            'i3en.6xlarge' => self::$known['i3en.6xlarge'] ??= new self('i3en.6xlarge'),
            'i3en.12xlarge' => self::$known['i3en.12xlarge'] ??= new self('i3en.12xlarge'),
            'i3en.24xlarge' => self::$known['i3en.24xlarge'] ??= new self('i3en.24xlarge'),
            'i3en.metal' => self::$known['i3en.metal'] ??= new self('i3en.metal'),
            'im4gn.large' => self::$known['im4gn.large'] ??= new self('im4gn.large'),
            'im4gn.xlarge' => self::$known['im4gn.xlarge'] ??= new self('im4gn.xlarge'),
            'im4gn.2xlarge' => self::$known['im4gn.2xlarge'] ??= new self('im4gn.2xlarge'),
            'im4gn.4xlarge' => self::$known['im4gn.4xlarge'] ??= new self('im4gn.4xlarge'),
            'im4gn.8xlarge' => self::$known['im4gn.8xlarge'] ??= new self('im4gn.8xlarge'),
            'im4gn.16xlarge' => self::$known['im4gn.16xlarge'] ??= new self('im4gn.16xlarge'),
            'inf1.xlarge' => self::$known['inf1.xlarge'] ??= new self('inf1.xlarge'),
            'inf1.2xlarge' => self::$known['inf1.2xlarge'] ??= new self('inf1.2xlarge'),
            'inf1.6xlarge' => self::$known['inf1.6xlarge'] ??= new self('inf1.6xlarge'),
            'inf1.24xlarge' => self::$known['inf1.24xlarge'] ??= new self('inf1.24xlarge'),
            'is4gen.medium' => self::$known['is4gen.medium'] ??= new self('is4gen.medium'),
            'is4gen.large' => self::$known['is4gen.large'] ??= new self('is4gen.large'),
            'is4gen.xlarge' => self::$known['is4gen.xlarge'] ??= new self('is4gen.xlarge'),
            'is4gen.2xlarge' => self::$known['is4gen.2xlarge'] ??= new self('is4gen.2xlarge'),
            'is4gen.4xlarge' => self::$known['is4gen.4xlarge'] ??= new self('is4gen.4xlarge'),
            'is4gen.8xlarge' => self::$known['is4gen.8xlarge'] ??= new self('is4gen.8xlarge'),
            'm1.small' => self::$known['m1.small'] ??= new self('m1.small'),
            'm1.medium' => self::$known['m1.medium'] ??= new self('m1.medium'),
            'm1.large' => self::$known['m1.large'] ??= new self('m1.large'),
            'm1.xlarge' => self::$known['m1.xlarge'] ??= new self('m1.xlarge'),
            'm2.xlarge' => self::$known['m2.xlarge'] ??= new self('m2.xlarge'),
            'm2.2xlarge' => self::$known['m2.2xlarge'] ??= new self('m2.2xlarge'),
            'm2.4xlarge' => self::$known['m2.4xlarge'] ??= new self('m2.4xlarge'),
            'm3.medium' => self::$known['m3.medium'] ??= new self('m3.medium'),
            'm3.large' => self::$known['m3.large'] ??= new self('m3.large'),
            'm3.xlarge' => self::$known['m3.xlarge'] ??= new self('m3.xlarge'),
            'm3.2xlarge' => self::$known['m3.2xlarge'] ??= new self('m3.2xlarge'),
            'm4.large' => self::$known['m4.large'] ??= new self('m4.large'),
            'm4.xlarge' => self::$known['m4.xlarge'] ??= new self('m4.xlarge'),
            'm4.2xlarge' => self::$known['m4.2xlarge'] ??= new self('m4.2xlarge'),
            'm4.4xlarge' => self::$known['m4.4xlarge'] ??= new self('m4.4xlarge'),
            'm4.10xlarge' => self::$known['m4.10xlarge'] ??= new self('m4.10xlarge'),
            'm4.16xlarge' => self::$known['m4.16xlarge'] ??= new self('m4.16xlarge'),
            'm5.large' => self::$known['m5.large'] ??= new self('m5.large'),
            'm5.xlarge' => self::$known['m5.xlarge'] ??= new self('m5.xlarge'),
            'm5.2xlarge' => self::$known['m5.2xlarge'] ??= new self('m5.2xlarge'),
            'm5.4xlarge' => self::$known['m5.4xlarge'] ??= new self('m5.4xlarge'),
            'm5.8xlarge' => self::$known['m5.8xlarge'] ??= new self('m5.8xlarge'),
            'm5.12xlarge' => self::$known['m5.12xlarge'] ??= new self('m5.12xlarge'),
            'm5.16xlarge' => self::$known['m5.16xlarge'] ??= new self('m5.16xlarge'),
            'm5.24xlarge' => self::$known['m5.24xlarge'] ??= new self('m5.24xlarge'),
            'm5.metal' => self::$known['m5.metal'] ??= new self('m5.metal'),
            'm5a.large' => self::$known['m5a.large'] ??= new self('m5a.large'),
            'm5a.xlarge' => self::$known['m5a.xlarge'] ??= new self('m5a.xlarge'),
            'm5a.2xlarge' => self::$known['m5a.2xlarge'] ??= new self('m5a.2xlarge'),
            'm5a.4xlarge' => self::$known['m5a.4xlarge'] ??= new self('m5a.4xlarge'),
            'm5a.8xlarge' => self::$known['m5a.8xlarge'] ??= new self('m5a.8xlarge'),
            'm5a.12xlarge' => self::$known['m5a.12xlarge'] ??= new self('m5a.12xlarge'),
            'm5a.16xlarge' => self::$known['m5a.16xlarge'] ??= new self('m5a.16xlarge'),
            'm5a.24xlarge' => self::$known['m5a.24xlarge'] ??= new self('m5a.24xlarge'),
            'm5ad.large' => self::$known['m5ad.large'] ??= new self('m5ad.large'),
            'm5ad.xlarge' => self::$known['m5ad.xlarge'] ??= new self('m5ad.xlarge'),
            'm5ad.2xlarge' => self::$known['m5ad.2xlarge'] ??= new self('m5ad.2xlarge'),
            'm5ad.4xlarge' => self::$known['m5ad.4xlarge'] ??= new self('m5ad.4xlarge'),
            'm5ad.8xlarge' => self::$known['m5ad.8xlarge'] ??= new self('m5ad.8xlarge'),
            'm5ad.12xlarge' => self::$known['m5ad.12xlarge'] ??= new self('m5ad.12xlarge'),
            'm5ad.16xlarge' => self::$known['m5ad.16xlarge'] ??= new self('m5ad.16xlarge'),
            'm5ad.24xlarge' => self::$known['m5ad.24xlarge'] ??= new self('m5ad.24xlarge'),
            'm5d.large' => self::$known['m5d.large'] ??= new self('m5d.large'),
            'm5d.xlarge' => self::$known['m5d.xlarge'] ??= new self('m5d.xlarge'),
            'm5d.2xlarge' => self::$known['m5d.2xlarge'] ??= new self('m5d.2xlarge'),
            'm5d.4xlarge' => self::$known['m5d.4xlarge'] ??= new self('m5d.4xlarge'),
            'm5d.8xlarge' => self::$known['m5d.8xlarge'] ??= new self('m5d.8xlarge'),
            'm5d.12xlarge' => self::$known['m5d.12xlarge'] ??= new self('m5d.12xlarge'),
            'm5d.16xlarge' => self::$known['m5d.16xlarge'] ??= new self('m5d.16xlarge'),
            'm5d.24xlarge' => self::$known['m5d.24xlarge'] ??= new self('m5d.24xlarge'),
            'm5d.metal' => self::$known['m5d.metal'] ??= new self('m5d.metal'),
            'm5dn.large' => self::$known['m5dn.large'] ??= new self('m5dn.large'),
            'm5dn.xlarge' => self::$known['m5dn.xlarge'] ??= new self('m5dn.xlarge'),
            'm5dn.2xlarge' => self::$known['m5dn.2xlarge'] ??= new self('m5dn.2xlarge'),
            'm5dn.4xlarge' => self::$known['m5dn.4xlarge'] ??= new self('m5dn.4xlarge'),
            'm5dn.8xlarge' => self::$known['m5dn.8xlarge'] ??= new self('m5dn.8xlarge'),
            'm5dn.12xlarge' => self::$known['m5dn.12xlarge'] ??= new self('m5dn.12xlarge'),
            'm5dn.16xlarge' => self::$known['m5dn.16xlarge'] ??= new self('m5dn.16xlarge'),
            'm5dn.24xlarge' => self::$known['m5dn.24xlarge'] ??= new self('m5dn.24xlarge'),
            'm5dn.metal' => self::$known['m5dn.metal'] ??= new self('m5dn.metal'),
            'm5n.large' => self::$known['m5n.large'] ??= new self('m5n.large'),
            'm5n.xlarge' => self::$known['m5n.xlarge'] ??= new self('m5n.xlarge'),
            'm5n.2xlarge' => self::$known['m5n.2xlarge'] ??= new self('m5n.2xlarge'),
            'm5n.4xlarge' => self::$known['m5n.4xlarge'] ??= new self('m5n.4xlarge'),
            'm5n.8xlarge' => self::$known['m5n.8xlarge'] ??= new self('m5n.8xlarge'),
            'm5n.12xlarge' => self::$known['m5n.12xlarge'] ??= new self('m5n.12xlarge'),
            'm5n.16xlarge' => self::$known['m5n.16xlarge'] ??= new self('m5n.16xlarge'),
            'm5n.24xlarge' => self::$known['m5n.24xlarge'] ??= new self('m5n.24xlarge'),
            'm5n.metal' => self::$known['m5n.metal'] ??= new self('m5n.metal'),
            'm5zn.large' => self::$known['m5zn.large'] ??= new self('m5zn.large'),
            'm5zn.xlarge' => self::$known['m5zn.xlarge'] ??= new self('m5zn.xlarge'),
            'm5zn.2xlarge' => self::$known['m5zn.2xlarge'] ??= new self('m5zn.2xlarge'),
            'm5zn.3xlarge' => self::$known['m5zn.3xlarge'] ??= new self('m5zn.3xlarge'),
            'm5zn.6xlarge' => self::$known['m5zn.6xlarge'] ??= new self('m5zn.6xlarge'),
            'm5zn.12xlarge' => self::$known['m5zn.12xlarge'] ??= new self('m5zn.12xlarge'),
            'm5zn.metal' => self::$known['m5zn.metal'] ??= new self('m5zn.metal'),
            'm6a.large' => self::$known['m6a.large'] ??= new self('m6a.large'),
            'm6a.xlarge' => self::$known['m6a.xlarge'] ??= new self('m6a.xlarge'),
            'm6a.2xlarge' => self::$known['m6a.2xlarge'] ??= new self('m6a.2xlarge'),
            'm6a.4xlarge' => self::$known['m6a.4xlarge'] ??= new self('m6a.4xlarge'),
            'm6a.8xlarge' => self::$known['m6a.8xlarge'] ??= new self('m6a.8xlarge'),
            'm6a.12xlarge' => self::$known['m6a.12xlarge'] ??= new self('m6a.12xlarge'),
            'm6a.16xlarge' => self::$known['m6a.16xlarge'] ??= new self('m6a.16xlarge'),
            'm6a.24xlarge' => self::$known['m6a.24xlarge'] ??= new self('m6a.24xlarge'),
            'm6a.32xlarge' => self::$known['m6a.32xlarge'] ??= new self('m6a.32xlarge'),
            'm6a.48xlarge' => self::$known['m6a.48xlarge'] ??= new self('m6a.48xlarge'),
            'm6g.metal' => self::$known['m6g.metal'] ??= new self('m6g.metal'),
            'm6g.medium' => self::$known['m6g.medium'] ??= new self('m6g.medium'),
            'm6g.large' => self::$known['m6g.large'] ??= new self('m6g.large'),
            'm6g.xlarge' => self::$known['m6g.xlarge'] ??= new self('m6g.xlarge'),
            'm6g.2xlarge' => self::$known['m6g.2xlarge'] ??= new self('m6g.2xlarge'),
            'm6g.4xlarge' => self::$known['m6g.4xlarge'] ??= new self('m6g.4xlarge'),
            'm6g.8xlarge' => self::$known['m6g.8xlarge'] ??= new self('m6g.8xlarge'),
            'm6g.12xlarge' => self::$known['m6g.12xlarge'] ??= new self('m6g.12xlarge'),
            'm6g.16xlarge' => self::$known['m6g.16xlarge'] ??= new self('m6g.16xlarge'),
            'm6gd.metal' => self::$known['m6gd.metal'] ??= new self('m6gd.metal'),
            'm6gd.medium' => self::$known['m6gd.medium'] ??= new self('m6gd.medium'),
            'm6gd.large' => self::$known['m6gd.large'] ??= new self('m6gd.large'),
            'm6gd.xlarge' => self::$known['m6gd.xlarge'] ??= new self('m6gd.xlarge'),
            'm6gd.2xlarge' => self::$known['m6gd.2xlarge'] ??= new self('m6gd.2xlarge'),
            'm6gd.4xlarge' => self::$known['m6gd.4xlarge'] ??= new self('m6gd.4xlarge'),
            'm6gd.8xlarge' => self::$known['m6gd.8xlarge'] ??= new self('m6gd.8xlarge'),
            'm6gd.12xlarge' => self::$known['m6gd.12xlarge'] ??= new self('m6gd.12xlarge'),
            'm6gd.16xlarge' => self::$known['m6gd.16xlarge'] ??= new self('m6gd.16xlarge'),
            'm6i.large' => self::$known['m6i.large'] ??= new self('m6i.large'),
            'm6i.xlarge' => self::$known['m6i.xlarge'] ??= new self('m6i.xlarge'),
            'm6i.2xlarge' => self::$known['m6i.2xlarge'] ??= new self('m6i.2xlarge'),
            'm6i.4xlarge' => self::$known['m6i.4xlarge'] ??= new self('m6i.4xlarge'),
            'm6i.8xlarge' => self::$known['m6i.8xlarge'] ??= new self('m6i.8xlarge'),
            'm6i.12xlarge' => self::$known['m6i.12xlarge'] ??= new self('m6i.12xlarge'),
            'm6i.16xlarge' => self::$known['m6i.16xlarge'] ??= new self('m6i.16xlarge'),
            'm6i.24xlarge' => self::$known['m6i.24xlarge'] ??= new self('m6i.24xlarge'),
            'm6i.32xlarge' => self::$known['m6i.32xlarge'] ??= new self('m6i.32xlarge'),
            'm6i.metal' => self::$known['m6i.metal'] ??= new self('m6i.metal'),
            'mac1.metal' => self::$known['mac1.metal'] ??= new self('mac1.metal'),
            'p2.xlarge' => self::$known['p2.xlarge'] ??= new self('p2.xlarge'),
            'p2.8xlarge' => self::$known['p2.8xlarge'] ??= new self('p2.8xlarge'),
            'p2.16xlarge' => self::$known['p2.16xlarge'] ??= new self('p2.16xlarge'),
            'p3.2xlarge' => self::$known['p3.2xlarge'] ??= new self('p3.2xlarge'),
            'p3.8xlarge' => self::$known['p3.8xlarge'] ??= new self('p3.8xlarge'),
            'p3.16xlarge' => self::$known['p3.16xlarge'] ??= new self('p3.16xlarge'),
            'p3dn.24xlarge' => self::$known['p3dn.24xlarge'] ??= new self('p3dn.24xlarge'),
            'p4d.24xlarge' => self::$known['p4d.24xlarge'] ??= new self('p4d.24xlarge'),
            'r3.large' => self::$known['r3.large'] ??= new self('r3.large'),
            'r3.xlarge' => self::$known['r3.xlarge'] ??= new self('r3.xlarge'),
            'r3.2xlarge' => self::$known['r3.2xlarge'] ??= new self('r3.2xlarge'),
            'r3.4xlarge' => self::$known['r3.4xlarge'] ??= new self('r3.4xlarge'),
            'r3.8xlarge' => self::$known['r3.8xlarge'] ??= new self('r3.8xlarge'),
            'r4.large' => self::$known['r4.large'] ??= new self('r4.large'),
            'r4.xlarge' => self::$known['r4.xlarge'] ??= new self('r4.xlarge'),
            'r4.2xlarge' => self::$known['r4.2xlarge'] ??= new self('r4.2xlarge'),
            'r4.4xlarge' => self::$known['r4.4xlarge'] ??= new self('r4.4xlarge'),
            'r4.8xlarge' => self::$known['r4.8xlarge'] ??= new self('r4.8xlarge'),
            'r4.16xlarge' => self::$known['r4.16xlarge'] ??= new self('r4.16xlarge'),
            'r5.large' => self::$known['r5.large'] ??= new self('r5.large'),
            'r5.xlarge' => self::$known['r5.xlarge'] ??= new self('r5.xlarge'),
            'r5.2xlarge' => self::$known['r5.2xlarge'] ??= new self('r5.2xlarge'),
            'r5.4xlarge' => self::$known['r5.4xlarge'] ??= new self('r5.4xlarge'),
            'r5.8xlarge' => self::$known['r5.8xlarge'] ??= new self('r5.8xlarge'),
            'r5.12xlarge' => self::$known['r5.12xlarge'] ??= new self('r5.12xlarge'),
            'r5.16xlarge' => self::$known['r5.16xlarge'] ??= new self('r5.16xlarge'),
            'r5.24xlarge' => self::$known['r5.24xlarge'] ??= new self('r5.24xlarge'),
            'r5.metal' => self::$known['r5.metal'] ??= new self('r5.metal'),
            'r5a.large' => self::$known['r5a.large'] ??= new self('r5a.large'),
            'r5a.xlarge' => self::$known['r5a.xlarge'] ??= new self('r5a.xlarge'),
            'r5a.2xlarge' => self::$known['r5a.2xlarge'] ??= new self('r5a.2xlarge'),
            'r5a.4xlarge' => self::$known['r5a.4xlarge'] ??= new self('r5a.4xlarge'),
            'r5a.8xlarge' => self::$known['r5a.8xlarge'] ??= new self('r5a.8xlarge'),
            'r5a.12xlarge' => self::$known['r5a.12xlarge'] ??= new self('r5a.12xlarge'),
            'r5a.16xlarge' => self::$known['r5a.16xlarge'] ??= new self('r5a.16xlarge'),
            'r5a.24xlarge' => self::$known['r5a.24xlarge'] ??= new self('r5a.24xlarge'),
            'r5ad.large' => self::$known['r5ad.large'] ??= new self('r5ad.large'),
            'r5ad.xlarge' => self::$known['r5ad.xlarge'] ??= new self('r5ad.xlarge'),
            'r5ad.2xlarge' => self::$known['r5ad.2xlarge'] ??= new self('r5ad.2xlarge'),
            'r5ad.4xlarge' => self::$known['r5ad.4xlarge'] ??= new self('r5ad.4xlarge'),
            'r5ad.8xlarge' => self::$known['r5ad.8xlarge'] ??= new self('r5ad.8xlarge'),
            'r5ad.12xlarge' => self::$known['r5ad.12xlarge'] ??= new self('r5ad.12xlarge'),
            'r5ad.16xlarge' => self::$known['r5ad.16xlarge'] ??= new self('r5ad.16xlarge'),
            'r5ad.24xlarge' => self::$known['r5ad.24xlarge'] ??= new self('r5ad.24xlarge'),
            'r5b.large' => self::$known['r5b.large'] ??= new self('r5b.large'),
            'r5b.xlarge' => self::$known['r5b.xlarge'] ??= new self('r5b.xlarge'),
            'r5b.2xlarge' => self::$known['r5b.2xlarge'] ??= new self('r5b.2xlarge'),
            'r5b.4xlarge' => self::$known['r5b.4xlarge'] ??= new self('r5b.4xlarge'),
            'r5b.8xlarge' => self::$known['r5b.8xlarge'] ??= new self('r5b.8xlarge'),
            'r5b.12xlarge' => self::$known['r5b.12xlarge'] ??= new self('r5b.12xlarge'),
            'r5b.16xlarge' => self::$known['r5b.16xlarge'] ??= new self('r5b.16xlarge'),
            'r5b.24xlarge' => self::$known['r5b.24xlarge'] ??= new self('r5b.24xlarge'),
            'r5b.metal' => self::$known['r5b.metal'] ??= new self('r5b.metal'),
            'r5d.large' => self::$known['r5d.large'] ??= new self('r5d.large'),
            'r5d.xlarge' => self::$known['r5d.xlarge'] ??= new self('r5d.xlarge'),
            'r5d.2xlarge' => self::$known['r5d.2xlarge'] ??= new self('r5d.2xlarge'),
            'r5d.4xlarge' => self::$known['r5d.4xlarge'] ??= new self('r5d.4xlarge'),
            'r5d.8xlarge' => self::$known['r5d.8xlarge'] ??= new self('r5d.8xlarge'),
            'r5d.12xlarge' => self::$known['r5d.12xlarge'] ??= new self('r5d.12xlarge'),
            'r5d.16xlarge' => self::$known['r5d.16xlarge'] ??= new self('r5d.16xlarge'),
            'r5d.24xlarge' => self::$known['r5d.24xlarge'] ??= new self('r5d.24xlarge'),
            'r5d.metal' => self::$known['r5d.metal'] ??= new self('r5d.metal'),
            'r5dn.large' => self::$known['r5dn.large'] ??= new self('r5dn.large'),
            'r5dn.xlarge' => self::$known['r5dn.xlarge'] ??= new self('r5dn.xlarge'),
            'r5dn.2xlarge' => self::$known['r5dn.2xlarge'] ??= new self('r5dn.2xlarge'),
            'r5dn.4xlarge' => self::$known['r5dn.4xlarge'] ??= new self('r5dn.4xlarge'),
            'r5dn.8xlarge' => self::$known['r5dn.8xlarge'] ??= new self('r5dn.8xlarge'),
            'r5dn.12xlarge' => self::$known['r5dn.12xlarge'] ??= new self('r5dn.12xlarge'),
            'r5dn.16xlarge' => self::$known['r5dn.16xlarge'] ??= new self('r5dn.16xlarge'),
            'r5dn.24xlarge' => self::$known['r5dn.24xlarge'] ??= new self('r5dn.24xlarge'),
            'r5dn.metal' => self::$known['r5dn.metal'] ??= new self('r5dn.metal'),
            'r5n.large' => self::$known['r5n.large'] ??= new self('r5n.large'),
            'r5n.xlarge' => self::$known['r5n.xlarge'] ??= new self('r5n.xlarge'),
            'r5n.2xlarge' => self::$known['r5n.2xlarge'] ??= new self('r5n.2xlarge'),
            'r5n.4xlarge' => self::$known['r5n.4xlarge'] ??= new self('r5n.4xlarge'),
            'r5n.8xlarge' => self::$known['r5n.8xlarge'] ??= new self('r5n.8xlarge'),
            'r5n.12xlarge' => self::$known['r5n.12xlarge'] ??= new self('r5n.12xlarge'),
            'r5n.16xlarge' => self::$known['r5n.16xlarge'] ??= new self('r5n.16xlarge'),
            'r5n.24xlarge' => self::$known['r5n.24xlarge'] ??= new self('r5n.24xlarge'),
            'r5n.metal' => self::$known['r5n.metal'] ??= new self('r5n.metal'),
            'r6g.medium' => self::$known['r6g.medium'] ??= new self('r6g.medium'),
            'r6g.large' => self::$known['r6g.large'] ??= new self('r6g.large'),
            'r6g.xlarge' => self::$known['r6g.xlarge'] ??= new self('r6g.xlarge'),
            'r6g.2xlarge' => self::$known['r6g.2xlarge'] ??= new self('r6g.2xlarge'),
            'r6g.4xlarge' => self::$known['r6g.4xlarge'] ??= new self('r6g.4xlarge'),
            'r6g.8xlarge' => self::$known['r6g.8xlarge'] ??= new self('r6g.8xlarge'),
            'r6g.12xlarge' => self::$known['r6g.12xlarge'] ??= new self('r6g.12xlarge'),
            'r6g.16xlarge' => self::$known['r6g.16xlarge'] ??= new self('r6g.16xlarge'),
            'r6g.metal' => self::$known['r6g.metal'] ??= new self('r6g.metal'),
            'r6gd.medium' => self::$known['r6gd.medium'] ??= new self('r6gd.medium'),
            'r6gd.large' => self::$known['r6gd.large'] ??= new self('r6gd.large'),
            'r6gd.xlarge' => self::$known['r6gd.xlarge'] ??= new self('r6gd.xlarge'),
            'r6gd.2xlarge' => self::$known['r6gd.2xlarge'] ??= new self('r6gd.2xlarge'),
            'r6gd.4xlarge' => self::$known['r6gd.4xlarge'] ??= new self('r6gd.4xlarge'),
            'r6gd.8xlarge' => self::$known['r6gd.8xlarge'] ??= new self('r6gd.8xlarge'),
            'r6gd.12xlarge' => self::$known['r6gd.12xlarge'] ??= new self('r6gd.12xlarge'),
            'r6gd.16xlarge' => self::$known['r6gd.16xlarge'] ??= new self('r6gd.16xlarge'),
            'r6gd.metal' => self::$known['r6gd.metal'] ??= new self('r6gd.metal'),
            'r6i.large' => self::$known['r6i.large'] ??= new self('r6i.large'),
            'r6i.xlarge' => self::$known['r6i.xlarge'] ??= new self('r6i.xlarge'),
            'r6i.2xlarge' => self::$known['r6i.2xlarge'] ??= new self('r6i.2xlarge'),
            'r6i.4xlarge' => self::$known['r6i.4xlarge'] ??= new self('r6i.4xlarge'),
            'r6i.8xlarge' => self::$known['r6i.8xlarge'] ??= new self('r6i.8xlarge'),
            'r6i.12xlarge' => self::$known['r6i.12xlarge'] ??= new self('r6i.12xlarge'),
            'r6i.16xlarge' => self::$known['r6i.16xlarge'] ??= new self('r6i.16xlarge'),
            'r6i.24xlarge' => self::$known['r6i.24xlarge'] ??= new self('r6i.24xlarge'),
            'r6i.32xlarge' => self::$known['r6i.32xlarge'] ??= new self('r6i.32xlarge'),
            'r6i.metal' => self::$known['r6i.metal'] ??= new self('r6i.metal'),
            't1.micro' => self::$known['t1.micro'] ??= new self('t1.micro'),
            't2.nano' => self::$known['t2.nano'] ??= new self('t2.nano'),
            't2.micro' => self::$known['t2.micro'] ??= new self('t2.micro'),
            't2.small' => self::$known['t2.small'] ??= new self('t2.small'),
            't2.medium' => self::$known['t2.medium'] ??= new self('t2.medium'),
            't2.large' => self::$known['t2.large'] ??= new self('t2.large'),
            't2.xlarge' => self::$known['t2.xlarge'] ??= new self('t2.xlarge'),
            't2.2xlarge' => self::$known['t2.2xlarge'] ??= new self('t2.2xlarge'),
            't3.nano' => self::$known['t3.nano'] ??= new self('t3.nano'),
            't3.micro' => self::$known['t3.micro'] ??= new self('t3.micro'),
            't3.small' => self::$known['t3.small'] ??= new self('t3.small'),
            't3.medium' => self::$known['t3.medium'] ??= new self('t3.medium'),
            't3.large' => self::$known['t3.large'] ??= new self('t3.large'),
            't3.xlarge' => self::$known['t3.xlarge'] ??= new self('t3.xlarge'),
            't3.2xlarge' => self::$known['t3.2xlarge'] ??= new self('t3.2xlarge'),
            't3a.nano' => self::$known['t3a.nano'] ??= new self('t3a.nano'),
            't3a.micro' => self::$known['t3a.micro'] ??= new self('t3a.micro'),
            't3a.small' => self::$known['t3a.small'] ??= new self('t3a.small'),
            't3a.medium' => self::$known['t3a.medium'] ??= new self('t3a.medium'),
            't3a.large' => self::$known['t3a.large'] ??= new self('t3a.large'),
            't3a.xlarge' => self::$known['t3a.xlarge'] ??= new self('t3a.xlarge'),
            't3a.2xlarge' => self::$known['t3a.2xlarge'] ??= new self('t3a.2xlarge'),
            't4g.nano' => self::$known['t4g.nano'] ??= new self('t4g.nano'),
            't4g.micro' => self::$known['t4g.micro'] ??= new self('t4g.micro'),
            't4g.small' => self::$known['t4g.small'] ??= new self('t4g.small'),
            't4g.medium' => self::$known['t4g.medium'] ??= new self('t4g.medium'),
            't4g.large' => self::$known['t4g.large'] ??= new self('t4g.large'),
            't4g.xlarge' => self::$known['t4g.xlarge'] ??= new self('t4g.xlarge'),
            't4g.2xlarge' => self::$known['t4g.2xlarge'] ??= new self('t4g.2xlarge'),
            'u-6tb1.56xlarge' => self::$known['u-6tb1.56xlarge'] ??= new self('u-6tb1.56xlarge'),
            'u-6tb1.112xlarge' => self::$known['u-6tb1.112xlarge'] ??= new self('u-6tb1.112xlarge'),
            'u-9tb1.112xlarge' => self::$known['u-9tb1.112xlarge'] ??= new self('u-9tb1.112xlarge'),
            'u-12tb1.112xlarge' => self::$known['u-12tb1.112xlarge'] ??= new self('u-12tb1.112xlarge'),
            'u-6tb1.metal' => self::$known['u-6tb1.metal'] ??= new self('u-6tb1.metal'),
            'u-9tb1.metal' => self::$known['u-9tb1.metal'] ??= new self('u-9tb1.metal'),
            'u-12tb1.metal' => self::$known['u-12tb1.metal'] ??= new self('u-12tb1.metal'),
            'u-18tb1.metal' => self::$known['u-18tb1.metal'] ??= new self('u-18tb1.metal'),
            'u-24tb1.metal' => self::$known['u-24tb1.metal'] ??= new self('u-24tb1.metal'),
            'vt1.3xlarge' => self::$known['vt1.3xlarge'] ??= new self('vt1.3xlarge'),
            'vt1.6xlarge' => self::$known['vt1.6xlarge'] ??= new self('vt1.6xlarge'),
            'vt1.24xlarge' => self::$known['vt1.24xlarge'] ??= new self('vt1.24xlarge'),
            'x1.16xlarge' => self::$known['x1.16xlarge'] ??= new self('x1.16xlarge'),
            'x1.32xlarge' => self::$known['x1.32xlarge'] ??= new self('x1.32xlarge'),
            'x1e.xlarge' => self::$known['x1e.xlarge'] ??= new self('x1e.xlarge'),
            'x1e.2xlarge' => self::$known['x1e.2xlarge'] ??= new self('x1e.2xlarge'),
            'x1e.4xlarge' => self::$known['x1e.4xlarge'] ??= new self('x1e.4xlarge'),
            'x1e.8xlarge' => self::$known['x1e.8xlarge'] ??= new self('x1e.8xlarge'),
            'x1e.16xlarge' => self::$known['x1e.16xlarge'] ??= new self('x1e.16xlarge'),
            'x1e.32xlarge' => self::$known['x1e.32xlarge'] ??= new self('x1e.32xlarge'),
            'x2iezn.2xlarge' => self::$known['x2iezn.2xlarge'] ??= new self('x2iezn.2xlarge'),
            'x2iezn.4xlarge' => self::$known['x2iezn.4xlarge'] ??= new self('x2iezn.4xlarge'),
            'x2iezn.6xlarge' => self::$known['x2iezn.6xlarge'] ??= new self('x2iezn.6xlarge'),
            'x2iezn.8xlarge' => self::$known['x2iezn.8xlarge'] ??= new self('x2iezn.8xlarge'),
            'x2iezn.12xlarge' => self::$known['x2iezn.12xlarge'] ??= new self('x2iezn.12xlarge'),
            'x2iezn.metal' => self::$known['x2iezn.metal'] ??= new self('x2iezn.metal'),
            'x2gd.medium' => self::$known['x2gd.medium'] ??= new self('x2gd.medium'),
            'x2gd.large' => self::$known['x2gd.large'] ??= new self('x2gd.large'),
            'x2gd.xlarge' => self::$known['x2gd.xlarge'] ??= new self('x2gd.xlarge'),
            'x2gd.2xlarge' => self::$known['x2gd.2xlarge'] ??= new self('x2gd.2xlarge'),
            'x2gd.4xlarge' => self::$known['x2gd.4xlarge'] ??= new self('x2gd.4xlarge'),
            'x2gd.8xlarge' => self::$known['x2gd.8xlarge'] ??= new self('x2gd.8xlarge'),
            'x2gd.12xlarge' => self::$known['x2gd.12xlarge'] ??= new self('x2gd.12xlarge'),
            'x2gd.16xlarge' => self::$known['x2gd.16xlarge'] ??= new self('x2gd.16xlarge'),
            'x2gd.metal' => self::$known['x2gd.metal'] ??= new self('x2gd.metal'),
            'z1d.large' => self::$known['z1d.large'] ??= new self('z1d.large'),
            'z1d.xlarge' => self::$known['z1d.xlarge'] ??= new self('z1d.xlarge'),
            'z1d.2xlarge' => self::$known['z1d.2xlarge'] ??= new self('z1d.2xlarge'),
            'z1d.3xlarge' => self::$known['z1d.3xlarge'] ??= new self('z1d.3xlarge'),
            'z1d.6xlarge' => self::$known['z1d.6xlarge'] ??= new self('z1d.6xlarge'),
            'z1d.12xlarge' => self::$known['z1d.12xlarge'] ??= new self('z1d.12xlarge'),
            'z1d.metal' => self::$known['z1d.metal'] ??= new self('z1d.metal'),
            'x2idn.16xlarge' => self::$known['x2idn.16xlarge'] ??= new self('x2idn.16xlarge'),
            'x2idn.24xlarge' => self::$known['x2idn.24xlarge'] ??= new self('x2idn.24xlarge'),
            'x2idn.32xlarge' => self::$known['x2idn.32xlarge'] ??= new self('x2idn.32xlarge'),
            'x2iedn.xlarge' => self::$known['x2iedn.xlarge'] ??= new self('x2iedn.xlarge'),
            'x2iedn.2xlarge' => self::$known['x2iedn.2xlarge'] ??= new self('x2iedn.2xlarge'),
            'x2iedn.4xlarge' => self::$known['x2iedn.4xlarge'] ??= new self('x2iedn.4xlarge'),
            'x2iedn.8xlarge' => self::$known['x2iedn.8xlarge'] ??= new self('x2iedn.8xlarge'),
            'x2iedn.16xlarge' => self::$known['x2iedn.16xlarge'] ??= new self('x2iedn.16xlarge'),
            'x2iedn.24xlarge' => self::$known['x2iedn.24xlarge'] ??= new self('x2iedn.24xlarge'),
            'x2iedn.32xlarge' => self::$known['x2iedn.32xlarge'] ??= new self('x2iedn.32xlarge'),
            'c6a.large' => self::$known['c6a.large'] ??= new self('c6a.large'),
            'c6a.xlarge' => self::$known['c6a.xlarge'] ??= new self('c6a.xlarge'),
            'c6a.2xlarge' => self::$known['c6a.2xlarge'] ??= new self('c6a.2xlarge'),
            'c6a.4xlarge' => self::$known['c6a.4xlarge'] ??= new self('c6a.4xlarge'),
            'c6a.8xlarge' => self::$known['c6a.8xlarge'] ??= new self('c6a.8xlarge'),
            'c6a.12xlarge' => self::$known['c6a.12xlarge'] ??= new self('c6a.12xlarge'),
            'c6a.16xlarge' => self::$known['c6a.16xlarge'] ??= new self('c6a.16xlarge'),
            'c6a.24xlarge' => self::$known['c6a.24xlarge'] ??= new self('c6a.24xlarge'),
            'c6a.32xlarge' => self::$known['c6a.32xlarge'] ??= new self('c6a.32xlarge'),
            'c6a.48xlarge' => self::$known['c6a.48xlarge'] ??= new self('c6a.48xlarge'),
            'c6a.metal' => self::$known['c6a.metal'] ??= new self('c6a.metal'),
            'm6a.metal' => self::$known['m6a.metal'] ??= new self('m6a.metal'),
            'i4i.large' => self::$known['i4i.large'] ??= new self('i4i.large'),
            'i4i.xlarge' => self::$known['i4i.xlarge'] ??= new self('i4i.xlarge'),
            'i4i.2xlarge' => self::$known['i4i.2xlarge'] ??= new self('i4i.2xlarge'),
            'i4i.4xlarge' => self::$known['i4i.4xlarge'] ??= new self('i4i.4xlarge'),
            'i4i.8xlarge' => self::$known['i4i.8xlarge'] ??= new self('i4i.8xlarge'),
            'i4i.16xlarge' => self::$known['i4i.16xlarge'] ??= new self('i4i.16xlarge'),
            'i4i.32xlarge' => self::$known['i4i.32xlarge'] ??= new self('i4i.32xlarge'),
            'i4i.metal' => self::$known['i4i.metal'] ??= new self('i4i.metal'),
            'x2idn.metal' => self::$known['x2idn.metal'] ??= new self('x2idn.metal'),
            'x2iedn.metal' => self::$known['x2iedn.metal'] ??= new self('x2iedn.metal'),
            'c7g.medium' => self::$known['c7g.medium'] ??= new self('c7g.medium'),
            'c7g.large' => self::$known['c7g.large'] ??= new self('c7g.large'),
            'c7g.xlarge' => self::$known['c7g.xlarge'] ??= new self('c7g.xlarge'),
            'c7g.2xlarge' => self::$known['c7g.2xlarge'] ??= new self('c7g.2xlarge'),
            'c7g.4xlarge' => self::$known['c7g.4xlarge'] ??= new self('c7g.4xlarge'),
            'c7g.8xlarge' => self::$known['c7g.8xlarge'] ??= new self('c7g.8xlarge'),
            'c7g.12xlarge' => self::$known['c7g.12xlarge'] ??= new self('c7g.12xlarge'),
            'c7g.16xlarge' => self::$known['c7g.16xlarge'] ??= new self('c7g.16xlarge'),
            'mac2.metal' => self::$known['mac2.metal'] ??= new self('mac2.metal'),
            'c6id.large' => self::$known['c6id.large'] ??= new self('c6id.large'),
            'c6id.xlarge' => self::$known['c6id.xlarge'] ??= new self('c6id.xlarge'),
            'c6id.2xlarge' => self::$known['c6id.2xlarge'] ??= new self('c6id.2xlarge'),
            'c6id.4xlarge' => self::$known['c6id.4xlarge'] ??= new self('c6id.4xlarge'),
            'c6id.8xlarge' => self::$known['c6id.8xlarge'] ??= new self('c6id.8xlarge'),
            'c6id.12xlarge' => self::$known['c6id.12xlarge'] ??= new self('c6id.12xlarge'),
            'c6id.16xlarge' => self::$known['c6id.16xlarge'] ??= new self('c6id.16xlarge'),
            'c6id.24xlarge' => self::$known['c6id.24xlarge'] ??= new self('c6id.24xlarge'),
            'c6id.32xlarge' => self::$known['c6id.32xlarge'] ??= new self('c6id.32xlarge'),
            'c6id.metal' => self::$known['c6id.metal'] ??= new self('c6id.metal'),
            'm6id.large' => self::$known['m6id.large'] ??= new self('m6id.large'),
            'm6id.xlarge' => self::$known['m6id.xlarge'] ??= new self('m6id.xlarge'),
            'm6id.2xlarge' => self::$known['m6id.2xlarge'] ??= new self('m6id.2xlarge'),
            'm6id.4xlarge' => self::$known['m6id.4xlarge'] ??= new self('m6id.4xlarge'),
            'm6id.8xlarge' => self::$known['m6id.8xlarge'] ??= new self('m6id.8xlarge'),
            'm6id.12xlarge' => self::$known['m6id.12xlarge'] ??= new self('m6id.12xlarge'),
            'm6id.16xlarge' => self::$known['m6id.16xlarge'] ??= new self('m6id.16xlarge'),
            'm6id.24xlarge' => self::$known['m6id.24xlarge'] ??= new self('m6id.24xlarge'),
            'm6id.32xlarge' => self::$known['m6id.32xlarge'] ??= new self('m6id.32xlarge'),
            'm6id.metal' => self::$known['m6id.metal'] ??= new self('m6id.metal'),
            'r6id.large' => self::$known['r6id.large'] ??= new self('r6id.large'),
            'r6id.xlarge' => self::$known['r6id.xlarge'] ??= new self('r6id.xlarge'),
            'r6id.2xlarge' => self::$known['r6id.2xlarge'] ??= new self('r6id.2xlarge'),
            'r6id.4xlarge' => self::$known['r6id.4xlarge'] ??= new self('r6id.4xlarge'),
            'r6id.8xlarge' => self::$known['r6id.8xlarge'] ??= new self('r6id.8xlarge'),
            'r6id.12xlarge' => self::$known['r6id.12xlarge'] ??= new self('r6id.12xlarge'),
            'r6id.16xlarge' => self::$known['r6id.16xlarge'] ??= new self('r6id.16xlarge'),
            'r6id.24xlarge' => self::$known['r6id.24xlarge'] ??= new self('r6id.24xlarge'),
            'r6id.32xlarge' => self::$known['r6id.32xlarge'] ??= new self('r6id.32xlarge'),
            'r6id.metal' => self::$known['r6id.metal'] ??= new self('r6id.metal'),
            'r6a.large' => self::$known['r6a.large'] ??= new self('r6a.large'),
            'r6a.xlarge' => self::$known['r6a.xlarge'] ??= new self('r6a.xlarge'),
            'r6a.2xlarge' => self::$known['r6a.2xlarge'] ??= new self('r6a.2xlarge'),
            'r6a.4xlarge' => self::$known['r6a.4xlarge'] ??= new self('r6a.4xlarge'),
            'r6a.8xlarge' => self::$known['r6a.8xlarge'] ??= new self('r6a.8xlarge'),
            'r6a.12xlarge' => self::$known['r6a.12xlarge'] ??= new self('r6a.12xlarge'),
            'r6a.16xlarge' => self::$known['r6a.16xlarge'] ??= new self('r6a.16xlarge'),
            'r6a.24xlarge' => self::$known['r6a.24xlarge'] ??= new self('r6a.24xlarge'),
            'r6a.32xlarge' => self::$known['r6a.32xlarge'] ??= new self('r6a.32xlarge'),
            'r6a.48xlarge' => self::$known['r6a.48xlarge'] ??= new self('r6a.48xlarge'),
            'r6a.metal' => self::$known['r6a.metal'] ??= new self('r6a.metal'),
            'p4de.24xlarge' => self::$known['p4de.24xlarge'] ??= new self('p4de.24xlarge'),
            'u-3tb1.56xlarge' => self::$known['u-3tb1.56xlarge'] ??= new self('u-3tb1.56xlarge'),
            'u-18tb1.112xlarge' => self::$known['u-18tb1.112xlarge'] ??= new self('u-18tb1.112xlarge'),
            'u-24tb1.112xlarge' => self::$known['u-24tb1.112xlarge'] ??= new self('u-24tb1.112xlarge'),
            'trn1.2xlarge' => self::$known['trn1.2xlarge'] ??= new self('trn1.2xlarge'),
            'trn1.32xlarge' => self::$known['trn1.32xlarge'] ??= new self('trn1.32xlarge'),
            'hpc6id.32xlarge' => self::$known['hpc6id.32xlarge'] ??= new self('hpc6id.32xlarge'),
            'c6in.large' => self::$known['c6in.large'] ??= new self('c6in.large'),
            'c6in.xlarge' => self::$known['c6in.xlarge'] ??= new self('c6in.xlarge'),
            'c6in.2xlarge' => self::$known['c6in.2xlarge'] ??= new self('c6in.2xlarge'),
            'c6in.4xlarge' => self::$known['c6in.4xlarge'] ??= new self('c6in.4xlarge'),
            'c6in.8xlarge' => self::$known['c6in.8xlarge'] ??= new self('c6in.8xlarge'),
            'c6in.12xlarge' => self::$known['c6in.12xlarge'] ??= new self('c6in.12xlarge'),
            'c6in.16xlarge' => self::$known['c6in.16xlarge'] ??= new self('c6in.16xlarge'),
            'c6in.24xlarge' => self::$known['c6in.24xlarge'] ??= new self('c6in.24xlarge'),
            'c6in.32xlarge' => self::$known['c6in.32xlarge'] ??= new self('c6in.32xlarge'),
            'm6in.large' => self::$known['m6in.large'] ??= new self('m6in.large'),
            'm6in.xlarge' => self::$known['m6in.xlarge'] ??= new self('m6in.xlarge'),
            'm6in.2xlarge' => self::$known['m6in.2xlarge'] ??= new self('m6in.2xlarge'),
            'm6in.4xlarge' => self::$known['m6in.4xlarge'] ??= new self('m6in.4xlarge'),
            'm6in.8xlarge' => self::$known['m6in.8xlarge'] ??= new self('m6in.8xlarge'),
            'm6in.12xlarge' => self::$known['m6in.12xlarge'] ??= new self('m6in.12xlarge'),
            'm6in.16xlarge' => self::$known['m6in.16xlarge'] ??= new self('m6in.16xlarge'),
            'm6in.24xlarge' => self::$known['m6in.24xlarge'] ??= new self('m6in.24xlarge'),
            'm6in.32xlarge' => self::$known['m6in.32xlarge'] ??= new self('m6in.32xlarge'),
            'm6idn.large' => self::$known['m6idn.large'] ??= new self('m6idn.large'),
            'm6idn.xlarge' => self::$known['m6idn.xlarge'] ??= new self('m6idn.xlarge'),
            'm6idn.2xlarge' => self::$known['m6idn.2xlarge'] ??= new self('m6idn.2xlarge'),
            'm6idn.4xlarge' => self::$known['m6idn.4xlarge'] ??= new self('m6idn.4xlarge'),
            'm6idn.8xlarge' => self::$known['m6idn.8xlarge'] ??= new self('m6idn.8xlarge'),
            'm6idn.12xlarge' => self::$known['m6idn.12xlarge'] ??= new self('m6idn.12xlarge'),
            'm6idn.16xlarge' => self::$known['m6idn.16xlarge'] ??= new self('m6idn.16xlarge'),
            'm6idn.24xlarge' => self::$known['m6idn.24xlarge'] ??= new self('m6idn.24xlarge'),
            'm6idn.32xlarge' => self::$known['m6idn.32xlarge'] ??= new self('m6idn.32xlarge'),
            'r6in.large' => self::$known['r6in.large'] ??= new self('r6in.large'),
            'r6in.xlarge' => self::$known['r6in.xlarge'] ??= new self('r6in.xlarge'),
            'r6in.2xlarge' => self::$known['r6in.2xlarge'] ??= new self('r6in.2xlarge'),
            'r6in.4xlarge' => self::$known['r6in.4xlarge'] ??= new self('r6in.4xlarge'),
            'r6in.8xlarge' => self::$known['r6in.8xlarge'] ??= new self('r6in.8xlarge'),
            'r6in.12xlarge' => self::$known['r6in.12xlarge'] ??= new self('r6in.12xlarge'),
            'r6in.16xlarge' => self::$known['r6in.16xlarge'] ??= new self('r6in.16xlarge'),
            'r6in.24xlarge' => self::$known['r6in.24xlarge'] ??= new self('r6in.24xlarge'),
            'r6in.32xlarge' => self::$known['r6in.32xlarge'] ??= new self('r6in.32xlarge'),
            'r6idn.large' => self::$known['r6idn.large'] ??= new self('r6idn.large'),
            'r6idn.xlarge' => self::$known['r6idn.xlarge'] ??= new self('r6idn.xlarge'),
            'r6idn.2xlarge' => self::$known['r6idn.2xlarge'] ??= new self('r6idn.2xlarge'),
            'r6idn.4xlarge' => self::$known['r6idn.4xlarge'] ??= new self('r6idn.4xlarge'),
            'r6idn.8xlarge' => self::$known['r6idn.8xlarge'] ??= new self('r6idn.8xlarge'),
            'r6idn.12xlarge' => self::$known['r6idn.12xlarge'] ??= new self('r6idn.12xlarge'),
            'r6idn.16xlarge' => self::$known['r6idn.16xlarge'] ??= new self('r6idn.16xlarge'),
            'r6idn.24xlarge' => self::$known['r6idn.24xlarge'] ??= new self('r6idn.24xlarge'),
            'r6idn.32xlarge' => self::$known['r6idn.32xlarge'] ??= new self('r6idn.32xlarge'),
            'c7g.metal' => self::$known['c7g.metal'] ??= new self('c7g.metal'),
            'm7g.medium' => self::$known['m7g.medium'] ??= new self('m7g.medium'),
            'm7g.large' => self::$known['m7g.large'] ??= new self('m7g.large'),
            'm7g.xlarge' => self::$known['m7g.xlarge'] ??= new self('m7g.xlarge'),
            'm7g.2xlarge' => self::$known['m7g.2xlarge'] ??= new self('m7g.2xlarge'),
            'm7g.4xlarge' => self::$known['m7g.4xlarge'] ??= new self('m7g.4xlarge'),
            'm7g.8xlarge' => self::$known['m7g.8xlarge'] ??= new self('m7g.8xlarge'),
            'm7g.12xlarge' => self::$known['m7g.12xlarge'] ??= new self('m7g.12xlarge'),
            'm7g.16xlarge' => self::$known['m7g.16xlarge'] ??= new self('m7g.16xlarge'),
            'm7g.metal' => self::$known['m7g.metal'] ??= new self('m7g.metal'),
            'r7g.medium' => self::$known['r7g.medium'] ??= new self('r7g.medium'),
            'r7g.large' => self::$known['r7g.large'] ??= new self('r7g.large'),
            'r7g.xlarge' => self::$known['r7g.xlarge'] ??= new self('r7g.xlarge'),
            'r7g.2xlarge' => self::$known['r7g.2xlarge'] ??= new self('r7g.2xlarge'),
            'r7g.4xlarge' => self::$known['r7g.4xlarge'] ??= new self('r7g.4xlarge'),
            'r7g.8xlarge' => self::$known['r7g.8xlarge'] ??= new self('r7g.8xlarge'),
            'r7g.12xlarge' => self::$known['r7g.12xlarge'] ??= new self('r7g.12xlarge'),
            'r7g.16xlarge' => self::$known['r7g.16xlarge'] ??= new self('r7g.16xlarge'),
            'r7g.metal' => self::$known['r7g.metal'] ??= new self('r7g.metal'),
            'c6in.metal' => self::$known['c6in.metal'] ??= new self('c6in.metal'),
            'm6in.metal' => self::$known['m6in.metal'] ??= new self('m6in.metal'),
            'm6idn.metal' => self::$known['m6idn.metal'] ??= new self('m6idn.metal'),
            'r6in.metal' => self::$known['r6in.metal'] ??= new self('r6in.metal'),
            'r6idn.metal' => self::$known['r6idn.metal'] ??= new self('r6idn.metal'),
            'inf2.xlarge' => self::$known['inf2.xlarge'] ??= new self('inf2.xlarge'),
            'inf2.8xlarge' => self::$known['inf2.8xlarge'] ??= new self('inf2.8xlarge'),
            'inf2.24xlarge' => self::$known['inf2.24xlarge'] ??= new self('inf2.24xlarge'),
            'inf2.48xlarge' => self::$known['inf2.48xlarge'] ??= new self('inf2.48xlarge'),
            'trn1n.32xlarge' => self::$known['trn1n.32xlarge'] ??= new self('trn1n.32xlarge'),
            'i4g.large' => self::$known['i4g.large'] ??= new self('i4g.large'),
            'i4g.xlarge' => self::$known['i4g.xlarge'] ??= new self('i4g.xlarge'),
            'i4g.2xlarge' => self::$known['i4g.2xlarge'] ??= new self('i4g.2xlarge'),
            'i4g.4xlarge' => self::$known['i4g.4xlarge'] ??= new self('i4g.4xlarge'),
            'i4g.8xlarge' => self::$known['i4g.8xlarge'] ??= new self('i4g.8xlarge'),
            'i4g.16xlarge' => self::$known['i4g.16xlarge'] ??= new self('i4g.16xlarge'),
            'hpc7g.4xlarge' => self::$known['hpc7g.4xlarge'] ??= new self('hpc7g.4xlarge'),
            'hpc7g.8xlarge' => self::$known['hpc7g.8xlarge'] ??= new self('hpc7g.8xlarge'),
            'hpc7g.16xlarge' => self::$known['hpc7g.16xlarge'] ??= new self('hpc7g.16xlarge'),
            'c7gn.medium' => self::$known['c7gn.medium'] ??= new self('c7gn.medium'),
            'c7gn.large' => self::$known['c7gn.large'] ??= new self('c7gn.large'),
            'c7gn.xlarge' => self::$known['c7gn.xlarge'] ??= new self('c7gn.xlarge'),
            'c7gn.2xlarge' => self::$known['c7gn.2xlarge'] ??= new self('c7gn.2xlarge'),
            'c7gn.4xlarge' => self::$known['c7gn.4xlarge'] ??= new self('c7gn.4xlarge'),
            'c7gn.8xlarge' => self::$known['c7gn.8xlarge'] ??= new self('c7gn.8xlarge'),
            'c7gn.12xlarge' => self::$known['c7gn.12xlarge'] ??= new self('c7gn.12xlarge'),
            'c7gn.16xlarge' => self::$known['c7gn.16xlarge'] ??= new self('c7gn.16xlarge'),
            'p5.48xlarge' => self::$known['p5.48xlarge'] ??= new self('p5.48xlarge'),
            'm7i.large' => self::$known['m7i.large'] ??= new self('m7i.large'),
            'm7i.xlarge' => self::$known['m7i.xlarge'] ??= new self('m7i.xlarge'),
            'm7i.2xlarge' => self::$known['m7i.2xlarge'] ??= new self('m7i.2xlarge'),
            'm7i.4xlarge' => self::$known['m7i.4xlarge'] ??= new self('m7i.4xlarge'),
            'm7i.8xlarge' => self::$known['m7i.8xlarge'] ??= new self('m7i.8xlarge'),
            'm7i.12xlarge' => self::$known['m7i.12xlarge'] ??= new self('m7i.12xlarge'),
            'm7i.16xlarge' => self::$known['m7i.16xlarge'] ??= new self('m7i.16xlarge'),
            'm7i.24xlarge' => self::$known['m7i.24xlarge'] ??= new self('m7i.24xlarge'),
            'm7i.48xlarge' => self::$known['m7i.48xlarge'] ??= new self('m7i.48xlarge'),
            'm7i-flex.large' => self::$known['m7i-flex.large'] ??= new self('m7i-flex.large'),
            'm7i-flex.xlarge' => self::$known['m7i-flex.xlarge'] ??= new self('m7i-flex.xlarge'),
            'm7i-flex.2xlarge' => self::$known['m7i-flex.2xlarge'] ??= new self('m7i-flex.2xlarge'),
            'm7i-flex.4xlarge' => self::$known['m7i-flex.4xlarge'] ??= new self('m7i-flex.4xlarge'),
            'm7i-flex.8xlarge' => self::$known['m7i-flex.8xlarge'] ??= new self('m7i-flex.8xlarge'),
            'm7a.medium' => self::$known['m7a.medium'] ??= new self('m7a.medium'),
            'm7a.large' => self::$known['m7a.large'] ??= new self('m7a.large'),
            'm7a.xlarge' => self::$known['m7a.xlarge'] ??= new self('m7a.xlarge'),
            'm7a.2xlarge' => self::$known['m7a.2xlarge'] ??= new self('m7a.2xlarge'),
            'm7a.4xlarge' => self::$known['m7a.4xlarge'] ??= new self('m7a.4xlarge'),
            'm7a.8xlarge' => self::$known['m7a.8xlarge'] ??= new self('m7a.8xlarge'),
            'm7a.12xlarge' => self::$known['m7a.12xlarge'] ??= new self('m7a.12xlarge'),
            'm7a.16xlarge' => self::$known['m7a.16xlarge'] ??= new self('m7a.16xlarge'),
            'm7a.24xlarge' => self::$known['m7a.24xlarge'] ??= new self('m7a.24xlarge'),
            'm7a.32xlarge' => self::$known['m7a.32xlarge'] ??= new self('m7a.32xlarge'),
            'm7a.48xlarge' => self::$known['m7a.48xlarge'] ??= new self('m7a.48xlarge'),
            'm7a.metal-48xl' => self::$known['m7a.metal-48xl'] ??= new self('m7a.metal-48xl'),
            'hpc7a.12xlarge' => self::$known['hpc7a.12xlarge'] ??= new self('hpc7a.12xlarge'),
            'hpc7a.24xlarge' => self::$known['hpc7a.24xlarge'] ??= new self('hpc7a.24xlarge'),
            'hpc7a.48xlarge' => self::$known['hpc7a.48xlarge'] ??= new self('hpc7a.48xlarge'),
            'hpc7a.96xlarge' => self::$known['hpc7a.96xlarge'] ??= new self('hpc7a.96xlarge'),
            'c7gd.medium' => self::$known['c7gd.medium'] ??= new self('c7gd.medium'),
            'c7gd.large' => self::$known['c7gd.large'] ??= new self('c7gd.large'),
            'c7gd.xlarge' => self::$known['c7gd.xlarge'] ??= new self('c7gd.xlarge'),
            'c7gd.2xlarge' => self::$known['c7gd.2xlarge'] ??= new self('c7gd.2xlarge'),
            'c7gd.4xlarge' => self::$known['c7gd.4xlarge'] ??= new self('c7gd.4xlarge'),
            'c7gd.8xlarge' => self::$known['c7gd.8xlarge'] ??= new self('c7gd.8xlarge'),
            'c7gd.12xlarge' => self::$known['c7gd.12xlarge'] ??= new self('c7gd.12xlarge'),
            'c7gd.16xlarge' => self::$known['c7gd.16xlarge'] ??= new self('c7gd.16xlarge'),
            'm7gd.medium' => self::$known['m7gd.medium'] ??= new self('m7gd.medium'),
            'm7gd.large' => self::$known['m7gd.large'] ??= new self('m7gd.large'),
            'm7gd.xlarge' => self::$known['m7gd.xlarge'] ??= new self('m7gd.xlarge'),
            'm7gd.2xlarge' => self::$known['m7gd.2xlarge'] ??= new self('m7gd.2xlarge'),
            'm7gd.4xlarge' => self::$known['m7gd.4xlarge'] ??= new self('m7gd.4xlarge'),
            'm7gd.8xlarge' => self::$known['m7gd.8xlarge'] ??= new self('m7gd.8xlarge'),
            'm7gd.12xlarge' => self::$known['m7gd.12xlarge'] ??= new self('m7gd.12xlarge'),
            'm7gd.16xlarge' => self::$known['m7gd.16xlarge'] ??= new self('m7gd.16xlarge'),
            'r7gd.medium' => self::$known['r7gd.medium'] ??= new self('r7gd.medium'),
            'r7gd.large' => self::$known['r7gd.large'] ??= new self('r7gd.large'),
            'r7gd.xlarge' => self::$known['r7gd.xlarge'] ??= new self('r7gd.xlarge'),
            'r7gd.2xlarge' => self::$known['r7gd.2xlarge'] ??= new self('r7gd.2xlarge'),
            'r7gd.4xlarge' => self::$known['r7gd.4xlarge'] ??= new self('r7gd.4xlarge'),
            'r7gd.8xlarge' => self::$known['r7gd.8xlarge'] ??= new self('r7gd.8xlarge'),
            'r7gd.12xlarge' => self::$known['r7gd.12xlarge'] ??= new self('r7gd.12xlarge'),
            'r7gd.16xlarge' => self::$known['r7gd.16xlarge'] ??= new self('r7gd.16xlarge'),
            'r7a.medium' => self::$known['r7a.medium'] ??= new self('r7a.medium'),
            'r7a.large' => self::$known['r7a.large'] ??= new self('r7a.large'),
            'r7a.xlarge' => self::$known['r7a.xlarge'] ??= new self('r7a.xlarge'),
            'r7a.2xlarge' => self::$known['r7a.2xlarge'] ??= new self('r7a.2xlarge'),
            'r7a.4xlarge' => self::$known['r7a.4xlarge'] ??= new self('r7a.4xlarge'),
            'r7a.8xlarge' => self::$known['r7a.8xlarge'] ??= new self('r7a.8xlarge'),
            'r7a.12xlarge' => self::$known['r7a.12xlarge'] ??= new self('r7a.12xlarge'),
            'r7a.16xlarge' => self::$known['r7a.16xlarge'] ??= new self('r7a.16xlarge'),
            'r7a.24xlarge' => self::$known['r7a.24xlarge'] ??= new self('r7a.24xlarge'),
            'r7a.32xlarge' => self::$known['r7a.32xlarge'] ??= new self('r7a.32xlarge'),
            'r7a.48xlarge' => self::$known['r7a.48xlarge'] ??= new self('r7a.48xlarge'),
            'c7i.large' => self::$known['c7i.large'] ??= new self('c7i.large'),
            'c7i.xlarge' => self::$known['c7i.xlarge'] ??= new self('c7i.xlarge'),
            'c7i.2xlarge' => self::$known['c7i.2xlarge'] ??= new self('c7i.2xlarge'),
            'c7i.4xlarge' => self::$known['c7i.4xlarge'] ??= new self('c7i.4xlarge'),
            'c7i.8xlarge' => self::$known['c7i.8xlarge'] ??= new self('c7i.8xlarge'),
            'c7i.12xlarge' => self::$known['c7i.12xlarge'] ??= new self('c7i.12xlarge'),
            'c7i.16xlarge' => self::$known['c7i.16xlarge'] ??= new self('c7i.16xlarge'),
            'c7i.24xlarge' => self::$known['c7i.24xlarge'] ??= new self('c7i.24xlarge'),
            'c7i.48xlarge' => self::$known['c7i.48xlarge'] ??= new self('c7i.48xlarge'),
            'mac2-m2pro.metal' => self::$known['mac2-m2pro.metal'] ??= new self('mac2-m2pro.metal'),
            'r7iz.large' => self::$known['r7iz.large'] ??= new self('r7iz.large'),
            'r7iz.xlarge' => self::$known['r7iz.xlarge'] ??= new self('r7iz.xlarge'),
            'r7iz.2xlarge' => self::$known['r7iz.2xlarge'] ??= new self('r7iz.2xlarge'),
            'r7iz.4xlarge' => self::$known['r7iz.4xlarge'] ??= new self('r7iz.4xlarge'),
            'r7iz.8xlarge' => self::$known['r7iz.8xlarge'] ??= new self('r7iz.8xlarge'),
            'r7iz.12xlarge' => self::$known['r7iz.12xlarge'] ??= new self('r7iz.12xlarge'),
            'r7iz.16xlarge' => self::$known['r7iz.16xlarge'] ??= new self('r7iz.16xlarge'),
            'r7iz.32xlarge' => self::$known['r7iz.32xlarge'] ??= new self('r7iz.32xlarge'),
            'c7a.medium' => self::$known['c7a.medium'] ??= new self('c7a.medium'),
            'c7a.large' => self::$known['c7a.large'] ??= new self('c7a.large'),
            'c7a.xlarge' => self::$known['c7a.xlarge'] ??= new self('c7a.xlarge'),
            'c7a.2xlarge' => self::$known['c7a.2xlarge'] ??= new self('c7a.2xlarge'),
            'c7a.4xlarge' => self::$known['c7a.4xlarge'] ??= new self('c7a.4xlarge'),
            'c7a.8xlarge' => self::$known['c7a.8xlarge'] ??= new self('c7a.8xlarge'),
            'c7a.12xlarge' => self::$known['c7a.12xlarge'] ??= new self('c7a.12xlarge'),
            'c7a.16xlarge' => self::$known['c7a.16xlarge'] ??= new self('c7a.16xlarge'),
            'c7a.24xlarge' => self::$known['c7a.24xlarge'] ??= new self('c7a.24xlarge'),
            'c7a.32xlarge' => self::$known['c7a.32xlarge'] ??= new self('c7a.32xlarge'),
            'c7a.48xlarge' => self::$known['c7a.48xlarge'] ??= new self('c7a.48xlarge'),
            'c7a.metal-48xl' => self::$known['c7a.metal-48xl'] ??= new self('c7a.metal-48xl'),
            'r7a.metal-48xl' => self::$known['r7a.metal-48xl'] ??= new self('r7a.metal-48xl'),
            'r7i.large' => self::$known['r7i.large'] ??= new self('r7i.large'),
            'r7i.xlarge' => self::$known['r7i.xlarge'] ??= new self('r7i.xlarge'),
            'r7i.2xlarge' => self::$known['r7i.2xlarge'] ??= new self('r7i.2xlarge'),
            'r7i.4xlarge' => self::$known['r7i.4xlarge'] ??= new self('r7i.4xlarge'),
            'r7i.8xlarge' => self::$known['r7i.8xlarge'] ??= new self('r7i.8xlarge'),
            'r7i.12xlarge' => self::$known['r7i.12xlarge'] ??= new self('r7i.12xlarge'),
            'r7i.16xlarge' => self::$known['r7i.16xlarge'] ??= new self('r7i.16xlarge'),
            'r7i.24xlarge' => self::$known['r7i.24xlarge'] ??= new self('r7i.24xlarge'),
            'r7i.48xlarge' => self::$known['r7i.48xlarge'] ??= new self('r7i.48xlarge'),
            'dl2q.24xlarge' => self::$known['dl2q.24xlarge'] ??= new self('dl2q.24xlarge'),
            'mac2-m2.metal' => self::$known['mac2-m2.metal'] ??= new self('mac2-m2.metal'),
            'i4i.12xlarge' => self::$known['i4i.12xlarge'] ??= new self('i4i.12xlarge'),
            'i4i.24xlarge' => self::$known['i4i.24xlarge'] ??= new self('i4i.24xlarge'),
            'c7i.metal-24xl' => self::$known['c7i.metal-24xl'] ??= new self('c7i.metal-24xl'),
            'c7i.metal-48xl' => self::$known['c7i.metal-48xl'] ??= new self('c7i.metal-48xl'),
            'm7i.metal-24xl' => self::$known['m7i.metal-24xl'] ??= new self('m7i.metal-24xl'),
            'm7i.metal-48xl' => self::$known['m7i.metal-48xl'] ??= new self('m7i.metal-48xl'),
            'r7i.metal-24xl' => self::$known['r7i.metal-24xl'] ??= new self('r7i.metal-24xl'),
            'r7i.metal-48xl' => self::$known['r7i.metal-48xl'] ??= new self('r7i.metal-48xl'),
            'r7iz.metal-16xl' => self::$known['r7iz.metal-16xl'] ??= new self('r7iz.metal-16xl'),
            'r7iz.metal-32xl' => self::$known['r7iz.metal-32xl'] ??= new self('r7iz.metal-32xl'),
            'c7gd.metal' => self::$known['c7gd.metal'] ??= new self('c7gd.metal'),
            'm7gd.metal' => self::$known['m7gd.metal'] ??= new self('m7gd.metal'),
            'r7gd.metal' => self::$known['r7gd.metal'] ??= new self('r7gd.metal'),
            'g6.xlarge' => self::$known['g6.xlarge'] ??= new self('g6.xlarge'),
            'g6.2xlarge' => self::$known['g6.2xlarge'] ??= new self('g6.2xlarge'),
            'g6.4xlarge' => self::$known['g6.4xlarge'] ??= new self('g6.4xlarge'),
            'g6.8xlarge' => self::$known['g6.8xlarge'] ??= new self('g6.8xlarge'),
            'g6.12xlarge' => self::$known['g6.12xlarge'] ??= new self('g6.12xlarge'),
            'g6.16xlarge' => self::$known['g6.16xlarge'] ??= new self('g6.16xlarge'),
            'g6.24xlarge' => self::$known['g6.24xlarge'] ??= new self('g6.24xlarge'),
            'g6.48xlarge' => self::$known['g6.48xlarge'] ??= new self('g6.48xlarge'),
            'gr6.4xlarge' => self::$known['gr6.4xlarge'] ??= new self('gr6.4xlarge'),
            'gr6.8xlarge' => self::$known['gr6.8xlarge'] ??= new self('gr6.8xlarge'),
            'c7i-flex.large' => self::$known['c7i-flex.large'] ??= new self('c7i-flex.large'),
            'c7i-flex.xlarge' => self::$known['c7i-flex.xlarge'] ??= new self('c7i-flex.xlarge'),
            'c7i-flex.2xlarge' => self::$known['c7i-flex.2xlarge'] ??= new self('c7i-flex.2xlarge'),
            'c7i-flex.4xlarge' => self::$known['c7i-flex.4xlarge'] ??= new self('c7i-flex.4xlarge'),
            'c7i-flex.8xlarge' => self::$known['c7i-flex.8xlarge'] ??= new self('c7i-flex.8xlarge'),
            'u7i-12tb.224xlarge' => self::$known['u7i-12tb.224xlarge'] ??= new self('u7i-12tb.224xlarge'),
            'u7in-16tb.224xlarge' => self::$known['u7in-16tb.224xlarge'] ??= new self('u7in-16tb.224xlarge'),
            'u7in-24tb.224xlarge' => self::$known['u7in-24tb.224xlarge'] ??= new self('u7in-24tb.224xlarge'),
            'u7in-32tb.224xlarge' => self::$known['u7in-32tb.224xlarge'] ??= new self('u7in-32tb.224xlarge'),
            'u7ib-12tb.224xlarge' => self::$known['u7ib-12tb.224xlarge'] ??= new self('u7ib-12tb.224xlarge'),
            'c7gn.metal' => self::$known['c7gn.metal'] ??= new self('c7gn.metal'),
            'r8g.medium' => self::$known['r8g.medium'] ??= new self('r8g.medium'),
            'r8g.large' => self::$known['r8g.large'] ??= new self('r8g.large'),
            'r8g.xlarge' => self::$known['r8g.xlarge'] ??= new self('r8g.xlarge'),
            'r8g.2xlarge' => self::$known['r8g.2xlarge'] ??= new self('r8g.2xlarge'),
            'r8g.4xlarge' => self::$known['r8g.4xlarge'] ??= new self('r8g.4xlarge'),
            'r8g.8xlarge' => self::$known['r8g.8xlarge'] ??= new self('r8g.8xlarge'),
            'r8g.12xlarge' => self::$known['r8g.12xlarge'] ??= new self('r8g.12xlarge'),
            'r8g.16xlarge' => self::$known['r8g.16xlarge'] ??= new self('r8g.16xlarge'),
            'r8g.24xlarge' => self::$known['r8g.24xlarge'] ??= new self('r8g.24xlarge'),
            'r8g.48xlarge' => self::$known['r8g.48xlarge'] ??= new self('r8g.48xlarge'),
            'r8g.metal-24xl' => self::$known['r8g.metal-24xl'] ??= new self('r8g.metal-24xl'),
            'r8g.metal-48xl' => self::$known['r8g.metal-48xl'] ??= new self('r8g.metal-48xl'),
            'mac2-m1ultra.metal' => self::$known['mac2-m1ultra.metal'] ??= new self('mac2-m1ultra.metal'),
            'g6e.xlarge' => self::$known['g6e.xlarge'] ??= new self('g6e.xlarge'),
            'g6e.2xlarge' => self::$known['g6e.2xlarge'] ??= new self('g6e.2xlarge'),
            'g6e.4xlarge' => self::$known['g6e.4xlarge'] ??= new self('g6e.4xlarge'),
            'g6e.8xlarge' => self::$known['g6e.8xlarge'] ??= new self('g6e.8xlarge'),
            'g6e.12xlarge' => self::$known['g6e.12xlarge'] ??= new self('g6e.12xlarge'),
            'g6e.16xlarge' => self::$known['g6e.16xlarge'] ??= new self('g6e.16xlarge'),
            'g6e.24xlarge' => self::$known['g6e.24xlarge'] ??= new self('g6e.24xlarge'),
            'g6e.48xlarge' => self::$known['g6e.48xlarge'] ??= new self('g6e.48xlarge'),
            'c8g.medium' => self::$known['c8g.medium'] ??= new self('c8g.medium'),
            'c8g.large' => self::$known['c8g.large'] ??= new self('c8g.large'),
            'c8g.xlarge' => self::$known['c8g.xlarge'] ??= new self('c8g.xlarge'),
            'c8g.2xlarge' => self::$known['c8g.2xlarge'] ??= new self('c8g.2xlarge'),
            'c8g.4xlarge' => self::$known['c8g.4xlarge'] ??= new self('c8g.4xlarge'),
            'c8g.8xlarge' => self::$known['c8g.8xlarge'] ??= new self('c8g.8xlarge'),
            'c8g.12xlarge' => self::$known['c8g.12xlarge'] ??= new self('c8g.12xlarge'),
            'c8g.16xlarge' => self::$known['c8g.16xlarge'] ??= new self('c8g.16xlarge'),
            'c8g.24xlarge' => self::$known['c8g.24xlarge'] ??= new self('c8g.24xlarge'),
            'c8g.48xlarge' => self::$known['c8g.48xlarge'] ??= new self('c8g.48xlarge'),
            'c8g.metal-24xl' => self::$known['c8g.metal-24xl'] ??= new self('c8g.metal-24xl'),
            'c8g.metal-48xl' => self::$known['c8g.metal-48xl'] ??= new self('c8g.metal-48xl'),
            'm8g.medium' => self::$known['m8g.medium'] ??= new self('m8g.medium'),
            'm8g.large' => self::$known['m8g.large'] ??= new self('m8g.large'),
            'm8g.xlarge' => self::$known['m8g.xlarge'] ??= new self('m8g.xlarge'),
            'm8g.2xlarge' => self::$known['m8g.2xlarge'] ??= new self('m8g.2xlarge'),
            'm8g.4xlarge' => self::$known['m8g.4xlarge'] ??= new self('m8g.4xlarge'),
            'm8g.8xlarge' => self::$known['m8g.8xlarge'] ??= new self('m8g.8xlarge'),
            'm8g.12xlarge' => self::$known['m8g.12xlarge'] ??= new self('m8g.12xlarge'),
            'm8g.16xlarge' => self::$known['m8g.16xlarge'] ??= new self('m8g.16xlarge'),
            'm8g.24xlarge' => self::$known['m8g.24xlarge'] ??= new self('m8g.24xlarge'),
            'm8g.48xlarge' => self::$known['m8g.48xlarge'] ??= new self('m8g.48xlarge'),
            'm8g.metal-24xl' => self::$known['m8g.metal-24xl'] ??= new self('m8g.metal-24xl'),
            'm8g.metal-48xl' => self::$known['m8g.metal-48xl'] ??= new self('m8g.metal-48xl'),
            'x8g.medium' => self::$known['x8g.medium'] ??= new self('x8g.medium'),
            'x8g.large' => self::$known['x8g.large'] ??= new self('x8g.large'),
            'x8g.xlarge' => self::$known['x8g.xlarge'] ??= new self('x8g.xlarge'),
            'x8g.2xlarge' => self::$known['x8g.2xlarge'] ??= new self('x8g.2xlarge'),
            'x8g.4xlarge' => self::$known['x8g.4xlarge'] ??= new self('x8g.4xlarge'),
            'x8g.8xlarge' => self::$known['x8g.8xlarge'] ??= new self('x8g.8xlarge'),
            'x8g.12xlarge' => self::$known['x8g.12xlarge'] ??= new self('x8g.12xlarge'),
            'x8g.16xlarge' => self::$known['x8g.16xlarge'] ??= new self('x8g.16xlarge'),
            'x8g.24xlarge' => self::$known['x8g.24xlarge'] ??= new self('x8g.24xlarge'),
            'x8g.48xlarge' => self::$known['x8g.48xlarge'] ??= new self('x8g.48xlarge'),
            'x8g.metal-24xl' => self::$known['x8g.metal-24xl'] ??= new self('x8g.metal-24xl'),
            'x8g.metal-48xl' => self::$known['x8g.metal-48xl'] ??= new self('x8g.metal-48xl'),
            'i7ie.large' => self::$known['i7ie.large'] ??= new self('i7ie.large'),
            'i7ie.xlarge' => self::$known['i7ie.xlarge'] ??= new self('i7ie.xlarge'),
            'i7ie.2xlarge' => self::$known['i7ie.2xlarge'] ??= new self('i7ie.2xlarge'),
            'i7ie.3xlarge' => self::$known['i7ie.3xlarge'] ??= new self('i7ie.3xlarge'),
            'i7ie.6xlarge' => self::$known['i7ie.6xlarge'] ??= new self('i7ie.6xlarge'),
            'i7ie.12xlarge' => self::$known['i7ie.12xlarge'] ??= new self('i7ie.12xlarge'),
            'i7ie.18xlarge' => self::$known['i7ie.18xlarge'] ??= new self('i7ie.18xlarge'),
            'i7ie.24xlarge' => self::$known['i7ie.24xlarge'] ??= new self('i7ie.24xlarge'),
            'i7ie.48xlarge' => self::$known['i7ie.48xlarge'] ??= new self('i7ie.48xlarge'),
            'i8g.large' => self::$known['i8g.large'] ??= new self('i8g.large'),
            'i8g.xlarge' => self::$known['i8g.xlarge'] ??= new self('i8g.xlarge'),
            'i8g.2xlarge' => self::$known['i8g.2xlarge'] ??= new self('i8g.2xlarge'),
            'i8g.4xlarge' => self::$known['i8g.4xlarge'] ??= new self('i8g.4xlarge'),
            'i8g.8xlarge' => self::$known['i8g.8xlarge'] ??= new self('i8g.8xlarge'),
            'i8g.12xlarge' => self::$known['i8g.12xlarge'] ??= new self('i8g.12xlarge'),
            'i8g.16xlarge' => self::$known['i8g.16xlarge'] ??= new self('i8g.16xlarge'),
            'i8g.24xlarge' => self::$known['i8g.24xlarge'] ??= new self('i8g.24xlarge'),
            'i8g.metal-24xl' => self::$known['i8g.metal-24xl'] ??= new self('i8g.metal-24xl'),
            'u7i-6tb.112xlarge' => self::$known['u7i-6tb.112xlarge'] ??= new self('u7i-6tb.112xlarge'),
            'u7i-8tb.112xlarge' => self::$known['u7i-8tb.112xlarge'] ??= new self('u7i-8tb.112xlarge'),
            'u7inh-32tb.480xlarge' => self::$known['u7inh-32tb.480xlarge'] ??= new self('u7inh-32tb.480xlarge'),
            'p5e.48xlarge' => self::$known['p5e.48xlarge'] ??= new self('p5e.48xlarge'),
            'p5en.48xlarge' => self::$known['p5en.48xlarge'] ??= new self('p5en.48xlarge'),
            'f2.12xlarge' => self::$known['f2.12xlarge'] ??= new self('f2.12xlarge'),
            'f2.48xlarge' => self::$known['f2.48xlarge'] ??= new self('f2.48xlarge'),
            'trn2.48xlarge' => self::$known['trn2.48xlarge'] ??= new self('trn2.48xlarge'),
            'c7i-flex.12xlarge' => self::$known['c7i-flex.12xlarge'] ??= new self('c7i-flex.12xlarge'),
            'c7i-flex.16xlarge' => self::$known['c7i-flex.16xlarge'] ??= new self('c7i-flex.16xlarge'),
            'm7i-flex.12xlarge' => self::$known['m7i-flex.12xlarge'] ??= new self('m7i-flex.12xlarge'),
            'm7i-flex.16xlarge' => self::$known['m7i-flex.16xlarge'] ??= new self('m7i-flex.16xlarge'),
            'i7ie.metal-24xl' => self::$known['i7ie.metal-24xl'] ??= new self('i7ie.metal-24xl'),
            'i7ie.metal-48xl' => self::$known['i7ie.metal-48xl'] ??= new self('i7ie.metal-48xl'),
            'i8g.48xlarge' => self::$known['i8g.48xlarge'] ??= new self('i8g.48xlarge'),
            'c8gd.medium' => self::$known['c8gd.medium'] ??= new self('c8gd.medium'),
            'c8gd.large' => self::$known['c8gd.large'] ??= new self('c8gd.large'),
            'c8gd.xlarge' => self::$known['c8gd.xlarge'] ??= new self('c8gd.xlarge'),
            'c8gd.2xlarge' => self::$known['c8gd.2xlarge'] ??= new self('c8gd.2xlarge'),
            'c8gd.4xlarge' => self::$known['c8gd.4xlarge'] ??= new self('c8gd.4xlarge'),
            'c8gd.8xlarge' => self::$known['c8gd.8xlarge'] ??= new self('c8gd.8xlarge'),
            'c8gd.12xlarge' => self::$known['c8gd.12xlarge'] ??= new self('c8gd.12xlarge'),
            'c8gd.16xlarge' => self::$known['c8gd.16xlarge'] ??= new self('c8gd.16xlarge'),
            'c8gd.24xlarge' => self::$known['c8gd.24xlarge'] ??= new self('c8gd.24xlarge'),
            'c8gd.48xlarge' => self::$known['c8gd.48xlarge'] ??= new self('c8gd.48xlarge'),
            'c8gd.metal-24xl' => self::$known['c8gd.metal-24xl'] ??= new self('c8gd.metal-24xl'),
            'c8gd.metal-48xl' => self::$known['c8gd.metal-48xl'] ??= new self('c8gd.metal-48xl'),
            'i7i.large' => self::$known['i7i.large'] ??= new self('i7i.large'),
            'i7i.xlarge' => self::$known['i7i.xlarge'] ??= new self('i7i.xlarge'),
            'i7i.2xlarge' => self::$known['i7i.2xlarge'] ??= new self('i7i.2xlarge'),
            'i7i.4xlarge' => self::$known['i7i.4xlarge'] ??= new self('i7i.4xlarge'),
            'i7i.8xlarge' => self::$known['i7i.8xlarge'] ??= new self('i7i.8xlarge'),
            'i7i.12xlarge' => self::$known['i7i.12xlarge'] ??= new self('i7i.12xlarge'),
            'i7i.16xlarge' => self::$known['i7i.16xlarge'] ??= new self('i7i.16xlarge'),
            'i7i.24xlarge' => self::$known['i7i.24xlarge'] ??= new self('i7i.24xlarge'),
            'i7i.48xlarge' => self::$known['i7i.48xlarge'] ??= new self('i7i.48xlarge'),
            'i7i.metal-24xl' => self::$known['i7i.metal-24xl'] ??= new self('i7i.metal-24xl'),
            'i7i.metal-48xl' => self::$known['i7i.metal-48xl'] ??= new self('i7i.metal-48xl'),
            'p6-b200.48xlarge' => self::$known['p6-b200.48xlarge'] ??= new self('p6-b200.48xlarge'),
            'm8gd.medium' => self::$known['m8gd.medium'] ??= new self('m8gd.medium'),
            'm8gd.large' => self::$known['m8gd.large'] ??= new self('m8gd.large'),
            'm8gd.xlarge' => self::$known['m8gd.xlarge'] ??= new self('m8gd.xlarge'),
            'm8gd.2xlarge' => self::$known['m8gd.2xlarge'] ??= new self('m8gd.2xlarge'),
            'm8gd.4xlarge' => self::$known['m8gd.4xlarge'] ??= new self('m8gd.4xlarge'),
            'm8gd.8xlarge' => self::$known['m8gd.8xlarge'] ??= new self('m8gd.8xlarge'),
            'm8gd.12xlarge' => self::$known['m8gd.12xlarge'] ??= new self('m8gd.12xlarge'),
            'm8gd.16xlarge' => self::$known['m8gd.16xlarge'] ??= new self('m8gd.16xlarge'),
            'm8gd.24xlarge' => self::$known['m8gd.24xlarge'] ??= new self('m8gd.24xlarge'),
            'm8gd.48xlarge' => self::$known['m8gd.48xlarge'] ??= new self('m8gd.48xlarge'),
            'm8gd.metal-24xl' => self::$known['m8gd.metal-24xl'] ??= new self('m8gd.metal-24xl'),
            'm8gd.metal-48xl' => self::$known['m8gd.metal-48xl'] ??= new self('m8gd.metal-48xl'),
            'r8gd.medium' => self::$known['r8gd.medium'] ??= new self('r8gd.medium'),
            'r8gd.large' => self::$known['r8gd.large'] ??= new self('r8gd.large'),
            'r8gd.xlarge' => self::$known['r8gd.xlarge'] ??= new self('r8gd.xlarge'),
            'r8gd.2xlarge' => self::$known['r8gd.2xlarge'] ??= new self('r8gd.2xlarge'),
            'r8gd.4xlarge' => self::$known['r8gd.4xlarge'] ??= new self('r8gd.4xlarge'),
            'r8gd.8xlarge' => self::$known['r8gd.8xlarge'] ??= new self('r8gd.8xlarge'),
            'r8gd.12xlarge' => self::$known['r8gd.12xlarge'] ??= new self('r8gd.12xlarge'),
            'r8gd.16xlarge' => self::$known['r8gd.16xlarge'] ??= new self('r8gd.16xlarge'),
            'r8gd.24xlarge' => self::$known['r8gd.24xlarge'] ??= new self('r8gd.24xlarge'),
            'r8gd.48xlarge' => self::$known['r8gd.48xlarge'] ??= new self('r8gd.48xlarge'),
            'r8gd.metal-24xl' => self::$known['r8gd.metal-24xl'] ??= new self('r8gd.metal-24xl'),
            'r8gd.metal-48xl' => self::$known['r8gd.metal-48xl'] ??= new self('r8gd.metal-48xl'),
            'c8gn.medium' => self::$known['c8gn.medium'] ??= new self('c8gn.medium'),
            'c8gn.large' => self::$known['c8gn.large'] ??= new self('c8gn.large'),
            'c8gn.xlarge' => self::$known['c8gn.xlarge'] ??= new self('c8gn.xlarge'),
            'c8gn.2xlarge' => self::$known['c8gn.2xlarge'] ??= new self('c8gn.2xlarge'),
            'c8gn.4xlarge' => self::$known['c8gn.4xlarge'] ??= new self('c8gn.4xlarge'),
            'c8gn.8xlarge' => self::$known['c8gn.8xlarge'] ??= new self('c8gn.8xlarge'),
            'c8gn.12xlarge' => self::$known['c8gn.12xlarge'] ??= new self('c8gn.12xlarge'),
            'c8gn.16xlarge' => self::$known['c8gn.16xlarge'] ??= new self('c8gn.16xlarge'),
            'c8gn.24xlarge' => self::$known['c8gn.24xlarge'] ??= new self('c8gn.24xlarge'),
            'c8gn.48xlarge' => self::$known['c8gn.48xlarge'] ??= new self('c8gn.48xlarge'),
            'c8gn.metal-24xl' => self::$known['c8gn.metal-24xl'] ??= new self('c8gn.metal-24xl'),
            'c8gn.metal-48xl' => self::$known['c8gn.metal-48xl'] ??= new self('c8gn.metal-48xl'),
            'f2.6xlarge' => self::$known['f2.6xlarge'] ??= new self('f2.6xlarge'),
            'p6e-gb200.36xlarge' => self::$known['p6e-gb200.36xlarge'] ??= new self('p6e-gb200.36xlarge'),
            'g6f.large' => self::$known['g6f.large'] ??= new self('g6f.large'),
            'g6f.xlarge' => self::$known['g6f.xlarge'] ??= new self('g6f.xlarge'),
            'g6f.2xlarge' => self::$known['g6f.2xlarge'] ??= new self('g6f.2xlarge'),
            'g6f.4xlarge' => self::$known['g6f.4xlarge'] ??= new self('g6f.4xlarge'),
            'gr6f.4xlarge' => self::$known['gr6f.4xlarge'] ??= new self('gr6f.4xlarge'),
            'p5.4xlarge' => self::$known['p5.4xlarge'] ??= new self('p5.4xlarge'),
            'r8i.large' => self::$known['r8i.large'] ??= new self('r8i.large'),
            'r8i.xlarge' => self::$known['r8i.xlarge'] ??= new self('r8i.xlarge'),
            'r8i.2xlarge' => self::$known['r8i.2xlarge'] ??= new self('r8i.2xlarge'),
            'r8i.4xlarge' => self::$known['r8i.4xlarge'] ??= new self('r8i.4xlarge'),
            'r8i.8xlarge' => self::$known['r8i.8xlarge'] ??= new self('r8i.8xlarge'),
            'r8i.12xlarge' => self::$known['r8i.12xlarge'] ??= new self('r8i.12xlarge'),
            'r8i.16xlarge' => self::$known['r8i.16xlarge'] ??= new self('r8i.16xlarge'),
            'r8i.24xlarge' => self::$known['r8i.24xlarge'] ??= new self('r8i.24xlarge'),
            'r8i.32xlarge' => self::$known['r8i.32xlarge'] ??= new self('r8i.32xlarge'),
            'r8i.48xlarge' => self::$known['r8i.48xlarge'] ??= new self('r8i.48xlarge'),
            'r8i.96xlarge' => self::$known['r8i.96xlarge'] ??= new self('r8i.96xlarge'),
            'r8i.metal-48xl' => self::$known['r8i.metal-48xl'] ??= new self('r8i.metal-48xl'),
            'r8i.metal-96xl' => self::$known['r8i.metal-96xl'] ??= new self('r8i.metal-96xl'),
            'r8i-flex.large' => self::$known['r8i-flex.large'] ??= new self('r8i-flex.large'),
            'r8i-flex.xlarge' => self::$known['r8i-flex.xlarge'] ??= new self('r8i-flex.xlarge'),
            'r8i-flex.2xlarge' => self::$known['r8i-flex.2xlarge'] ??= new self('r8i-flex.2xlarge'),
            'r8i-flex.4xlarge' => self::$known['r8i-flex.4xlarge'] ??= new self('r8i-flex.4xlarge'),
            'r8i-flex.8xlarge' => self::$known['r8i-flex.8xlarge'] ??= new self('r8i-flex.8xlarge'),
            'r8i-flex.12xlarge' => self::$known['r8i-flex.12xlarge'] ??= new self('r8i-flex.12xlarge'),
            'r8i-flex.16xlarge' => self::$known['r8i-flex.16xlarge'] ??= new self('r8i-flex.16xlarge'),
            'm8i.large' => self::$known['m8i.large'] ??= new self('m8i.large'),
            'm8i.xlarge' => self::$known['m8i.xlarge'] ??= new self('m8i.xlarge'),
            'm8i.2xlarge' => self::$known['m8i.2xlarge'] ??= new self('m8i.2xlarge'),
            'm8i.4xlarge' => self::$known['m8i.4xlarge'] ??= new self('m8i.4xlarge'),
            'm8i.8xlarge' => self::$known['m8i.8xlarge'] ??= new self('m8i.8xlarge'),
            'm8i.12xlarge' => self::$known['m8i.12xlarge'] ??= new self('m8i.12xlarge'),
            'm8i.16xlarge' => self::$known['m8i.16xlarge'] ??= new self('m8i.16xlarge'),
            'm8i.24xlarge' => self::$known['m8i.24xlarge'] ??= new self('m8i.24xlarge'),
            'm8i.32xlarge' => self::$known['m8i.32xlarge'] ??= new self('m8i.32xlarge'),
            'm8i.48xlarge' => self::$known['m8i.48xlarge'] ??= new self('m8i.48xlarge'),
            'm8i.96xlarge' => self::$known['m8i.96xlarge'] ??= new self('m8i.96xlarge'),
            'm8i.metal-48xl' => self::$known['m8i.metal-48xl'] ??= new self('m8i.metal-48xl'),
            'm8i.metal-96xl' => self::$known['m8i.metal-96xl'] ??= new self('m8i.metal-96xl'),
            'm8i-flex.large' => self::$known['m8i-flex.large'] ??= new self('m8i-flex.large'),
            'm8i-flex.xlarge' => self::$known['m8i-flex.xlarge'] ??= new self('m8i-flex.xlarge'),
            'm8i-flex.2xlarge' => self::$known['m8i-flex.2xlarge'] ??= new self('m8i-flex.2xlarge'),
            'm8i-flex.4xlarge' => self::$known['m8i-flex.4xlarge'] ??= new self('m8i-flex.4xlarge'),
            'm8i-flex.8xlarge' => self::$known['m8i-flex.8xlarge'] ??= new self('m8i-flex.8xlarge'),
            'm8i-flex.12xlarge' => self::$known['m8i-flex.12xlarge'] ??= new self('m8i-flex.12xlarge'),
            'm8i-flex.16xlarge' => self::$known['m8i-flex.16xlarge'] ??= new self('m8i-flex.16xlarge'),
            'i8ge.large' => self::$known['i8ge.large'] ??= new self('i8ge.large'),
            'i8ge.xlarge' => self::$known['i8ge.xlarge'] ??= new self('i8ge.xlarge'),
            'i8ge.2xlarge' => self::$known['i8ge.2xlarge'] ??= new self('i8ge.2xlarge'),
            'i8ge.3xlarge' => self::$known['i8ge.3xlarge'] ??= new self('i8ge.3xlarge'),
            'i8ge.6xlarge' => self::$known['i8ge.6xlarge'] ??= new self('i8ge.6xlarge'),
            'i8ge.12xlarge' => self::$known['i8ge.12xlarge'] ??= new self('i8ge.12xlarge'),
            'i8ge.18xlarge' => self::$known['i8ge.18xlarge'] ??= new self('i8ge.18xlarge'),
            'i8ge.24xlarge' => self::$known['i8ge.24xlarge'] ??= new self('i8ge.24xlarge'),
            'i8ge.48xlarge' => self::$known['i8ge.48xlarge'] ??= new self('i8ge.48xlarge'),
            'i8ge.metal-24xl' => self::$known['i8ge.metal-24xl'] ??= new self('i8ge.metal-24xl'),
            'i8ge.metal-48xl' => self::$known['i8ge.metal-48xl'] ??= new self('i8ge.metal-48xl'),
            'mac-m4.metal' => self::$known['mac-m4.metal'] ??= new self('mac-m4.metal'),
            'mac-m4pro.metal' => self::$known['mac-m4pro.metal'] ??= new self('mac-m4pro.metal'),
            'r8gn.medium' => self::$known['r8gn.medium'] ??= new self('r8gn.medium'),
            'r8gn.large' => self::$known['r8gn.large'] ??= new self('r8gn.large'),
            'r8gn.xlarge' => self::$known['r8gn.xlarge'] ??= new self('r8gn.xlarge'),
            'r8gn.2xlarge' => self::$known['r8gn.2xlarge'] ??= new self('r8gn.2xlarge'),
            'r8gn.4xlarge' => self::$known['r8gn.4xlarge'] ??= new self('r8gn.4xlarge'),
            'r8gn.8xlarge' => self::$known['r8gn.8xlarge'] ??= new self('r8gn.8xlarge'),
            'r8gn.12xlarge' => self::$known['r8gn.12xlarge'] ??= new self('r8gn.12xlarge'),
            'r8gn.16xlarge' => self::$known['r8gn.16xlarge'] ??= new self('r8gn.16xlarge'),
            'r8gn.24xlarge' => self::$known['r8gn.24xlarge'] ??= new self('r8gn.24xlarge'),
            'r8gn.48xlarge' => self::$known['r8gn.48xlarge'] ??= new self('r8gn.48xlarge'),
            'r8gn.metal-24xl' => self::$known['r8gn.metal-24xl'] ??= new self('r8gn.metal-24xl'),
            'r8gn.metal-48xl' => self::$known['r8gn.metal-48xl'] ??= new self('r8gn.metal-48xl'),
            'c8i.large' => self::$known['c8i.large'] ??= new self('c8i.large'),
            'c8i.xlarge' => self::$known['c8i.xlarge'] ??= new self('c8i.xlarge'),
            'c8i.2xlarge' => self::$known['c8i.2xlarge'] ??= new self('c8i.2xlarge'),
            'c8i.4xlarge' => self::$known['c8i.4xlarge'] ??= new self('c8i.4xlarge'),
            'c8i.8xlarge' => self::$known['c8i.8xlarge'] ??= new self('c8i.8xlarge'),
            'c8i.12xlarge' => self::$known['c8i.12xlarge'] ??= new self('c8i.12xlarge'),
            'c8i.16xlarge' => self::$known['c8i.16xlarge'] ??= new self('c8i.16xlarge'),
            'c8i.24xlarge' => self::$known['c8i.24xlarge'] ??= new self('c8i.24xlarge'),
            'c8i.32xlarge' => self::$known['c8i.32xlarge'] ??= new self('c8i.32xlarge'),
            'c8i.48xlarge' => self::$known['c8i.48xlarge'] ??= new self('c8i.48xlarge'),
            'c8i.96xlarge' => self::$known['c8i.96xlarge'] ??= new self('c8i.96xlarge'),
            'c8i.metal-48xl' => self::$known['c8i.metal-48xl'] ??= new self('c8i.metal-48xl'),
            'c8i.metal-96xl' => self::$known['c8i.metal-96xl'] ??= new self('c8i.metal-96xl'),
            'c8i-flex.large' => self::$known['c8i-flex.large'] ??= new self('c8i-flex.large'),
            'c8i-flex.xlarge' => self::$known['c8i-flex.xlarge'] ??= new self('c8i-flex.xlarge'),
            'c8i-flex.2xlarge' => self::$known['c8i-flex.2xlarge'] ??= new self('c8i-flex.2xlarge'),
            'c8i-flex.4xlarge' => self::$known['c8i-flex.4xlarge'] ??= new self('c8i-flex.4xlarge'),
            'c8i-flex.8xlarge' => self::$known['c8i-flex.8xlarge'] ??= new self('c8i-flex.8xlarge'),
            'c8i-flex.12xlarge' => self::$known['c8i-flex.12xlarge'] ??= new self('c8i-flex.12xlarge'),
            'c8i-flex.16xlarge' => self::$known['c8i-flex.16xlarge'] ??= new self('c8i-flex.16xlarge'),
            'r8gb.medium' => self::$known['r8gb.medium'] ??= new self('r8gb.medium'),
            'r8gb.large' => self::$known['r8gb.large'] ??= new self('r8gb.large'),
            'r8gb.xlarge' => self::$known['r8gb.xlarge'] ??= new self('r8gb.xlarge'),
            'r8gb.2xlarge' => self::$known['r8gb.2xlarge'] ??= new self('r8gb.2xlarge'),
            'r8gb.4xlarge' => self::$known['r8gb.4xlarge'] ??= new self('r8gb.4xlarge'),
            'r8gb.8xlarge' => self::$known['r8gb.8xlarge'] ??= new self('r8gb.8xlarge'),
            'r8gb.12xlarge' => self::$known['r8gb.12xlarge'] ??= new self('r8gb.12xlarge'),
            'r8gb.16xlarge' => self::$known['r8gb.16xlarge'] ??= new self('r8gb.16xlarge'),
            'r8gb.24xlarge' => self::$known['r8gb.24xlarge'] ??= new self('r8gb.24xlarge'),
            'r8gb.metal-24xl' => self::$known['r8gb.metal-24xl'] ??= new self('r8gb.metal-24xl'),
            'm8a.medium' => self::$known['m8a.medium'] ??= new self('m8a.medium'),
            'm8a.large' => self::$known['m8a.large'] ??= new self('m8a.large'),
            'm8a.xlarge' => self::$known['m8a.xlarge'] ??= new self('m8a.xlarge'),
            'm8a.2xlarge' => self::$known['m8a.2xlarge'] ??= new self('m8a.2xlarge'),
            'm8a.4xlarge' => self::$known['m8a.4xlarge'] ??= new self('m8a.4xlarge'),
            'm8a.8xlarge' => self::$known['m8a.8xlarge'] ??= new self('m8a.8xlarge'),
            'm8a.12xlarge' => self::$known['m8a.12xlarge'] ??= new self('m8a.12xlarge'),
            'm8a.16xlarge' => self::$known['m8a.16xlarge'] ??= new self('m8a.16xlarge'),
            'm8a.24xlarge' => self::$known['m8a.24xlarge'] ??= new self('m8a.24xlarge'),
            'm8a.48xlarge' => self::$known['m8a.48xlarge'] ??= new self('m8a.48xlarge'),
            'm8a.metal-24xl' => self::$known['m8a.metal-24xl'] ??= new self('m8a.metal-24xl'),
            'm8a.metal-48xl' => self::$known['m8a.metal-48xl'] ??= new self('m8a.metal-48xl'),
            'trn2.3xlarge' => self::$known['trn2.3xlarge'] ??= new self('trn2.3xlarge'),
            'r8a.medium' => self::$known['r8a.medium'] ??= new self('r8a.medium'),
            'r8a.large' => self::$known['r8a.large'] ??= new self('r8a.large'),
            'r8a.xlarge' => self::$known['r8a.xlarge'] ??= new self('r8a.xlarge'),
            'r8a.2xlarge' => self::$known['r8a.2xlarge'] ??= new self('r8a.2xlarge'),
            'r8a.4xlarge' => self::$known['r8a.4xlarge'] ??= new self('r8a.4xlarge'),
            'r8a.8xlarge' => self::$known['r8a.8xlarge'] ??= new self('r8a.8xlarge'),
            'r8a.12xlarge' => self::$known['r8a.12xlarge'] ??= new self('r8a.12xlarge'),
            'r8a.16xlarge' => self::$known['r8a.16xlarge'] ??= new self('r8a.16xlarge'),
            'r8a.24xlarge' => self::$known['r8a.24xlarge'] ??= new self('r8a.24xlarge'),
            'r8a.48xlarge' => self::$known['r8a.48xlarge'] ??= new self('r8a.48xlarge'),
            'r8a.metal-24xl' => self::$known['r8a.metal-24xl'] ??= new self('r8a.metal-24xl'),
            'r8a.metal-48xl' => self::$known['r8a.metal-48xl'] ??= new self('r8a.metal-48xl'),
            'p6-b300.48xlarge' => self::$known['p6-b300.48xlarge'] ??= new self('p6-b300.48xlarge'),
            'c8a.medium' => self::$known['c8a.medium'] ??= new self('c8a.medium'),
            'c8a.large' => self::$known['c8a.large'] ??= new self('c8a.large'),
            'c8a.xlarge' => self::$known['c8a.xlarge'] ??= new self('c8a.xlarge'),
            'c8a.2xlarge' => self::$known['c8a.2xlarge'] ??= new self('c8a.2xlarge'),
            'c8a.4xlarge' => self::$known['c8a.4xlarge'] ??= new self('c8a.4xlarge'),
            'c8a.8xlarge' => self::$known['c8a.8xlarge'] ??= new self('c8a.8xlarge'),
            'c8a.12xlarge' => self::$known['c8a.12xlarge'] ??= new self('c8a.12xlarge'),
            'c8a.16xlarge' => self::$known['c8a.16xlarge'] ??= new self('c8a.16xlarge'),
            'c8a.24xlarge' => self::$known['c8a.24xlarge'] ??= new self('c8a.24xlarge'),
            'c8a.48xlarge' => self::$known['c8a.48xlarge'] ??= new self('c8a.48xlarge'),
            'c8a.metal-24xl' => self::$known['c8a.metal-24xl'] ??= new self('c8a.metal-24xl'),
            'c8a.metal-48xl' => self::$known['c8a.metal-48xl'] ??= new self('c8a.metal-48xl'),
            'c8gb.12xlarge' => self::$known['c8gb.12xlarge'] ??= new self('c8gb.12xlarge'),
            'c8gb.16xlarge' => self::$known['c8gb.16xlarge'] ??= new self('c8gb.16xlarge'),
            'c8gb.24xlarge' => self::$known['c8gb.24xlarge'] ??= new self('c8gb.24xlarge'),
            'c8gb.2xlarge' => self::$known['c8gb.2xlarge'] ??= new self('c8gb.2xlarge'),
            'c8gb.4xlarge' => self::$known['c8gb.4xlarge'] ??= new self('c8gb.4xlarge'),
            'c8gb.8xlarge' => self::$known['c8gb.8xlarge'] ??= new self('c8gb.8xlarge'),
            'c8gb.large' => self::$known['c8gb.large'] ??= new self('c8gb.large'),
            'c8gb.medium' => self::$known['c8gb.medium'] ??= new self('c8gb.medium'),
            'c8gb.metal-24xl' => self::$known['c8gb.metal-24xl'] ??= new self('c8gb.metal-24xl'),
            'c8gb.xlarge' => self::$known['c8gb.xlarge'] ??= new self('c8gb.xlarge'),
            'c8gb.48xlarge' => self::$known['c8gb.48xlarge'] ??= new self('c8gb.48xlarge'),
            'c8gb.metal-48xl' => self::$known['c8gb.metal-48xl'] ??= new self('c8gb.metal-48xl'),
            'm8gb.12xlarge' => self::$known['m8gb.12xlarge'] ??= new self('m8gb.12xlarge'),
            'm8gb.16xlarge' => self::$known['m8gb.16xlarge'] ??= new self('m8gb.16xlarge'),
            'm8gb.24xlarge' => self::$known['m8gb.24xlarge'] ??= new self('m8gb.24xlarge'),
            'm8gb.2xlarge' => self::$known['m8gb.2xlarge'] ??= new self('m8gb.2xlarge'),
            'm8gb.4xlarge' => self::$known['m8gb.4xlarge'] ??= new self('m8gb.4xlarge'),
            'm8gb.8xlarge' => self::$known['m8gb.8xlarge'] ??= new self('m8gb.8xlarge'),
            'm8gb.large' => self::$known['m8gb.large'] ??= new self('m8gb.large'),
            'm8gb.medium' => self::$known['m8gb.medium'] ??= new self('m8gb.medium'),
            'm8gb.xlarge' => self::$known['m8gb.xlarge'] ??= new self('m8gb.xlarge'),
            'm8gb.48xlarge' => self::$known['m8gb.48xlarge'] ??= new self('m8gb.48xlarge'),
            'm8gb.metal-24xl' => self::$known['m8gb.metal-24xl'] ??= new self('m8gb.metal-24xl'),
            'm8gb.metal-48xl' => self::$known['m8gb.metal-48xl'] ??= new self('m8gb.metal-48xl'),
            'm8gn.12xlarge' => self::$known['m8gn.12xlarge'] ??= new self('m8gn.12xlarge'),
            'm8gn.16xlarge' => self::$known['m8gn.16xlarge'] ??= new self('m8gn.16xlarge'),
            'm8gn.24xlarge' => self::$known['m8gn.24xlarge'] ??= new self('m8gn.24xlarge'),
            'm8gn.2xlarge' => self::$known['m8gn.2xlarge'] ??= new self('m8gn.2xlarge'),
            'm8gn.48xlarge' => self::$known['m8gn.48xlarge'] ??= new self('m8gn.48xlarge'),
            'm8gn.4xlarge' => self::$known['m8gn.4xlarge'] ??= new self('m8gn.4xlarge'),
            'm8gn.8xlarge' => self::$known['m8gn.8xlarge'] ??= new self('m8gn.8xlarge'),
            'm8gn.large' => self::$known['m8gn.large'] ??= new self('m8gn.large'),
            'm8gn.medium' => self::$known['m8gn.medium'] ??= new self('m8gn.medium'),
            'm8gn.xlarge' => self::$known['m8gn.xlarge'] ??= new self('m8gn.xlarge'),
            'm8gn.metal-24xl' => self::$known['m8gn.metal-24xl'] ??= new self('m8gn.metal-24xl'),
            'm8gn.metal-48xl' => self::$known['m8gn.metal-48xl'] ??= new self('m8gn.metal-48xl'),
            'x8aedz.12xlarge' => self::$known['x8aedz.12xlarge'] ??= new self('x8aedz.12xlarge'),
            'x8aedz.24xlarge' => self::$known['x8aedz.24xlarge'] ??= new self('x8aedz.24xlarge'),
            'x8aedz.3xlarge' => self::$known['x8aedz.3xlarge'] ??= new self('x8aedz.3xlarge'),
            'x8aedz.6xlarge' => self::$known['x8aedz.6xlarge'] ??= new self('x8aedz.6xlarge'),
            'x8aedz.large' => self::$known['x8aedz.large'] ??= new self('x8aedz.large'),
            'x8aedz.metal-12xl' => self::$known['x8aedz.metal-12xl'] ??= new self('x8aedz.metal-12xl'),
            'x8aedz.metal-24xl' => self::$known['x8aedz.metal-24xl'] ??= new self('x8aedz.metal-24xl'),
            'x8aedz.xlarge' => self::$known['x8aedz.xlarge'] ??= new self('x8aedz.xlarge'),
            'm8azn.medium' => self::$known['m8azn.medium'] ??= new self('m8azn.medium'),
            'm8azn.large' => self::$known['m8azn.large'] ??= new self('m8azn.large'),
            'm8azn.xlarge' => self::$known['m8azn.xlarge'] ??= new self('m8azn.xlarge'),
            'm8azn.3xlarge' => self::$known['m8azn.3xlarge'] ??= new self('m8azn.3xlarge'),
            'm8azn.6xlarge' => self::$known['m8azn.6xlarge'] ??= new self('m8azn.6xlarge'),
            'm8azn.12xlarge' => self::$known['m8azn.12xlarge'] ??= new self('m8azn.12xlarge'),
            'm8azn.24xlarge' => self::$known['m8azn.24xlarge'] ??= new self('m8azn.24xlarge'),
            'm8azn.metal-12xl' => self::$known['m8azn.metal-12xl'] ??= new self('m8azn.metal-12xl'),
            'm8azn.metal-24xl' => self::$known['m8azn.metal-24xl'] ??= new self('m8azn.metal-24xl'),
            'x8i.large' => self::$known['x8i.large'] ??= new self('x8i.large'),
            'x8i.xlarge' => self::$known['x8i.xlarge'] ??= new self('x8i.xlarge'),
            'x8i.2xlarge' => self::$known['x8i.2xlarge'] ??= new self('x8i.2xlarge'),
            'x8i.4xlarge' => self::$known['x8i.4xlarge'] ??= new self('x8i.4xlarge'),
            'x8i.8xlarge' => self::$known['x8i.8xlarge'] ??= new self('x8i.8xlarge'),
            'x8i.12xlarge' => self::$known['x8i.12xlarge'] ??= new self('x8i.12xlarge'),
            'x8i.16xlarge' => self::$known['x8i.16xlarge'] ??= new self('x8i.16xlarge'),
            'x8i.24xlarge' => self::$known['x8i.24xlarge'] ??= new self('x8i.24xlarge'),
            'x8i.32xlarge' => self::$known['x8i.32xlarge'] ??= new self('x8i.32xlarge'),
            'x8i.48xlarge' => self::$known['x8i.48xlarge'] ??= new self('x8i.48xlarge'),
            'x8i.64xlarge' => self::$known['x8i.64xlarge'] ??= new self('x8i.64xlarge'),
            'x8i.96xlarge' => self::$known['x8i.96xlarge'] ??= new self('x8i.96xlarge'),
            'x8i.metal-48xl' => self::$known['x8i.metal-48xl'] ??= new self('x8i.metal-48xl'),
            'x8i.metal-96xl' => self::$known['x8i.metal-96xl'] ??= new self('x8i.metal-96xl'),
            'mac-m4max.metal' => self::$known['mac-m4max.metal'] ??= new self('mac-m4max.metal'),
            'g7e.2xlarge' => self::$known['g7e.2xlarge'] ??= new self('g7e.2xlarge'),
            'g7e.4xlarge' => self::$known['g7e.4xlarge'] ??= new self('g7e.4xlarge'),
            'g7e.8xlarge' => self::$known['g7e.8xlarge'] ??= new self('g7e.8xlarge'),
            'g7e.12xlarge' => self::$known['g7e.12xlarge'] ??= new self('g7e.12xlarge'),
            'g7e.24xlarge' => self::$known['g7e.24xlarge'] ??= new self('g7e.24xlarge'),
            'g7e.48xlarge' => self::$known['g7e.48xlarge'] ??= new self('g7e.48xlarge'),
            'r8id.large' => self::$known['r8id.large'] ??= new self('r8id.large'),
            'r8id.xlarge' => self::$known['r8id.xlarge'] ??= new self('r8id.xlarge'),
            'r8id.2xlarge' => self::$known['r8id.2xlarge'] ??= new self('r8id.2xlarge'),
            'r8id.4xlarge' => self::$known['r8id.4xlarge'] ??= new self('r8id.4xlarge'),
            'r8id.8xlarge' => self::$known['r8id.8xlarge'] ??= new self('r8id.8xlarge'),
            'r8id.12xlarge' => self::$known['r8id.12xlarge'] ??= new self('r8id.12xlarge'),
            'r8id.16xlarge' => self::$known['r8id.16xlarge'] ??= new self('r8id.16xlarge'),
            'r8id.24xlarge' => self::$known['r8id.24xlarge'] ??= new self('r8id.24xlarge'),
            'r8id.32xlarge' => self::$known['r8id.32xlarge'] ??= new self('r8id.32xlarge'),
            'r8id.48xlarge' => self::$known['r8id.48xlarge'] ??= new self('r8id.48xlarge'),
            'r8id.96xlarge' => self::$known['r8id.96xlarge'] ??= new self('r8id.96xlarge'),
            'r8id.metal-48xl' => self::$known['r8id.metal-48xl'] ??= new self('r8id.metal-48xl'),
            'r8id.metal-96xl' => self::$known['r8id.metal-96xl'] ??= new self('r8id.metal-96xl'),
            'c8id.large' => self::$known['c8id.large'] ??= new self('c8id.large'),
            'c8id.xlarge' => self::$known['c8id.xlarge'] ??= new self('c8id.xlarge'),
            'c8id.2xlarge' => self::$known['c8id.2xlarge'] ??= new self('c8id.2xlarge'),
            'c8id.4xlarge' => self::$known['c8id.4xlarge'] ??= new self('c8id.4xlarge'),
            'c8id.8xlarge' => self::$known['c8id.8xlarge'] ??= new self('c8id.8xlarge'),
            'c8id.12xlarge' => self::$known['c8id.12xlarge'] ??= new self('c8id.12xlarge'),
            'c8id.16xlarge' => self::$known['c8id.16xlarge'] ??= new self('c8id.16xlarge'),
            'c8id.24xlarge' => self::$known['c8id.24xlarge'] ??= new self('c8id.24xlarge'),
            'c8id.32xlarge' => self::$known['c8id.32xlarge'] ??= new self('c8id.32xlarge'),
            'c8id.48xlarge' => self::$known['c8id.48xlarge'] ??= new self('c8id.48xlarge'),
            'c8id.96xlarge' => self::$known['c8id.96xlarge'] ??= new self('c8id.96xlarge'),
            'c8id.metal-48xl' => self::$known['c8id.metal-48xl'] ??= new self('c8id.metal-48xl'),
            'c8id.metal-96xl' => self::$known['c8id.metal-96xl'] ??= new self('c8id.metal-96xl'),
            'm8id.large' => self::$known['m8id.large'] ??= new self('m8id.large'),
            'm8id.xlarge' => self::$known['m8id.xlarge'] ??= new self('m8id.xlarge'),
            'm8id.2xlarge' => self::$known['m8id.2xlarge'] ??= new self('m8id.2xlarge'),
            'm8id.4xlarge' => self::$known['m8id.4xlarge'] ??= new self('m8id.4xlarge'),
            'm8id.8xlarge' => self::$known['m8id.8xlarge'] ??= new self('m8id.8xlarge'),
            'm8id.12xlarge' => self::$known['m8id.12xlarge'] ??= new self('m8id.12xlarge'),
            'm8id.16xlarge' => self::$known['m8id.16xlarge'] ??= new self('m8id.16xlarge'),
            'm8id.24xlarge' => self::$known['m8id.24xlarge'] ??= new self('m8id.24xlarge'),
            'm8id.32xlarge' => self::$known['m8id.32xlarge'] ??= new self('m8id.32xlarge'),
            'm8id.48xlarge' => self::$known['m8id.48xlarge'] ??= new self('m8id.48xlarge'),
            'm8id.96xlarge' => self::$known['m8id.96xlarge'] ??= new self('m8id.96xlarge'),
            'm8id.metal-48xl' => self::$known['m8id.metal-48xl'] ??= new self('m8id.metal-48xl'),
            'm8id.metal-96xl' => self::$known['m8id.metal-96xl'] ??= new self('m8id.metal-96xl'),
            'hpc8a.96xlarge' => self::$known['hpc8a.96xlarge'] ??= new self('hpc8a.96xlarge'),
            'c8in.large' => self::$known['c8in.large'] ??= new self('c8in.large'),
            'c8in.xlarge' => self::$known['c8in.xlarge'] ??= new self('c8in.xlarge'),
            'c8in.2xlarge' => self::$known['c8in.2xlarge'] ??= new self('c8in.2xlarge'),
            'c8in.4xlarge' => self::$known['c8in.4xlarge'] ??= new self('c8in.4xlarge'),
            'c8in.8xlarge' => self::$known['c8in.8xlarge'] ??= new self('c8in.8xlarge'),
            'c8in.12xlarge' => self::$known['c8in.12xlarge'] ??= new self('c8in.12xlarge'),
            'c8in.16xlarge' => self::$known['c8in.16xlarge'] ??= new self('c8in.16xlarge'),
            'c8in.24xlarge' => self::$known['c8in.24xlarge'] ??= new self('c8in.24xlarge'),
            'c8in.32xlarge' => self::$known['c8in.32xlarge'] ??= new self('c8in.32xlarge'),
            'c8in.48xlarge' => self::$known['c8in.48xlarge'] ??= new self('c8in.48xlarge'),
            'c8in.96xlarge' => self::$known['c8in.96xlarge'] ??= new self('c8in.96xlarge'),
            'c8in.metal-48xl' => self::$known['c8in.metal-48xl'] ??= new self('c8in.metal-48xl'),
            'c8in.metal-96xl' => self::$known['c8in.metal-96xl'] ??= new self('c8in.metal-96xl'),
            'c8ib.large' => self::$known['c8ib.large'] ??= new self('c8ib.large'),
            'c8ib.xlarge' => self::$known['c8ib.xlarge'] ??= new self('c8ib.xlarge'),
            'c8ib.2xlarge' => self::$known['c8ib.2xlarge'] ??= new self('c8ib.2xlarge'),
            'c8ib.4xlarge' => self::$known['c8ib.4xlarge'] ??= new self('c8ib.4xlarge'),
            'c8ib.8xlarge' => self::$known['c8ib.8xlarge'] ??= new self('c8ib.8xlarge'),
            'c8ib.12xlarge' => self::$known['c8ib.12xlarge'] ??= new self('c8ib.12xlarge'),
            'c8ib.16xlarge' => self::$known['c8ib.16xlarge'] ??= new self('c8ib.16xlarge'),
            'c8ib.24xlarge' => self::$known['c8ib.24xlarge'] ??= new self('c8ib.24xlarge'),
            'c8ib.32xlarge' => self::$known['c8ib.32xlarge'] ??= new self('c8ib.32xlarge'),
            'c8ib.48xlarge' => self::$known['c8ib.48xlarge'] ??= new self('c8ib.48xlarge'),
            'c8ib.96xlarge' => self::$known['c8ib.96xlarge'] ??= new self('c8ib.96xlarge'),
            'c8ib.metal-48xl' => self::$known['c8ib.metal-48xl'] ??= new self('c8ib.metal-48xl'),
            'c8ib.metal-96xl' => self::$known['c8ib.metal-96xl'] ??= new self('c8ib.metal-96xl'),
            'r8in.large' => self::$known['r8in.large'] ??= new self('r8in.large'),
            'r8in.xlarge' => self::$known['r8in.xlarge'] ??= new self('r8in.xlarge'),
            'r8in.2xlarge' => self::$known['r8in.2xlarge'] ??= new self('r8in.2xlarge'),
            'r8in.4xlarge' => self::$known['r8in.4xlarge'] ??= new self('r8in.4xlarge'),
            'r8in.8xlarge' => self::$known['r8in.8xlarge'] ??= new self('r8in.8xlarge'),
            'r8in.12xlarge' => self::$known['r8in.12xlarge'] ??= new self('r8in.12xlarge'),
            'r8in.16xlarge' => self::$known['r8in.16xlarge'] ??= new self('r8in.16xlarge'),
            'r8in.24xlarge' => self::$known['r8in.24xlarge'] ??= new self('r8in.24xlarge'),
            'r8in.32xlarge' => self::$known['r8in.32xlarge'] ??= new self('r8in.32xlarge'),
            'r8in.48xlarge' => self::$known['r8in.48xlarge'] ??= new self('r8in.48xlarge'),
            'r8in.96xlarge' => self::$known['r8in.96xlarge'] ??= new self('r8in.96xlarge'),
            'r8ib.large' => self::$known['r8ib.large'] ??= new self('r8ib.large'),
            'r8ib.xlarge' => self::$known['r8ib.xlarge'] ??= new self('r8ib.xlarge'),
            'r8ib.2xlarge' => self::$known['r8ib.2xlarge'] ??= new self('r8ib.2xlarge'),
            'r8ib.4xlarge' => self::$known['r8ib.4xlarge'] ??= new self('r8ib.4xlarge'),
            'r8ib.8xlarge' => self::$known['r8ib.8xlarge'] ??= new self('r8ib.8xlarge'),
            'r8ib.12xlarge' => self::$known['r8ib.12xlarge'] ??= new self('r8ib.12xlarge'),
            'r8ib.16xlarge' => self::$known['r8ib.16xlarge'] ??= new self('r8ib.16xlarge'),
            'r8ib.24xlarge' => self::$known['r8ib.24xlarge'] ??= new self('r8ib.24xlarge'),
            'r8ib.32xlarge' => self::$known['r8ib.32xlarge'] ??= new self('r8ib.32xlarge'),
            'r8ib.48xlarge' => self::$known['r8ib.48xlarge'] ??= new self('r8ib.48xlarge'),
            'r8ib.96xlarge' => self::$known['r8ib.96xlarge'] ??= new self('r8ib.96xlarge'),
            'm8in.large' => self::$known['m8in.large'] ??= new self('m8in.large'),
            'm8in.xlarge' => self::$known['m8in.xlarge'] ??= new self('m8in.xlarge'),
            'm8in.2xlarge' => self::$known['m8in.2xlarge'] ??= new self('m8in.2xlarge'),
            'm8in.4xlarge' => self::$known['m8in.4xlarge'] ??= new self('m8in.4xlarge'),
            'm8in.8xlarge' => self::$known['m8in.8xlarge'] ??= new self('m8in.8xlarge'),
            'm8in.12xlarge' => self::$known['m8in.12xlarge'] ??= new self('m8in.12xlarge'),
            'm8in.16xlarge' => self::$known['m8in.16xlarge'] ??= new self('m8in.16xlarge'),
            'm8in.24xlarge' => self::$known['m8in.24xlarge'] ??= new self('m8in.24xlarge'),
            'm8in.32xlarge' => self::$known['m8in.32xlarge'] ??= new self('m8in.32xlarge'),
            'm8in.48xlarge' => self::$known['m8in.48xlarge'] ??= new self('m8in.48xlarge'),
            'm8in.96xlarge' => self::$known['m8in.96xlarge'] ??= new self('m8in.96xlarge'),
            'm8ib.large' => self::$known['m8ib.large'] ??= new self('m8ib.large'),
            'm8ib.xlarge' => self::$known['m8ib.xlarge'] ??= new self('m8ib.xlarge'),
            'm8ib.2xlarge' => self::$known['m8ib.2xlarge'] ??= new self('m8ib.2xlarge'),
            'm8ib.4xlarge' => self::$known['m8ib.4xlarge'] ??= new self('m8ib.4xlarge'),
            'm8ib.8xlarge' => self::$known['m8ib.8xlarge'] ??= new self('m8ib.8xlarge'),
            'm8ib.12xlarge' => self::$known['m8ib.12xlarge'] ??= new self('m8ib.12xlarge'),
            'm8ib.16xlarge' => self::$known['m8ib.16xlarge'] ??= new self('m8ib.16xlarge'),
            'm8ib.24xlarge' => self::$known['m8ib.24xlarge'] ??= new self('m8ib.24xlarge'),
            'm8ib.32xlarge' => self::$known['m8ib.32xlarge'] ??= new self('m8ib.32xlarge'),
            'm8ib.48xlarge' => self::$known['m8ib.48xlarge'] ??= new self('m8ib.48xlarge'),
            'm8ib.96xlarge' => self::$known['m8ib.96xlarge'] ??= new self('m8ib.96xlarge'),
            'm8ine.large' => self::$known['m8ine.large'] ??= new self('m8ine.large'),
            'm8ine.xlarge' => self::$known['m8ine.xlarge'] ??= new self('m8ine.xlarge'),
            'm8ine.2xlarge' => self::$known['m8ine.2xlarge'] ??= new self('m8ine.2xlarge'),
            'm8ine.4xlarge' => self::$known['m8ine.4xlarge'] ??= new self('m8ine.4xlarge'),
            'm8ine.8xlarge' => self::$known['m8ine.8xlarge'] ??= new self('m8ine.8xlarge'),
            'm8ine.12xlarge' => self::$known['m8ine.12xlarge'] ??= new self('m8ine.12xlarge'),
            'c8ine.large' => self::$known['c8ine.large'] ??= new self('c8ine.large'),
            'c8ine.xlarge' => self::$known['c8ine.xlarge'] ??= new self('c8ine.xlarge'),
            'c8ine.2xlarge' => self::$known['c8ine.2xlarge'] ??= new self('c8ine.2xlarge'),
            'c8ine.4xlarge' => self::$known['c8ine.4xlarge'] ??= new self('c8ine.4xlarge'),
            'c8ine.8xlarge' => self::$known['c8ine.8xlarge'] ??= new self('c8ine.8xlarge'),
            'c8ine.12xlarge' => self::$known['c8ine.12xlarge'] ??= new self('c8ine.12xlarge'),
            'm8idn.large' => self::$known['m8idn.large'] ??= new self('m8idn.large'),
            'm8idn.xlarge' => self::$known['m8idn.xlarge'] ??= new self('m8idn.xlarge'),
            'm8idn.2xlarge' => self::$known['m8idn.2xlarge'] ??= new self('m8idn.2xlarge'),
            'm8idn.4xlarge' => self::$known['m8idn.4xlarge'] ??= new self('m8idn.4xlarge'),
            'm8idn.8xlarge' => self::$known['m8idn.8xlarge'] ??= new self('m8idn.8xlarge'),
            'm8idn.12xlarge' => self::$known['m8idn.12xlarge'] ??= new self('m8idn.12xlarge'),
            'm8idn.16xlarge' => self::$known['m8idn.16xlarge'] ??= new self('m8idn.16xlarge'),
            'm8idn.24xlarge' => self::$known['m8idn.24xlarge'] ??= new self('m8idn.24xlarge'),
            'm8idn.32xlarge' => self::$known['m8idn.32xlarge'] ??= new self('m8idn.32xlarge'),
            'm8idn.48xlarge' => self::$known['m8idn.48xlarge'] ??= new self('m8idn.48xlarge'),
            'm8idn.96xlarge' => self::$known['m8idn.96xlarge'] ??= new self('m8idn.96xlarge'),
            'r8idn.large' => self::$known['r8idn.large'] ??= new self('r8idn.large'),
            'r8idn.xlarge' => self::$known['r8idn.xlarge'] ??= new self('r8idn.xlarge'),
            'r8idn.2xlarge' => self::$known['r8idn.2xlarge'] ??= new self('r8idn.2xlarge'),
            'r8idn.4xlarge' => self::$known['r8idn.4xlarge'] ??= new self('r8idn.4xlarge'),
            'r8idn.8xlarge' => self::$known['r8idn.8xlarge'] ??= new self('r8idn.8xlarge'),
            'r8idn.12xlarge' => self::$known['r8idn.12xlarge'] ??= new self('r8idn.12xlarge'),
            'r8idn.16xlarge' => self::$known['r8idn.16xlarge'] ??= new self('r8idn.16xlarge'),
            'r8idn.24xlarge' => self::$known['r8idn.24xlarge'] ??= new self('r8idn.24xlarge'),
            'r8idn.32xlarge' => self::$known['r8idn.32xlarge'] ??= new self('r8idn.32xlarge'),
            'r8idn.48xlarge' => self::$known['r8idn.48xlarge'] ??= new self('r8idn.48xlarge'),
            'r8idn.96xlarge' => self::$known['r8idn.96xlarge'] ??= new self('r8idn.96xlarge'),
            'm8idb.large' => self::$known['m8idb.large'] ??= new self('m8idb.large'),
            'm8idb.xlarge' => self::$known['m8idb.xlarge'] ??= new self('m8idb.xlarge'),
            'm8idb.2xlarge' => self::$known['m8idb.2xlarge'] ??= new self('m8idb.2xlarge'),
            'm8idb.4xlarge' => self::$known['m8idb.4xlarge'] ??= new self('m8idb.4xlarge'),
            'm8idb.8xlarge' => self::$known['m8idb.8xlarge'] ??= new self('m8idb.8xlarge'),
            'm8idb.12xlarge' => self::$known['m8idb.12xlarge'] ??= new self('m8idb.12xlarge'),
            'm8idb.16xlarge' => self::$known['m8idb.16xlarge'] ??= new self('m8idb.16xlarge'),
            'm8idb.24xlarge' => self::$known['m8idb.24xlarge'] ??= new self('m8idb.24xlarge'),
            'm8idb.32xlarge' => self::$known['m8idb.32xlarge'] ??= new self('m8idb.32xlarge'),
            'm8idb.48xlarge' => self::$known['m8idb.48xlarge'] ??= new self('m8idb.48xlarge'),
            'm8idb.96xlarge' => self::$known['m8idb.96xlarge'] ??= new self('m8idb.96xlarge'),
            'r8idb.large' => self::$known['r8idb.large'] ??= new self('r8idb.large'),
            'r8idb.xlarge' => self::$known['r8idb.xlarge'] ??= new self('r8idb.xlarge'),
            'r8idb.2xlarge' => self::$known['r8idb.2xlarge'] ??= new self('r8idb.2xlarge'),
            'r8idb.4xlarge' => self::$known['r8idb.4xlarge'] ??= new self('r8idb.4xlarge'),
            'r8idb.8xlarge' => self::$known['r8idb.8xlarge'] ??= new self('r8idb.8xlarge'),
            'r8idb.12xlarge' => self::$known['r8idb.12xlarge'] ??= new self('r8idb.12xlarge'),
            'r8idb.16xlarge' => self::$known['r8idb.16xlarge'] ??= new self('r8idb.16xlarge'),
            'r8idb.24xlarge' => self::$known['r8idb.24xlarge'] ??= new self('r8idb.24xlarge'),
            'r8idb.32xlarge' => self::$known['r8idb.32xlarge'] ??= new self('r8idb.32xlarge'),
            'r8idb.48xlarge' => self::$known['r8idb.48xlarge'] ??= new self('r8idb.48xlarge'),
            'r8idb.96xlarge' => self::$known['r8idb.96xlarge'] ??= new self('r8idb.96xlarge'),
            'mac-m3ultra.metal' => self::$known['mac-m3ultra.metal'] ??= new self('mac-m3ultra.metal'),
            'm9g.large' => self::$known['m9g.large'] ??= new self('m9g.large'),
            'm9g.xlarge' => self::$known['m9g.xlarge'] ??= new self('m9g.xlarge'),
            'm9g.2xlarge' => self::$known['m9g.2xlarge'] ??= new self('m9g.2xlarge'),
            'm9g.4xlarge' => self::$known['m9g.4xlarge'] ??= new self('m9g.4xlarge'),
            'm9g.8xlarge' => self::$known['m9g.8xlarge'] ??= new self('m9g.8xlarge'),
            'm9g.12xlarge' => self::$known['m9g.12xlarge'] ??= new self('m9g.12xlarge'),
            'm9g.16xlarge' => self::$known['m9g.16xlarge'] ??= new self('m9g.16xlarge'),
            'm9g.24xlarge' => self::$known['m9g.24xlarge'] ??= new self('m9g.24xlarge'),
            'm9g.48xlarge' => self::$known['m9g.48xlarge'] ??= new self('m9g.48xlarge'),
            'm9g.metal-24xl' => self::$known['m9g.metal-24xl'] ??= new self('m9g.metal-24xl'),
            'm9g.metal-48xl' => self::$known['m9g.metal-48xl'] ??= new self('m9g.metal-48xl'),
            'm9gd.large' => self::$known['m9gd.large'] ??= new self('m9gd.large'),
            'm9gd.xlarge' => self::$known['m9gd.xlarge'] ??= new self('m9gd.xlarge'),
            'm9gd.2xlarge' => self::$known['m9gd.2xlarge'] ??= new self('m9gd.2xlarge'),
            'm9gd.4xlarge' => self::$known['m9gd.4xlarge'] ??= new self('m9gd.4xlarge'),
            'm9gd.8xlarge' => self::$known['m9gd.8xlarge'] ??= new self('m9gd.8xlarge'),
            'm9gd.12xlarge' => self::$known['m9gd.12xlarge'] ??= new self('m9gd.12xlarge'),
            'm9gd.16xlarge' => self::$known['m9gd.16xlarge'] ??= new self('m9gd.16xlarge'),
            'm9gd.24xlarge' => self::$known['m9gd.24xlarge'] ??= new self('m9gd.24xlarge'),
            'm9gd.48xlarge' => self::$known['m9gd.48xlarge'] ??= new self('m9gd.48xlarge'),
            'm9gd.metal-24xl' => self::$known['m9gd.metal-24xl'] ??= new self('m9gd.metal-24xl'),
            'm9gd.metal-48xl' => self::$known['m9gd.metal-48xl'] ??= new self('m9gd.metal-48xl'),
            'r8in.metal-48xl' => self::$known['r8in.metal-48xl'] ??= new self('r8in.metal-48xl'),
            'r8in.metal-96xl' => self::$known['r8in.metal-96xl'] ??= new self('r8in.metal-96xl'),
            'r8ib.metal-48xl' => self::$known['r8ib.metal-48xl'] ??= new self('r8ib.metal-48xl'),
            'r8ib.metal-96xl' => self::$known['r8ib.metal-96xl'] ??= new self('r8ib.metal-96xl'),
            'r8idn.metal-48xl' => self::$known['r8idn.metal-48xl'] ??= new self('r8idn.metal-48xl'),
            'r8idn.metal-96xl' => self::$known['r8idn.metal-96xl'] ??= new self('r8idn.metal-96xl'),
            'r8idb.metal-48xl' => self::$known['r8idb.metal-48xl'] ??= new self('r8idb.metal-48xl'),
            'r8idb.metal-96xl' => self::$known['r8idb.metal-96xl'] ??= new self('r8idb.metal-96xl'),
            'm8in.metal-48xl' => self::$known['m8in.metal-48xl'] ??= new self('m8in.metal-48xl'),
            'm8in.metal-96xl' => self::$known['m8in.metal-96xl'] ??= new self('m8in.metal-96xl'),
            'm8ib.metal-48xl' => self::$known['m8ib.metal-48xl'] ??= new self('m8ib.metal-48xl'),
            'm8ib.metal-96xl' => self::$known['m8ib.metal-96xl'] ??= new self('m8ib.metal-96xl'),
            'm8idn.metal-48xl' => self::$known['m8idn.metal-48xl'] ??= new self('m8idn.metal-48xl'),
            'm8idn.metal-96xl' => self::$known['m8idn.metal-96xl'] ??= new self('m8idn.metal-96xl'),
            'm8idb.metal-48xl' => self::$known['m8idb.metal-48xl'] ??= new self('m8idb.metal-48xl'),
            'm8idb.metal-96xl' => self::$known['m8idb.metal-96xl'] ??= new self('m8idb.metal-96xl'),
            'g7.2xlarge' => self::$known['g7.2xlarge'] ??= new self('g7.2xlarge'),
            'g7.4xlarge' => self::$known['g7.4xlarge'] ??= new self('g7.4xlarge'),
            'g7.8xlarge' => self::$known['g7.8xlarge'] ??= new self('g7.8xlarge'),
            'g7.12xlarge' => self::$known['g7.12xlarge'] ??= new self('g7.12xlarge'),
            'g7.24xlarge' => self::$known['g7.24xlarge'] ??= new self('g7.24xlarge'),
            'g7.48xlarge' => self::$known['g7.48xlarge'] ??= new self('g7.48xlarge'),
            'c9g.medium' => self::$known['c9g.medium'] ??= new self('c9g.medium'),
            'c9g.large' => self::$known['c9g.large'] ??= new self('c9g.large'),
            'c9g.xlarge' => self::$known['c9g.xlarge'] ??= new self('c9g.xlarge'),
            'c9g.2xlarge' => self::$known['c9g.2xlarge'] ??= new self('c9g.2xlarge'),
            'c9g.4xlarge' => self::$known['c9g.4xlarge'] ??= new self('c9g.4xlarge'),
            'c9g.8xlarge' => self::$known['c9g.8xlarge'] ??= new self('c9g.8xlarge'),
            'c9g.12xlarge' => self::$known['c9g.12xlarge'] ??= new self('c9g.12xlarge'),
            'c9g.16xlarge' => self::$known['c9g.16xlarge'] ??= new self('c9g.16xlarge'),
            'c9g.24xlarge' => self::$known['c9g.24xlarge'] ??= new self('c9g.24xlarge'),
            'c9g.48xlarge' => self::$known['c9g.48xlarge'] ??= new self('c9g.48xlarge'),
            'c9g.metal-48xl' => self::$known['c9g.metal-48xl'] ??= new self('c9g.metal-48xl'),
            'c9gd.medium' => self::$known['c9gd.medium'] ??= new self('c9gd.medium'),
            'c9gd.large' => self::$known['c9gd.large'] ??= new self('c9gd.large'),
            'c9gd.xlarge' => self::$known['c9gd.xlarge'] ??= new self('c9gd.xlarge'),
            'c9gd.2xlarge' => self::$known['c9gd.2xlarge'] ??= new self('c9gd.2xlarge'),
            'c9gd.4xlarge' => self::$known['c9gd.4xlarge'] ??= new self('c9gd.4xlarge'),
            'c9gd.8xlarge' => self::$known['c9gd.8xlarge'] ??= new self('c9gd.8xlarge'),
            'c9gd.12xlarge' => self::$known['c9gd.12xlarge'] ??= new self('c9gd.12xlarge'),
            'c9gd.16xlarge' => self::$known['c9gd.16xlarge'] ??= new self('c9gd.16xlarge'),
            'c9gd.24xlarge' => self::$known['c9gd.24xlarge'] ??= new self('c9gd.24xlarge'),
            'c9gd.48xlarge' => self::$known['c9gd.48xlarge'] ??= new self('c9gd.48xlarge'),
            'c9gd.metal-48xl' => self::$known['c9gd.metal-48xl'] ??= new self('c9gd.metal-48xl'),
            'r9g.medium' => self::$known['r9g.medium'] ??= new self('r9g.medium'),
            'r9g.large' => self::$known['r9g.large'] ??= new self('r9g.large'),
            'r9g.xlarge' => self::$known['r9g.xlarge'] ??= new self('r9g.xlarge'),
            'r9g.2xlarge' => self::$known['r9g.2xlarge'] ??= new self('r9g.2xlarge'),
            'r9g.4xlarge' => self::$known['r9g.4xlarge'] ??= new self('r9g.4xlarge'),
            'r9g.8xlarge' => self::$known['r9g.8xlarge'] ??= new self('r9g.8xlarge'),
            'r9g.12xlarge' => self::$known['r9g.12xlarge'] ??= new self('r9g.12xlarge'),
            'r9g.16xlarge' => self::$known['r9g.16xlarge'] ??= new self('r9g.16xlarge'),
            'r9g.24xlarge' => self::$known['r9g.24xlarge'] ??= new self('r9g.24xlarge'),
            'r9g.48xlarge' => self::$known['r9g.48xlarge'] ??= new self('r9g.48xlarge'),
            'r9g.metal-48xl' => self::$known['r9g.metal-48xl'] ??= new self('r9g.metal-48xl'),
            'r9gd.medium' => self::$known['r9gd.medium'] ??= new self('r9gd.medium'),
            'r9gd.large' => self::$known['r9gd.large'] ??= new self('r9gd.large'),
            'r9gd.xlarge' => self::$known['r9gd.xlarge'] ??= new self('r9gd.xlarge'),
            'r9gd.2xlarge' => self::$known['r9gd.2xlarge'] ??= new self('r9gd.2xlarge'),
            'r9gd.4xlarge' => self::$known['r9gd.4xlarge'] ??= new self('r9gd.4xlarge'),
            'r9gd.8xlarge' => self::$known['r9gd.8xlarge'] ??= new self('r9gd.8xlarge'),
            'r9gd.12xlarge' => self::$known['r9gd.12xlarge'] ??= new self('r9gd.12xlarge'),
            'r9gd.16xlarge' => self::$known['r9gd.16xlarge'] ??= new self('r9gd.16xlarge'),
            'r9gd.24xlarge' => self::$known['r9gd.24xlarge'] ??= new self('r9gd.24xlarge'),
            'r9gd.48xlarge' => self::$known['r9gd.48xlarge'] ??= new self('r9gd.48xlarge'),
            'r9gd.metal-48xl' => self::$known['r9gd.metal-48xl'] ??= new self('r9gd.metal-48xl'),
            'm9g.medium' => self::$known['m9g.medium'] ??= new self('m9g.medium'),
            't8i.nano' => self::$known['t8i.nano'] ??= new self('t8i.nano'),
            't8i.micro' => self::$known['t8i.micro'] ??= new self('t8i.micro'),
            't8i.small' => self::$known['t8i.small'] ??= new self('t8i.small'),
            't8i.medium' => self::$known['t8i.medium'] ??= new self('t8i.medium'),
            'i8g.metal-48xl' => self::$known['i8g.metal-48xl'] ??= new self('i8g.metal-48xl'),
            'r8gb.48xlarge' => self::$known['r8gb.48xlarge'] ??= new self('r8gb.48xlarge'),
            'r8gb.metal-48xl' => self::$known['r8gb.metal-48xl'] ??= new self('r8gb.metal-48xl'),
            'm9gd.medium' => self::$known['m9gd.medium'] ??= new self('m9gd.medium'),
            'trn2u.48xlarge' => self::$known['trn2u.48xlarge'] ??= new self('trn2u.48xlarge'),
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
        return [self::a1_medium(), self::a1_large(), self::a1_xlarge(), self::a1_2xlarge(), self::a1_4xlarge(), self::a1_metal(), self::c1_medium(), self::c1_xlarge(), self::c3_large(), self::c3_xlarge(), self::c3_2xlarge(), self::c3_4xlarge(), self::c3_8xlarge(), self::c4_large(), self::c4_xlarge(), self::c4_2xlarge(), self::c4_4xlarge(), self::c4_8xlarge(), self::c5_large(), self::c5_xlarge(), self::c5_2xlarge(), self::c5_4xlarge(), self::c5_9xlarge(), self::c5_12xlarge(), self::c5_18xlarge(), self::c5_24xlarge(), self::c5_metal(), self::c5a_large(), self::c5a_xlarge(), self::c5a_2xlarge(), self::c5a_4xlarge(), self::c5a_8xlarge(), self::c5a_12xlarge(), self::c5a_16xlarge(), self::c5a_24xlarge(), self::c5ad_large(), self::c5ad_xlarge(), self::c5ad_2xlarge(), self::c5ad_4xlarge(), self::c5ad_8xlarge(), self::c5ad_12xlarge(), self::c5ad_16xlarge(), self::c5ad_24xlarge(), self::c5d_large(), self::c5d_xlarge(), self::c5d_2xlarge(), self::c5d_4xlarge(), self::c5d_9xlarge(), self::c5d_12xlarge(), self::c5d_18xlarge(), self::c5d_24xlarge(), self::c5d_metal(), self::c5n_large(), self::c5n_xlarge(), self::c5n_2xlarge(), self::c5n_4xlarge(), self::c5n_9xlarge(), self::c5n_18xlarge(), self::c5n_metal(), self::c6g_medium(), self::c6g_large(), self::c6g_xlarge(), self::c6g_2xlarge(), self::c6g_4xlarge(), self::c6g_8xlarge(), self::c6g_12xlarge(), self::c6g_16xlarge(), self::c6g_metal(), self::c6gd_medium(), self::c6gd_large(), self::c6gd_xlarge(), self::c6gd_2xlarge(), self::c6gd_4xlarge(), self::c6gd_8xlarge(), self::c6gd_12xlarge(), self::c6gd_16xlarge(), self::c6gd_metal(), self::c6gn_medium(), self::c6gn_large(), self::c6gn_xlarge(), self::c6gn_2xlarge(), self::c6gn_4xlarge(), self::c6gn_8xlarge(), self::c6gn_12xlarge(), self::c6gn_16xlarge(), self::c6i_large(), self::c6i_xlarge(), self::c6i_2xlarge(), self::c6i_4xlarge(), self::c6i_8xlarge(), self::c6i_12xlarge(), self::c6i_16xlarge(), self::c6i_24xlarge(), self::c6i_32xlarge(), self::c6i_metal(), self::cc1_4xlarge(), self::cc2_8xlarge(), self::cg1_4xlarge(), self::cr1_8xlarge(), self::d2_xlarge(), self::d2_2xlarge(), self::d2_4xlarge(), self::d2_8xlarge(), self::d3_xlarge(), self::d3_2xlarge(), self::d3_4xlarge(), self::d3_8xlarge(), self::d3en_xlarge(), self::d3en_2xlarge(), self::d3en_4xlarge(), self::d3en_6xlarge(), self::d3en_8xlarge(), self::d3en_12xlarge(), self::dl1_24xlarge(), self::f1_2xlarge(), self::f1_4xlarge(), self::f1_16xlarge(), self::g2_2xlarge(), self::g2_8xlarge(), self::g3_4xlarge(), self::g3_8xlarge(), self::g3_16xlarge(), self::g3s_xlarge(), self::g4ad_xlarge(), self::g4ad_2xlarge(), self::g4ad_4xlarge(), self::g4ad_8xlarge(), self::g4ad_16xlarge(), self::g4dn_xlarge(), self::g4dn_2xlarge(), self::g4dn_4xlarge(), self::g4dn_8xlarge(), self::g4dn_12xlarge(), self::g4dn_16xlarge(), self::g4dn_metal(), self::g5_xlarge(), self::g5_2xlarge(), self::g5_4xlarge(), self::g5_8xlarge(), self::g5_12xlarge(), self::g5_16xlarge(), self::g5_24xlarge(), self::g5_48xlarge(), self::g5g_xlarge(), self::g5g_2xlarge(), self::g5g_4xlarge(), self::g5g_8xlarge(), self::g5g_16xlarge(), self::g5g_metal(), self::hi1_4xlarge(), self::hpc6a_48xlarge(), self::hs1_8xlarge(), self::h1_2xlarge(), self::h1_4xlarge(), self::h1_8xlarge(), self::h1_16xlarge(), self::i2_xlarge(), self::i2_2xlarge(), self::i2_4xlarge(), self::i2_8xlarge(), self::i3_large(), self::i3_xlarge(), self::i3_2xlarge(), self::i3_4xlarge(), self::i3_8xlarge(), self::i3_16xlarge(), self::i3_metal(), self::i3en_large(), self::i3en_xlarge(), self::i3en_2xlarge(), self::i3en_3xlarge(), self::i3en_6xlarge(), self::i3en_12xlarge(), self::i3en_24xlarge(), self::i3en_metal(), self::im4gn_large(), self::im4gn_xlarge(), self::im4gn_2xlarge(), self::im4gn_4xlarge(), self::im4gn_8xlarge(), self::im4gn_16xlarge(), self::inf1_xlarge(), self::inf1_2xlarge(), self::inf1_6xlarge(), self::inf1_24xlarge(), self::is4gen_medium(), self::is4gen_large(), self::is4gen_xlarge(), self::is4gen_2xlarge(), self::is4gen_4xlarge(), self::is4gen_8xlarge(), self::m1_small(), self::m1_medium(), self::m1_large(), self::m1_xlarge(), self::m2_xlarge(), self::m2_2xlarge(), self::m2_4xlarge(), self::m3_medium(), self::m3_large(), self::m3_xlarge(), self::m3_2xlarge(), self::m4_large(), self::m4_xlarge(), self::m4_2xlarge(), self::m4_4xlarge(), self::m4_10xlarge(), self::m4_16xlarge(), self::m5_large(), self::m5_xlarge(), self::m5_2xlarge(), self::m5_4xlarge(), self::m5_8xlarge(), self::m5_12xlarge(), self::m5_16xlarge(), self::m5_24xlarge(), self::m5_metal(), self::m5a_large(), self::m5a_xlarge(), self::m5a_2xlarge(), self::m5a_4xlarge(), self::m5a_8xlarge(), self::m5a_12xlarge(), self::m5a_16xlarge(), self::m5a_24xlarge(), self::m5ad_large(), self::m5ad_xlarge(), self::m5ad_2xlarge(), self::m5ad_4xlarge(), self::m5ad_8xlarge(), self::m5ad_12xlarge(), self::m5ad_16xlarge(), self::m5ad_24xlarge(), self::m5d_large(), self::m5d_xlarge(), self::m5d_2xlarge(), self::m5d_4xlarge(), self::m5d_8xlarge(), self::m5d_12xlarge(), self::m5d_16xlarge(), self::m5d_24xlarge(), self::m5d_metal(), self::m5dn_large(), self::m5dn_xlarge(), self::m5dn_2xlarge(), self::m5dn_4xlarge(), self::m5dn_8xlarge(), self::m5dn_12xlarge(), self::m5dn_16xlarge(), self::m5dn_24xlarge(), self::m5dn_metal(), self::m5n_large(), self::m5n_xlarge(), self::m5n_2xlarge(), self::m5n_4xlarge(), self::m5n_8xlarge(), self::m5n_12xlarge(), self::m5n_16xlarge(), self::m5n_24xlarge(), self::m5n_metal(), self::m5zn_large(), self::m5zn_xlarge(), self::m5zn_2xlarge(), self::m5zn_3xlarge(), self::m5zn_6xlarge(), self::m5zn_12xlarge(), self::m5zn_metal(), self::m6a_large(), self::m6a_xlarge(), self::m6a_2xlarge(), self::m6a_4xlarge(), self::m6a_8xlarge(), self::m6a_12xlarge(), self::m6a_16xlarge(), self::m6a_24xlarge(), self::m6a_32xlarge(), self::m6a_48xlarge(), self::m6g_metal(), self::m6g_medium(), self::m6g_large(), self::m6g_xlarge(), self::m6g_2xlarge(), self::m6g_4xlarge(), self::m6g_8xlarge(), self::m6g_12xlarge(), self::m6g_16xlarge(), self::m6gd_metal(), self::m6gd_medium(), self::m6gd_large(), self::m6gd_xlarge(), self::m6gd_2xlarge(), self::m6gd_4xlarge(), self::m6gd_8xlarge(), self::m6gd_12xlarge(), self::m6gd_16xlarge(), self::m6i_large(), self::m6i_xlarge(), self::m6i_2xlarge(), self::m6i_4xlarge(), self::m6i_8xlarge(), self::m6i_12xlarge(), self::m6i_16xlarge(), self::m6i_24xlarge(), self::m6i_32xlarge(), self::m6i_metal(), self::mac1_metal(), self::p2_xlarge(), self::p2_8xlarge(), self::p2_16xlarge(), self::p3_2xlarge(), self::p3_8xlarge(), self::p3_16xlarge(), self::p3dn_24xlarge(), self::p4d_24xlarge(), self::r3_large(), self::r3_xlarge(), self::r3_2xlarge(), self::r3_4xlarge(), self::r3_8xlarge(), self::r4_large(), self::r4_xlarge(), self::r4_2xlarge(), self::r4_4xlarge(), self::r4_8xlarge(), self::r4_16xlarge(), self::r5_large(), self::r5_xlarge(), self::r5_2xlarge(), self::r5_4xlarge(), self::r5_8xlarge(), self::r5_12xlarge(), self::r5_16xlarge(), self::r5_24xlarge(), self::r5_metal(), self::r5a_large(), self::r5a_xlarge(), self::r5a_2xlarge(), self::r5a_4xlarge(), self::r5a_8xlarge(), self::r5a_12xlarge(), self::r5a_16xlarge(), self::r5a_24xlarge(), self::r5ad_large(), self::r5ad_xlarge(), self::r5ad_2xlarge(), self::r5ad_4xlarge(), self::r5ad_8xlarge(), self::r5ad_12xlarge(), self::r5ad_16xlarge(), self::r5ad_24xlarge(), self::r5b_large(), self::r5b_xlarge(), self::r5b_2xlarge(), self::r5b_4xlarge(), self::r5b_8xlarge(), self::r5b_12xlarge(), self::r5b_16xlarge(), self::r5b_24xlarge(), self::r5b_metal(), self::r5d_large(), self::r5d_xlarge(), self::r5d_2xlarge(), self::r5d_4xlarge(), self::r5d_8xlarge(), self::r5d_12xlarge(), self::r5d_16xlarge(), self::r5d_24xlarge(), self::r5d_metal(), self::r5dn_large(), self::r5dn_xlarge(), self::r5dn_2xlarge(), self::r5dn_4xlarge(), self::r5dn_8xlarge(), self::r5dn_12xlarge(), self::r5dn_16xlarge(), self::r5dn_24xlarge(), self::r5dn_metal(), self::r5n_large(), self::r5n_xlarge(), self::r5n_2xlarge(), self::r5n_4xlarge(), self::r5n_8xlarge(), self::r5n_12xlarge(), self::r5n_16xlarge(), self::r5n_24xlarge(), self::r5n_metal(), self::r6g_medium(), self::r6g_large(), self::r6g_xlarge(), self::r6g_2xlarge(), self::r6g_4xlarge(), self::r6g_8xlarge(), self::r6g_12xlarge(), self::r6g_16xlarge(), self::r6g_metal(), self::r6gd_medium(), self::r6gd_large(), self::r6gd_xlarge(), self::r6gd_2xlarge(), self::r6gd_4xlarge(), self::r6gd_8xlarge(), self::r6gd_12xlarge(), self::r6gd_16xlarge(), self::r6gd_metal(), self::r6i_large(), self::r6i_xlarge(), self::r6i_2xlarge(), self::r6i_4xlarge(), self::r6i_8xlarge(), self::r6i_12xlarge(), self::r6i_16xlarge(), self::r6i_24xlarge(), self::r6i_32xlarge(), self::r6i_metal(), self::t1_micro(), self::t2_nano(), self::t2_micro(), self::t2_small(), self::t2_medium(), self::t2_large(), self::t2_xlarge(), self::t2_2xlarge(), self::t3_nano(), self::t3_micro(), self::t3_small(), self::t3_medium(), self::t3_large(), self::t3_xlarge(), self::t3_2xlarge(), self::t3a_nano(), self::t3a_micro(), self::t3a_small(), self::t3a_medium(), self::t3a_large(), self::t3a_xlarge(), self::t3a_2xlarge(), self::t4g_nano(), self::t4g_micro(), self::t4g_small(), self::t4g_medium(), self::t4g_large(), self::t4g_xlarge(), self::t4g_2xlarge(), self::u_6tb1_56xlarge(), self::u_6tb1_112xlarge(), self::u_9tb1_112xlarge(), self::u_12tb1_112xlarge(), self::u_6tb1_metal(), self::u_9tb1_metal(), self::u_12tb1_metal(), self::u_18tb1_metal(), self::u_24tb1_metal(), self::vt1_3xlarge(), self::vt1_6xlarge(), self::vt1_24xlarge(), self::x1_16xlarge(), self::x1_32xlarge(), self::x1e_xlarge(), self::x1e_2xlarge(), self::x1e_4xlarge(), self::x1e_8xlarge(), self::x1e_16xlarge(), self::x1e_32xlarge(), self::x2iezn_2xlarge(), self::x2iezn_4xlarge(), self::x2iezn_6xlarge(), self::x2iezn_8xlarge(), self::x2iezn_12xlarge(), self::x2iezn_metal(), self::x2gd_medium(), self::x2gd_large(), self::x2gd_xlarge(), self::x2gd_2xlarge(), self::x2gd_4xlarge(), self::x2gd_8xlarge(), self::x2gd_12xlarge(), self::x2gd_16xlarge(), self::x2gd_metal(), self::z1d_large(), self::z1d_xlarge(), self::z1d_2xlarge(), self::z1d_3xlarge(), self::z1d_6xlarge(), self::z1d_12xlarge(), self::z1d_metal(), self::x2idn_16xlarge(), self::x2idn_24xlarge(), self::x2idn_32xlarge(), self::x2iedn_xlarge(), self::x2iedn_2xlarge(), self::x2iedn_4xlarge(), self::x2iedn_8xlarge(), self::x2iedn_16xlarge(), self::x2iedn_24xlarge(), self::x2iedn_32xlarge(), self::c6a_large(), self::c6a_xlarge(), self::c6a_2xlarge(), self::c6a_4xlarge(), self::c6a_8xlarge(), self::c6a_12xlarge(), self::c6a_16xlarge(), self::c6a_24xlarge(), self::c6a_32xlarge(), self::c6a_48xlarge(), self::c6a_metal(), self::m6a_metal(), self::i4i_large(), self::i4i_xlarge(), self::i4i_2xlarge(), self::i4i_4xlarge(), self::i4i_8xlarge(), self::i4i_16xlarge(), self::i4i_32xlarge(), self::i4i_metal(), self::x2idn_metal(), self::x2iedn_metal(), self::c7g_medium(), self::c7g_large(), self::c7g_xlarge(), self::c7g_2xlarge(), self::c7g_4xlarge(), self::c7g_8xlarge(), self::c7g_12xlarge(), self::c7g_16xlarge(), self::mac2_metal(), self::c6id_large(), self::c6id_xlarge(), self::c6id_2xlarge(), self::c6id_4xlarge(), self::c6id_8xlarge(), self::c6id_12xlarge(), self::c6id_16xlarge(), self::c6id_24xlarge(), self::c6id_32xlarge(), self::c6id_metal(), self::m6id_large(), self::m6id_xlarge(), self::m6id_2xlarge(), self::m6id_4xlarge(), self::m6id_8xlarge(), self::m6id_12xlarge(), self::m6id_16xlarge(), self::m6id_24xlarge(), self::m6id_32xlarge(), self::m6id_metal(), self::r6id_large(), self::r6id_xlarge(), self::r6id_2xlarge(), self::r6id_4xlarge(), self::r6id_8xlarge(), self::r6id_12xlarge(), self::r6id_16xlarge(), self::r6id_24xlarge(), self::r6id_32xlarge(), self::r6id_metal(), self::r6a_large(), self::r6a_xlarge(), self::r6a_2xlarge(), self::r6a_4xlarge(), self::r6a_8xlarge(), self::r6a_12xlarge(), self::r6a_16xlarge(), self::r6a_24xlarge(), self::r6a_32xlarge(), self::r6a_48xlarge(), self::r6a_metal(), self::p4de_24xlarge(), self::u_3tb1_56xlarge(), self::u_18tb1_112xlarge(), self::u_24tb1_112xlarge(), self::trn1_2xlarge(), self::trn1_32xlarge(), self::hpc6id_32xlarge(), self::c6in_large(), self::c6in_xlarge(), self::c6in_2xlarge(), self::c6in_4xlarge(), self::c6in_8xlarge(), self::c6in_12xlarge(), self::c6in_16xlarge(), self::c6in_24xlarge(), self::c6in_32xlarge(), self::m6in_large(), self::m6in_xlarge(), self::m6in_2xlarge(), self::m6in_4xlarge(), self::m6in_8xlarge(), self::m6in_12xlarge(), self::m6in_16xlarge(), self::m6in_24xlarge(), self::m6in_32xlarge(), self::m6idn_large(), self::m6idn_xlarge(), self::m6idn_2xlarge(), self::m6idn_4xlarge(), self::m6idn_8xlarge(), self::m6idn_12xlarge(), self::m6idn_16xlarge(), self::m6idn_24xlarge(), self::m6idn_32xlarge(), self::r6in_large(), self::r6in_xlarge(), self::r6in_2xlarge(), self::r6in_4xlarge(), self::r6in_8xlarge(), self::r6in_12xlarge(), self::r6in_16xlarge(), self::r6in_24xlarge(), self::r6in_32xlarge(), self::r6idn_large(), self::r6idn_xlarge(), self::r6idn_2xlarge(), self::r6idn_4xlarge(), self::r6idn_8xlarge(), self::r6idn_12xlarge(), self::r6idn_16xlarge(), self::r6idn_24xlarge(), self::r6idn_32xlarge(), self::c7g_metal(), self::m7g_medium(), self::m7g_large(), self::m7g_xlarge(), self::m7g_2xlarge(), self::m7g_4xlarge(), self::m7g_8xlarge(), self::m7g_12xlarge(), self::m7g_16xlarge(), self::m7g_metal(), self::r7g_medium(), self::r7g_large(), self::r7g_xlarge(), self::r7g_2xlarge(), self::r7g_4xlarge(), self::r7g_8xlarge(), self::r7g_12xlarge(), self::r7g_16xlarge(), self::r7g_metal(), self::c6in_metal(), self::m6in_metal(), self::m6idn_metal(), self::r6in_metal(), self::r6idn_metal(), self::inf2_xlarge(), self::inf2_8xlarge(), self::inf2_24xlarge(), self::inf2_48xlarge(), self::trn1n_32xlarge(), self::i4g_large(), self::i4g_xlarge(), self::i4g_2xlarge(), self::i4g_4xlarge(), self::i4g_8xlarge(), self::i4g_16xlarge(), self::hpc7g_4xlarge(), self::hpc7g_8xlarge(), self::hpc7g_16xlarge(), self::c7gn_medium(), self::c7gn_large(), self::c7gn_xlarge(), self::c7gn_2xlarge(), self::c7gn_4xlarge(), self::c7gn_8xlarge(), self::c7gn_12xlarge(), self::c7gn_16xlarge(), self::p5_48xlarge(), self::m7i_large(), self::m7i_xlarge(), self::m7i_2xlarge(), self::m7i_4xlarge(), self::m7i_8xlarge(), self::m7i_12xlarge(), self::m7i_16xlarge(), self::m7i_24xlarge(), self::m7i_48xlarge(), self::m7i_flex_large(), self::m7i_flex_xlarge(), self::m7i_flex_2xlarge(), self::m7i_flex_4xlarge(), self::m7i_flex_8xlarge(), self::m7a_medium(), self::m7a_large(), self::m7a_xlarge(), self::m7a_2xlarge(), self::m7a_4xlarge(), self::m7a_8xlarge(), self::m7a_12xlarge(), self::m7a_16xlarge(), self::m7a_24xlarge(), self::m7a_32xlarge(), self::m7a_48xlarge(), self::m7a_metal_48xl(), self::hpc7a_12xlarge(), self::hpc7a_24xlarge(), self::hpc7a_48xlarge(), self::hpc7a_96xlarge(), self::c7gd_medium(), self::c7gd_large(), self::c7gd_xlarge(), self::c7gd_2xlarge(), self::c7gd_4xlarge(), self::c7gd_8xlarge(), self::c7gd_12xlarge(), self::c7gd_16xlarge(), self::m7gd_medium(), self::m7gd_large(), self::m7gd_xlarge(), self::m7gd_2xlarge(), self::m7gd_4xlarge(), self::m7gd_8xlarge(), self::m7gd_12xlarge(), self::m7gd_16xlarge(), self::r7gd_medium(), self::r7gd_large(), self::r7gd_xlarge(), self::r7gd_2xlarge(), self::r7gd_4xlarge(), self::r7gd_8xlarge(), self::r7gd_12xlarge(), self::r7gd_16xlarge(), self::r7a_medium(), self::r7a_large(), self::r7a_xlarge(), self::r7a_2xlarge(), self::r7a_4xlarge(), self::r7a_8xlarge(), self::r7a_12xlarge(), self::r7a_16xlarge(), self::r7a_24xlarge(), self::r7a_32xlarge(), self::r7a_48xlarge(), self::c7i_large(), self::c7i_xlarge(), self::c7i_2xlarge(), self::c7i_4xlarge(), self::c7i_8xlarge(), self::c7i_12xlarge(), self::c7i_16xlarge(), self::c7i_24xlarge(), self::c7i_48xlarge(), self::mac2_m2pro_metal(), self::r7iz_large(), self::r7iz_xlarge(), self::r7iz_2xlarge(), self::r7iz_4xlarge(), self::r7iz_8xlarge(), self::r7iz_12xlarge(), self::r7iz_16xlarge(), self::r7iz_32xlarge(), self::c7a_medium(), self::c7a_large(), self::c7a_xlarge(), self::c7a_2xlarge(), self::c7a_4xlarge(), self::c7a_8xlarge(), self::c7a_12xlarge(), self::c7a_16xlarge(), self::c7a_24xlarge(), self::c7a_32xlarge(), self::c7a_48xlarge(), self::c7a_metal_48xl(), self::r7a_metal_48xl(), self::r7i_large(), self::r7i_xlarge(), self::r7i_2xlarge(), self::r7i_4xlarge(), self::r7i_8xlarge(), self::r7i_12xlarge(), self::r7i_16xlarge(), self::r7i_24xlarge(), self::r7i_48xlarge(), self::dl2q_24xlarge(), self::mac2_m2_metal(), self::i4i_12xlarge(), self::i4i_24xlarge(), self::c7i_metal_24xl(), self::c7i_metal_48xl(), self::m7i_metal_24xl(), self::m7i_metal_48xl(), self::r7i_metal_24xl(), self::r7i_metal_48xl(), self::r7iz_metal_16xl(), self::r7iz_metal_32xl(), self::c7gd_metal(), self::m7gd_metal(), self::r7gd_metal(), self::g6_xlarge(), self::g6_2xlarge(), self::g6_4xlarge(), self::g6_8xlarge(), self::g6_12xlarge(), self::g6_16xlarge(), self::g6_24xlarge(), self::g6_48xlarge(), self::gr6_4xlarge(), self::gr6_8xlarge(), self::c7i_flex_large(), self::c7i_flex_xlarge(), self::c7i_flex_2xlarge(), self::c7i_flex_4xlarge(), self::c7i_flex_8xlarge(), self::u7i_12tb_224xlarge(), self::u7in_16tb_224xlarge(), self::u7in_24tb_224xlarge(), self::u7in_32tb_224xlarge(), self::u7ib_12tb_224xlarge(), self::c7gn_metal(), self::r8g_medium(), self::r8g_large(), self::r8g_xlarge(), self::r8g_2xlarge(), self::r8g_4xlarge(), self::r8g_8xlarge(), self::r8g_12xlarge(), self::r8g_16xlarge(), self::r8g_24xlarge(), self::r8g_48xlarge(), self::r8g_metal_24xl(), self::r8g_metal_48xl(), self::mac2_m1ultra_metal(), self::g6e_xlarge(), self::g6e_2xlarge(), self::g6e_4xlarge(), self::g6e_8xlarge(), self::g6e_12xlarge(), self::g6e_16xlarge(), self::g6e_24xlarge(), self::g6e_48xlarge(), self::c8g_medium(), self::c8g_large(), self::c8g_xlarge(), self::c8g_2xlarge(), self::c8g_4xlarge(), self::c8g_8xlarge(), self::c8g_12xlarge(), self::c8g_16xlarge(), self::c8g_24xlarge(), self::c8g_48xlarge(), self::c8g_metal_24xl(), self::c8g_metal_48xl(), self::m8g_medium(), self::m8g_large(), self::m8g_xlarge(), self::m8g_2xlarge(), self::m8g_4xlarge(), self::m8g_8xlarge(), self::m8g_12xlarge(), self::m8g_16xlarge(), self::m8g_24xlarge(), self::m8g_48xlarge(), self::m8g_metal_24xl(), self::m8g_metal_48xl(), self::x8g_medium(), self::x8g_large(), self::x8g_xlarge(), self::x8g_2xlarge(), self::x8g_4xlarge(), self::x8g_8xlarge(), self::x8g_12xlarge(), self::x8g_16xlarge(), self::x8g_24xlarge(), self::x8g_48xlarge(), self::x8g_metal_24xl(), self::x8g_metal_48xl(), self::i7ie_large(), self::i7ie_xlarge(), self::i7ie_2xlarge(), self::i7ie_3xlarge(), self::i7ie_6xlarge(), self::i7ie_12xlarge(), self::i7ie_18xlarge(), self::i7ie_24xlarge(), self::i7ie_48xlarge(), self::i8g_large(), self::i8g_xlarge(), self::i8g_2xlarge(), self::i8g_4xlarge(), self::i8g_8xlarge(), self::i8g_12xlarge(), self::i8g_16xlarge(), self::i8g_24xlarge(), self::i8g_metal_24xl(), self::u7i_6tb_112xlarge(), self::u7i_8tb_112xlarge(), self::u7inh_32tb_480xlarge(), self::p5e_48xlarge(), self::p5en_48xlarge(), self::f2_12xlarge(), self::f2_48xlarge(), self::trn2_48xlarge(), self::c7i_flex_12xlarge(), self::c7i_flex_16xlarge(), self::m7i_flex_12xlarge(), self::m7i_flex_16xlarge(), self::i7ie_metal_24xl(), self::i7ie_metal_48xl(), self::i8g_48xlarge(), self::c8gd_medium(), self::c8gd_large(), self::c8gd_xlarge(), self::c8gd_2xlarge(), self::c8gd_4xlarge(), self::c8gd_8xlarge(), self::c8gd_12xlarge(), self::c8gd_16xlarge(), self::c8gd_24xlarge(), self::c8gd_48xlarge(), self::c8gd_metal_24xl(), self::c8gd_metal_48xl(), self::i7i_large(), self::i7i_xlarge(), self::i7i_2xlarge(), self::i7i_4xlarge(), self::i7i_8xlarge(), self::i7i_12xlarge(), self::i7i_16xlarge(), self::i7i_24xlarge(), self::i7i_48xlarge(), self::i7i_metal_24xl(), self::i7i_metal_48xl(), self::p6_b200_48xlarge(), self::m8gd_medium(), self::m8gd_large(), self::m8gd_xlarge(), self::m8gd_2xlarge(), self::m8gd_4xlarge(), self::m8gd_8xlarge(), self::m8gd_12xlarge(), self::m8gd_16xlarge(), self::m8gd_24xlarge(), self::m8gd_48xlarge(), self::m8gd_metal_24xl(), self::m8gd_metal_48xl(), self::r8gd_medium(), self::r8gd_large(), self::r8gd_xlarge(), self::r8gd_2xlarge(), self::r8gd_4xlarge(), self::r8gd_8xlarge(), self::r8gd_12xlarge(), self::r8gd_16xlarge(), self::r8gd_24xlarge(), self::r8gd_48xlarge(), self::r8gd_metal_24xl(), self::r8gd_metal_48xl(), self::c8gn_medium(), self::c8gn_large(), self::c8gn_xlarge(), self::c8gn_2xlarge(), self::c8gn_4xlarge(), self::c8gn_8xlarge(), self::c8gn_12xlarge(), self::c8gn_16xlarge(), self::c8gn_24xlarge(), self::c8gn_48xlarge(), self::c8gn_metal_24xl(), self::c8gn_metal_48xl(), self::f2_6xlarge(), self::p6e_gb200_36xlarge(), self::g6f_large(), self::g6f_xlarge(), self::g6f_2xlarge(), self::g6f_4xlarge(), self::gr6f_4xlarge(), self::p5_4xlarge(), self::r8i_large(), self::r8i_xlarge(), self::r8i_2xlarge(), self::r8i_4xlarge(), self::r8i_8xlarge(), self::r8i_12xlarge(), self::r8i_16xlarge(), self::r8i_24xlarge(), self::r8i_32xlarge(), self::r8i_48xlarge(), self::r8i_96xlarge(), self::r8i_metal_48xl(), self::r8i_metal_96xl(), self::r8i_flex_large(), self::r8i_flex_xlarge(), self::r8i_flex_2xlarge(), self::r8i_flex_4xlarge(), self::r8i_flex_8xlarge(), self::r8i_flex_12xlarge(), self::r8i_flex_16xlarge(), self::m8i_large(), self::m8i_xlarge(), self::m8i_2xlarge(), self::m8i_4xlarge(), self::m8i_8xlarge(), self::m8i_12xlarge(), self::m8i_16xlarge(), self::m8i_24xlarge(), self::m8i_32xlarge(), self::m8i_48xlarge(), self::m8i_96xlarge(), self::m8i_metal_48xl(), self::m8i_metal_96xl(), self::m8i_flex_large(), self::m8i_flex_xlarge(), self::m8i_flex_2xlarge(), self::m8i_flex_4xlarge(), self::m8i_flex_8xlarge(), self::m8i_flex_12xlarge(), self::m8i_flex_16xlarge(), self::i8ge_large(), self::i8ge_xlarge(), self::i8ge_2xlarge(), self::i8ge_3xlarge(), self::i8ge_6xlarge(), self::i8ge_12xlarge(), self::i8ge_18xlarge(), self::i8ge_24xlarge(), self::i8ge_48xlarge(), self::i8ge_metal_24xl(), self::i8ge_metal_48xl(), self::mac_m4_metal(), self::mac_m4pro_metal(), self::r8gn_medium(), self::r8gn_large(), self::r8gn_xlarge(), self::r8gn_2xlarge(), self::r8gn_4xlarge(), self::r8gn_8xlarge(), self::r8gn_12xlarge(), self::r8gn_16xlarge(), self::r8gn_24xlarge(), self::r8gn_48xlarge(), self::r8gn_metal_24xl(), self::r8gn_metal_48xl(), self::c8i_large(), self::c8i_xlarge(), self::c8i_2xlarge(), self::c8i_4xlarge(), self::c8i_8xlarge(), self::c8i_12xlarge(), self::c8i_16xlarge(), self::c8i_24xlarge(), self::c8i_32xlarge(), self::c8i_48xlarge(), self::c8i_96xlarge(), self::c8i_metal_48xl(), self::c8i_metal_96xl(), self::c8i_flex_large(), self::c8i_flex_xlarge(), self::c8i_flex_2xlarge(), self::c8i_flex_4xlarge(), self::c8i_flex_8xlarge(), self::c8i_flex_12xlarge(), self::c8i_flex_16xlarge(), self::r8gb_medium(), self::r8gb_large(), self::r8gb_xlarge(), self::r8gb_2xlarge(), self::r8gb_4xlarge(), self::r8gb_8xlarge(), self::r8gb_12xlarge(), self::r8gb_16xlarge(), self::r8gb_24xlarge(), self::r8gb_metal_24xl(), self::m8a_medium(), self::m8a_large(), self::m8a_xlarge(), self::m8a_2xlarge(), self::m8a_4xlarge(), self::m8a_8xlarge(), self::m8a_12xlarge(), self::m8a_16xlarge(), self::m8a_24xlarge(), self::m8a_48xlarge(), self::m8a_metal_24xl(), self::m8a_metal_48xl(), self::trn2_3xlarge(), self::r8a_medium(), self::r8a_large(), self::r8a_xlarge(), self::r8a_2xlarge(), self::r8a_4xlarge(), self::r8a_8xlarge(), self::r8a_12xlarge(), self::r8a_16xlarge(), self::r8a_24xlarge(), self::r8a_48xlarge(), self::r8a_metal_24xl(), self::r8a_metal_48xl(), self::p6_b300_48xlarge(), self::c8a_medium(), self::c8a_large(), self::c8a_xlarge(), self::c8a_2xlarge(), self::c8a_4xlarge(), self::c8a_8xlarge(), self::c8a_12xlarge(), self::c8a_16xlarge(), self::c8a_24xlarge(), self::c8a_48xlarge(), self::c8a_metal_24xl(), self::c8a_metal_48xl(), self::c8gb_12xlarge(), self::c8gb_16xlarge(), self::c8gb_24xlarge(), self::c8gb_2xlarge(), self::c8gb_4xlarge(), self::c8gb_8xlarge(), self::c8gb_large(), self::c8gb_medium(), self::c8gb_metal_24xl(), self::c8gb_xlarge(), self::c8gb_48xlarge(), self::c8gb_metal_48xl(), self::m8gb_12xlarge(), self::m8gb_16xlarge(), self::m8gb_24xlarge(), self::m8gb_2xlarge(), self::m8gb_4xlarge(), self::m8gb_8xlarge(), self::m8gb_large(), self::m8gb_medium(), self::m8gb_xlarge(), self::m8gb_48xlarge(), self::m8gb_metal_24xl(), self::m8gb_metal_48xl(), self::m8gn_12xlarge(), self::m8gn_16xlarge(), self::m8gn_24xlarge(), self::m8gn_2xlarge(), self::m8gn_48xlarge(), self::m8gn_4xlarge(), self::m8gn_8xlarge(), self::m8gn_large(), self::m8gn_medium(), self::m8gn_xlarge(), self::m8gn_metal_24xl(), self::m8gn_metal_48xl(), self::x8aedz_12xlarge(), self::x8aedz_24xlarge(), self::x8aedz_3xlarge(), self::x8aedz_6xlarge(), self::x8aedz_large(), self::x8aedz_metal_12xl(), self::x8aedz_metal_24xl(), self::x8aedz_xlarge(), self::m8azn_medium(), self::m8azn_large(), self::m8azn_xlarge(), self::m8azn_3xlarge(), self::m8azn_6xlarge(), self::m8azn_12xlarge(), self::m8azn_24xlarge(), self::m8azn_metal_12xl(), self::m8azn_metal_24xl(), self::x8i_large(), self::x8i_xlarge(), self::x8i_2xlarge(), self::x8i_4xlarge(), self::x8i_8xlarge(), self::x8i_12xlarge(), self::x8i_16xlarge(), self::x8i_24xlarge(), self::x8i_32xlarge(), self::x8i_48xlarge(), self::x8i_64xlarge(), self::x8i_96xlarge(), self::x8i_metal_48xl(), self::x8i_metal_96xl(), self::mac_m4max_metal(), self::g7e_2xlarge(), self::g7e_4xlarge(), self::g7e_8xlarge(), self::g7e_12xlarge(), self::g7e_24xlarge(), self::g7e_48xlarge(), self::r8id_large(), self::r8id_xlarge(), self::r8id_2xlarge(), self::r8id_4xlarge(), self::r8id_8xlarge(), self::r8id_12xlarge(), self::r8id_16xlarge(), self::r8id_24xlarge(), self::r8id_32xlarge(), self::r8id_48xlarge(), self::r8id_96xlarge(), self::r8id_metal_48xl(), self::r8id_metal_96xl(), self::c8id_large(), self::c8id_xlarge(), self::c8id_2xlarge(), self::c8id_4xlarge(), self::c8id_8xlarge(), self::c8id_12xlarge(), self::c8id_16xlarge(), self::c8id_24xlarge(), self::c8id_32xlarge(), self::c8id_48xlarge(), self::c8id_96xlarge(), self::c8id_metal_48xl(), self::c8id_metal_96xl(), self::m8id_large(), self::m8id_xlarge(), self::m8id_2xlarge(), self::m8id_4xlarge(), self::m8id_8xlarge(), self::m8id_12xlarge(), self::m8id_16xlarge(), self::m8id_24xlarge(), self::m8id_32xlarge(), self::m8id_48xlarge(), self::m8id_96xlarge(), self::m8id_metal_48xl(), self::m8id_metal_96xl(), self::hpc8a_96xlarge(), self::c8in_large(), self::c8in_xlarge(), self::c8in_2xlarge(), self::c8in_4xlarge(), self::c8in_8xlarge(), self::c8in_12xlarge(), self::c8in_16xlarge(), self::c8in_24xlarge(), self::c8in_32xlarge(), self::c8in_48xlarge(), self::c8in_96xlarge(), self::c8in_metal_48xl(), self::c8in_metal_96xl(), self::c8ib_large(), self::c8ib_xlarge(), self::c8ib_2xlarge(), self::c8ib_4xlarge(), self::c8ib_8xlarge(), self::c8ib_12xlarge(), self::c8ib_16xlarge(), self::c8ib_24xlarge(), self::c8ib_32xlarge(), self::c8ib_48xlarge(), self::c8ib_96xlarge(), self::c8ib_metal_48xl(), self::c8ib_metal_96xl(), self::r8in_large(), self::r8in_xlarge(), self::r8in_2xlarge(), self::r8in_4xlarge(), self::r8in_8xlarge(), self::r8in_12xlarge(), self::r8in_16xlarge(), self::r8in_24xlarge(), self::r8in_32xlarge(), self::r8in_48xlarge(), self::r8in_96xlarge(), self::r8ib_large(), self::r8ib_xlarge(), self::r8ib_2xlarge(), self::r8ib_4xlarge(), self::r8ib_8xlarge(), self::r8ib_12xlarge(), self::r8ib_16xlarge(), self::r8ib_24xlarge(), self::r8ib_32xlarge(), self::r8ib_48xlarge(), self::r8ib_96xlarge(), self::m8in_large(), self::m8in_xlarge(), self::m8in_2xlarge(), self::m8in_4xlarge(), self::m8in_8xlarge(), self::m8in_12xlarge(), self::m8in_16xlarge(), self::m8in_24xlarge(), self::m8in_32xlarge(), self::m8in_48xlarge(), self::m8in_96xlarge(), self::m8ib_large(), self::m8ib_xlarge(), self::m8ib_2xlarge(), self::m8ib_4xlarge(), self::m8ib_8xlarge(), self::m8ib_12xlarge(), self::m8ib_16xlarge(), self::m8ib_24xlarge(), self::m8ib_32xlarge(), self::m8ib_48xlarge(), self::m8ib_96xlarge(), self::m8ine_large(), self::m8ine_xlarge(), self::m8ine_2xlarge(), self::m8ine_4xlarge(), self::m8ine_8xlarge(), self::m8ine_12xlarge(), self::c8ine_large(), self::c8ine_xlarge(), self::c8ine_2xlarge(), self::c8ine_4xlarge(), self::c8ine_8xlarge(), self::c8ine_12xlarge(), self::m8idn_large(), self::m8idn_xlarge(), self::m8idn_2xlarge(), self::m8idn_4xlarge(), self::m8idn_8xlarge(), self::m8idn_12xlarge(), self::m8idn_16xlarge(), self::m8idn_24xlarge(), self::m8idn_32xlarge(), self::m8idn_48xlarge(), self::m8idn_96xlarge(), self::r8idn_large(), self::r8idn_xlarge(), self::r8idn_2xlarge(), self::r8idn_4xlarge(), self::r8idn_8xlarge(), self::r8idn_12xlarge(), self::r8idn_16xlarge(), self::r8idn_24xlarge(), self::r8idn_32xlarge(), self::r8idn_48xlarge(), self::r8idn_96xlarge(), self::m8idb_large(), self::m8idb_xlarge(), self::m8idb_2xlarge(), self::m8idb_4xlarge(), self::m8idb_8xlarge(), self::m8idb_12xlarge(), self::m8idb_16xlarge(), self::m8idb_24xlarge(), self::m8idb_32xlarge(), self::m8idb_48xlarge(), self::m8idb_96xlarge(), self::r8idb_large(), self::r8idb_xlarge(), self::r8idb_2xlarge(), self::r8idb_4xlarge(), self::r8idb_8xlarge(), self::r8idb_12xlarge(), self::r8idb_16xlarge(), self::r8idb_24xlarge(), self::r8idb_32xlarge(), self::r8idb_48xlarge(), self::r8idb_96xlarge(), self::mac_m3ultra_metal(), self::m9g_large(), self::m9g_xlarge(), self::m9g_2xlarge(), self::m9g_4xlarge(), self::m9g_8xlarge(), self::m9g_12xlarge(), self::m9g_16xlarge(), self::m9g_24xlarge(), self::m9g_48xlarge(), self::m9g_metal_24xl(), self::m9g_metal_48xl(), self::m9gd_large(), self::m9gd_xlarge(), self::m9gd_2xlarge(), self::m9gd_4xlarge(), self::m9gd_8xlarge(), self::m9gd_12xlarge(), self::m9gd_16xlarge(), self::m9gd_24xlarge(), self::m9gd_48xlarge(), self::m9gd_metal_24xl(), self::m9gd_metal_48xl(), self::r8in_metal_48xl(), self::r8in_metal_96xl(), self::r8ib_metal_48xl(), self::r8ib_metal_96xl(), self::r8idn_metal_48xl(), self::r8idn_metal_96xl(), self::r8idb_metal_48xl(), self::r8idb_metal_96xl(), self::m8in_metal_48xl(), self::m8in_metal_96xl(), self::m8ib_metal_48xl(), self::m8ib_metal_96xl(), self::m8idn_metal_48xl(), self::m8idn_metal_96xl(), self::m8idb_metal_48xl(), self::m8idb_metal_96xl(), self::g7_2xlarge(), self::g7_4xlarge(), self::g7_8xlarge(), self::g7_12xlarge(), self::g7_24xlarge(), self::g7_48xlarge(), self::c9g_medium(), self::c9g_large(), self::c9g_xlarge(), self::c9g_2xlarge(), self::c9g_4xlarge(), self::c9g_8xlarge(), self::c9g_12xlarge(), self::c9g_16xlarge(), self::c9g_24xlarge(), self::c9g_48xlarge(), self::c9g_metal_48xl(), self::c9gd_medium(), self::c9gd_large(), self::c9gd_xlarge(), self::c9gd_2xlarge(), self::c9gd_4xlarge(), self::c9gd_8xlarge(), self::c9gd_12xlarge(), self::c9gd_16xlarge(), self::c9gd_24xlarge(), self::c9gd_48xlarge(), self::c9gd_metal_48xl(), self::r9g_medium(), self::r9g_large(), self::r9g_xlarge(), self::r9g_2xlarge(), self::r9g_4xlarge(), self::r9g_8xlarge(), self::r9g_12xlarge(), self::r9g_16xlarge(), self::r9g_24xlarge(), self::r9g_48xlarge(), self::r9g_metal_48xl(), self::r9gd_medium(), self::r9gd_large(), self::r9gd_xlarge(), self::r9gd_2xlarge(), self::r9gd_4xlarge(), self::r9gd_8xlarge(), self::r9gd_12xlarge(), self::r9gd_16xlarge(), self::r9gd_24xlarge(), self::r9gd_48xlarge(), self::r9gd_metal_48xl(), self::m9g_medium(), self::t8i_nano(), self::t8i_micro(), self::t8i_small(), self::t8i_medium(), self::i8g_metal_48xl(), self::r8gb_48xlarge(), self::r8gb_metal_48xl(), self::m9gd_medium(), self::trn2u_48xlarge()];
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
        return Schemas::instanceType();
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
