<?php
namespace Aws\Continuum;

use Aws\AwsClient;

/**
 * This client is used to interact with the **AWS Continuum** service.
 * @method \Aws\Result associateCollector(array $args = [])
 * @phpstan-method \Aws\Result associateCollector(array{
 *     environmentId?: string,
 *     clientToken?: string,
 *     collectorArn?: string,
 *     collectorDataAccessRoleArn?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise associateCollectorAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise associateCollectorAsync(array{
 *     environmentId?: string,
 *     clientToken?: string,
 *     collectorArn?: string,
 *     collectorDataAccessRoleArn?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result batchDeletePentests(array $args = [])
 * @phpstan-method \Aws\Result batchDeletePentests(array{pentestIds?: list<string>, environmentId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise batchDeletePentestsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise batchDeletePentestsAsync(array{pentestIds?: list<string>, environmentId?: string, ...} $args = [])
 * @method \Aws\Result batchGetPentestFindings(array $args = [])
 * @phpstan-method \Aws\Result batchGetPentestFindings(array{environmentId?: string, findingIds?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise batchGetPentestFindingsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise batchGetPentestFindingsAsync(array{environmentId?: string, findingIds?: list<string>, ...} $args = [])
 * @method \Aws\Result batchGetPentestJobTasks(array $args = [])
 * @phpstan-method \Aws\Result batchGetPentestJobTasks(array{environmentId?: string, taskIds?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise batchGetPentestJobTasksAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise batchGetPentestJobTasksAsync(array{environmentId?: string, taskIds?: list<string>, ...} $args = [])
 * @method \Aws\Result batchGetPentestJobs(array $args = [])
 * @phpstan-method \Aws\Result batchGetPentestJobs(array{pentestJobIds?: list<string>, environmentId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise batchGetPentestJobsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise batchGetPentestJobsAsync(array{pentestJobIds?: list<string>, environmentId?: string, ...} $args = [])
 * @method \Aws\Result batchGetPentestThreatModelRuns(array $args = [])
 * @phpstan-method \Aws\Result batchGetPentestThreatModelRuns(array{pentestThreatModelRunIds?: list<string>, environmentId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise batchGetPentestThreatModelRunsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise batchGetPentestThreatModelRunsAsync(array{pentestThreatModelRunIds?: list<string>, environmentId?: string, ...} $args = [])
 * @method \Aws\Result batchGetPentestThreats(array $args = [])
 * @phpstan-method \Aws\Result batchGetPentestThreats(array{threatIds?: list<string>, environmentId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise batchGetPentestThreatsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise batchGetPentestThreatsAsync(array{threatIds?: list<string>, environmentId?: string, ...} $args = [])
 * @method \Aws\Result batchGetPentests(array $args = [])
 * @phpstan-method \Aws\Result batchGetPentests(array{pentestIds?: list<string>, environmentId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise batchGetPentestsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise batchGetPentestsAsync(array{pentestIds?: list<string>, environmentId?: string, ...} $args = [])
 * @method \Aws\Result batchGetTargetDomains(array $args = [])
 * @phpstan-method \Aws\Result batchGetTargetDomains(array{targetDomainIds?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise batchGetTargetDomainsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise batchGetTargetDomainsAsync(array{targetDomainIds?: list<string>, ...} $args = [])
 * @method \Aws\Result createCodeFinding(array $args = [])
 * @phpstan-method \Aws\Result createCodeFinding(array{environmentId?: string, ocsfDocument?: array, clientToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise createCodeFindingAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createCodeFindingAsync(array{environmentId?: string, ocsfDocument?: array, clientToken?: string, ...} $args = [])
 * @method \Aws\Result createCodeScan(array $args = [])
 * @phpstan-method \Aws\Result createCodeScan(array{environmentId?: string, clientToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise createCodeScanAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createCodeScanAsync(array{environmentId?: string, clientToken?: string, ...} $args = [])
 * @method \Aws\Result createCollector(array $args = [])
 * @phpstan-method \Aws\Result createCollector(array{
 *     type?: 'AWS_COLLECTOR',
 *     kubernetesClusterRole?: array{roleArn?: string, externalId?: string, ...},
 *     clientToken?: string,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createCollectorAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createCollectorAsync(array{
 *     type?: 'AWS_COLLECTOR',
 *     kubernetesClusterRole?: array{roleArn?: string, externalId?: string, ...},
 *     clientToken?: string,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createEnvironment(array $args = [])
 * @phpstan-method \Aws\Result createEnvironment(array{
 *     name?: string,
 *     configuration?: array{
 *         codeConfiguration?: array{sourceConfiguration?: array, environmentConfiguration?: array, ...},
 *         pentestConfiguration?: array{awsResources?: array, targetDomainIds?: list<string>, ...},
 *         ...,
 *     },
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createEnvironmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createEnvironmentAsync(array{
 *     name?: string,
 *     configuration?: array{
 *         codeConfiguration?: array{sourceConfiguration?: array, environmentConfiguration?: array, ...},
 *         pentestConfiguration?: array{awsResources?: array, targetDomainIds?: list<string>, ...},
 *         ...,
 *     },
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createIntegration(array $args = [])
 * @phpstan-method \Aws\Result createIntegration(array{
 *     clientToken?: string,
 *     name?: string,
 *     providerConfiguration?: array{
 *         github?: array{authorization?: array, organizationName?: string, accessToken?: string, ...},
 *         gitlab?: array{instanceUrl?: string, targetType?: 'GROUP'|'PROJECT', targetPath?: string, accessToken?: string, ...},
 *         s3?: array{bucket?: string, roleArn?: string, externalId?: string, ...},
 *         ...,
 *     },
 *     kmsKeyId?: string,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createIntegrationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createIntegrationAsync(array{
 *     clientToken?: string,
 *     name?: string,
 *     providerConfiguration?: array{
 *         github?: array{authorization?: array, organizationName?: string, accessToken?: string, ...},
 *         gitlab?: array{instanceUrl?: string, targetType?: 'GROUP'|'PROJECT', targetPath?: string, accessToken?: string, ...},
 *         s3?: array{bucket?: string, roleArn?: string, externalId?: string, ...},
 *         ...,
 *     },
 *     kmsKeyId?: string,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createPackageDecision(array $args = [])
 * @phpstan-method \Aws\Result createPackageDecision(array{purl?: string, clientToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise createPackageDecisionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createPackageDecisionAsync(array{purl?: string, clientToken?: string, ...} $args = [])
 * @method \Aws\Result createPentest(array $args = [])
 * @phpstan-method \Aws\Result createPentest(array{
 *     title?: string,
 *     assets?: array{
 *         endpoints?: list<array>,
 *         actors?: list<array>,
 *         documents?: list<array>,
 *         sourceCode?: list<array>,
 *         integratedRepositories?: list<array>,
 *         trustedCaCertificates?: list<array>,
 *         clientCertificates?: list<array>,
 *         ...,
 *     },
 *     excludeRiskTypes?: list<'ARBITRARY_FILE_UPLOAD'|'BUSINESS_LOGIC_VULNERABILITIES'|'CODE_INJECTION'|'COMMAND_INJECTION'|'CROSS_SITE_SCRIPTING'|'CRYPTOGRAPHIC_VULNERABILITIES'|'DATABASE_ACCESS'|'DATABASE_MODIFICATION'|'DEFAULT_CREDENTIALS'|'DENIAL_OF_SERVICE'|'FILE_ACCESS'|'FILE_CREATION'|'FILE_DELETION'|'GRAPHQL_VULNERABILITIES'|'INFORMATION_DISCLOSURE'|'INSECURE_DESERIALIZATION'|'INSECURE_DIRECT_OBJECT_REFERENCE'|'JSON_WEB_TOKEN_VULNERABILITIES'|'LOCAL_FILE_INCLUSION'|'OTHER'|'OUTBOUND_SERVICE_REQUEST'|'PATH_TRAVERSAL'|'PRIVILEGE_ESCALATION'|'SERVER_SIDE_REQUEST_FORGERY'|'SERVER_SIDE_TEMPLATE_INJECTION'|'SQL_INJECTION'|'UNKNOWN'|'XML_EXTERNAL_ENTITY'>,
 *     serviceRole?: string,
 *     logConfig?: array{logGroup?: string, logStream?: string, ...},
 *     environmentId?: string,
 *     networkTrafficConfig?: array{rules?: list<array>, customHeaders?: list<array>, ...},
 *     codeRemediationStrategy?: 'AUTOMATIC'|'DISABLED',
 *     threatModelingStrategy?: 'DISABLED'|'EVERY_RUN'|'ONCE',
 *     cleanUpStrategy?: 'BEST_EFFORT_DELETE'|'RETAIN_ALL',
 *     disableManagedSkills?: list<'FINDING_PERSONALIZATION'|'LOGIN_OPTIMIZATION'>,
 *     vpcConfig?: array{vpcArn?: string, securityGroupArns?: list<string>, subnetArns?: list<string>, ...},
 *     maxTaskHours?: float,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createPentestAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createPentestAsync(array{
 *     title?: string,
 *     assets?: array{
 *         endpoints?: list<array>,
 *         actors?: list<array>,
 *         documents?: list<array>,
 *         sourceCode?: list<array>,
 *         integratedRepositories?: list<array>,
 *         trustedCaCertificates?: list<array>,
 *         clientCertificates?: list<array>,
 *         ...,
 *     },
 *     excludeRiskTypes?: list<'ARBITRARY_FILE_UPLOAD'|'BUSINESS_LOGIC_VULNERABILITIES'|'CODE_INJECTION'|'COMMAND_INJECTION'|'CROSS_SITE_SCRIPTING'|'CRYPTOGRAPHIC_VULNERABILITIES'|'DATABASE_ACCESS'|'DATABASE_MODIFICATION'|'DEFAULT_CREDENTIALS'|'DENIAL_OF_SERVICE'|'FILE_ACCESS'|'FILE_CREATION'|'FILE_DELETION'|'GRAPHQL_VULNERABILITIES'|'INFORMATION_DISCLOSURE'|'INSECURE_DESERIALIZATION'|'INSECURE_DIRECT_OBJECT_REFERENCE'|'JSON_WEB_TOKEN_VULNERABILITIES'|'LOCAL_FILE_INCLUSION'|'OTHER'|'OUTBOUND_SERVICE_REQUEST'|'PATH_TRAVERSAL'|'PRIVILEGE_ESCALATION'|'SERVER_SIDE_REQUEST_FORGERY'|'SERVER_SIDE_TEMPLATE_INJECTION'|'SQL_INJECTION'|'UNKNOWN'|'XML_EXTERNAL_ENTITY'>,
 *     serviceRole?: string,
 *     logConfig?: array{logGroup?: string, logStream?: string, ...},
 *     environmentId?: string,
 *     networkTrafficConfig?: array{rules?: list<array>, customHeaders?: list<array>, ...},
 *     codeRemediationStrategy?: 'AUTOMATIC'|'DISABLED',
 *     threatModelingStrategy?: 'DISABLED'|'EVERY_RUN'|'ONCE',
 *     cleanUpStrategy?: 'BEST_EFFORT_DELETE'|'RETAIN_ALL',
 *     disableManagedSkills?: list<'FINDING_PERSONALIZATION'|'LOGIN_OPTIMIZATION'>,
 *     vpcConfig?: array{vpcArn?: string, securityGroupArns?: list<string>, subnetArns?: list<string>, ...},
 *     maxTaskHours?: float,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createSupplyChainPolicy(array $args = [])
 * @phpstan-method \Aws\Result createSupplyChainPolicy(array{
 *     policy?: array{name?: string, description?: string, rules?: list<array>, ...},
 *     tags?: array<string, string>,
 *     clientToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createSupplyChainPolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createSupplyChainPolicyAsync(array{
 *     policy?: array{name?: string, description?: string, rules?: list<array>, ...},
 *     tags?: array<string, string>,
 *     clientToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createSupplyChainPolicyException(array $args = [])
 * @phpstan-method \Aws\Result createSupplyChainPolicyException(array{
 *     exception?: array{
 *         name?: string,
 *         policyArn?: string,
 *         ruleIds?: list<string>,
 *         package?: array{ecosystem?: string, name?: string, version?: string, versionRange?: string, ...},
 *         justification?: string,
 *         expiresAt?: int|string|\DateTimeInterface,
 *         ...,
 *     },
 *     tags?: array<string, string>,
 *     clientToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createSupplyChainPolicyExceptionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createSupplyChainPolicyExceptionAsync(array{
 *     exception?: array{
 *         name?: string,
 *         policyArn?: string,
 *         ruleIds?: list<string>,
 *         package?: array{ecosystem?: string, name?: string, version?: string, versionRange?: string, ...},
 *         justification?: string,
 *         expiresAt?: int|string|\DateTimeInterface,
 *         ...,
 *     },
 *     tags?: array<string, string>,
 *     clientToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createTargetDomain(array $args = [])
 * @phpstan-method \Aws\Result createTargetDomain(array{
 *     targetDomainName?: string,
 *     verificationMethod?: 'DNS_TXT'|'HTTP_ROUTE'|'PRIVATE_VPC',
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createTargetDomainAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createTargetDomainAsync(array{
 *     targetDomainName?: string,
 *     verificationMethod?: 'DNS_TXT'|'HTTP_ROUTE'|'PRIVATE_VPC',
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result deleteCollector(array $args = [])
 * @phpstan-method \Aws\Result deleteCollector(array{collectorId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteCollectorAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteCollectorAsync(array{collectorId?: string, ...} $args = [])
 * @method \Aws\Result deleteEnvironment(array $args = [])
 * @phpstan-method \Aws\Result deleteEnvironment(array{environmentId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteEnvironmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteEnvironmentAsync(array{environmentId?: string, ...} $args = [])
 * @method \Aws\Result deleteIntegration(array $args = [])
 * @phpstan-method \Aws\Result deleteIntegration(array{integrationId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteIntegrationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteIntegrationAsync(array{integrationId?: string, ...} $args = [])
 * @method \Aws\Result deleteSupplyChainPolicy(array $args = [])
 * @phpstan-method \Aws\Result deleteSupplyChainPolicy(array{id?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteSupplyChainPolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteSupplyChainPolicyAsync(array{id?: string, ...} $args = [])
 * @method \Aws\Result deleteSupplyChainPolicyException(array $args = [])
 * @phpstan-method \Aws\Result deleteSupplyChainPolicyException(array{id?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteSupplyChainPolicyExceptionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteSupplyChainPolicyExceptionAsync(array{id?: string, ...} $args = [])
 * @method \Aws\Result deleteTargetDomain(array $args = [])
 * @phpstan-method \Aws\Result deleteTargetDomain(array{targetDomainId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteTargetDomainAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteTargetDomainAsync(array{targetDomainId?: string, ...} $args = [])
 * @method \Aws\Result disassociateCollector(array $args = [])
 * @phpstan-method \Aws\Result disassociateCollector(array{environmentId?: string, collectorArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise disassociateCollectorAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise disassociateCollectorAsync(array{environmentId?: string, collectorArn?: string, ...} $args = [])
 * @method \Aws\Result getCodeFinding(array $args = [])
 * @phpstan-method \Aws\Result getCodeFinding(array{environmentId?: string, findingId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getCodeFindingAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getCodeFindingAsync(array{environmentId?: string, findingId?: string, ...} $args = [])
 * @method \Aws\Result getCodeIssue(array $args = [])
 * @phpstan-method \Aws\Result getCodeIssue(array{environmentId?: string, issueId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getCodeIssueAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getCodeIssueAsync(array{environmentId?: string, issueId?: string, ...} $args = [])
 * @method \Aws\Result getCodeIssueArtifact(array $args = [])
 * @phpstan-method \Aws\Result getCodeIssueArtifact(array{environmentId?: string, issueId?: string, artifactId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getCodeIssueArtifactAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getCodeIssueArtifactAsync(array{environmentId?: string, issueId?: string, artifactId?: string, ...} $args = [])
 * @method \Aws\Result getCodeScan(array $args = [])
 * @phpstan-method \Aws\Result getCodeScan(array{environmentId?: string, scanRunId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getCodeScanAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getCodeScanAsync(array{environmentId?: string, scanRunId?: string, ...} $args = [])
 * @method \Aws\Result getCollector(array $args = [])
 * @phpstan-method \Aws\Result getCollector(array{collectorId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getCollectorAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getCollectorAsync(array{collectorId?: string, ...} $args = [])
 * @method \Aws\Result getCollectorDataAccessAuthorization(array $args = [])
 * @phpstan-method \Aws\Result getCollectorDataAccessAuthorization(array{accountId?: string, collectorId?: string, environmentArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getCollectorDataAccessAuthorizationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getCollectorDataAccessAuthorizationAsync(array{accountId?: string, collectorId?: string, environmentArn?: string, ...} $args = [])
 * @method \Aws\Result getEnvironment(array $args = [])
 * @phpstan-method \Aws\Result getEnvironment(array{environmentId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getEnvironmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getEnvironmentAsync(array{environmentId?: string, ...} $args = [])
 * @method \Aws\Result getIntegration(array $args = [])
 * @phpstan-method \Aws\Result getIntegration(array{integrationId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getIntegrationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getIntegrationAsync(array{integrationId?: string, ...} $args = [])
 * @method \Aws\Result getPackageDecision(array $args = [])
 * @phpstan-method \Aws\Result getPackageDecision(array{decisionId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getPackageDecisionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getPackageDecisionAsync(array{decisionId?: string, ...} $args = [])
 * @method \Aws\Result getResourcePolicy(array $args = [])
 * @phpstan-method \Aws\Result getResourcePolicy(array{arn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getResourcePolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getResourcePolicyAsync(array{arn?: string, ...} $args = [])
 * @method \Aws\Result getSupplyChainManagedPolicy(array $args = [])
 * @phpstan-method \Aws\Result getSupplyChainManagedPolicy(array{id?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getSupplyChainManagedPolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getSupplyChainManagedPolicyAsync(array{id?: string, ...} $args = [])
 * @method \Aws\Result getSupplyChainPolicy(array $args = [])
 * @phpstan-method \Aws\Result getSupplyChainPolicy(array{id?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getSupplyChainPolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getSupplyChainPolicyAsync(array{id?: string, ...} $args = [])
 * @method \Aws\Result getSupplyChainPolicyException(array $args = [])
 * @phpstan-method \Aws\Result getSupplyChainPolicyException(array{id?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getSupplyChainPolicyExceptionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getSupplyChainPolicyExceptionAsync(array{id?: string, ...} $args = [])
 * @method \Aws\Result getVulnerability(array $args = [])
 * @phpstan-method \Aws\Result getVulnerability(array{vulnerabilityId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getVulnerabilityAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getVulnerabilityAsync(array{vulnerabilityId?: string, ...} $args = [])
 * @method \Aws\Result listAssociatedCollectors(array $args = [])
 * @phpstan-method \Aws\Result listAssociatedCollectors(array{environmentId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listAssociatedCollectorsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listAssociatedCollectorsAsync(array{environmentId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listAssociatedEnvironments(array $args = [])
 * @phpstan-method \Aws\Result listAssociatedEnvironments(array{collectorId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listAssociatedEnvironmentsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listAssociatedEnvironmentsAsync(array{collectorId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listCodeFindings(array $args = [])
 * @phpstan-method \Aws\Result listCodeFindings(array{environmentId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listCodeFindingsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listCodeFindingsAsync(array{environmentId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listCodeIssueArtifacts(array $args = [])
 * @phpstan-method \Aws\Result listCodeIssueArtifacts(array{
 *     environmentId?: string,
 *     issueId?: string,
 *     artifactType?: 'AGENT_COMMUNICATION'|'DECISION'|'EVIDENCE'|'PATCH'|'REMEDIATION_PROPOSAL'|'VALIDATION_EVIDENCE',
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listCodeIssueArtifactsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listCodeIssueArtifactsAsync(array{
 *     environmentId?: string,
 *     issueId?: string,
 *     artifactType?: 'AGENT_COMMUNICATION'|'DECISION'|'EVIDENCE'|'PATCH'|'REMEDIATION_PROPOSAL'|'VALIDATION_EVIDENCE',
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listCodeIssues(array $args = [])
 * @phpstan-method \Aws\Result listCodeIssues(array{environmentId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listCodeIssuesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listCodeIssuesAsync(array{environmentId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listCodeScans(array $args = [])
 * @phpstan-method \Aws\Result listCodeScans(array{environmentId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listCodeScansAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listCodeScansAsync(array{environmentId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listCollectors(array $args = [])
 * @phpstan-method \Aws\Result listCollectors(array{...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listCollectorsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listCollectorsAsync(array{...} $args = [])
 * @method \Aws\Result listDecisionEvidence(array $args = [])
 * @phpstan-method \Aws\Result listDecisionEvidence(array{decisionId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listDecisionEvidenceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listDecisionEvidenceAsync(array{decisionId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listEnvironments(array $args = [])
 * @phpstan-method \Aws\Result listEnvironments(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listEnvironmentsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listEnvironmentsAsync(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listIntegrations(array $args = [])
 * @phpstan-method \Aws\Result listIntegrations(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listIntegrationsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listIntegrationsAsync(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listPackageDecisions(array $args = [])
 * @phpstan-method \Aws\Result listPackageDecisions(array{
 *     completedAfter?: int|string|\DateTimeInterface,
 *     completedBefore?: int|string|\DateTimeInterface,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listPackageDecisionsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listPackageDecisionsAsync(array{
 *     completedAfter?: int|string|\DateTimeInterface,
 *     completedBefore?: int|string|\DateTimeInterface,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listPentestActorMessages(array $args = [])
 * @phpstan-method \Aws\Result listPentestActorMessages(array{
 *     environmentId?: string,
 *     pentestId?: string,
 *     actorIdentifier?: string,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listPentestActorMessagesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listPentestActorMessagesAsync(array{
 *     environmentId?: string,
 *     pentestId?: string,
 *     actorIdentifier?: string,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listPentestDiscoveredEndpoints(array $args = [])
 * @phpstan-method \Aws\Result listPentestDiscoveredEndpoints(array{
 *     maxResults?: int,
 *     pentestJobId?: string,
 *     environmentId?: string,
 *     prefix?: string,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listPentestDiscoveredEndpointsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listPentestDiscoveredEndpointsAsync(array{
 *     maxResults?: int,
 *     pentestJobId?: string,
 *     environmentId?: string,
 *     prefix?: string,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listPentestFindings(array $args = [])
 * @phpstan-method \Aws\Result listPentestFindings(array{
 *     maxResults?: int,
 *     pentestJobId?: string,
 *     environmentId?: string,
 *     nextToken?: string,
 *     riskLevel?: 'CRITICAL'|'HIGH'|'INFORMATIONAL'|'LOW'|'MEDIUM'|'UNKNOWN',
 *     status?: 'ACCEPTED'|'ACTIVE'|'FALSE_POSITIVE'|'RESOLVED',
 *     confidence?: 'FALSE_POSITIVE'|'HIGH'|'LOW'|'MEDIUM'|'UNCONFIRMED',
 *     name?: string,
 *     riskType?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listPentestFindingsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listPentestFindingsAsync(array{
 *     maxResults?: int,
 *     pentestJobId?: string,
 *     environmentId?: string,
 *     nextToken?: string,
 *     riskLevel?: 'CRITICAL'|'HIGH'|'INFORMATIONAL'|'LOW'|'MEDIUM'|'UNKNOWN',
 *     status?: 'ACCEPTED'|'ACTIVE'|'FALSE_POSITIVE'|'RESOLVED',
 *     confidence?: 'FALSE_POSITIVE'|'HIGH'|'LOW'|'MEDIUM'|'UNCONFIRMED',
 *     name?: string,
 *     riskType?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listPentestIntegratedResources(array $args = [])
 * @phpstan-method \Aws\Result listPentestIntegratedResources(array{
 *     environmentId?: string,
 *     integrationId?: string,
 *     resourceType?: 'CODE_REPOSITORY',
 *     nextToken?: string,
 *     maxResults?: int,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listPentestIntegratedResourcesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listPentestIntegratedResourcesAsync(array{
 *     environmentId?: string,
 *     integrationId?: string,
 *     resourceType?: 'CODE_REPOSITORY',
 *     nextToken?: string,
 *     maxResults?: int,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listPentestJobTasks(array $args = [])
 * @phpstan-method \Aws\Result listPentestJobTasks(array{
 *     environmentId?: string,
 *     maxResults?: int,
 *     pentestJobId?: string,
 *     stepName?: 'FINALIZING'|'PENTEST'|'PREFLIGHT'|'STATIC_ANALYSIS',
 *     categoryName?: string,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listPentestJobTasksAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listPentestJobTasksAsync(array{
 *     environmentId?: string,
 *     maxResults?: int,
 *     pentestJobId?: string,
 *     stepName?: 'FINALIZING'|'PENTEST'|'PREFLIGHT'|'STATIC_ANALYSIS',
 *     categoryName?: string,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listPentestJobs(array $args = [])
 * @phpstan-method \Aws\Result listPentestJobs(array{
 *     maxResults?: int,
 *     pentestId?: string,
 *     environmentId?: string,
 *     nextToken?: string,
 *     jobType?: 'FULL'|'REVALIDATION',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listPentestJobsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listPentestJobsAsync(array{
 *     maxResults?: int,
 *     pentestId?: string,
 *     environmentId?: string,
 *     nextToken?: string,
 *     jobType?: 'FULL'|'REVALIDATION',
 *     ...,
 * } $args = [])
 * @method \Aws\Result listPentestThreatModelRuns(array $args = [])
 * @phpstan-method \Aws\Result listPentestThreatModelRuns(array{pentestId?: string, environmentId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listPentestThreatModelRunsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listPentestThreatModelRunsAsync(array{pentestId?: string, environmentId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listPentestThreats(array $args = [])
 * @phpstan-method \Aws\Result listPentestThreats(array{pentestThreatModelRunId?: string, environmentId?: string, nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listPentestThreatsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listPentestThreatsAsync(array{pentestThreatModelRunId?: string, environmentId?: string, nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \Aws\Result listPentests(array $args = [])
 * @phpstan-method \Aws\Result listPentests(array{maxResults?: int, nextToken?: string, environmentId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listPentestsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listPentestsAsync(array{maxResults?: int, nextToken?: string, environmentId?: string, ...} $args = [])
 * @method \Aws\Result listSupplyChainPolicies(array $args = [])
 * @phpstan-method \Aws\Result listSupplyChainPolicies(array{policyType?: 'CUSTOMER_MANAGED'|'SERVICE_MANAGED', maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listSupplyChainPoliciesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listSupplyChainPoliciesAsync(array{policyType?: 'CUSTOMER_MANAGED'|'SERVICE_MANAGED', maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listSupplyChainPolicyExceptions(array $args = [])
 * @phpstan-method \Aws\Result listSupplyChainPolicyExceptions(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listSupplyChainPolicyExceptionsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listSupplyChainPolicyExceptionsAsync(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listTagsForResource(array $args = [])
 * @phpstan-method \Aws\Result listTagsForResource(array{resourceArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array{resourceArn?: string, ...} $args = [])
 * @method \Aws\Result listTargetDomains(array $args = [])
 * @phpstan-method \Aws\Result listTargetDomains(array{nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listTargetDomainsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listTargetDomainsAsync(array{nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \Aws\Result putResourcePolicy(array $args = [])
 * @phpstan-method \Aws\Result putResourcePolicy(array{arn?: string, policy?: string, expectedRevisionId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise putResourcePolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putResourcePolicyAsync(array{arn?: string, policy?: string, expectedRevisionId?: string, ...} $args = [])
 * @method \Aws\Result startIntegrationAuthorization(array $args = [])
 * @phpstan-method \Aws\Result startIntegrationAuthorization(array{providerType?: 'GITHUB', name?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise startIntegrationAuthorizationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startIntegrationAuthorizationAsync(array{providerType?: 'GITHUB', name?: string, ...} $args = [])
 * @method \Aws\Result startPentestCodeRemediation(array $args = [])
 * @phpstan-method \Aws\Result startPentestCodeRemediation(array{environmentId?: string, pentestJobId?: string, findingIds?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise startPentestCodeRemediationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startPentestCodeRemediationAsync(array{environmentId?: string, pentestJobId?: string, findingIds?: list<string>, ...} $args = [])
 * @method \Aws\Result startPentestJob(array $args = [])
 * @phpstan-method \Aws\Result startPentestJob(array{
 *     environmentId?: string,
 *     pentestId?: string,
 *     jobType?: 'FULL'|'REVALIDATION',
 *     selectedFindingIds?: list<string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise startPentestJobAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startPentestJobAsync(array{
 *     environmentId?: string,
 *     pentestId?: string,
 *     jobType?: 'FULL'|'REVALIDATION',
 *     selectedFindingIds?: list<string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result startPentestThreatModelRun(array $args = [])
 * @phpstan-method \Aws\Result startPentestThreatModelRun(array{environmentId?: string, pentestId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise startPentestThreatModelRunAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startPentestThreatModelRunAsync(array{environmentId?: string, pentestId?: string, ...} $args = [])
 * @method \Aws\Result stopPentestJob(array $args = [])
 * @phpstan-method \Aws\Result stopPentestJob(array{environmentId?: string, pentestJobId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise stopPentestJobAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise stopPentestJobAsync(array{environmentId?: string, pentestJobId?: string, ...} $args = [])
 * @method \Aws\Result stopPentestThreatModelRun(array $args = [])
 * @phpstan-method \Aws\Result stopPentestThreatModelRun(array{environmentId?: string, pentestThreatModelRunId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise stopPentestThreatModelRunAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise stopPentestThreatModelRunAsync(array{environmentId?: string, pentestThreatModelRunId?: string, ...} $args = [])
 * @method \Aws\Result tagResource(array $args = [])
 * @phpstan-method \Aws\Result tagResource(array{resourceArn?: string, tags?: array<string, string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise tagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise tagResourceAsync(array{resourceArn?: string, tags?: array<string, string>, ...} $args = [])
 * @method \Aws\Result untagResource(array $args = [])
 * @phpstan-method \Aws\Result untagResource(array{resourceArn?: string, tagKeys?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise untagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise untagResourceAsync(array{resourceArn?: string, tagKeys?: list<string>, ...} $args = [])
 * @method \Aws\Result updateCollector(array $args = [])
 * @phpstan-method \Aws\Result updateCollector(array{
 *     collectorId?: string,
 *     name?: string,
 *     kubernetesClusterRole?: array{set?: array{roleArn?: string, externalId?: string, ...}, remove?: array, ...},
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateCollectorAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateCollectorAsync(array{
 *     collectorId?: string,
 *     name?: string,
 *     kubernetesClusterRole?: array{set?: array{roleArn?: string, externalId?: string, ...}, remove?: array, ...},
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateEnvironment(array $args = [])
 * @phpstan-method \Aws\Result updateEnvironment(array{
 *     environmentId?: string,
 *     name?: string,
 *     configuration?: array{
 *         codeConfiguration?: array{sourceConfiguration?: array, environmentConfiguration?: array, ...},
 *         pentestConfiguration?: array{awsResources?: array, targetDomainIds?: list<string>, ...},
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateEnvironmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateEnvironmentAsync(array{
 *     environmentId?: string,
 *     name?: string,
 *     configuration?: array{
 *         codeConfiguration?: array{sourceConfiguration?: array, environmentConfiguration?: array, ...},
 *         pentestConfiguration?: array{awsResources?: array, targetDomainIds?: list<string>, ...},
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateIntegration(array $args = [])
 * @phpstan-method \Aws\Result updateIntegration(array{
 *     integrationId?: string,
 *     providerConfiguration?: array{s3?: array{roleArn?: string, externalId?: string, ...}, ...},
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateIntegrationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateIntegrationAsync(array{
 *     integrationId?: string,
 *     providerConfiguration?: array{s3?: array{roleArn?: string, externalId?: string, ...}, ...},
 *     ...,
 * } $args = [])
 * @method \Aws\Result updatePentest(array $args = [])
 * @phpstan-method \Aws\Result updatePentest(array{
 *     pentestId?: string,
 *     title?: string,
 *     assets?: array{
 *         endpoints?: list<array>,
 *         actors?: list<array>,
 *         documents?: list<array>,
 *         sourceCode?: list<array>,
 *         integratedRepositories?: list<array>,
 *         trustedCaCertificates?: list<array>,
 *         clientCertificates?: list<array>,
 *         ...,
 *     },
 *     excludeRiskTypes?: list<'ARBITRARY_FILE_UPLOAD'|'BUSINESS_LOGIC_VULNERABILITIES'|'CODE_INJECTION'|'COMMAND_INJECTION'|'CROSS_SITE_SCRIPTING'|'CRYPTOGRAPHIC_VULNERABILITIES'|'DATABASE_ACCESS'|'DATABASE_MODIFICATION'|'DEFAULT_CREDENTIALS'|'DENIAL_OF_SERVICE'|'FILE_ACCESS'|'FILE_CREATION'|'FILE_DELETION'|'GRAPHQL_VULNERABILITIES'|'INFORMATION_DISCLOSURE'|'INSECURE_DESERIALIZATION'|'INSECURE_DIRECT_OBJECT_REFERENCE'|'JSON_WEB_TOKEN_VULNERABILITIES'|'LOCAL_FILE_INCLUSION'|'OTHER'|'OUTBOUND_SERVICE_REQUEST'|'PATH_TRAVERSAL'|'PRIVILEGE_ESCALATION'|'SERVER_SIDE_REQUEST_FORGERY'|'SERVER_SIDE_TEMPLATE_INJECTION'|'SQL_INJECTION'|'UNKNOWN'|'XML_EXTERNAL_ENTITY'>,
 *     serviceRole?: string,
 *     logConfig?: array{logGroup?: string, logStream?: string, ...},
 *     environmentId?: string,
 *     networkTrafficConfig?: array{rules?: list<array>, customHeaders?: list<array>, ...},
 *     codeRemediationStrategy?: 'AUTOMATIC'|'DISABLED',
 *     threatModelingStrategy?: 'DISABLED'|'EVERY_RUN'|'ONCE',
 *     cleanUpStrategy?: 'BEST_EFFORT_DELETE'|'RETAIN_ALL',
 *     disableManagedSkills?: list<'FINDING_PERSONALIZATION'|'LOGIN_OPTIMIZATION'>,
 *     vpcConfig?: array{vpcArn?: string, securityGroupArns?: list<string>, subnetArns?: list<string>, ...},
 *     maxTaskHours?: float,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updatePentestAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updatePentestAsync(array{
 *     pentestId?: string,
 *     title?: string,
 *     assets?: array{
 *         endpoints?: list<array>,
 *         actors?: list<array>,
 *         documents?: list<array>,
 *         sourceCode?: list<array>,
 *         integratedRepositories?: list<array>,
 *         trustedCaCertificates?: list<array>,
 *         clientCertificates?: list<array>,
 *         ...,
 *     },
 *     excludeRiskTypes?: list<'ARBITRARY_FILE_UPLOAD'|'BUSINESS_LOGIC_VULNERABILITIES'|'CODE_INJECTION'|'COMMAND_INJECTION'|'CROSS_SITE_SCRIPTING'|'CRYPTOGRAPHIC_VULNERABILITIES'|'DATABASE_ACCESS'|'DATABASE_MODIFICATION'|'DEFAULT_CREDENTIALS'|'DENIAL_OF_SERVICE'|'FILE_ACCESS'|'FILE_CREATION'|'FILE_DELETION'|'GRAPHQL_VULNERABILITIES'|'INFORMATION_DISCLOSURE'|'INSECURE_DESERIALIZATION'|'INSECURE_DIRECT_OBJECT_REFERENCE'|'JSON_WEB_TOKEN_VULNERABILITIES'|'LOCAL_FILE_INCLUSION'|'OTHER'|'OUTBOUND_SERVICE_REQUEST'|'PATH_TRAVERSAL'|'PRIVILEGE_ESCALATION'|'SERVER_SIDE_REQUEST_FORGERY'|'SERVER_SIDE_TEMPLATE_INJECTION'|'SQL_INJECTION'|'UNKNOWN'|'XML_EXTERNAL_ENTITY'>,
 *     serviceRole?: string,
 *     logConfig?: array{logGroup?: string, logStream?: string, ...},
 *     environmentId?: string,
 *     networkTrafficConfig?: array{rules?: list<array>, customHeaders?: list<array>, ...},
 *     codeRemediationStrategy?: 'AUTOMATIC'|'DISABLED',
 *     threatModelingStrategy?: 'DISABLED'|'EVERY_RUN'|'ONCE',
 *     cleanUpStrategy?: 'BEST_EFFORT_DELETE'|'RETAIN_ALL',
 *     disableManagedSkills?: list<'FINDING_PERSONALIZATION'|'LOGIN_OPTIMIZATION'>,
 *     vpcConfig?: array{vpcArn?: string, securityGroupArns?: list<string>, subnetArns?: list<string>, ...},
 *     maxTaskHours?: float,
 *     ...,
 * } $args = [])
 * @method \Aws\Result updatePentestFinding(array $args = [])
 * @phpstan-method \Aws\Result updatePentestFinding(array{
 *     findingId?: string,
 *     environmentId?: string,
 *     riskLevel?: 'CRITICAL'|'HIGH'|'INFORMATIONAL'|'LOW'|'MEDIUM'|'UNKNOWN',
 *     status?: 'ACCEPTED'|'ACTIVE'|'FALSE_POSITIVE'|'RESOLVED',
 *     customerNote?: string,
 *     name?: string,
 *     description?: string,
 *     riskType?: string,
 *     riskScore?: string,
 *     attackScript?: string,
 *     reasoning?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updatePentestFindingAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updatePentestFindingAsync(array{
 *     findingId?: string,
 *     environmentId?: string,
 *     riskLevel?: 'CRITICAL'|'HIGH'|'INFORMATIONAL'|'LOW'|'MEDIUM'|'UNKNOWN',
 *     status?: 'ACCEPTED'|'ACTIVE'|'FALSE_POSITIVE'|'RESOLVED',
 *     customerNote?: string,
 *     name?: string,
 *     description?: string,
 *     riskType?: string,
 *     riskScore?: string,
 *     attackScript?: string,
 *     reasoning?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result updatePentestIntegratedResources(array $args = [])
 * @phpstan-method \Aws\Result updatePentestIntegratedResources(array{
 *     environmentId?: string,
 *     integrationId?: string,
 *     items?: list<array{resource?: array, capabilities?: array, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updatePentestIntegratedResourcesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updatePentestIntegratedResourcesAsync(array{
 *     environmentId?: string,
 *     integrationId?: string,
 *     items?: list<array{resource?: array, capabilities?: array, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateSupplyChainPolicy(array $args = [])
 * @phpstan-method \Aws\Result updateSupplyChainPolicy(array{id?: string, policy?: array{name?: string, description?: string, rules?: list<array>, ...}, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise updateSupplyChainPolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateSupplyChainPolicyAsync(array{id?: string, policy?: array{name?: string, description?: string, rules?: list<array>, ...}, ...} $args = [])
 * @method \Aws\Result updateSupplyChainPolicyException(array $args = [])
 * @phpstan-method \Aws\Result updateSupplyChainPolicyException(array{
 *     id?: string,
 *     exception?: array{
 *         name?: string,
 *         policyArn?: string,
 *         ruleIds?: list<string>,
 *         package?: array{ecosystem?: string, name?: string, version?: string, versionRange?: string, ...},
 *         justification?: string,
 *         expiresAt?: int|string|\DateTimeInterface,
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateSupplyChainPolicyExceptionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateSupplyChainPolicyExceptionAsync(array{
 *     id?: string,
 *     exception?: array{
 *         name?: string,
 *         policyArn?: string,
 *         ruleIds?: list<string>,
 *         package?: array{ecosystem?: string, name?: string, version?: string, versionRange?: string, ...},
 *         justification?: string,
 *         expiresAt?: int|string|\DateTimeInterface,
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateTargetDomain(array $args = [])
 * @phpstan-method \Aws\Result updateTargetDomain(array{targetDomainId?: string, verificationMethod?: 'DNS_TXT'|'HTTP_ROUTE'|'PRIVATE_VPC', ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise updateTargetDomainAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateTargetDomainAsync(array{targetDomainId?: string, verificationMethod?: 'DNS_TXT'|'HTTP_ROUTE'|'PRIVATE_VPC', ...} $args = [])
 * @method \Aws\Result verifyTargetDomain(array $args = [])
 * @phpstan-method \Aws\Result verifyTargetDomain(array{targetDomainId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise verifyTargetDomainAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise verifyTargetDomainAsync(array{targetDomainId?: string, ...} $args = [])
 */
class ContinuumClient extends AwsClient {}
