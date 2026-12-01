<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\SsoOidc;

use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\TypeRegistryDeserializeTrait;
use Smithy\Core\Serde\TypeRegistryInterface;

/**
 * Shape-ID registry for the SsoOidc service.
 *
 * Populated once at codegen time from the service closure. Callers
 * use `schemaFor` for lazy schema resolution, `classFor` for the
 * class name when they need to reflect on the generated type, and
 * `shapeIdFor` for the inverse lookup keyed by class. `deserialize`
 * builds the registered shape that a document's discriminator names.
 */
final class SsoOidcTypeRegistry implements TypeRegistryInterface
{
    use TypeRegistryDeserializeTrait;

    /**
     * @var array<string, class-string>
     */
    private const CLASSES_BY_SHAPE_ID = [
        'com.amazonaws.ssooidc#AccessDeniedException' => 'Aws\\Services\\SsoOidc\\Exception\\AccessDeniedException',
        'com.amazonaws.ssooidc#AccessDeniedExceptionReason' => 'Aws\\Services\\SsoOidc\\Shape\\AccessDeniedExceptionReason',
        'com.amazonaws.ssooidc#AuthorizationPendingException' => 'Aws\\Services\\SsoOidc\\Exception\\AuthorizationPendingException',
        'com.amazonaws.ssooidc#AwsAdditionalDetails' => 'Aws\\Services\\SsoOidc\\Shape\\AwsAdditionalDetails',
        'com.amazonaws.ssooidc#CreateTokenRequest' => 'Aws\\Services\\SsoOidc\\Input\\CreateTokenRequest',
        'com.amazonaws.ssooidc#CreateTokenResponse' => 'Aws\\Services\\SsoOidc\\Output\\CreateTokenResponse',
        'com.amazonaws.ssooidc#CreateTokenWithIAMRequest' => 'Aws\\Services\\SsoOidc\\Input\\CreateTokenWithIAMRequest',
        'com.amazonaws.ssooidc#CreateTokenWithIAMResponse' => 'Aws\\Services\\SsoOidc\\Output\\CreateTokenWithIAMResponse',
        'com.amazonaws.ssooidc#ExpiredTokenException' => 'Aws\\Services\\SsoOidc\\Exception\\ExpiredTokenException',
        'com.amazonaws.ssooidc#InternalServerException' => 'Aws\\Services\\SsoOidc\\Exception\\InternalServerException',
        'com.amazonaws.ssooidc#InvalidClientException' => 'Aws\\Services\\SsoOidc\\Exception\\InvalidClientException',
        'com.amazonaws.ssooidc#InvalidClientMetadataException' => 'Aws\\Services\\SsoOidc\\Exception\\InvalidClientMetadataException',
        'com.amazonaws.ssooidc#InvalidGrantException' => 'Aws\\Services\\SsoOidc\\Exception\\InvalidGrantException',
        'com.amazonaws.ssooidc#InvalidRedirectUriException' => 'Aws\\Services\\SsoOidc\\Exception\\InvalidRedirectUriException',
        'com.amazonaws.ssooidc#InvalidRequestException' => 'Aws\\Services\\SsoOidc\\Exception\\InvalidRequestException',
        'com.amazonaws.ssooidc#InvalidRequestExceptionReason' => 'Aws\\Services\\SsoOidc\\Shape\\InvalidRequestExceptionReason',
        'com.amazonaws.ssooidc#InvalidRequestRegionException' => 'Aws\\Services\\SsoOidc\\Exception\\InvalidRequestRegionException',
        'com.amazonaws.ssooidc#InvalidScopeException' => 'Aws\\Services\\SsoOidc\\Exception\\InvalidScopeException',
        'com.amazonaws.ssooidc#RegisterClientRequest' => 'Aws\\Services\\SsoOidc\\Input\\RegisterClientRequest',
        'com.amazonaws.ssooidc#RegisterClientResponse' => 'Aws\\Services\\SsoOidc\\Output\\RegisterClientResponse',
        'com.amazonaws.ssooidc#SlowDownException' => 'Aws\\Services\\SsoOidc\\Exception\\SlowDownException',
        'com.amazonaws.ssooidc#StartDeviceAuthorizationRequest' => 'Aws\\Services\\SsoOidc\\Input\\StartDeviceAuthorizationRequest',
        'com.amazonaws.ssooidc#StartDeviceAuthorizationResponse' => 'Aws\\Services\\SsoOidc\\Output\\StartDeviceAuthorizationResponse',
        'com.amazonaws.ssooidc#UnauthorizedClientException' => 'Aws\\Services\\SsoOidc\\Exception\\UnauthorizedClientException',
        'com.amazonaws.ssooidc#UnsupportedGrantTypeException' => 'Aws\\Services\\SsoOidc\\Exception\\UnsupportedGrantTypeException'
    ];

    /**
     * @var array<class-string, string>
     */
    private const SHAPE_IDS_BY_CLASS = [
        'Aws\\Services\\SsoOidc\\Exception\\AccessDeniedException' => 'com.amazonaws.ssooidc#AccessDeniedException',
        'Aws\\Services\\SsoOidc\\Shape\\AccessDeniedExceptionReason' => 'com.amazonaws.ssooidc#AccessDeniedExceptionReason',
        'Aws\\Services\\SsoOidc\\Exception\\AuthorizationPendingException' => 'com.amazonaws.ssooidc#AuthorizationPendingException',
        'Aws\\Services\\SsoOidc\\Shape\\AwsAdditionalDetails' => 'com.amazonaws.ssooidc#AwsAdditionalDetails',
        'Aws\\Services\\SsoOidc\\Input\\CreateTokenRequest' => 'com.amazonaws.ssooidc#CreateTokenRequest',
        'Aws\\Services\\SsoOidc\\Output\\CreateTokenResponse' => 'com.amazonaws.ssooidc#CreateTokenResponse',
        'Aws\\Services\\SsoOidc\\Input\\CreateTokenWithIAMRequest' => 'com.amazonaws.ssooidc#CreateTokenWithIAMRequest',
        'Aws\\Services\\SsoOidc\\Output\\CreateTokenWithIAMResponse' => 'com.amazonaws.ssooidc#CreateTokenWithIAMResponse',
        'Aws\\Services\\SsoOidc\\Exception\\ExpiredTokenException' => 'com.amazonaws.ssooidc#ExpiredTokenException',
        'Aws\\Services\\SsoOidc\\Exception\\InternalServerException' => 'com.amazonaws.ssooidc#InternalServerException',
        'Aws\\Services\\SsoOidc\\Exception\\InvalidClientException' => 'com.amazonaws.ssooidc#InvalidClientException',
        'Aws\\Services\\SsoOidc\\Exception\\InvalidClientMetadataException' => 'com.amazonaws.ssooidc#InvalidClientMetadataException',
        'Aws\\Services\\SsoOidc\\Exception\\InvalidGrantException' => 'com.amazonaws.ssooidc#InvalidGrantException',
        'Aws\\Services\\SsoOidc\\Exception\\InvalidRedirectUriException' => 'com.amazonaws.ssooidc#InvalidRedirectUriException',
        'Aws\\Services\\SsoOidc\\Exception\\InvalidRequestException' => 'com.amazonaws.ssooidc#InvalidRequestException',
        'Aws\\Services\\SsoOidc\\Shape\\InvalidRequestExceptionReason' => 'com.amazonaws.ssooidc#InvalidRequestExceptionReason',
        'Aws\\Services\\SsoOidc\\Exception\\InvalidRequestRegionException' => 'com.amazonaws.ssooidc#InvalidRequestRegionException',
        'Aws\\Services\\SsoOidc\\Exception\\InvalidScopeException' => 'com.amazonaws.ssooidc#InvalidScopeException',
        'Aws\\Services\\SsoOidc\\Input\\RegisterClientRequest' => 'com.amazonaws.ssooidc#RegisterClientRequest',
        'Aws\\Services\\SsoOidc\\Output\\RegisterClientResponse' => 'com.amazonaws.ssooidc#RegisterClientResponse',
        'Aws\\Services\\SsoOidc\\Exception\\SlowDownException' => 'com.amazonaws.ssooidc#SlowDownException',
        'Aws\\Services\\SsoOidc\\Input\\StartDeviceAuthorizationRequest' => 'com.amazonaws.ssooidc#StartDeviceAuthorizationRequest',
        'Aws\\Services\\SsoOidc\\Output\\StartDeviceAuthorizationResponse' => 'com.amazonaws.ssooidc#StartDeviceAuthorizationResponse',
        'Aws\\Services\\SsoOidc\\Exception\\UnauthorizedClientException' => 'com.amazonaws.ssooidc#UnauthorizedClientException',
        'Aws\\Services\\SsoOidc\\Exception\\UnsupportedGrantTypeException' => 'com.amazonaws.ssooidc#UnsupportedGrantTypeException'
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
