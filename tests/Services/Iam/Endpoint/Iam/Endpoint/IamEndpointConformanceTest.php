<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Services\Iam\Endpoint;

use Aws\Services\Iam\Endpoint\IamEndpointBytecode;
use Aws\Tests\Core\Endpoint\EndpointConformanceTestCase;
use Smithy\Client\Endpoint\Bytecode\Bytecode;

/**
 * @generated Do not edit.
 */
final class IamEndpointConformanceTest extends EndpointConformanceTestCase
{
    protected static function generatedBytecode(): Bytecode
    {
        return IamEndpointBytecode::get();
    }

    protected static function fixturePath(): string
    {
        return __DIR__ . '/fixtures/endpoint-tests.php';
    }
}
