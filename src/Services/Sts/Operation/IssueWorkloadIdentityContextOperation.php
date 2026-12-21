<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Operation;

use Aws\Services\Sts\Exception\InvalidAttestationDocumentException;
use Aws\Services\Sts\Exception\InvalidWorkloadIdentityConfigurationException;
use Aws\Services\Sts\Exception\StsException;
use Aws\Services\Sts\Input\IssueWorkloadIdentityContextRequest;
use Aws\Services\Sts\Output\IssueWorkloadIdentityContextResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Issues a workload identity context for a workload that an Amazon Web Services service runs for you. The service
 * passes the context to AssumeRole in ProvidedContexts to get temporary security credentials for the workload. The
 * resulting role session has the workload identity. If the workload identity provider uses the SPIFFE naming scheme,
 * your workload can then call GetCertificate, or GetWebIdentityToken with a TokenType of JWT_SVID. Amazon Web Services
 * services that run workloads call this operation with their own service credentials. You don't call it yourself. The
 * service describes the workload in an attestation document, and names a workload identity template in
 * WorkloadIdentityTemplateArn. Amazon Web Services STS builds the identity of the workload from the template and the
 * attested values. The service must also name the account and the resource that it acts for, which Amazon Web Services
 * STS makes available as the aws:SourceAccount and aws:SourceArn condition keys. For a template that an account owns,
 * the source account must be that account. For one that an organization owns, the source account must be a member of
 * that organization. Amazon Web Services STS issues the context only if the template has an attestation policy, and
 * that policy allows the calling service to issue it for the attested values. The attestation policy sees each attested
 * value as a condition key whose name begins with aws:WorkloadAttestation/aws/. If the policy doesn't allow the
 * request, or the template doesn't exist, the request fails with AccessDenied. A context can be redeemed only by the
 * service that requested it, with the same source account and source ARN, only for the role in TargetRoleArn, and only
 * until Expiration. The role session that AssumeRole returns ends no later than SessionExpiration. The trust policy of
 * the role must allow the sts:AssumeRole action for the calling service. The IssueWorkloadIdentityContext API is not
 * available on the STS global endpoint or in every partition. Send requests to an STS endpoint in an Amazon Web
 * Services Region where the API is available.
 */
final class IssueWorkloadIdentityContextOperation implements OperationInterface
{
    public const NAME = 'IssueWorkloadIdentityContext';
    public const ID = 'com.amazonaws.sts#IssueWorkloadIdentityContext';
    public const SERVICE_ID = 'com.amazonaws.sts#AWSSecurityTokenServiceV20110615';
    public const INPUT_CLASS = IssueWorkloadIdentityContextRequest::class;
    public const OUTPUT_CLASS = IssueWorkloadIdentityContextResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4',
        'aws.auth#sigv4a'
    ];
    public const ERRORS = [
        'com.amazonaws.sts#InvalidAttestationDocumentException' => 'com.amazonaws.sts#InvalidAttestationDocumentException',
        'InvalidAttestationDocumentException' => 'com.amazonaws.sts#InvalidAttestationDocumentException',
        'InvalidAttestationDocument' => 'com.amazonaws.sts#InvalidAttestationDocumentException',
        'com.amazonaws.sts#InvalidWorkloadIdentityConfigurationException' => 'com.amazonaws.sts#InvalidWorkloadIdentityConfigurationException',
        'InvalidWorkloadIdentityConfigurationException' => 'com.amazonaws.sts#InvalidWorkloadIdentityConfigurationException',
        'InvalidWorkloadIdentityConfiguration' => 'com.amazonaws.sts#InvalidWorkloadIdentityConfigurationException'
    ];
    public const TARGET = 'IssueWorkloadIdentityContext';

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
            id: 'com.amazonaws.sts#IssueWorkloadIdentityContext',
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
        return IssueWorkloadIdentityContextRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return IssueWorkloadIdentityContextResponse::schema();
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
            InvalidAttestationDocumentException::schema(),
            InvalidWorkloadIdentityConfigurationException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return IssueWorkloadIdentityContextRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return IssueWorkloadIdentityContextResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.sts#InvalidAttestationDocumentException' => InvalidAttestationDocumentException::schema(),
            'InvalidAttestationDocumentException' => InvalidAttestationDocumentException::schema(),
            'InvalidAttestationDocument' => InvalidAttestationDocumentException::schema(),
            'com.amazonaws.sts#InvalidWorkloadIdentityConfigurationException' => InvalidWorkloadIdentityConfigurationException::schema(),
            'InvalidWorkloadIdentityConfigurationException' => InvalidWorkloadIdentityConfigurationException::schema(),
            'InvalidWorkloadIdentityConfiguration' => InvalidWorkloadIdentityConfigurationException::schema(),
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
