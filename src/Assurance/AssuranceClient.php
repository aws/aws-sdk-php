<?php
namespace Aws\Assurance;

use Aws\AwsClient;

/**
 * This client is used to interact with the **AWS Assurance** service.
 * @method \Aws\Result acceptInvitation(array $args = [])
 * @phpstan-method \Aws\Result acceptInvitation(array{environmentArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise acceptInvitationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise acceptInvitationAsync(array{environmentArn?: string, ...} $args = [])
 * @method \Aws\Result assignPermissionSet(array $args = [])
 * @phpstan-method \Aws\Result assignPermissionSet(array{
 *     environmentArn?: string,
 *     principalType?: 'GROUP'|'USER',
 *     principalId?: string,
 *     permissionSetId?: string,
 *     scopes?: list<array{type?: 'ENVIRONMENT'|'PROJECT', id?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise assignPermissionSetAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise assignPermissionSetAsync(array{
 *     environmentArn?: string,
 *     principalType?: 'GROUP'|'USER',
 *     principalId?: string,
 *     permissionSetId?: string,
 *     scopes?: list<array{type?: 'ENVIRONMENT'|'PROJECT', id?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result batchGetComment(array $args = [])
 * @phpstan-method \Aws\Result batchGetComment(array{
 *     environmentArn?: string,
 *     project?: string,
 *     keys?: list<array{framework?: string, frameworkVersion?: string, controlId?: string, commentId?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise batchGetCommentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise batchGetCommentAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     keys?: list<array{framework?: string, frameworkVersion?: string, controlId?: string, commentId?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result batchGetControl(array $args = [])
 * @phpstan-method \Aws\Result batchGetControl(array{
 *     environmentArn?: string,
 *     keys?: list<array{framework?: string, frameworkVersion?: string, controlId?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise batchGetControlAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise batchGetControlAsync(array{
 *     environmentArn?: string,
 *     keys?: list<array{framework?: string, frameworkVersion?: string, controlId?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result batchGetTask(array $args = [])
 * @phpstan-method \Aws\Result batchGetTask(array{
 *     environmentArn?: string,
 *     project?: string,
 *     keys?: list<array{framework?: string, frameworkVersion?: string, controlId?: string, taskId?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise batchGetTaskAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise batchGetTaskAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     keys?: list<array{framework?: string, frameworkVersion?: string, controlId?: string, taskId?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result chat(array $args = [])
 * @phpstan-method \Aws\Result chat(array{message?: string, sessionId?: string, environmentArn?: string, expectedSequenceNumber?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise chatAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise chatAsync(array{message?: string, sessionId?: string, environmentArn?: string, expectedSequenceNumber?: int, ...} $args = [])
 * @method \Aws\Result createComment(array $args = [])
 * @phpstan-method \Aws\Result createComment(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     taskId?: string,
 *     content?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createCommentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createCommentAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     taskId?: string,
 *     content?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createControl(array $args = [])
 * @phpstan-method \Aws\Result createControl(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     parentControlId?: string,
 *     title?: string,
 *     description?: string,
 *     requirements?: list<array{id?: string, description?: string, ...}>,
 *     displayOrder?: int,
 *     controlIntents?: list<string>,
 *     workflowType?: 'automated-scan'|'document'|'hybrid',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createControlAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createControlAsync(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     parentControlId?: string,
 *     title?: string,
 *     description?: string,
 *     requirements?: list<array{id?: string, description?: string, ...}>,
 *     displayOrder?: int,
 *     controlIntents?: list<string>,
 *     workflowType?: 'automated-scan'|'document'|'hybrid',
 *     ...,
 * } $args = [])
 * @method \Aws\Result createControlGroup(array $args = [])
 * @phpstan-method \Aws\Result createControlGroup(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     title?: string,
 *     description?: string,
 *     displayOrder?: int,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createControlGroupAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createControlGroupAsync(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     title?: string,
 *     description?: string,
 *     displayOrder?: int,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createEnvironment(array $args = [])
 * @phpstan-method \Aws\Result createEnvironment(array{
 *     environmentName?: string,
 *     description?: string,
 *     domainPrefix?: string,
 *     operatorRole?: string,
 *     identityStore?: array{instanceArn?: string, identityCenterRole?: string, ...},
 *     kmsKeyArn?: string,
 *     regions?: list<string>,
 *     environmentScope?: 'ORGANIZATION'|'SINGLE_ACCOUNT',
 *     organizationalUnitIds?: list<string>,
 *     tags?: list<array{key?: string, value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createEnvironmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createEnvironmentAsync(array{
 *     environmentName?: string,
 *     description?: string,
 *     domainPrefix?: string,
 *     operatorRole?: string,
 *     identityStore?: array{instanceArn?: string, identityCenterRole?: string, ...},
 *     kmsKeyArn?: string,
 *     regions?: list<string>,
 *     environmentScope?: 'ORGANIZATION'|'SINGLE_ACCOUNT',
 *     organizationalUnitIds?: list<string>,
 *     tags?: list<array{key?: string, value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createEnvironmentConnection(array $args = [])
 * @phpstan-method \Aws\Result createEnvironmentConnection(array{
 *     environmentArn?: string,
 *     providerConfig?: array{
 *         s3?: array{sourceUri?: string, expectedBucketOwner?: string, ...},
 *         github?: array{account?: string, ...},
 *         sharepoint?: array{tenantId?: string, sites?: list<string>, ...},
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createEnvironmentConnectionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createEnvironmentConnectionAsync(array{
 *     environmentArn?: string,
 *     providerConfig?: array{
 *         s3?: array{sourceUri?: string, expectedBucketOwner?: string, ...},
 *         github?: array{account?: string, ...},
 *         sharepoint?: array{tenantId?: string, sites?: list<string>, ...},
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \Aws\Result createFramework(array $args = [])
 * @phpstan-method \Aws\Result createFramework(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     title?: string,
 *     description?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createFrameworkAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createFrameworkAsync(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     title?: string,
 *     description?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createInvitation(array $args = [])
 * @phpstan-method \Aws\Result createInvitation(array{environmentArn?: string, inviteeAccountId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise createInvitationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createInvitationAsync(array{environmentArn?: string, inviteeAccountId?: string, ...} $args = [])
 * @method \Aws\Result createPermissionSet(array $args = [])
 * @phpstan-method \Aws\Result createPermissionSet(array{environmentArn?: string, name?: string, description?: string, permissions?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise createPermissionSetAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createPermissionSetAsync(array{environmentArn?: string, name?: string, description?: string, permissions?: list<string>, ...} $args = [])
 * @method \Aws\Result createProject(array $args = [])
 * @phpstan-method \Aws\Result createProject(array{environmentArn?: string, project?: string, resourceFilters?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise createProjectAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createProjectAsync(array{environmentArn?: string, project?: string, resourceFilters?: list<string>, ...} $args = [])
 * @method \Aws\Result deleteComment(array $args = [])
 * @phpstan-method \Aws\Result deleteComment(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     commentId?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteCommentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteCommentAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     commentId?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result deleteControl(array $args = [])
 * @phpstan-method \Aws\Result deleteControl(array{environmentArn?: string, framework?: string, frameworkVersion?: string, controlId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteControlAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteControlAsync(array{environmentArn?: string, framework?: string, frameworkVersion?: string, controlId?: string, ...} $args = [])
 * @method \Aws\Result deleteControlGroup(array $args = [])
 * @phpstan-method \Aws\Result deleteControlGroup(array{environmentArn?: string, framework?: string, frameworkVersion?: string, controlId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteControlGroupAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteControlGroupAsync(array{environmentArn?: string, framework?: string, frameworkVersion?: string, controlId?: string, ...} $args = [])
 * @method \Aws\Result deleteEnvironment(array $args = [])
 * @phpstan-method \Aws\Result deleteEnvironment(array{environmentArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteEnvironmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteEnvironmentAsync(array{environmentArn?: string, ...} $args = [])
 * @method \Aws\Result deleteEnvironmentConnection(array $args = [])
 * @phpstan-method \Aws\Result deleteEnvironmentConnection(array{
 *     environmentArn?: string,
 *     connectionId?: string,
 *     providerConfig?: array{
 *         s3?: array{sourceUri?: string, ...},
 *         github?: array{account?: string, ...},
 *         sharepoint?: array{tenantId?: string, ...},
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteEnvironmentConnectionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteEnvironmentConnectionAsync(array{
 *     environmentArn?: string,
 *     connectionId?: string,
 *     providerConfig?: array{
 *         s3?: array{sourceUri?: string, ...},
 *         github?: array{account?: string, ...},
 *         sharepoint?: array{tenantId?: string, ...},
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \Aws\Result deleteEvidence(array $args = [])
 * @phpstan-method \Aws\Result deleteEvidence(array{environmentArn?: string, evidenceId?: string, project?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteEvidenceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteEvidenceAsync(array{environmentArn?: string, evidenceId?: string, project?: string, ...} $args = [])
 * @method \Aws\Result deleteFramework(array $args = [])
 * @phpstan-method \Aws\Result deleteFramework(array{environmentArn?: string, framework?: string, frameworkVersion?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteFrameworkAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteFrameworkAsync(array{environmentArn?: string, framework?: string, frameworkVersion?: string, ...} $args = [])
 * @method \Aws\Result deleteInvitation(array $args = [])
 * @phpstan-method \Aws\Result deleteInvitation(array{environmentArn?: string, inviteeAccountId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteInvitationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteInvitationAsync(array{environmentArn?: string, inviteeAccountId?: string, ...} $args = [])
 * @method \Aws\Result deletePermissionSet(array $args = [])
 * @phpstan-method \Aws\Result deletePermissionSet(array{environmentArn?: string, permissionSetId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deletePermissionSetAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deletePermissionSetAsync(array{environmentArn?: string, permissionSetId?: string, ...} $args = [])
 * @method \Aws\Result deleteProject(array $args = [])
 * @phpstan-method \Aws\Result deleteProject(array{environmentArn?: string, project?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteProjectAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteProjectAsync(array{environmentArn?: string, project?: string, ...} $args = [])
 * @method \Aws\Result deregisterOrganizationDelegatedAdmin(array $args = [])
 * @phpstan-method \Aws\Result deregisterOrganizationDelegatedAdmin(array{accountId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deregisterOrganizationDelegatedAdminAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deregisterOrganizationDelegatedAdminAsync(array{accountId?: string, ...} $args = [])
 * @method \Aws\Result disableFramework(array $args = [])
 * @phpstan-method \Aws\Result disableFramework(array{environmentArn?: string, framework?: string, frameworkVersion?: string, project?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise disableFrameworkAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise disableFrameworkAsync(array{environmentArn?: string, framework?: string, frameworkVersion?: string, project?: string, ...} $args = [])
 * @method \Aws\Result enableFramework(array $args = [])
 * @phpstan-method \Aws\Result enableFramework(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     project?: string,
 *     frameworkVersion?: string,
 *     assessmentMode?: 'CONTINUOUS'|'SCHEDULED',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise enableFrameworkAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise enableFrameworkAsync(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     project?: string,
 *     frameworkVersion?: string,
 *     assessmentMode?: 'CONTINUOUS'|'SCHEDULED',
 *     ...,
 * } $args = [])
 * @method \Aws\Result getAnnotation(array $args = [])
 * @phpstan-method \Aws\Result getAnnotation(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     assessmentId?: string,
 *     evidenceId?: string,
 *     evidenceVersion?: int,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise getAnnotationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAnnotationAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     assessmentId?: string,
 *     evidenceId?: string,
 *     evidenceVersion?: int,
 *     ...,
 * } $args = [])
 * @method \Aws\Result getAssessment(array $args = [])
 * @phpstan-method \Aws\Result getAssessment(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     project?: string,
 *     assessmentId?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise getAssessmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAssessmentAsync(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     project?: string,
 *     assessmentId?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result getAssessmentReportContent(array $args = [])
 * @phpstan-method \Aws\Result getAssessmentReportContent(array{environmentArn?: string, project?: string, exportId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getAssessmentReportContentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAssessmentReportContentAsync(array{environmentArn?: string, project?: string, exportId?: string, ...} $args = [])
 * @method \Aws\Result getAssessmentReportExport(array $args = [])
 * @phpstan-method \Aws\Result getAssessmentReportExport(array{environmentArn?: string, project?: string, exportId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getAssessmentReportExportAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAssessmentReportExportAsync(array{environmentArn?: string, project?: string, exportId?: string, ...} $args = [])
 * @method \Aws\Result getChatMessages(array $args = [])
 * @phpstan-method \Aws\Result getChatMessages(array{environmentArn?: string, sessionId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getChatMessagesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getChatMessagesAsync(array{environmentArn?: string, sessionId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result getComment(array $args = [])
 * @phpstan-method \Aws\Result getComment(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     commentId?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise getCommentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getCommentAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     commentId?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result getControl(array $args = [])
 * @phpstan-method \Aws\Result getControl(array{environmentArn?: string, framework?: string, controlId?: string, frameworkVersion?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getControlAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getControlAsync(array{environmentArn?: string, framework?: string, controlId?: string, frameworkVersion?: string, ...} $args = [])
 * @method \Aws\Result getControlGroup(array $args = [])
 * @phpstan-method \Aws\Result getControlGroup(array{environmentArn?: string, framework?: string, controlId?: string, frameworkVersion?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getControlGroupAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getControlGroupAsync(array{environmentArn?: string, framework?: string, controlId?: string, frameworkVersion?: string, ...} $args = [])
 * @method \Aws\Result getControlStatus(array $args = [])
 * @phpstan-method \Aws\Result getControlStatus(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise getControlStatusAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getControlStatusAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result getEnvironment(array $args = [])
 * @phpstan-method \Aws\Result getEnvironment(array{lookup?: array{environmentArn?: string, domain?: string, ...}, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getEnvironmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getEnvironmentAsync(array{lookup?: array{environmentArn?: string, domain?: string, ...}, ...} $args = [])
 * @method \Aws\Result getEvidence(array $args = [])
 * @phpstan-method \Aws\Result getEvidence(array{environmentArn?: string, evidenceId?: string, evidenceVersion?: int, project?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getEvidenceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getEvidenceAsync(array{environmentArn?: string, evidenceId?: string, evidenceVersion?: int, project?: string, ...} $args = [])
 * @method \Aws\Result getEvidenceContent(array $args = [])
 * @phpstan-method \Aws\Result getEvidenceContent(array{environmentArn?: string, evidenceId?: string, evidenceVersion?: int, project?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getEvidenceContentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getEvidenceContentAsync(array{environmentArn?: string, evidenceId?: string, evidenceVersion?: int, project?: string, ...} $args = [])
 * @method \Aws\Result getFramework(array $args = [])
 * @phpstan-method \Aws\Result getFramework(array{framework?: string, environmentArn?: string, frameworkVersion?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getFrameworkAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getFrameworkAsync(array{framework?: string, environmentArn?: string, frameworkVersion?: string, ...} $args = [])
 * @method \Aws\Result getInvitation(array $args = [])
 * @phpstan-method \Aws\Result getInvitation(array{environmentArn?: string, inviteeAccountId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getInvitationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getInvitationAsync(array{environmentArn?: string, inviteeAccountId?: string, ...} $args = [])
 * @method \Aws\Result getPermissionSet(array $args = [])
 * @phpstan-method \Aws\Result getPermissionSet(array{environmentArn?: string, permissionSetId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getPermissionSetAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getPermissionSetAsync(array{environmentArn?: string, permissionSetId?: string, ...} $args = [])
 * @method \Aws\Result getProject(array $args = [])
 * @phpstan-method \Aws\Result getProject(array{environmentArn?: string, project?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getProjectAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getProjectAsync(array{environmentArn?: string, project?: string, ...} $args = [])
 * @method \Aws\Result getResourceActivitiesQueryResults(array $args = [])
 * @phpstan-method \Aws\Result getResourceActivitiesQueryResults(array{environmentArn?: string, project?: string, queryId?: string, nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getResourceActivitiesQueryResultsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getResourceActivitiesQueryResultsAsync(array{environmentArn?: string, project?: string, queryId?: string, nextToken?: string, maxResults?: int, ...} $args = [])
 * @method \Aws\Result getTask(array $args = [])
 * @phpstan-method \Aws\Result getTask(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     taskId?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise getTaskAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getTaskAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     taskId?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listAssessmentAnnotations(array $args = [])
 * @phpstan-method \Aws\Result listAssessmentAnnotations(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     assessmentId?: string,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listAssessmentAnnotationsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listAssessmentAnnotationsAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     assessmentId?: string,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listAssessmentJournalRecords(array $args = [])
 * @phpstan-method \Aws\Result listAssessmentJournalRecords(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     assessmentId?: string,
 *     nextToken?: string,
 *     maxResults?: int,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listAssessmentJournalRecordsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listAssessmentJournalRecordsAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     assessmentId?: string,
 *     nextToken?: string,
 *     maxResults?: int,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listAssessmentOutcomes(array $args = [])
 * @phpstan-method \Aws\Result listAssessmentOutcomes(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     resourceIdentifier?: string,
 *     aggregationLevel?: 'CONTROL'|'FRAMEWORK',
 *     startTime?: int|string|\DateTimeInterface,
 *     endTime?: int|string|\DateTimeInterface,
 *     period?: 'ONE_DAY'|'ONE_HOUR',
 *     statistic?: 'AVG'|'LAST'|'MAX'|'MIN',
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listAssessmentOutcomesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listAssessmentOutcomesAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     resourceIdentifier?: string,
 *     aggregationLevel?: 'CONTROL'|'FRAMEWORK',
 *     startTime?: int|string|\DateTimeInterface,
 *     endTime?: int|string|\DateTimeInterface,
 *     period?: 'ONE_DAY'|'ONE_HOUR',
 *     statistic?: 'AVG'|'LAST'|'MAX'|'MIN',
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listAssessments(array $args = [])
 * @phpstan-method \Aws\Result listAssessments(array{
 *     environmentArn?: string,
 *     project?: string,
 *     filters?: list<array{
 *         name?: 'assessment-id'|'control-id'|'framework'|'framework-version'|'status',
 *         values?: list<string>,
 *         ...,
 *     }>,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listAssessmentsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listAssessmentsAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     filters?: list<array{
 *         name?: 'assessment-id'|'control-id'|'framework'|'framework-version'|'status',
 *         values?: list<string>,
 *         ...,
 *     }>,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listChatSessions(array $args = [])
 * @phpstan-method \Aws\Result listChatSessions(array{environmentArn?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listChatSessionsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listChatSessionsAsync(array{environmentArn?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listComments(array $args = [])
 * @phpstan-method \Aws\Result listComments(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     filters?: list<array{name?: 'task-id', values?: list<string>, ...}>,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listCommentsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listCommentsAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     filters?: list<array{name?: 'task-id', values?: list<string>, ...}>,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listConnectionItems(array $args = [])
 * @phpstan-method \Aws\Result listConnectionItems(array{
 *     environmentArn?: string,
 *     connectionId?: string,
 *     providerConfig?: array{
 *         s3?: array{sourceUri?: string, ...},
 *         github?: array{account?: string, ...},
 *         sharepoint?: array{tenantId?: string, ...},
 *         ...,
 *     },
 *     parentId?: string,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listConnectionItemsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listConnectionItemsAsync(array{
 *     environmentArn?: string,
 *     connectionId?: string,
 *     providerConfig?: array{
 *         s3?: array{sourceUri?: string, ...},
 *         github?: array{account?: string, ...},
 *         sharepoint?: array{tenantId?: string, ...},
 *         ...,
 *     },
 *     parentId?: string,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listControlGroups(array $args = [])
 * @phpstan-method \Aws\Result listControlGroups(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listControlGroupsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listControlGroupsAsync(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listControlResources(array $args = [])
 * @phpstan-method \Aws\Result listControlResources(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     project?: string,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listControlResourcesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listControlResourcesAsync(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     project?: string,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listControls(array $args = [])
 * @phpstan-method \Aws\Result listControls(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlGroupId?: string,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listControlsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listControlsAsync(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlGroupId?: string,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listDiscoveredResources(array $args = [])
 * @phpstan-method \Aws\Result listDiscoveredResources(array{
 *     environmentArn?: string,
 *     project?: string,
 *     accountId?: string,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listDiscoveredResourcesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listDiscoveredResourcesAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     accountId?: string,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listEnabledFrameworks(array $args = [])
 * @phpstan-method \Aws\Result listEnabledFrameworks(array{
 *     environmentArn?: string,
 *     project?: string,
 *     filters?: list<array{name?: 'framework'|'framework-version'|'project'|'type', values?: list<string>, ...}>,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listEnabledFrameworksAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listEnabledFrameworksAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     filters?: list<array{name?: 'framework'|'framework-version'|'project'|'type', values?: list<string>, ...}>,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listEnvironmentConnections(array $args = [])
 * @phpstan-method \Aws\Result listEnvironmentConnections(array{
 *     environmentArn?: string,
 *     filters?: list<array{name?: 'connection-type', values?: list<string>, ...}>,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listEnvironmentConnectionsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listEnvironmentConnectionsAsync(array{
 *     environmentArn?: string,
 *     filters?: list<array{name?: 'connection-type', values?: list<string>, ...}>,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listEnvironments(array $args = [])
 * @phpstan-method \Aws\Result listEnvironments(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listEnvironmentsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listEnvironmentsAsync(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listEvidence(array $args = [])
 * @phpstan-method \Aws\Result listEvidence(array{
 *     environmentArn?: string,
 *     maxResults?: int,
 *     nextToken?: string,
 *     project?: string,
 *     filters?: list<array{
 *         name?: 'connection-type'|'control-id'|'evidence-id'|'framework'|'framework-version'|'purpose'|'status',
 *         values?: list<string>,
 *         ...,
 *     }>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listEvidenceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listEvidenceAsync(array{
 *     environmentArn?: string,
 *     maxResults?: int,
 *     nextToken?: string,
 *     project?: string,
 *     filters?: list<array{
 *         name?: 'connection-type'|'control-id'|'evidence-id'|'framework'|'framework-version'|'purpose'|'status',
 *         values?: list<string>,
 *         ...,
 *     }>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listEvidenceAnnotations(array $args = [])
 * @phpstan-method \Aws\Result listEvidenceAnnotations(array{
 *     environmentArn?: string,
 *     project?: string,
 *     evidenceId?: string,
 *     evidenceVersion?: int,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listEvidenceAnnotationsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listEvidenceAnnotationsAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     evidenceId?: string,
 *     evidenceVersion?: int,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listFrameworks(array $args = [])
 * @phpstan-method \Aws\Result listFrameworks(array{type?: 'CUSTOM'|'MANAGED', environmentArn?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listFrameworksAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listFrameworksAsync(array{type?: 'CUSTOM'|'MANAGED', environmentArn?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listInboundInvitations(array $args = [])
 * @phpstan-method \Aws\Result listInboundInvitations(array{status?: 'ACTIVE'|'EXPIRED'|'PENDING'|'REJECTED'|'REVOKED', maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listInboundInvitationsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listInboundInvitationsAsync(array{status?: 'ACTIVE'|'EXPIRED'|'PENDING'|'REJECTED'|'REVOKED', maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listOutboundInvitations(array $args = [])
 * @phpstan-method \Aws\Result listOutboundInvitations(array{
 *     environmentArn?: string,
 *     status?: 'ACTIVE'|'EXPIRED'|'PENDING'|'REJECTED'|'REVOKED',
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listOutboundInvitationsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listOutboundInvitationsAsync(array{
 *     environmentArn?: string,
 *     status?: 'ACTIVE'|'EXPIRED'|'PENDING'|'REJECTED'|'REVOKED',
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listPermissionSetAssignments(array $args = [])
 * @phpstan-method \Aws\Result listPermissionSetAssignments(array{environmentArn?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listPermissionSetAssignmentsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listPermissionSetAssignmentsAsync(array{environmentArn?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listPermissionSets(array $args = [])
 * @phpstan-method \Aws\Result listPermissionSets(array{environmentArn?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listPermissionSetsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listPermissionSetsAsync(array{environmentArn?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listProjects(array $args = [])
 * @phpstan-method \Aws\Result listProjects(array{environmentArn?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listProjectsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listProjectsAsync(array{environmentArn?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listTagsForResource(array $args = [])
 * @phpstan-method \Aws\Result listTagsForResource(array{resourceArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array{resourceArn?: string, ...} $args = [])
 * @method \Aws\Result listTaskHistory(array $args = [])
 * @phpstan-method \Aws\Result listTaskHistory(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     taskId?: string,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listTaskHistoryAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listTaskHistoryAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     taskId?: string,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listTasks(array $args = [])
 * @phpstan-method \Aws\Result listTasks(array{
 *     environmentArn?: string,
 *     project?: string,
 *     filters?: list<array{
 *         name?: 'assessment-id'|'control-id'|'framework'|'framework-version'|'priority'|'status'|'task-id',
 *         values?: list<string>,
 *         ...,
 *     }>,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listTasksAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listTasksAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     filters?: list<array{
 *         name?: 'assessment-id'|'control-id'|'framework'|'framework-version'|'priority'|'status'|'task-id',
 *         values?: list<string>,
 *         ...,
 *     }>,
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result publishFramework(array $args = [])
 * @phpstan-method \Aws\Result publishFramework(array{environmentArn?: string, framework?: string, frameworkVersion?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise publishFrameworkAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise publishFrameworkAsync(array{environmentArn?: string, framework?: string, frameworkVersion?: string, ...} $args = [])
 * @method \Aws\Result putControlStatusOverride(array $args = [])
 * @phpstan-method \Aws\Result putControlStatusOverride(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     requirementId?: string,
 *     type?: 'NONE'|'NOT_APPLICABLE',
 *     justification?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise putControlStatusOverrideAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putControlStatusOverrideAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     requirementId?: string,
 *     type?: 'NONE'|'NOT_APPLICABLE',
 *     justification?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result putEvidence(array $args = [])
 * @phpstan-method \Aws\Result putEvidence(array{
 *     environmentArn?: string,
 *     content?: string|resource|\Psr\Http\Message\StreamInterface,
 *     title?: string,
 *     description?: string,
 *     evidenceId?: string,
 *     contentMIMEType?: string,
 *     project?: string,
 *     reference?: string,
 *     connectionId?: string,
 *     controlReferences?: list<array{framework?: string, frameworkVersion?: string, controlId?: string, ...}>,
 *     linkMode?: 'AUTO'|'DISABLED'|'MANUAL',
 *     purpose?: 'CONTROL_EVIDENCE'|'FRAMEWORK_SOURCE'|'SCAN_EVIDENCE',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise putEvidenceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putEvidenceAsync(array{
 *     environmentArn?: string,
 *     content?: string|resource|\Psr\Http\Message\StreamInterface,
 *     title?: string,
 *     description?: string,
 *     evidenceId?: string,
 *     contentMIMEType?: string,
 *     project?: string,
 *     reference?: string,
 *     connectionId?: string,
 *     controlReferences?: list<array{framework?: string, frameworkVersion?: string, controlId?: string, ...}>,
 *     linkMode?: 'AUTO'|'DISABLED'|'MANUAL',
 *     purpose?: 'CONTROL_EVIDENCE'|'FRAMEWORK_SOURCE'|'SCAN_EVIDENCE',
 *     ...,
 * } $args = [])
 * @method \Aws\Result registerOrganizationDelegatedAdmin(array $args = [])
 * @phpstan-method \Aws\Result registerOrganizationDelegatedAdmin(array{accountId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise registerOrganizationDelegatedAdminAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise registerOrganizationDelegatedAdminAsync(array{accountId?: string, ...} $args = [])
 * @method \Aws\Result rejectInvitation(array $args = [])
 * @phpstan-method \Aws\Result rejectInvitation(array{environmentArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise rejectInvitationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise rejectInvitationAsync(array{environmentArn?: string, ...} $args = [])
 * @method \Aws\Result revokePermissionSet(array $args = [])
 * @phpstan-method \Aws\Result revokePermissionSet(array{environmentArn?: string, assignmentId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise revokePermissionSetAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise revokePermissionSetAsync(array{environmentArn?: string, assignmentId?: string, ...} $args = [])
 * @method \Aws\Result startAssessment(array $args = [])
 * @phpstan-method \Aws\Result startAssessment(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     project?: string,
 *     context?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise startAssessmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startAssessmentAsync(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     project?: string,
 *     context?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result startAssessmentReportExport(array $args = [])
 * @phpstan-method \Aws\Result startAssessmentReportExport(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlIds?: list<string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise startAssessmentReportExportAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startAssessmentReportExportAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlIds?: list<string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result startResourceActivitiesQuery(array $args = [])
 * @phpstan-method \Aws\Result startResourceActivitiesQuery(array{
 *     environmentArn?: string,
 *     project?: string,
 *     actorArn?: string,
 *     startTime?: int|string|\DateTimeInterface,
 *     endTime?: int|string|\DateTimeInterface,
 *     aggregationLevels?: list<'ACTION'|'RESOURCE'|'SESSION'>,
 *     filters?: list<array{name?: 'sessionId', values?: list<string>, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise startResourceActivitiesQueryAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startResourceActivitiesQueryAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     actorArn?: string,
 *     startTime?: int|string|\DateTimeInterface,
 *     endTime?: int|string|\DateTimeInterface,
 *     aggregationLevels?: list<'ACTION'|'RESOURCE'|'SESSION'>,
 *     filters?: list<array{name?: 'sessionId', values?: list<string>, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result tagResource(array $args = [])
 * @phpstan-method \Aws\Result tagResource(array{resourceArn?: string, tags?: list<array{key?: string, value?: string, ...}>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise tagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise tagResourceAsync(array{resourceArn?: string, tags?: list<array{key?: string, value?: string, ...}>, ...} $args = [])
 * @method \Aws\Result untagResource(array $args = [])
 * @phpstan-method \Aws\Result untagResource(array{resourceArn?: string, tagKeys?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise untagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise untagResourceAsync(array{resourceArn?: string, tagKeys?: list<string>, ...} $args = [])
 * @method \Aws\Result updateComment(array $args = [])
 * @phpstan-method \Aws\Result updateComment(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     commentId?: string,
 *     content?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateCommentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateCommentAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     commentId?: string,
 *     content?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateControl(array $args = [])
 * @phpstan-method \Aws\Result updateControl(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     parentControlId?: string,
 *     title?: string,
 *     description?: string,
 *     requirements?: list<array{id?: string, description?: string, ...}>,
 *     displayOrder?: int,
 *     controlIntents?: list<string>,
 *     workflowType?: 'automated-scan'|'document'|'hybrid',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateControlAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateControlAsync(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     parentControlId?: string,
 *     title?: string,
 *     description?: string,
 *     requirements?: list<array{id?: string, description?: string, ...}>,
 *     displayOrder?: int,
 *     controlIntents?: list<string>,
 *     workflowType?: 'automated-scan'|'document'|'hybrid',
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateControlGroup(array $args = [])
 * @phpstan-method \Aws\Result updateControlGroup(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     title?: string,
 *     description?: string,
 *     displayOrder?: int,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateControlGroupAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateControlGroupAsync(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     title?: string,
 *     description?: string,
 *     displayOrder?: int,
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateEnvironment(array $args = [])
 * @phpstan-method \Aws\Result updateEnvironment(array{
 *     environmentArn?: string,
 *     description?: string,
 *     identityStore?: array{config?: array{instanceArn?: string, identityCenterRole?: string, ...}, disabled?: bool, ...},
 *     operatorRole?: string,
 *     kmsKeyArn?: string,
 *     regions?: list<string>,
 *     environmentScope?: 'ORGANIZATION'|'SINGLE_ACCOUNT',
 *     organizationalUnitIds?: array{organizationalUnitIds?: list<string>, cleared?: bool, ...},
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateEnvironmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateEnvironmentAsync(array{
 *     environmentArn?: string,
 *     description?: string,
 *     identityStore?: array{config?: array{instanceArn?: string, identityCenterRole?: string, ...}, disabled?: bool, ...},
 *     operatorRole?: string,
 *     kmsKeyArn?: string,
 *     regions?: list<string>,
 *     environmentScope?: 'ORGANIZATION'|'SINGLE_ACCOUNT',
 *     organizationalUnitIds?: array{organizationalUnitIds?: list<string>, cleared?: bool, ...},
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateEvidence(array $args = [])
 * @phpstan-method \Aws\Result updateEvidence(array{
 *     environmentArn?: string,
 *     project?: string,
 *     evidenceId?: string,
 *     title?: string,
 *     description?: string,
 *     addControlReferenceLinks?: list<array{framework?: string, frameworkVersion?: string, controlId?: string, ...}>,
 *     removeControlReferenceLinks?: list<array{framework?: string, frameworkVersion?: string, controlId?: string, ...}>,
 *     linkMode?: 'AUTO'|'DISABLED'|'MANUAL',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateEvidenceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateEvidenceAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     evidenceId?: string,
 *     title?: string,
 *     description?: string,
 *     addControlReferenceLinks?: list<array{framework?: string, frameworkVersion?: string, controlId?: string, ...}>,
 *     removeControlReferenceLinks?: list<array{framework?: string, frameworkVersion?: string, controlId?: string, ...}>,
 *     linkMode?: 'AUTO'|'DISABLED'|'MANUAL',
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateFramework(array $args = [])
 * @phpstan-method \Aws\Result updateFramework(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     title?: string,
 *     description?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateFrameworkAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateFrameworkAsync(array{
 *     environmentArn?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     title?: string,
 *     description?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result updatePermissionSet(array $args = [])
 * @phpstan-method \Aws\Result updatePermissionSet(array{
 *     environmentArn?: string,
 *     permissionSetId?: string,
 *     name?: string,
 *     description?: string,
 *     permissions?: list<string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updatePermissionSetAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updatePermissionSetAsync(array{
 *     environmentArn?: string,
 *     permissionSetId?: string,
 *     name?: string,
 *     description?: string,
 *     permissions?: list<string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateProject(array $args = [])
 * @phpstan-method \Aws\Result updateProject(array{environmentArn?: string, project?: string, resourceFilters?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise updateProjectAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateProjectAsync(array{environmentArn?: string, project?: string, resourceFilters?: list<string>, ...} $args = [])
 * @method \Aws\Result updateTask(array $args = [])
 * @phpstan-method \Aws\Result updateTask(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     assessmentId?: string,
 *     taskId?: string,
 *     status?: 'CANCELLED'|'COMPLETED'|'OPEN'|'PENDING',
 *     dueAt?: int|string|\DateTimeInterface,
 *     priority?: 'HIGH'|'LOW'|'MEDIUM',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateTaskAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateTaskAsync(array{
 *     environmentArn?: string,
 *     project?: string,
 *     framework?: string,
 *     frameworkVersion?: string,
 *     controlId?: string,
 *     assessmentId?: string,
 *     taskId?: string,
 *     status?: 'CANCELLED'|'COMPLETED'|'OPEN'|'PENDING',
 *     dueAt?: int|string|\DateTimeInterface,
 *     priority?: 'HIGH'|'LOW'|'MEDIUM',
 *     ...,
 * } $args = [])
 */
class AssuranceClient extends AwsClient {}
