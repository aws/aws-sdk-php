<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\FunctionUrlAuthType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class AddPermissionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#AddPermissionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_NAME;
    private static Schema $SCHEMA_STATEMENT_ID;
    private static Schema $SCHEMA_ACTION;
    private static Schema $SCHEMA_PRINCIPAL;
    private static Schema $SCHEMA_SOURCE_ARN;
    private static Schema $SCHEMA_FUNCTION_URL_AUTH_TYPE;
    private static Schema $SCHEMA_INVOKED_VIA_FUNCTION_URL;
    private static Schema $SCHEMA_SOURCE_ACCOUNT;
    private static Schema $SCHEMA_EVENT_SOURCE_TOKEN;
    private static Schema $SCHEMA_QUALIFIER;
    private static Schema $SCHEMA_REVISION_ID;
    private static Schema $SCHEMA_PRINCIPAL_ORG_ID;

    public readonly ?FunctionUrlAuthType $functionUrlAuthType;

    /**
     * @param ?string $functionName The name or ARN of the Lambda function, version, or alias. Name formats Function name
     *        – my-function (name-only), my-function:v1 (with alias). Function ARN –
     *        arn:aws:lambda:us-west-2:123456789012:function:my-function. Partial ARN – 123456789012:function:my-function.
     * You
     *        can append a version number or alias to any of the formats. The length constraint applies only to the full
     * ARN. If
     *        you specify only the function name, it is limited to 64 characters in length.
     * @param ?string $statementId A statement identifier that differentiates the statement from others in the same policy.
     * @param ?string $action The action that the principal can use on the function. For example, lambda:InvokeFunction or
     *        lambda:GetFunction.
     * @param ?string $principal The Amazon Web Services service, Amazon Web Services account, IAM user, or IAM role that
     *        invokes the function. If you specify a service, use SourceArn or SourceAccount to limit who can invoke the
     * function
     *        through that service.
     * @param ?string $sourceArn For Amazon Web Services services, the ARN of the Amazon Web Services resource that invokes
     *        the function. For example, an Amazon S3 bucket or Amazon SNS topic. Note that Lambda configures the comparison
     * using
     *        the StringLike operator.
     * @param ?FunctionUrlAuthType $functionUrlAuthType The type of authentication that your function URL uses. Set to
     *        AWS_IAM if you want to restrict access to authenticated users only. Set to NONE if you want to bypass IAM
     *        authentication to create a public endpoint. For more information, see Control access to Lambda function URLs.
     * @param ?bool $invokedViaFunctionUrl Indicates whether the permission applies when the function is invoked through a
     *        function URL.
     * @param ?string $sourceAccount For Amazon Web Services service, the ID of the Amazon Web Services account that owns
     *        the resource. Use this together with SourceArn to ensure that the specified account owns the resource. It is
     * possible
     *        for an Amazon S3 bucket to be deleted by its owner and recreated by another account.
     * @param ?string $eventSourceToken For Alexa Smart Home functions, a token that the invoker must supply.
     * @param ?string $qualifier Specify a version or alias to add permissions to a published version of the function.
     * @param ?string $revisionId Update the policy only if the revision ID matches the ID that's specified. Use this option
     *        to avoid modifying a policy that has changed since you last read it.
     * @param ?string $principalOrgID The identifier for your organization in Organizations. Use this to grant permissions
     *        to all the Amazon Web Services accounts under this organization.
     */
    public function __construct(
        public readonly ?string $functionName = null,
        public readonly ?string $statementId = null,
        public readonly ?string $action = null,
        public readonly ?string $principal = null,
        public readonly ?string $sourceArn = null,
        FunctionUrlAuthType|string|null $functionUrlAuthType = null,
        public readonly ?bool $invokedViaFunctionUrl = null,
        public readonly ?string $sourceAccount = null,
        public readonly ?string $eventSourceToken = null,
        public readonly ?string $qualifier = null,
        public readonly ?string $revisionId = null,
        public readonly ?string $principalOrgID = null
    ) {
        $this->functionUrlAuthType = $functionUrlAuthType === null || $functionUrlAuthType instanceof FunctionUrlAuthType ? $functionUrlAuthType : FunctionUrlAuthType::fromValue($functionUrlAuthType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::addPermissionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_NAME = $m[0];
        self::$SCHEMA_STATEMENT_ID = $m[1];
        self::$SCHEMA_ACTION = $m[2];
        self::$SCHEMA_PRINCIPAL = $m[3];
        self::$SCHEMA_SOURCE_ARN = $m[4];
        self::$SCHEMA_FUNCTION_URL_AUTH_TYPE = $m[5];
        self::$SCHEMA_INVOKED_VIA_FUNCTION_URL = $m[6];
        self::$SCHEMA_SOURCE_ACCOUNT = $m[7];
        self::$SCHEMA_EVENT_SOURCE_TOKEN = $m[8];
        self::$SCHEMA_QUALIFIER = $m[9];
        self::$SCHEMA_REVISION_ID = $m[10];
        self::$SCHEMA_PRINCIPAL_ORG_ID = $m[11];
        return self::$SCHEMA = $s;
    }

    /**
     * Get the shape schema for this instance.
     */
    public function getSchema(): Schema
    {
        return self::schema();
    }

    /**
     * Serialize the shape to the desired wire format.
     *
     * @return void
     */
    public function serialize(ShapeSerializerInterface $serializer, int $idx): void
    {
        $serializer->serializeStruct(self::schema(), $this, $idx);
    }

    /**
     * Serialize the shape members to the desired wire format.
     *
     * @return void
     */
    public function serializeMembers(ShapeSerializerInterface $serializer): void
    {
        if (isset($this->functionName)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_NAME, $this->functionName, 0);
        }
        if (isset($this->statementId)) {
            $serializer->serializeString(self::$SCHEMA_STATEMENT_ID, $this->statementId, 1);
        }
        if (isset($this->action)) {
            $serializer->serializeString(self::$SCHEMA_ACTION, $this->action, 2);
        }
        if (isset($this->principal)) {
            $serializer->serializeString(self::$SCHEMA_PRINCIPAL, $this->principal, 3);
        }
        if (isset($this->sourceArn)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_ARN, $this->sourceArn, 4);
        }
        if (isset($this->functionUrlAuthType)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_URL_AUTH_TYPE, $this->functionUrlAuthType->value, 5);
        }
        if (isset($this->invokedViaFunctionUrl)) {
            $serializer->serializeBoolean(self::$SCHEMA_INVOKED_VIA_FUNCTION_URL, $this->invokedViaFunctionUrl, 6);
        }
        if (isset($this->sourceAccount)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_ACCOUNT, $this->sourceAccount, 7);
        }
        if (isset($this->eventSourceToken)) {
            $serializer->serializeString(self::$SCHEMA_EVENT_SOURCE_TOKEN, $this->eventSourceToken, 8);
        }
        if (isset($this->qualifier)) {
            $serializer->serializeString(self::$SCHEMA_QUALIFIER, $this->qualifier, 9);
        }
        if (isset($this->revisionId)) {
            $serializer->serializeString(self::$SCHEMA_REVISION_ID, $this->revisionId, 10);
        }
        if (isset($this->principalOrgID)) {
            $serializer->serializeString(self::$SCHEMA_PRINCIPAL_ORG_ID, $this->principalOrgID, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->functionName,
            1 => $this->statementId,
            2 => $this->action,
            3 => $this->principal,
            4 => $this->sourceArn,
            5 => $this->functionUrlAuthType,
            6 => $this->invokedViaFunctionUrl,
            7 => $this->sourceAccount,
            8 => $this->eventSourceToken,
            9 => $this->qualifier,
            10 => $this->revisionId,
            11 => $this->principalOrgID,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->functionName,
            $this->statementId,
            $this->action,
            $this->principal,
            $this->sourceArn,
            $this->functionUrlAuthType,
            $this->invokedViaFunctionUrl,
            $this->sourceAccount,
            $this->eventSourceToken,
            $this->qualifier,
            $this->revisionId,
            $this->principalOrgID
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
