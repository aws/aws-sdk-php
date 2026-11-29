<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Operation;

use Aws\Services\Sts\Exception\JWTPayloadSizeExceededException;
use Aws\Services\Sts\Exception\OutboundWebIdentityFederationDisabledException;
use Aws\Services\Sts\Exception\SessionDurationEscalationException;
use Aws\Services\Sts\Exception\StsException;
use Aws\Services\Sts\Input\GetWebIdentityTokenRequest;
use Aws\Services\Sts\Output\GetWebIdentityTokenResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Returns a signed JSON Web Token (JWT) that represents the calling Amazon Web Services identity or, if you set
 * SubjectMode to OriginIdentity, the human user or workload on whose behalf the calling session acts. The returned JWT
 * can be used to authenticate with external services that support OIDC discovery. The token is signed by Amazon Web
 * Services STS and can be publicly verified using the verification keys published at the issuer's JWKS endpoint. The
 * sub (subject) claim contains the identity that SubjectMode selects. Whichever subject mode you use, the principal_id
 * claim under the https://sts.amazonaws.com/ namespace contains the ARN of the principal that requested the token, when
 * that principal has an ARN. For a role session, this is the ARN of the role. The GetWebIdentityToken API is not
 * available on the STS Global endpoint.
 */
final class GetWebIdentityTokenOperation implements OperationInterface
{
    public const NAME = 'GetWebIdentityToken';
    public const ID = 'com.amazonaws.sts#GetWebIdentityToken';
    public const SERVICE_ID = 'com.amazonaws.sts#AWSSecurityTokenServiceV20110615';
    public const INPUT_CLASS = GetWebIdentityTokenRequest::class;
    public const OUTPUT_CLASS = GetWebIdentityTokenResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4',
        'aws.auth#sigv4a'
    ];
    public const ERRORS = [
        'com.amazonaws.sts#JWTPayloadSizeExceededException' => 'com.amazonaws.sts#JWTPayloadSizeExceededException',
        'JWTPayloadSizeExceededException' => 'com.amazonaws.sts#JWTPayloadSizeExceededException',
        'com.amazonaws.sts#OutboundWebIdentityFederationDisabledException' => 'com.amazonaws.sts#OutboundWebIdentityFederationDisabledException',
        'OutboundWebIdentityFederationDisabledException' => 'com.amazonaws.sts#OutboundWebIdentityFederationDisabledException',
        'com.amazonaws.sts#SessionDurationEscalationException' => 'com.amazonaws.sts#SessionDurationEscalationException',
        'SessionDurationEscalationException' => 'com.amazonaws.sts#SessionDurationEscalationException'
    ];
    public const TARGET = 'GetWebIdentityToken';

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
            id: 'com.amazonaws.sts#GetWebIdentityToken',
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
        return GetWebIdentityTokenRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return GetWebIdentityTokenResponse::schema();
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
            JWTPayloadSizeExceededException::schema(),
            OutboundWebIdentityFederationDisabledException::schema(),
            SessionDurationEscalationException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return GetWebIdentityTokenRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return GetWebIdentityTokenResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.sts#JWTPayloadSizeExceededException' => JWTPayloadSizeExceededException::schema(),
            'JWTPayloadSizeExceededException' => JWTPayloadSizeExceededException::schema(),
            'com.amazonaws.sts#OutboundWebIdentityFederationDisabledException' => OutboundWebIdentityFederationDisabledException::schema(),
            'OutboundWebIdentityFederationDisabledException' => OutboundWebIdentityFederationDisabledException::schema(),
            'com.amazonaws.sts#SessionDurationEscalationException' => SessionDurationEscalationException::schema(),
            'SessionDurationEscalationException' => SessionDurationEscalationException::schema(),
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
