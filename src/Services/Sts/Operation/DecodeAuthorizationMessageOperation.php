<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Operation;

use Aws\Services\Sts\Exception\InvalidAuthorizationMessageException;
use Aws\Services\Sts\Exception\StsException;
use Aws\Services\Sts\Input\DecodeAuthorizationMessageRequest;
use Aws\Services\Sts\Output\DecodeAuthorizationMessageResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Decodes additional information about the authorization status of a request from an encoded message returned in
 * response to an Amazon Web Services request. For example, if a user is not authorized to perform an operation that he
 * or she has requested, the request returns a Client.UnauthorizedOperation response (an HTTP 403 response). Some Amazon
 * Web Services operations additionally return an encoded message that can provide details about this authorization
 * failure. Only certain Amazon Web Services operations return an encoded authorization message. The documentation for
 * an individual operation indicates whether that operation returns an encoded message in addition to returning an HTTP
 * code. The message is encoded because the details of the authorization status can contain privileged information that
 * the user who requested the operation should not see. To decode an authorization status message, a user must be
 * granted permissions through an IAM policy to request the DecodeAuthorizationMessage (sts:DecodeAuthorizationMessage)
 * action. The decoded message includes the following type of information: Whether the request was denied due to an
 * explicit deny or due to the absence of an explicit allow. For more information, see Determining Whether a Request is
 * Allowed or Denied in the IAM User Guide. The principal who made the request. The requested action. The requested
 * resource. The values of condition keys in the context of the user's request.
 */
final class DecodeAuthorizationMessageOperation implements OperationInterface
{
    public const NAME = 'DecodeAuthorizationMessage';
    public const ID = 'com.amazonaws.sts#DecodeAuthorizationMessage';
    public const SERVICE_ID = 'com.amazonaws.sts#AWSSecurityTokenServiceV20110615';
    public const INPUT_CLASS = DecodeAuthorizationMessageRequest::class;
    public const OUTPUT_CLASS = DecodeAuthorizationMessageResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4',
        'aws.auth#sigv4a'
    ];
    public const ERRORS = [
        'com.amazonaws.sts#InvalidAuthorizationMessageException' => 'com.amazonaws.sts#InvalidAuthorizationMessageException',
        'InvalidAuthorizationMessageException' => 'com.amazonaws.sts#InvalidAuthorizationMessageException'
    ];
    public const TARGET = 'DecodeAuthorizationMessage';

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
            id: 'com.amazonaws.sts#DecodeAuthorizationMessage',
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
        return DecodeAuthorizationMessageRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DecodeAuthorizationMessageResponse::schema();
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
            InvalidAuthorizationMessageException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return DecodeAuthorizationMessageRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DecodeAuthorizationMessageResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.sts#InvalidAuthorizationMessageException' => InvalidAuthorizationMessageException::schema(),
            'InvalidAuthorizationMessageException' => InvalidAuthorizationMessageException::schema(),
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
