<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Operation;

use Aws\Services\Sts\Exception\MalformedCertificateSigningRequestException;
use Aws\Services\Sts\Exception\RegionalSignerUnavailableException;
use Aws\Services\Sts\Exception\SignerNotConfiguredException;
use Aws\Services\Sts\Exception\StsException;
use Aws\Services\Sts\Input\GetCertificateRequest;
use Aws\Services\Sts\Output\GetCertificateResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Returns an X.509 SPIFFE Verifiable Identity Document (X509-SVID) for the workload identity of the calling session.
 * Your workload can use the certificate to prove its identity to peers, for example in mutual TLS (mTLS). The X.509
 * signer of the workload identity provider that issued the workload identity of the session signs the certificate in
 * the Amazon Web Services Region that you send the request to. You can call GetCertificate only with temporary
 * credentials for a role session that has a workload identity, and the workload identity provider must use the SPIFFE
 * naming scheme. You can't call it with long-term IAM user credentials or with federated user credentials from
 * GetFederationToken. Amazon Web Services STS denies the request if the calling session doesn't have a workload
 * identity. Amazon Web Services STS also denies the request if the workload identity template or provider of the
 * session no longer exists. Amazon Web Services STS takes the identity in the certificate from the calling session, not
 * from the request. Amazon Web Services STS uses only the public key from the certificate signing request (CSR) that
 * you provide. The certificate chain in the response can include the root certificate authority (CA) certificate, so
 * don't use it as a source of trust anchors. To verify certificates that Amazon Web Services STS issues, get trust
 * anchors only from GetTrustBundles. To call GetCertificate, you must have permission for the sts:GetCertificate
 * action. Because Amazon Web Services STS issues the certificate on your behalf, you must also have permission for the
 * acm-pca:IssueCertificate and acm-pca:GetCertificate actions on the certificate authority (CA) that the signer of the
 * workload identity provider uses. Amazon Web Services STS returns some errors from Amazon Web Services Private CA to
 * you. If Amazon Web Services Private CA denies the request, the request fails with an access denied error. Check your
 * permissions on the CA. If the account that owns the CA has exceeded its Amazon Web Services Private CA quota for
 * issuing certificates, the request fails with a throttling error. Check the quotas for Amazon Web Services Private CA
 * in that account. The GetCertificate API is not available on the STS global endpoint. Send requests to an STS endpoint
 * in an Amazon Web Services Region.
 */
final class GetCertificateOperation implements OperationInterface
{
    public const NAME = 'GetCertificate';
    public const ID = 'com.amazonaws.sts#GetCertificate';
    public const SERVICE_ID = 'com.amazonaws.sts#AWSSecurityTokenServiceV20110615';
    public const INPUT_CLASS = GetCertificateRequest::class;
    public const OUTPUT_CLASS = GetCertificateResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4',
        'aws.auth#sigv4a'
    ];
    public const ERRORS = [
        'com.amazonaws.sts#MalformedCertificateSigningRequestException' => 'com.amazonaws.sts#MalformedCertificateSigningRequestException',
        'MalformedCertificateSigningRequestException' => 'com.amazonaws.sts#MalformedCertificateSigningRequestException',
        'com.amazonaws.sts#RegionalSignerUnavailableException' => 'com.amazonaws.sts#RegionalSignerUnavailableException',
        'RegionalSignerUnavailableException' => 'com.amazonaws.sts#RegionalSignerUnavailableException',
        'com.amazonaws.sts#SignerNotConfiguredException' => 'com.amazonaws.sts#SignerNotConfiguredException',
        'SignerNotConfiguredException' => 'com.amazonaws.sts#SignerNotConfiguredException'
    ];
    public const TARGET = 'GetCertificate';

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
            id: 'com.amazonaws.sts#GetCertificate',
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
        return GetCertificateRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return GetCertificateResponse::schema();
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
            MalformedCertificateSigningRequestException::schema(),
            RegionalSignerUnavailableException::schema(),
            SignerNotConfiguredException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return GetCertificateRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return GetCertificateResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.sts#MalformedCertificateSigningRequestException' => MalformedCertificateSigningRequestException::schema(),
            'MalformedCertificateSigningRequestException' => MalformedCertificateSigningRequestException::schema(),
            'com.amazonaws.sts#RegionalSignerUnavailableException' => RegionalSignerUnavailableException::schema(),
            'RegionalSignerUnavailableException' => RegionalSignerUnavailableException::schema(),
            'com.amazonaws.sts#SignerNotConfiguredException' => SignerNotConfiguredException::schema(),
            'SignerNotConfiguredException' => SignerNotConfiguredException::schema(),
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
