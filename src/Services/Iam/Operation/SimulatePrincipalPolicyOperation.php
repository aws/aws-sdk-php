<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\InvalidInputException;
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\Exception\PolicyEvaluationException;
use Aws\Services\Iam\Input\SimulatePrincipalPolicyRequest;
use Aws\Services\Iam\Output\SimulatePolicyResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Simulate how a set of IAM policies attached to an IAM entity works with a list of API operations and Amazon Web
 * Services resources to determine the policies' effective permissions. The entity can be an IAM user, group, or role.
 * If you specify a user, then the simulation also includes all of the policies that are attached to groups that the
 * user belongs to. You can simulate resources that don't exist in your account. You can optionally include a list of
 * one or more additional policies specified as strings to include in the simulation. If you want to simulate only
 * policies specified as strings, use SimulateCustomPolicy instead. You can also optionally include one resource-based
 * policy to be evaluated with each of the resources included in the simulation for IAM users only. The simulation does
 * not perform the API operations; it only checks the authorization to determine if the simulated policies allow or deny
 * the operations. For cross-account simulations, EvalDecisionDetails returns the decision for each policy type
 * (identity-based policy, resource-based policy, and permissions boundary). This helps you identify which policy type
 * is responsible for an allow or deny decision when policies span multiple accounts. Note: This operation discloses
 * information about the permissions granted to other users. If you do not want users to see other user's permissions,
 * then consider allowing them to use SimulateCustomPolicy instead. Context keys are variables maintained by Amazon Web
 * Services and its services that provide details about the context of an API query request. You can use the Condition
 * element of an IAM policy to evaluate context keys. To get the list of context keys that the policies require for
 * correct simulation, use GetContextKeysForPrincipalPolicy. If the output is long, you can use the MaxItems and Marker
 * parameters to paginate the results. The IAM policy simulator evaluates statements in identity-based policies, service
 * control policies (SCPs) including their condition keys and resource scoping, and the inputs that you provide during
 * simulation. The policy simulator results can differ from your live Amazon Web Services environment. We recommend that
 * you check your policies against your live Amazon Web Services environment after testing using the policy simulator to
 * confirm that you have the desired results. For more information about using the policy simulator, see Testing IAM
 * policies with the IAM policy simulator in the IAM User Guide.
 */
final class SimulatePrincipalPolicyOperation implements OperationInterface
{
    public const NAME = 'SimulatePrincipalPolicy';
    public const ID = 'com.amazonaws.iam#SimulatePrincipalPolicy';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = SimulatePrincipalPolicyRequest::class;
    public const OUTPUT_CLASS = SimulatePolicyResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#InvalidInputException' => 'com.amazonaws.iam#InvalidInputException',
        'InvalidInputException' => 'com.amazonaws.iam#InvalidInputException',
        'InvalidInput' => 'com.amazonaws.iam#InvalidInputException',
        'com.amazonaws.iam#NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntity' => 'com.amazonaws.iam#NoSuchEntityException',
        'com.amazonaws.iam#PolicyEvaluationException' => 'com.amazonaws.iam#PolicyEvaluationException',
        'PolicyEvaluationException' => 'com.amazonaws.iam#PolicyEvaluationException',
        'PolicyEvaluation' => 'com.amazonaws.iam#PolicyEvaluationException'
    ];
    public const TARGET = 'SimulatePrincipalPolicy';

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
        return IamException::class;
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
            id: 'com.amazonaws.iam#SimulatePrincipalPolicy',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'Marker',
                    'outputToken' => 'Marker',
                    'items' => 'EvaluationResults',
                    'pageSize' => 'MaxItems'
                ],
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
        return SimulatePrincipalPolicyRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return SimulatePolicyResponse::schema();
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
            InvalidInputException::schema(),
            NoSuchEntityException::schema(),
            PolicyEvaluationException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return SimulatePrincipalPolicyRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return SimulatePolicyResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.iam#InvalidInputException' => InvalidInputException::schema(),
            'InvalidInputException' => InvalidInputException::schema(),
            'InvalidInput' => InvalidInputException::schema(),
            'com.amazonaws.iam#NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntity' => NoSuchEntityException::schema(),
            'com.amazonaws.iam#PolicyEvaluationException' => PolicyEvaluationException::schema(),
            'PolicyEvaluationException' => PolicyEvaluationException::schema(),
            'PolicyEvaluation' => PolicyEvaluationException::schema(),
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
