<?php
namespace Aws\KiroAdmin;

use Aws\AwsClient;

/**
 * This client is used to interact with the **Kiro Admin** service.
 * @method \Aws\Result batchDescribeGroups(array $args = [])
 * @phpstan-method \Aws\Result batchDescribeGroups(array{profileArn?: string, groupIds?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise batchDescribeGroupsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise batchDescribeGroupsAsync(array{profileArn?: string, groupIds?: list<string>, ...} $args = [])
 * @method \Aws\Result batchDescribeUsers(array $args = [])
 * @phpstan-method \Aws\Result batchDescribeUsers(array{profileArn?: string, userIds?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise batchDescribeUsersAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise batchDescribeUsersAsync(array{profileArn?: string, userIds?: list<string>, ...} $args = [])
 * @method \Aws\Result createAssignment(array $args = [])
 * @phpstan-method \Aws\Result createAssignment(array{
 *     principalId?: string,
 *     principalType?: 'GROUP'|'USER',
 *     subscriptionType?: 'CREDIT_POOL'|'KIRO_POWER'|'KIRO_PRO'|'KIRO_PRO_MAX'|'KIRO_PRO_PLUS',
 *     assignmentType?: 'ASSIGN_PRINCIPAL'|'CREATE_POOL',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createAssignmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createAssignmentAsync(array{
 *     principalId?: string,
 *     principalType?: 'GROUP'|'USER',
 *     subscriptionType?: 'CREDIT_POOL'|'KIRO_POWER'|'KIRO_PRO'|'KIRO_PRO_MAX'|'KIRO_PRO_PLUS',
 *     assignmentType?: 'ASSIGN_PRINCIPAL'|'CREATE_POOL',
 *     ...,
 * } $args = [])
 * @method \Aws\Result createProfile(array $args = [])
 * @phpstan-method \Aws\Result createProfile(array{
 *     identitySource?: array{
 *         ssoIdentitySource?: array{instanceArn?: string, ssoRegion?: string, ...},
 *         externalIdentitySource?: array{
 *             issuerUrl?: string,
 *             clientId?: string,
 *             subscriptionStartType?: 'ADMIN'|'JUST_IN_TIME',
 *             jitSubscriptionRoleArn?: string,
 *             oidcClaimKeys?: array,
 *             ...,
 *         },
 *         ...,
 *     },
 *     profileName?: string,
 *     description?: string,
 *     referenceTrackerConfiguration?: array{recommendationsWithReferences?: 'ALLOW'|'BLOCK', ...},
 *     clientToken?: string,
 *     kmsKeyArn?: string,
 *     tags?: list<array{key?: string, value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createProfileAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createProfileAsync(array{
 *     identitySource?: array{
 *         ssoIdentitySource?: array{instanceArn?: string, ssoRegion?: string, ...},
 *         externalIdentitySource?: array{
 *             issuerUrl?: string,
 *             clientId?: string,
 *             subscriptionStartType?: 'ADMIN'|'JUST_IN_TIME',
 *             jitSubscriptionRoleArn?: string,
 *             oidcClaimKeys?: array,
 *             ...,
 *         },
 *         ...,
 *     },
 *     profileName?: string,
 *     description?: string,
 *     referenceTrackerConfiguration?: array{recommendationsWithReferences?: 'ALLOW'|'BLOCK', ...},
 *     clientToken?: string,
 *     kmsKeyArn?: string,
 *     tags?: list<array{key?: string, value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result deleteAssignment(array $args = [])
 * @phpstan-method \Aws\Result deleteAssignment(array{
 *     principalId?: string,
 *     principalType?: 'GROUP'|'USER',
 *     deletionMode?: 'END_OF_PERIOD'|'IMMEDIATE',
 *     subscriptionType?: 'CREDIT_POOL'|'KIRO_POWER'|'KIRO_PRO'|'KIRO_PRO_MAX'|'KIRO_PRO_PLUS',
 *     deletionScope?: 'PRINCIPAL'|'RECONCILE_STALE',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteAssignmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteAssignmentAsync(array{
 *     principalId?: string,
 *     principalType?: 'GROUP'|'USER',
 *     deletionMode?: 'END_OF_PERIOD'|'IMMEDIATE',
 *     subscriptionType?: 'CREDIT_POOL'|'KIRO_POWER'|'KIRO_PRO'|'KIRO_PRO_MAX'|'KIRO_PRO_PLUS',
 *     deletionScope?: 'PRINCIPAL'|'RECONCILE_STALE',
 *     ...,
 * } $args = [])
 * @method \Aws\Result deleteProfile(array $args = [])
 * @phpstan-method \Aws\Result deleteProfile(array{profileArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteProfileAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteProfileAsync(array{profileArn?: string, ...} $args = [])
 * @method \Aws\Result getPaymentModelEligibility(array $args = [])
 * @phpstan-method \Aws\Result getPaymentModelEligibility(array{...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getPaymentModelEligibilityAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getPaymentModelEligibilityAsync(array{...} $args = [])
 * @method \Aws\Result listAssignments(array $args = [])
 * @phpstan-method \Aws\Result listAssignments(array{assignmentCategory?: 'CREDIT_POOL'|'SUBSCRIPTION', maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listAssignmentsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listAssignmentsAsync(array{assignmentCategory?: 'CREDIT_POOL'|'SUBSCRIPTION', maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listCreditPurchases(array $args = [])
 * @phpstan-method \Aws\Result listCreditPurchases(array{status?: 'ACTIVE'|'CANCELLED', maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listCreditPurchasesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listCreditPurchasesAsync(array{status?: 'ACTIVE'|'CANCELLED', maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listGroups(array $args = [])
 * @phpstan-method \Aws\Result listGroups(array{profileArn?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listGroupsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listGroupsAsync(array{profileArn?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listProfiles(array $args = [])
 * @phpstan-method \Aws\Result listProfiles(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listProfilesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listProfilesAsync(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listUsageLimits(array $args = [])
 * @phpstan-method \Aws\Result listUsageLimits(array{
 *     scope?: 'GROUP'|'POOL'|'USER',
 *     scopeId?: string,
 *     resourceType?: 'CREDIT',
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listUsageLimitsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listUsageLimitsAsync(array{
 *     scope?: 'GROUP'|'POOL'|'USER',
 *     scopeId?: string,
 *     resourceType?: 'CREDIT',
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listUsers(array $args = [])
 * @phpstan-method \Aws\Result listUsers(array{profileArn?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listUsersAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listUsersAsync(array{profileArn?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result setUsageLimit(array $args = [])
 * @phpstan-method \Aws\Result setUsageLimit(array{
 *     scope?: 'GROUP'|'POOL'|'USER',
 *     scopeId?: string,
 *     resourceType?: 'CREDIT',
 *     usageLimit?: float,
 *     clientToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise setUsageLimitAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise setUsageLimitAsync(array{
 *     scope?: 'GROUP'|'POOL'|'USER',
 *     scopeId?: string,
 *     resourceType?: 'CREDIT',
 *     usageLimit?: float,
 *     clientToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateAssignment(array $args = [])
 * @phpstan-method \Aws\Result updateAssignment(array{
 *     principalId?: string,
 *     principalType?: 'GROUP'|'USER',
 *     subscriptionType?: 'CREDIT_POOL'|'KIRO_POWER'|'KIRO_PRO'|'KIRO_PRO_MAX'|'KIRO_PRO_PLUS',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateAssignmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateAssignmentAsync(array{
 *     principalId?: string,
 *     principalType?: 'GROUP'|'USER',
 *     subscriptionType?: 'CREDIT_POOL'|'KIRO_POWER'|'KIRO_PRO'|'KIRO_PRO_MAX'|'KIRO_PRO_PLUS',
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateProfile(array $args = [])
 * @phpstan-method \Aws\Result updateProfile(array{
 *     profileArn?: string,
 *     profileName?: string,
 *     description?: string,
 *     referenceTrackerConfiguration?: array{recommendationsWithReferences?: 'ALLOW'|'BLOCK', ...},
 *     kmsKeyArn?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateProfileAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateProfileAsync(array{
 *     profileArn?: string,
 *     profileName?: string,
 *     description?: string,
 *     referenceTrackerConfiguration?: array{recommendationsWithReferences?: 'ALLOW'|'BLOCK', ...},
 *     kmsKeyArn?: string,
 *     ...,
 * } $args = [])
 */
class KiroAdminClient extends AwsClient {}
