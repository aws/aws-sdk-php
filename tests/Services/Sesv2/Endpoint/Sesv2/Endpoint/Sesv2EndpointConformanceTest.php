<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Services\Sesv2\Endpoint;

use Aws\Services\Sesv2\Endpoint\Sesv2EndpointBytecode;
use Aws\Tests\Core\Endpoint\EndpointConformanceTestCase;
use Smithy\Client\Endpoint\Bytecode\Bytecode;

/**
 * @generated Do not edit.
 */
final class Sesv2EndpointConformanceTest extends EndpointConformanceTestCase
{
    protected static function generatedBytecode(): Bytecode
    {
        return Sesv2EndpointBytecode::get();
    }

    protected static function fixturePath(): string
    {
        return __DIR__ . '/fixtures/endpoint-tests.php';
    }
}
