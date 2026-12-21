<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Operation;

use Aws\Services\Sts\Exception\ResourceNotFoundException;
use Aws\Services\Sts\Exception\StsException;
use Aws\Services\Sts\Input\GetTrustBundlesRequest;
use Aws\Services\Sts\Output\GetTrustBundlesResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Returns the trust bundles for a workload identity provider. Relying parties use a trust bundle to verify the
 * X509-SVIDs and JWT-SVIDs of the workloads of that provider. For more information, see GetCertificate and
 * GetWebIdentityToken. A trust bundle contains the public keys that the provider currently publishes. Amazon Web
 * Services STS publishes the key of a new signer before the signer starts signing. After a signer stops signing, Amazon
 * Web Services STS continues to publish its key for at least as long as any certificate or token that it signed is
 * valid. Get the trust bundle again at the interval in its spiffe_refresh_hint value, and trust every key that it
 * contains. If the provider has no signers, the trust bundle contains no keys. You can get the trust bundles for a
 * provider that your account owns. For a provider that an organization owns, you can get its trust bundles from any
 * account in that organization. If you specify a provider that doesn't exist or that is outside that scope, the request
 * fails with ResourceNotFoundException. You can call GetTrustBundles with long-term or temporary credentials. You must
 * have permission for the sts:GetTrustBundles action. The action doesn't support resource-level permissions. The
 * GetTrustBundles API is not available on the STS global endpoint. Send requests to an STS endpoint in an Amazon Web
 * Services Region.
 */
final class GetTrustBundlesOperation implements OperationInterface
{
    public const NAME = 'GetTrustBundles';
    public const ID = 'com.amazonaws.sts#GetTrustBundles';
    public const SERVICE_ID = 'com.amazonaws.sts#AWSSecurityTokenServiceV20110615';
    public const INPUT_CLASS = GetTrustBundlesRequest::class;
    public const OUTPUT_CLASS = GetTrustBundlesResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4',
        'aws.auth#sigv4a'
    ];
    public const ERRORS = [
        'com.amazonaws.sts#ResourceNotFoundException' => 'com.amazonaws.sts#ResourceNotFoundException',
        'ResourceNotFoundException' => 'com.amazonaws.sts#ResourceNotFoundException'
    ];
    public const TARGET = 'GetTrustBundles';

    private static ?self $INSTANCE = null;
    private static ?Schema $SCHEMA = null;

    public static function instance(): self
    {
        return self::$INSTANCE ??= new self();
    }

    private function __construct() {}

    public function getName(): string
    {
        return self::NAME;
    }

    public function getId(): string
    {
        return self::ID;
    }

    public function getServiceId(): string
    {
        return self::SERVICE_ID;
    }

    public function getServiceExceptionClass(): string
    {
        return StsException::class;
    }

    public function getRuntimeIdentity(): string
    {
        return self::class;
    }

    public function getEffectiveAuthSchemes(): array
    {
        return self::AUTH_SCHEMES;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return self::$SCHEMA ??= new Schema(
            id: 'com.amazonaws.sts#GetTrustBundles',
            type: ShapeType::Operation,
            traits: [
                Schema::T_ERRORS => self::ERRORS
            ]
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return GetTrustBundlesRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return GetTrustBundlesResponse::schema();
    }

    public function getOutputSchema(): Schema
    {
        return self::outputSchema();
    }

    /**
     * @return list<Schema> Modeled error schemas.
     */
    public function getErrorSchemas(): array
    {
        return [
            ResourceNotFoundException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return GetTrustBundlesRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return GetTrustBundlesResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.sts#ResourceNotFoundException' => ResourceNotFoundException::schema(),
            'ResourceNotFoundException' => ResourceNotFoundException::schema(),
            default => null
        };
    }

    public function getInputStreamMember(): ?Schema
    {
        return null;
    }

    public function getOutputStreamMember(): ?Schema
    {
        return null;
    }
}
