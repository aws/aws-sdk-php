<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sso;

use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\TypeRegistryDeserializeTrait;
use Smithy\Core\Serde\TypeRegistryInterface;

/**
 * Shape-ID registry for the Sso service.
 *
 * Populated once at codegen time from the service closure. Callers
 * use `schemaFor` for lazy schema resolution, `classFor` for the
 * class name when they need to reflect on the generated type, and
 * `shapeIdFor` for the inverse lookup keyed by class. `deserialize`
 * builds the registered shape that a document's discriminator names.
 */
final class SsoTypeRegistry implements TypeRegistryInterface
{
    use TypeRegistryDeserializeTrait;

    /**
     * @var array<string, class-string>
     */
    private const CLASSES_BY_SHAPE_ID = [
        'com.amazonaws.sso#AccountInfo' => 'Aws\\Services\\Sso\\Shape\\AccountInfo',
        'com.amazonaws.sso#GetRoleCredentialsRequest' => 'Aws\\Services\\Sso\\Input\\GetRoleCredentialsRequest',
        'com.amazonaws.sso#GetRoleCredentialsResponse' => 'Aws\\Services\\Sso\\Output\\GetRoleCredentialsResponse',
        'com.amazonaws.sso#InvalidRequestException' => 'Aws\\Services\\Sso\\Exception\\InvalidRequestException',
        'com.amazonaws.sso#ListAccountRolesRequest' => 'Aws\\Services\\Sso\\Input\\ListAccountRolesRequest',
        'com.amazonaws.sso#ListAccountRolesResponse' => 'Aws\\Services\\Sso\\Output\\ListAccountRolesResponse',
        'com.amazonaws.sso#ListAccountsRequest' => 'Aws\\Services\\Sso\\Input\\ListAccountsRequest',
        'com.amazonaws.sso#ListAccountsResponse' => 'Aws\\Services\\Sso\\Output\\ListAccountsResponse',
        'com.amazonaws.sso#LogoutRequest' => 'Aws\\Services\\Sso\\Input\\LogoutRequest',
        'com.amazonaws.sso#ResourceNotFoundException' => 'Aws\\Services\\Sso\\Exception\\ResourceNotFoundException',
        'com.amazonaws.sso#RoleCredentials' => 'Aws\\Services\\Sso\\Shape\\RoleCredentials',
        'com.amazonaws.sso#RoleInfo' => 'Aws\\Services\\Sso\\Shape\\RoleInfo',
        'com.amazonaws.sso#TooManyRequestsException' => 'Aws\\Services\\Sso\\Exception\\TooManyRequestsException',
        'com.amazonaws.sso#UnauthorizedException' => 'Aws\\Services\\Sso\\Exception\\UnauthorizedException'
    ];

    /**
     * @var array<class-string, string>
     */
    private const SHAPE_IDS_BY_CLASS = [
        'Aws\\Services\\Sso\\Shape\\AccountInfo' => 'com.amazonaws.sso#AccountInfo',
        'Aws\\Services\\Sso\\Input\\GetRoleCredentialsRequest' => 'com.amazonaws.sso#GetRoleCredentialsRequest',
        'Aws\\Services\\Sso\\Output\\GetRoleCredentialsResponse' => 'com.amazonaws.sso#GetRoleCredentialsResponse',
        'Aws\\Services\\Sso\\Exception\\InvalidRequestException' => 'com.amazonaws.sso#InvalidRequestException',
        'Aws\\Services\\Sso\\Input\\ListAccountRolesRequest' => 'com.amazonaws.sso#ListAccountRolesRequest',
        'Aws\\Services\\Sso\\Output\\ListAccountRolesResponse' => 'com.amazonaws.sso#ListAccountRolesResponse',
        'Aws\\Services\\Sso\\Input\\ListAccountsRequest' => 'com.amazonaws.sso#ListAccountsRequest',
        'Aws\\Services\\Sso\\Output\\ListAccountsResponse' => 'com.amazonaws.sso#ListAccountsResponse',
        'Aws\\Services\\Sso\\Input\\LogoutRequest' => 'com.amazonaws.sso#LogoutRequest',
        'Aws\\Services\\Sso\\Exception\\ResourceNotFoundException' => 'com.amazonaws.sso#ResourceNotFoundException',
        'Aws\\Services\\Sso\\Shape\\RoleCredentials' => 'com.amazonaws.sso#RoleCredentials',
        'Aws\\Services\\Sso\\Shape\\RoleInfo' => 'com.amazonaws.sso#RoleInfo',
        'Aws\\Services\\Sso\\Exception\\TooManyRequestsException' => 'com.amazonaws.sso#TooManyRequestsException',
        'Aws\\Services\\Sso\\Exception\\UnauthorizedException' => 'com.amazonaws.sso#UnauthorizedException'
    ];

    /**
     * Return the generated class name for a Smithy shape ID,
     * or null when the ID is unknown to this service.
     */
    public function classFor(string $shapeId): ?string
    {
        return self::CLASSES_BY_SHAPE_ID[$shapeId] ?? null;
    }

    /**
     * Return the Smithy shape ID for a generated class.
     * Returns null when this codegen run did not produce the class.
     *
     * @param class-string $class
     */
    public function shapeIdFor(string $class): ?string
    {
        return self::SHAPE_IDS_BY_CLASS[$class] ?? null;
    }

    /**
     * Resolve a shape ID to its `Schema` object. Uses the generated
     * class's lazy `schema()` static, so schemas are only built the
     * first time they are accessed.
     *
     * Returns null when the shape ID is not registered.
     */
    public function schemaFor(string $shapeId): ?Schema
    {
        $class = self::CLASSES_BY_SHAPE_ID[$shapeId] ?? null;
        if ($class === null) {
            return null;
        }
        return \method_exists($class, 'schema') ? $class::schema() : null;
    }

    /**
     * Iterate every registered (shape ID, class-string) pair. Useful
     * for building higher-level indexes on top of the registry (a
     * category-scoped subset, a namespace filter, etc.).
     *
     * @return array<string, class-string>
     */
    public function all(): array
    {
        return self::CLASSES_BY_SHAPE_ID;
    }
}
