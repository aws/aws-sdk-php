<?php
namespace Aws\Context;

use Aws\AwsClient;

/**
 * This client is used to interact with the **AWS Context** service.
 * @method \Aws\Result acceptCurationProposal(array $args = [])
 * @phpstan-method \Aws\Result acceptCurationProposal(array{curationProposalId?: string, agentContextId?: string, revisionId?: string, clientToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise acceptCurationProposalAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise acceptCurationProposalAsync(array{curationProposalId?: string, agentContextId?: string, revisionId?: string, clientToken?: string, ...} $args = [])
 * @method \Aws\Result agenticRetrieve(array $args = [])
 * @phpstan-method \Aws\Result agenticRetrieve(array{
 *     agentContextId?: string,
 *     messages?: list<array{role?: 'ASSISTANT'|'USER', content?: string, ...}>,
 *     sessionId?: string,
 *     analysisConfiguration?: array{emitTrace?: 'DISABLED'|'ENABLED', ...},
 *     retrievalConfiguration?: array{maxIterations?: int, ...},
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise agenticRetrieveAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise agenticRetrieveAsync(array{
 *     agentContextId?: string,
 *     messages?: list<array{role?: 'ASSISTANT'|'USER', content?: string, ...}>,
 *     sessionId?: string,
 *     analysisConfiguration?: array{emitTrace?: 'DISABLED'|'ENABLED', ...},
 *     retrievalConfiguration?: array{maxIterations?: int, ...},
 *     ...,
 * } $args = [])
 * @method \Aws\Result agenticRetrieveStream(array $args = [])
 * @phpstan-method \Aws\Result agenticRetrieveStream(array{
 *     agentContextId?: string,
 *     messages?: list<array{role?: 'ASSISTANT'|'USER', content?: string, ...}>,
 *     sessionId?: string,
 *     analysisConfiguration?: array{emitTrace?: 'DISABLED'|'ENABLED', ...},
 *     retrievalConfiguration?: array{maxIterations?: int, ...},
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise agenticRetrieveStreamAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise agenticRetrieveStreamAsync(array{
 *     agentContextId?: string,
 *     messages?: list<array{role?: 'ASSISTANT'|'USER', content?: string, ...}>,
 *     sessionId?: string,
 *     analysisConfiguration?: array{emitTrace?: 'DISABLED'|'ENABLED', ...},
 *     retrievalConfiguration?: array{maxIterations?: int, ...},
 *     ...,
 * } $args = [])
 * @method \Aws\Result associateCurationPolicy(array $args = [])
 * @phpstan-method \Aws\Result associateCurationPolicy(array{agentContextId?: string, curationPolicyId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise associateCurationPolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise associateCurationPolicyAsync(array{agentContextId?: string, curationPolicyId?: string, ...} $args = [])
 * @method \Aws\Result cancelOntologyInduction(array $args = [])
 * @phpstan-method \Aws\Result cancelOntologyInduction(array{ontologyInductionId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise cancelOntologyInductionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise cancelOntologyInductionAsync(array{ontologyInductionId?: string, ...} $args = [])
 * @method \Aws\Result cancelTask(array $args = [])
 * @phpstan-method \Aws\Result cancelTask(array{agentContextId?: string, taskId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise cancelTaskAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise cancelTaskAsync(array{agentContextId?: string, taskId?: string, ...} $args = [])
 * @method \Aws\Result createAgentContext(array $args = [])
 * @phpstan-method \Aws\Result createAgentContext(array{
 *     clientToken?: string,
 *     name?: string,
 *     description?: string,
 *     connectionMappings?: list<array{
 *         connectionId?: string,
 *         ontologyMappings?: list<array>,
 *         dataFilter?: array,
 *         extractionDepth?: string,
 *         pathSegments?: list<array>,
 *         type?: 'BEDROCK_KNOWLEDGE_BASE'|'DATABRICKS'|'GLUE_DATA_CATALOG'|'SNOWFLAKE',
 *         ...,
 *     }>,
 *     traceAnalysisConfig?: array{
 *         status?: 'DISABLED'|'ENABLED',
 *         traceAnalysisRole?: string,
 *         includeContextAgentTraces?: 'DISABLED'|'ENABLED',
 *         ...,
 *     },
 *     workforceSignInConfig?: array{status?: 'DISABLED'|'ENABLED', signInUrl?: string, ...},
 *     entityResolutionConfig?: array{status?: 'DISABLED'|'ENABLED', ...},
 *     trustedIdentitySources?: list<array{identityStoreArn?: string, identityProviderArn?: string, ...}>,
 *     tags?: array<string, string>,
 *     curationPolicyIds?: list<string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createAgentContextAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createAgentContextAsync(array{
 *     clientToken?: string,
 *     name?: string,
 *     description?: string,
 *     connectionMappings?: list<array{
 *         connectionId?: string,
 *         ontologyMappings?: list<array>,
 *         dataFilter?: array,
 *         extractionDepth?: string,
 *         pathSegments?: list<array>,
 *         type?: 'BEDROCK_KNOWLEDGE_BASE'|'DATABRICKS'|'GLUE_DATA_CATALOG'|'SNOWFLAKE',
 *         ...,
 *     }>,
 *     traceAnalysisConfig?: array{
 *         status?: 'DISABLED'|'ENABLED',
 *         traceAnalysisRole?: string,
 *         includeContextAgentTraces?: 'DISABLED'|'ENABLED',
 *         ...,
 *     },
 *     workforceSignInConfig?: array{status?: 'DISABLED'|'ENABLED', signInUrl?: string, ...},
 *     entityResolutionConfig?: array{status?: 'DISABLED'|'ENABLED', ...},
 *     trustedIdentitySources?: list<array{identityStoreArn?: string, identityProviderArn?: string, ...}>,
 *     tags?: array<string, string>,
 *     curationPolicyIds?: list<string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createChangeSet(array $args = [])
 * @phpstan-method \Aws\Result createChangeSet(array{
 *     clientToken?: string,
 *     accessControlConfig?: array{accessControlList?: list<array>, ...},
 *     agentContextId?: string,
 *     operations?: list<array{put?: array, update?: array, delete?: array, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createChangeSetAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createChangeSetAsync(array{
 *     clientToken?: string,
 *     accessControlConfig?: array{accessControlList?: list<array>, ...},
 *     agentContextId?: string,
 *     operations?: list<array{put?: array, update?: array, delete?: array, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createConnection(array $args = [])
 * @phpstan-method \Aws\Result createConnection(array{
 *     clientToken?: string,
 *     name?: string,
 *     dataSource?: array{
 *         type?: 'BEDROCK_KNOWLEDGE_BASE'|'DATABRICKS'|'GLUE_DATA_CATALOG'|'SNOWFLAKE',
 *         location?: array{arn?: string, ...},
 *         ...,
 *     },
 *     scope?: array{selectors?: list<array>, ...},
 *     accessConfig?: array{iamRole?: array{roleArn?: string, ...}, ...},
 *     syncSchedule?: array{frequency?: 'DAILY'|'HOURLY'|'MONTHLY'|'WEEKLY', cronExpression?: string, ...},
 *     ingestionConfig?: array{roleArn?: string, ...},
 *     glueConnectionMappings?: list<array{path?: list<array>, glueConnectionArn?: string, ...}>,
 *     publish?: bool,
 *     acknowledgements?: list<string>,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createConnectionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createConnectionAsync(array{
 *     clientToken?: string,
 *     name?: string,
 *     dataSource?: array{
 *         type?: 'BEDROCK_KNOWLEDGE_BASE'|'DATABRICKS'|'GLUE_DATA_CATALOG'|'SNOWFLAKE',
 *         location?: array{arn?: string, ...},
 *         ...,
 *     },
 *     scope?: array{selectors?: list<array>, ...},
 *     accessConfig?: array{iamRole?: array{roleArn?: string, ...}, ...},
 *     syncSchedule?: array{frequency?: 'DAILY'|'HOURLY'|'MONTHLY'|'WEEKLY', cronExpression?: string, ...},
 *     ingestionConfig?: array{roleArn?: string, ...},
 *     glueConnectionMappings?: list<array{path?: list<array>, glueConnectionArn?: string, ...}>,
 *     publish?: bool,
 *     acknowledgements?: list<string>,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createCurationPolicy(array $args = [])
 * @phpstan-method \Aws\Result createCurationPolicy(array{
 *     clientToken?: string,
 *     name?: string,
 *     description?: string,
 *     policyDocument?: string,
 *     autoRejectAfterSeconds?: int,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createCurationPolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createCurationPolicyAsync(array{
 *     clientToken?: string,
 *     name?: string,
 *     description?: string,
 *     policyDocument?: string,
 *     autoRejectAfterSeconds?: int,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createCurationPolicyVersion(array $args = [])
 * @phpstan-method \Aws\Result createCurationPolicyVersion(array{clientToken?: string, curationPolicyId?: string, revisionId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise createCurationPolicyVersionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createCurationPolicyVersionAsync(array{clientToken?: string, curationPolicyId?: string, revisionId?: string, ...} $args = [])
 * @method \Aws\Result createOntology(array $args = [])
 * @phpstan-method \Aws\Result createOntology(array{
 *     clientToken?: string,
 *     name?: string,
 *     description?: string,
 *     sourceFormat?: 'TURTLE',
 *     source?: string,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createOntologyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createOntologyAsync(array{
 *     clientToken?: string,
 *     name?: string,
 *     description?: string,
 *     sourceFormat?: 'TURTLE',
 *     source?: string,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result deleteAgentContext(array $args = [])
 * @phpstan-method \Aws\Result deleteAgentContext(array{agentContextId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteAgentContextAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteAgentContextAsync(array{agentContextId?: string, ...} $args = [])
 * @method \Aws\Result deleteConnection(array $args = [])
 * @phpstan-method \Aws\Result deleteConnection(array{connectionId?: string, deletionMode?: 'DELETE'|'RETAIN', ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteConnectionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteConnectionAsync(array{connectionId?: string, deletionMode?: 'DELETE'|'RETAIN', ...} $args = [])
 * @method \Aws\Result deleteCurationPolicy(array $args = [])
 * @phpstan-method \Aws\Result deleteCurationPolicy(array{curationPolicyId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteCurationPolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteCurationPolicyAsync(array{curationPolicyId?: string, ...} $args = [])
 * @method \Aws\Result deleteOntology(array $args = [])
 * @phpstan-method \Aws\Result deleteOntology(array{ontologyId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteOntologyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteOntologyAsync(array{ontologyId?: string, ...} $args = [])
 * @method \Aws\Result deleteOntologyInduction(array $args = [])
 * @phpstan-method \Aws\Result deleteOntologyInduction(array{ontologyInductionId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteOntologyInductionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteOntologyInductionAsync(array{ontologyInductionId?: string, ...} $args = [])
 * @method \Aws\Result deleteResourcePolicy(array $args = [])
 * @phpstan-method \Aws\Result deleteResourcePolicy(array{resourceArn?: string, expectedRevisionId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteResourcePolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteResourcePolicyAsync(array{resourceArn?: string, expectedRevisionId?: string, ...} $args = [])
 * @method \Aws\Result disassociateCurationPolicy(array $args = [])
 * @phpstan-method \Aws\Result disassociateCurationPolicy(array{agentContextId?: string, curationPolicyId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise disassociateCurationPolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise disassociateCurationPolicyAsync(array{agentContextId?: string, curationPolicyId?: string, ...} $args = [])
 * @method \Aws\Result executeSql(array $args = [])
 * @phpstan-method \Aws\Result executeSql(array{
 *     agentContextId?: string,
 *     connectionId?: string,
 *     query?: array{sql?: array{statement?: string, tables?: list<array>, ...}, ...},
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise executeSqlAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise executeSqlAsync(array{
 *     agentContextId?: string,
 *     connectionId?: string,
 *     query?: array{sql?: array{statement?: string, tables?: list<array>, ...}, ...},
 *     ...,
 * } $args = [])
 * @method \Aws\Result getAgentContext(array $args = [])
 * @phpstan-method \Aws\Result getAgentContext(array{agentContextId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getAgentContextAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAgentContextAsync(array{agentContextId?: string, ...} $args = [])
 * @method \Aws\Result getChangeSet(array $args = [])
 * @phpstan-method \Aws\Result getChangeSet(array{changeSetId?: string, agentContextId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getChangeSetAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getChangeSetAsync(array{changeSetId?: string, agentContextId?: string, ...} $args = [])
 * @method \Aws\Result getConnection(array $args = [])
 * @phpstan-method \Aws\Result getConnection(array{connectionId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getConnectionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getConnectionAsync(array{connectionId?: string, ...} $args = [])
 * @method \Aws\Result getCurationPolicy(array $args = [])
 * @phpstan-method \Aws\Result getCurationPolicy(array{curationPolicyId?: string, version?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getCurationPolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getCurationPolicyAsync(array{curationPolicyId?: string, version?: string, ...} $args = [])
 * @method \Aws\Result getCurationProposal(array $args = [])
 * @phpstan-method \Aws\Result getCurationProposal(array{agentContextId?: string, curationProposalId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getCurationProposalAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getCurationProposalAsync(array{agentContextId?: string, curationProposalId?: string, ...} $args = [])
 * @method \Aws\Result getOntology(array $args = [])
 * @phpstan-method \Aws\Result getOntology(array{ontologyId?: string, version?: string, sourceFormat?: 'TURTLE', ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getOntologyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getOntologyAsync(array{ontologyId?: string, version?: string, sourceFormat?: 'TURTLE', ...} $args = [])
 * @method \Aws\Result getOntologyInduction(array $args = [])
 * @phpstan-method \Aws\Result getOntologyInduction(array{ontologyInductionId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getOntologyInductionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getOntologyInductionAsync(array{ontologyInductionId?: string, ...} $args = [])
 * @method \Aws\Result getResourcePolicy(array $args = [])
 * @phpstan-method \Aws\Result getResourcePolicy(array{resourceArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getResourcePolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getResourcePolicyAsync(array{resourceArn?: string, ...} $args = [])
 * @method \Aws\Result getTask(array $args = [])
 * @phpstan-method \Aws\Result getTask(array{agentContextId?: string, taskId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getTaskAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getTaskAsync(array{agentContextId?: string, taskId?: string, ...} $args = [])
 * @method \Aws\Result listAgentContexts(array $args = [])
 * @phpstan-method \Aws\Result listAgentContexts(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listAgentContextsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listAgentContextsAsync(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listChangeSetOperations(array $args = [])
 * @phpstan-method \Aws\Result listChangeSetOperations(array{changeSetId?: string, agentContextId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listChangeSetOperationsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listChangeSetOperationsAsync(array{changeSetId?: string, agentContextId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listChangeSets(array $args = [])
 * @phpstan-method \Aws\Result listChangeSets(array{
 *     agentContextId?: string,
 *     status?: 'AUTHORIZED'|'DRAFT'|'FAILED'|'PENDING'|'PUBLISHED'|'SUPPRESSED',
 *     accessControl?: 'ACL_RESTRICTED'|'NO_ACL',
 *     generatedBy?: 'DATA_SOURCE_EXTRACTION'|'DATA_SOURCE_INGESTION'|'DIRECT_MODIFICATION'|'ENTITY_RESOLUTION'|'IMPORT_DATA_DICTIONARY_TASK'|'IMPORT_ONTOLOGY_TASK'|'IMPORT_VERIFIED_QUERIES_TASK'|'ONTOLOGY_GROUNDING'|'TRACE_ANALYSIS',
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listChangeSetsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listChangeSetsAsync(array{
 *     agentContextId?: string,
 *     status?: 'AUTHORIZED'|'DRAFT'|'FAILED'|'PENDING'|'PUBLISHED'|'SUPPRESSED',
 *     accessControl?: 'ACL_RESTRICTED'|'NO_ACL',
 *     generatedBy?: 'DATA_SOURCE_EXTRACTION'|'DATA_SOURCE_INGESTION'|'DIRECT_MODIFICATION'|'ENTITY_RESOLUTION'|'IMPORT_DATA_DICTIONARY_TASK'|'IMPORT_ONTOLOGY_TASK'|'IMPORT_VERIFIED_QUERIES_TASK'|'ONTOLOGY_GROUNDING'|'TRACE_ANALYSIS',
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listConnections(array $args = [])
 * @phpstan-method \Aws\Result listConnections(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listConnectionsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listConnectionsAsync(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listCurationPolicies(array $args = [])
 * @phpstan-method \Aws\Result listCurationPolicies(array{agentContextId?: string, status?: 'ACTIVE'|'DRAFT', maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listCurationPoliciesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listCurationPoliciesAsync(array{agentContextId?: string, status?: 'ACTIVE'|'DRAFT', maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listCurationProposals(array $args = [])
 * @phpstan-method \Aws\Result listCurationProposals(array{
 *     agentContextId?: string,
 *     status?: 'APPROVED'|'ARCHIVED'|'FAILED'|'PENDING_REVIEW'|'PUBLISHING'|'REJECTED'|'SUPERSEDED',
 *     accessControl?: 'ACL_RESTRICTED'|'NO_ACL',
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listCurationProposalsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listCurationProposalsAsync(array{
 *     agentContextId?: string,
 *     status?: 'APPROVED'|'ARCHIVED'|'FAILED'|'PENDING_REVIEW'|'PUBLISHING'|'REJECTED'|'SUPERSEDED',
 *     accessControl?: 'ACL_RESTRICTED'|'NO_ACL',
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listOntologies(array $args = [])
 * @phpstan-method \Aws\Result listOntologies(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listOntologiesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listOntologiesAsync(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listOntologyInductions(array $args = [])
 * @phpstan-method \Aws\Result listOntologyInductions(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listOntologyInductionsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listOntologyInductionsAsync(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listTagsForResource(array $args = [])
 * @phpstan-method \Aws\Result listTagsForResource(array{resourceArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array{resourceArn?: string, ...} $args = [])
 * @method \Aws\Result listTasks(array $args = [])
 * @phpstan-method \Aws\Result listTasks(array{
 *     agentContextId?: string,
 *     status?: 'CANCELLED'|'CANCELLING'|'COMPLETED'|'FAILED'|'IN_PROGRESS'|'PENDING',
 *     type?: 'IMPORT_DATA_DICTIONARY'|'IMPORT_ONTOLOGY'|'IMPORT_VERIFIED_QUERIES',
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listTasksAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listTasksAsync(array{
 *     agentContextId?: string,
 *     status?: 'CANCELLED'|'CANCELLING'|'COMPLETED'|'FAILED'|'IN_PROGRESS'|'PENDING',
 *     type?: 'IMPORT_DATA_DICTIONARY'|'IMPORT_ONTOLOGY'|'IMPORT_VERIFIED_QUERIES',
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result putResourcePolicy(array $args = [])
 * @phpstan-method \Aws\Result putResourcePolicy(array{resourceArn?: string, policy?: string, expectedRevisionId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise putResourcePolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putResourcePolicyAsync(array{resourceArn?: string, policy?: string, expectedRevisionId?: string, ...} $args = [])
 * @method \Aws\Result putTrace(array $args = [])
 * @phpstan-method \Aws\Result putTrace(array{
 *     sessionId?: string,
 *     clientToken?: string,
 *     format?: 'ANTHROPIC'|'BEDROCK_CONVERSE'|'KIRO'|'OTEL',
 *     traceDocuments?: list<string|resource|\Psr\Http\Message\StreamInterface>,
 *     agentContextArns?: list<string>,
 *     traceMetadata?: array<string, string>,
 *     accessControlConfig?: array{accessControlList?: list<array>, ...},
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise putTraceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putTraceAsync(array{
 *     sessionId?: string,
 *     clientToken?: string,
 *     format?: 'ANTHROPIC'|'BEDROCK_CONVERSE'|'KIRO'|'OTEL',
 *     traceDocuments?: list<string|resource|\Psr\Http\Message\StreamInterface>,
 *     agentContextArns?: list<string>,
 *     traceMetadata?: array<string, string>,
 *     accessControlConfig?: array{accessControlList?: list<array>, ...},
 *     ...,
 * } $args = [])
 * @method \Aws\Result rejectCurationProposal(array $args = [])
 * @phpstan-method \Aws\Result rejectCurationProposal(array{curationProposalId?: string, agentContextId?: string, revisionId?: string, clientToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise rejectCurationProposalAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise rejectCurationProposalAsync(array{curationProposalId?: string, agentContextId?: string, revisionId?: string, clientToken?: string, ...} $args = [])
 * @method \Aws\Result searchAgentContext(array $args = [])
 * @phpstan-method \Aws\Result searchAgentContext(array{
 *     maxResults?: int,
 *     nextToken?: string,
 *     agentContextId?: string,
 *     query?: string,
 *     filter?: array{
 *         equalTo?: array{key?: string, value?: array, ...},
 *         notEqualTo?: array{key?: string, value?: array, ...},
 *         greaterThan?: array{key?: string, value?: array, ...},
 *         greaterThanOrEqualTo?: array{key?: string, value?: array, ...},
 *         lessThan?: array{key?: string, value?: array, ...},
 *         lessThanOrEqualTo?: array{key?: string, value?: array, ...},
 *         in?: array{key?: string, value?: array, ...},
 *         andAll?: list<array>,
 *         ...,
 *     },
 *     searchType?: 'AUTO'|'KEYWORD'|'SEMANTIC',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise searchAgentContextAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise searchAgentContextAsync(array{
 *     maxResults?: int,
 *     nextToken?: string,
 *     agentContextId?: string,
 *     query?: string,
 *     filter?: array{
 *         equalTo?: array{key?: string, value?: array, ...},
 *         notEqualTo?: array{key?: string, value?: array, ...},
 *         greaterThan?: array{key?: string, value?: array, ...},
 *         greaterThanOrEqualTo?: array{key?: string, value?: array, ...},
 *         lessThan?: array{key?: string, value?: array, ...},
 *         lessThanOrEqualTo?: array{key?: string, value?: array, ...},
 *         in?: array{key?: string, value?: array, ...},
 *         andAll?: list<array>,
 *         ...,
 *     },
 *     searchType?: 'AUTO'|'KEYWORD'|'SEMANTIC',
 *     ...,
 * } $args = [])
 * @method \Aws\Result startOntologyInduction(array $args = [])
 * @phpstan-method \Aws\Result startOntologyInduction(array{
 *     clientToken?: string,
 *     ontologyName?: string,
 *     ontologyDescription?: string,
 *     inputConfig?: array{documents?: list<array>, ...},
 *     seedOntologyId?: string,
 *     prompt?: string,
 *     tags?: array<string, string>,
 *     ontologyTags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise startOntologyInductionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startOntologyInductionAsync(array{
 *     clientToken?: string,
 *     ontologyName?: string,
 *     ontologyDescription?: string,
 *     inputConfig?: array{documents?: list<array>, ...},
 *     seedOntologyId?: string,
 *     prompt?: string,
 *     tags?: array<string, string>,
 *     ontologyTags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result startTask(array $args = [])
 * @phpstan-method \Aws\Result startTask(array{
 *     agentContextId?: string,
 *     clientToken?: string,
 *     description?: string,
 *     inputConfiguration?: array{
 *         importDataDictionary?: array{documents?: list<array>, ...},
 *         importVerifiedQueries?: array{documents?: list<array>, ...},
 *         importOntology?: array{ontologies?: list<array>, ...},
 *         ...,
 *     },
 *     accessControlConfig?: array{accessControlList?: list<array>, ...},
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise startTaskAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startTaskAsync(array{
 *     agentContextId?: string,
 *     clientToken?: string,
 *     description?: string,
 *     inputConfiguration?: array{
 *         importDataDictionary?: array{documents?: list<array>, ...},
 *         importVerifiedQueries?: array{documents?: list<array>, ...},
 *         importOntology?: array{ontologies?: list<array>, ...},
 *         ...,
 *     },
 *     accessControlConfig?: array{accessControlList?: list<array>, ...},
 *     ...,
 * } $args = [])
 * @method \Aws\Result tagResource(array $args = [])
 * @phpstan-method \Aws\Result tagResource(array{resourceArn?: string, tags?: array<string, string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise tagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise tagResourceAsync(array{resourceArn?: string, tags?: array<string, string>, ...} $args = [])
 * @method \Aws\Result traverseAgentContext(array $args = [])
 * @phpstan-method \Aws\Result traverseAgentContext(array{
 *     maxResults?: int,
 *     nextToken?: string,
 *     agentContextId?: string,
 *     nodeId?: string,
 *     traversalStrategy?: array{edgeTypes?: list<string>, direction?: 'BOTH'|'INCOMING'|'OUTGOING', maxDepth?: int, ...},
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise traverseAgentContextAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise traverseAgentContextAsync(array{
 *     maxResults?: int,
 *     nextToken?: string,
 *     agentContextId?: string,
 *     nodeId?: string,
 *     traversalStrategy?: array{edgeTypes?: list<string>, direction?: 'BOTH'|'INCOMING'|'OUTGOING', maxDepth?: int, ...},
 *     ...,
 * } $args = [])
 * @method \Aws\Result untagResource(array $args = [])
 * @phpstan-method \Aws\Result untagResource(array{resourceArn?: string, tagKeys?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise untagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise untagResourceAsync(array{resourceArn?: string, tagKeys?: list<string>, ...} $args = [])
 * @method \Aws\Result updateAgentContext(array $args = [])
 * @phpstan-method \Aws\Result updateAgentContext(array{
 *     agentContextId?: string,
 *     name?: string,
 *     description?: string,
 *     connectionMappings?: list<array{
 *         connectionId?: string,
 *         ontologyMappings?: list<array>,
 *         dataFilter?: array,
 *         extractionDepth?: string,
 *         pathSegments?: list<array>,
 *         type?: 'BEDROCK_KNOWLEDGE_BASE'|'DATABRICKS'|'GLUE_DATA_CATALOG'|'SNOWFLAKE',
 *         ...,
 *     }>,
 *     traceAnalysisConfig?: array{
 *         status?: 'DISABLED'|'ENABLED',
 *         traceAnalysisRole?: string,
 *         includeContextAgentTraces?: 'DISABLED'|'ENABLED',
 *         ...,
 *     },
 *     workforceSignInConfig?: array{status?: 'DISABLED'|'ENABLED', signInUrl?: string, ...},
 *     entityResolutionConfig?: array{status?: 'DISABLED'|'ENABLED', ...},
 *     trustedIdentitySources?: list<array{identityStoreArn?: string, identityProviderArn?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateAgentContextAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateAgentContextAsync(array{
 *     agentContextId?: string,
 *     name?: string,
 *     description?: string,
 *     connectionMappings?: list<array{
 *         connectionId?: string,
 *         ontologyMappings?: list<array>,
 *         dataFilter?: array,
 *         extractionDepth?: string,
 *         pathSegments?: list<array>,
 *         type?: 'BEDROCK_KNOWLEDGE_BASE'|'DATABRICKS'|'GLUE_DATA_CATALOG'|'SNOWFLAKE',
 *         ...,
 *     }>,
 *     traceAnalysisConfig?: array{
 *         status?: 'DISABLED'|'ENABLED',
 *         traceAnalysisRole?: string,
 *         includeContextAgentTraces?: 'DISABLED'|'ENABLED',
 *         ...,
 *     },
 *     workforceSignInConfig?: array{status?: 'DISABLED'|'ENABLED', signInUrl?: string, ...},
 *     entityResolutionConfig?: array{status?: 'DISABLED'|'ENABLED', ...},
 *     trustedIdentitySources?: list<array{identityStoreArn?: string, identityProviderArn?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateChangeSet(array $args = [])
 * @phpstan-method \Aws\Result updateChangeSet(array{
 *     changeSetId?: string,
 *     agentContextId?: string,
 *     changeSetVersion?: int,
 *     clientToken?: string,
 *     operationsToRemove?: list<array{put?: array, update?: array, delete?: array, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateChangeSetAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateChangeSetAsync(array{
 *     changeSetId?: string,
 *     agentContextId?: string,
 *     changeSetVersion?: int,
 *     clientToken?: string,
 *     operationsToRemove?: list<array{put?: array, update?: array, delete?: array, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateConnection(array $args = [])
 * @phpstan-method \Aws\Result updateConnection(array{
 *     connectionId?: string,
 *     name?: string,
 *     scope?: array{selectors?: list<array>, ...},
 *     accessConfig?: array{iamRole?: array{roleArn?: string, ...}, ...},
 *     syncSchedule?: array{frequency?: 'DAILY'|'HOURLY'|'MONTHLY'|'WEEKLY', cronExpression?: string, ...},
 *     ingestionConfig?: array{roleArn?: string, ...},
 *     glueConnectionMappings?: list<array{path?: list<array>, glueConnectionArn?: string, ...}>,
 *     publish?: bool,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateConnectionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateConnectionAsync(array{
 *     connectionId?: string,
 *     name?: string,
 *     scope?: array{selectors?: list<array>, ...},
 *     accessConfig?: array{iamRole?: array{roleArn?: string, ...}, ...},
 *     syncSchedule?: array{frequency?: 'DAILY'|'HOURLY'|'MONTHLY'|'WEEKLY', cronExpression?: string, ...},
 *     ingestionConfig?: array{roleArn?: string, ...},
 *     glueConnectionMappings?: list<array{path?: list<array>, glueConnectionArn?: string, ...}>,
 *     publish?: bool,
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateCurationPolicy(array $args = [])
 * @phpstan-method \Aws\Result updateCurationPolicy(array{
 *     clientToken?: string,
 *     curationPolicyId?: string,
 *     revisionId?: string,
 *     name?: string,
 *     description?: string,
 *     policyDocument?: string,
 *     autoRejectAfterSeconds?: int,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateCurationPolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateCurationPolicyAsync(array{
 *     clientToken?: string,
 *     curationPolicyId?: string,
 *     revisionId?: string,
 *     name?: string,
 *     description?: string,
 *     policyDocument?: string,
 *     autoRejectAfterSeconds?: int,
 *     ...,
 * } $args = [])
 */
class ContextClient extends AwsClient {}
