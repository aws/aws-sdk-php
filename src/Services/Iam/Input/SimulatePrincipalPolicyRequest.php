<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class SimulatePrincipalPolicyRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#SimulatePrincipalPolicyRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POLICY_SOURCE_ARN;
    private static Schema $SCHEMA_ACTION_NAMES;
    private static Schema $SCHEMA_POLICY_INPUT_LIST;
    private static Schema $SCHEMA_PERMISSIONS_BOUNDARY_POLICY_INPUT_LIST;
    private static Schema $SCHEMA_POLICY_EXCLUSION_LIST;
    private static Schema $SCHEMA_RESOURCE_ARNS;
    private static Schema $SCHEMA_RESOURCE_POLICY;
    private static Schema $SCHEMA_RESOURCE_OWNER;
    private static Schema $SCHEMA_CALLER_ARN;
    private static Schema $SCHEMA_CONTEXT_ENTRIES;
    private static Schema $SCHEMA_RESOURCE_HANDLING_OPTION;
    private static Schema $SCHEMA_MAX_ITEMS;
    private static Schema $SCHEMA_MARKER;

    /**
     * @param ?string $policySourceArn The Amazon Resource Name (ARN) of a user, group, or role whose policies you want to
     *        include in the simulation. If you specify a user, group, or role, the simulation includes all policies that
     * are
     *        associated with that entity. If you specify a user, the simulation also includes all policies that are
     * attached to
     *        any groups the user belongs to. The maximum length of the policy document that you can pass in this operation,
     *        including whitespace, is listed below. To view the maximum character counts of a managed policy with no
     * whitespaces,
     *        see IAM and STS character quotas. For more information about ARNs, see Amazon Resource Names (ARNs) in the
     * Amazon Web
     *        Services General Reference.
     * @param list<string>|null $actionNames
     * @param list<string>|null $policyInputList
     * @param list<string>|null $permissionsBoundaryPolicyInputList
     * @param list<\Aws\Services\Iam\Shape\PolicyIdentifier>|null $policyExclusionList
     * @param list<string>|null $resourceArns
     * @param ?string $resourcePolicy A resource-based policy to include in the simulation provided as a string. Each
     *        resource in the simulation is treated as if it had this policy attached. You can include only one
     * resource-based
     *        policy in a simulation. The maximum length of the policy document that you can pass in this operation,
     * including
     *        whitespace, is listed below. To view the maximum character counts of a managed policy with no whitespaces, see
     * IAM
     *        and STS character quotas. The regex pattern used to validate this parameter is a string of characters
     * consisting of
     *        the following: Any printable ASCII character ranging from the space character (\u0020) through the end of the
     * ASCII
     *        character range The printable characters in the Basic Latin and Latin-1 Supplement character set (through
     * \u00FF) The
     *        special characters tab (\u0009), line feed (\u000A), and carriage return (\u000D) Simulation of resource-based
     *        policies isn't supported for IAM roles.
     * @param ?string $resourceOwner An Amazon Web Services account ID that specifies the owner of any simulated resource
     *        that does not identify its owner in the resource ARN. Examples of resource ARNs include an S3 bucket or
     * object. If
     *        ResourceOwner is specified, it is also used as the account owner of any ResourcePolicy included in the
     * simulation. If
     *        the ResourceOwner parameter is not specified, then the owner of the resources and the resource policy defaults
     * to the
     *        account of the identity provided in CallerArn. This parameter is required only if you specify a resource-based
     * policy
     *        and account that owns the resource is different from the account that owns the simulated calling user
     * CallerArn.
     * @param ?string $callerArn The ARN of the IAM user, group, or role that you want to specify as the simulated caller of
     *        the API operations. If you do not specify a CallerArn, it defaults to the ARN of the user, group, or role that
     * you
     *        specify in PolicySourceArn. If you include both a PolicySourceArn (for example,
     * arn:aws:iam::123456789012:user/David)
     *        and a CallerArn (for example, arn:aws:iam::123456789012:user/Bob), the result is that you simulate calling the
     * API
     *        operations as Bob, as if Bob had David's policies. You can specify the ARN of an IAM user, group, or role. You
     * cannot
     *        specify the ARN of an assumed role, federated user, or a service principal. CallerArn is required if you
     * include a
     *        ResourcePolicy and the PolicySourceArn is not the ARN for an IAM user, group, or role. This is required so
     * that the
     *        resource-based policy's Principal element has a value to use in evaluating the policy. For more information
     * about
     *        ARNs, see Amazon Resource Names (ARNs) in the Amazon Web Services General Reference.
     * @param list<\Aws\Services\Iam\Shape\ContextEntry>|null $contextEntries
     * @param ?string $resourceHandlingOption Specifies the type of simulation to run. Different API operations that support
     *        resource-based policies require different combinations of resources. By specifying the type of simulation to
     * run, you
     *        enable the policy simulator to enforce the presence of the required resources to ensure reliable simulation
     * results.
     *        If your simulation does not match one of the following scenarios, then you can omit this parameter. The
     * following
     *        list shows each of the supported scenario values and the resources that you must define to run the simulation.
     * Each
     *        of the Amazon EC2 scenarios requires that you specify instance, image, and security group resources. If your
     * scenario
     *        includes an EBS volume, then you must specify that volume as a resource. If the Amazon EC2 scenario includes
     * VPC,
     *        then you must supply the network interface resource. If it includes an IP subnet, then you must specify the
     * subnet
     *        resource. For more information on the Amazon EC2 scenario options, see Supported platforms in the Amazon EC2
     * User
     *        Guide. EC2-VPC-InstanceStore instance, image, security group, network interface EC2-VPC-InstanceStore-Subnet
     *        instance, image, security group, network interface, subnet EC2-VPC-EBS instance, image, security group,
     * network
     *        interface, volume EC2-VPC-EBS-Subnet instance, image, security group, network interface, subnet, volume
     * @param ?int $maxItems Use this only when paginating results to indicate the maximum number of items you want in the
     *        response. If additional items exist beyond the maximum you specify, the IsTruncated response element is true.
     * If you
     *        do not include this parameter, the number of items defaults to 100. Note that IAM might return fewer results,
     * even
     *        when there are more results available. In that case, the IsTruncated response element returns true, and Marker
     *        contains a value to include in the subsequent call that tells the service where to continue from.
     * @param ?string $marker Use this parameter only when paginating results and only after you receive a response
     *        indicating that the results are truncated. Set it to the value of the Marker element in the response that you
     *        received to indicate where the next call should start.
     */
    public function __construct(
        public readonly ?string $policySourceArn = null,
        public readonly ?array $actionNames = null,
        public readonly ?array $policyInputList = null,
        public readonly ?array $permissionsBoundaryPolicyInputList = null,
        public readonly ?array $policyExclusionList = null,
        public readonly ?array $resourceArns = null,
        public readonly ?string $resourcePolicy = null,
        public readonly ?string $resourceOwner = null,
        public readonly ?string $callerArn = null,
        public readonly ?array $contextEntries = null,
        public readonly ?string $resourceHandlingOption = null,
        public readonly ?int $maxItems = null,
        public readonly ?string $marker = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::simulatePrincipalPolicyRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POLICY_SOURCE_ARN = $m[0];
        self::$SCHEMA_ACTION_NAMES = $m[1];
        self::$SCHEMA_POLICY_INPUT_LIST = $m[2];
        self::$SCHEMA_PERMISSIONS_BOUNDARY_POLICY_INPUT_LIST = $m[3];
        self::$SCHEMA_POLICY_EXCLUSION_LIST = $m[4];
        self::$SCHEMA_RESOURCE_ARNS = $m[5];
        self::$SCHEMA_RESOURCE_POLICY = $m[6];
        self::$SCHEMA_RESOURCE_OWNER = $m[7];
        self::$SCHEMA_CALLER_ARN = $m[8];
        self::$SCHEMA_CONTEXT_ENTRIES = $m[9];
        self::$SCHEMA_RESOURCE_HANDLING_OPTION = $m[10];
        self::$SCHEMA_MAX_ITEMS = $m[11];
        self::$SCHEMA_MARKER = $m[12];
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
     * Get the pagination token.
     */
    public function getPaginationToken(): ?string
    {
        return $this->marker;
    }

    /**
     * Create a copy with a pagination token.
     *
     * @param string|array<array-key, mixed>|null $token Token of type `string|null`.
     */
    public function withPaginationToken(string|array|null $token): self
    {
        self::schema();

        return $this->withMemberValue(self::$SCHEMA_MARKER, $token);
    }

    /**
     * Get the pagination page size.
     */
    public function getPaginationPageSize(): ?int
    {
        return $this->maxItems;
    }

    /**
     * Create a copy with a pagination page size.
     */
    public function withPaginationPageSize(int $pageSize): self
    {
        self::schema();

        return $this->withMemberValue(self::$SCHEMA_MAX_ITEMS, $pageSize);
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
        if (isset($this->policySourceArn)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_SOURCE_ARN, $this->policySourceArn, 0);
        }
        if (isset($this->actionNames)) {
            $serializer->serializeList(self::$SCHEMA_ACTION_NAMES, $this->actionNames, 1);
        }
        if (isset($this->policyInputList)) {
            $serializer->serializeList(self::$SCHEMA_POLICY_INPUT_LIST, $this->policyInputList, 2);
        }
        if (isset($this->permissionsBoundaryPolicyInputList)) {
            $serializer->serializeList(self::$SCHEMA_PERMISSIONS_BOUNDARY_POLICY_INPUT_LIST, $this->permissionsBoundaryPolicyInputList, 3);
        }
        if (isset($this->policyExclusionList)) {
            $serializer->serializeList(self::$SCHEMA_POLICY_EXCLUSION_LIST, $this->policyExclusionList, 4);
        }
        if (isset($this->resourceArns)) {
            $serializer->serializeList(self::$SCHEMA_RESOURCE_ARNS, $this->resourceArns, 5);
        }
        if (isset($this->resourcePolicy)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_POLICY, $this->resourcePolicy, 6);
        }
        if (isset($this->resourceOwner)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_OWNER, $this->resourceOwner, 7);
        }
        if (isset($this->callerArn)) {
            $serializer->serializeString(self::$SCHEMA_CALLER_ARN, $this->callerArn, 8);
        }
        if (isset($this->contextEntries)) {
            $serializer->serializeList(self::$SCHEMA_CONTEXT_ENTRIES, $this->contextEntries, 9);
        }
        if (isset($this->resourceHandlingOption)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_HANDLING_OPTION, $this->resourceHandlingOption, 10);
        }
        if (isset($this->maxItems)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_ITEMS, $this->maxItems, 11);
        }
        if (isset($this->marker)) {
            $serializer->serializeString(self::$SCHEMA_MARKER, $this->marker, 12);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->policySourceArn,
            1 => $this->actionNames,
            2 => $this->policyInputList,
            3 => $this->permissionsBoundaryPolicyInputList,
            4 => $this->policyExclusionList,
            5 => $this->resourceArns,
            6 => $this->resourcePolicy,
            7 => $this->resourceOwner,
            8 => $this->callerArn,
            9 => $this->contextEntries,
            10 => $this->resourceHandlingOption,
            11 => $this->maxItems,
            12 => $this->marker,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->policySourceArn,
            $this->actionNames,
            $this->policyInputList,
            $this->permissionsBoundaryPolicyInputList,
            $this->policyExclusionList,
            $this->resourceArns,
            $this->resourcePolicy,
            $this->resourceOwner,
            $this->callerArn,
            $this->contextEntries,
            $this->resourceHandlingOption,
            $this->maxItems,
            $this->marker
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
