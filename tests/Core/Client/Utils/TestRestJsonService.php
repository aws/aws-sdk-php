<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Client\Utils;

use Smithy\Core\Serde\Schema;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ServiceInterface;
use Smithy\Core\Shape\ShapeType;
use Smithy\Protocol\Aws\RestJsonClientProtocol;

/**
 * restJson1 service with no operations, for building test protocols.
 */
final class TestRestJsonService implements ServiceInterface
{
    private static ?self $instance = null;
    private static ?Schema $schema = null;

    private function __construct() {}

    public static function instance(): self
    {
        return self::$instance ??= new self();
    }

    public function getName(): string
    {
        return 'TestService';
    }

    public function getId(): string
    {
        return 'smithy.tests#TestService';
    }

    public function getVersion(): string
    {
        return '1';
    }

    public function getSchema(): Schema
    {
        return self::$schema ??= new Schema(
            id: $this->getId(),
            type: ShapeType::Service,
            traitsById: [RestJsonClientProtocol::ID => []]
        );
    }

    public function getOperations(): array
    {
        return [];
    }

    public function getOperation(string $name): ?OperationInterface
    {
        return null;
    }
}
