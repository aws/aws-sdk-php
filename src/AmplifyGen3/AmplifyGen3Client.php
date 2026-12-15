<?php
namespace Aws\AmplifyGen3;

use Aws\AwsClient;

/**
 * This client is used to interact with the **AWS Amplify Gen 3** service.
 * @method \Aws\Result acceptForkPullRequestDeployment(array $args = [])
 * @phpstan-method \Aws\Result acceptForkPullRequestDeployment(array{AppName?: string, EnvironmentName?: string, CommitSha?: string, PullRequestNumber?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise acceptForkPullRequestDeploymentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise acceptForkPullRequestDeploymentAsync(array{AppName?: string, EnvironmentName?: string, CommitSha?: string, PullRequestNumber?: string, ...} $args = [])
 * @method \Aws\Result cancelGradualRollout(array $args = [])
 * @phpstan-method \Aws\Result cancelGradualRollout(array{AppName?: string, EnvironmentName?: string, AliasName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise cancelGradualRolloutAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise cancelGradualRolloutAsync(array{AppName?: string, EnvironmentName?: string, AliasName?: string, ...} $args = [])
 * @method \Aws\Result createApp(array $args = [])
 * @phpstan-method \Aws\Result createApp(array{
 *     AppName?: string,
 *     SourceConfig?: array{
 *         GitHubSource?: array{RepositoryUrl?: string, ProductionBranch?: string, ...},
 *         GitLabSource?: array{RepositoryUrl?: string, Owner?: string, ProductionBranch?: string, ...},
 *         ...,
 *     },
 *     Web?: array{
 *         BuildConfig?: array{InstallCommand?: string, BuildCommand?: string, RootDirectory?: string, OutputDirectory?: string, ...},
 *         ...,
 *     },
 *     Backend?: array{MigrationsDirectory?: string, ...},
 *     DefaultEnvironmentsConfiguration?: list<array{
 *         EnvironmentType?: 'PREVIEW'|'PRODUCTION',
 *         EnvironmentPermissionsConfig?: array,
 *         EnvironmentNetworkConfig?: array,
 *         Backend?: array,
 *         ...,
 *     }>,
 *     Tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createAppAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createAppAsync(array{
 *     AppName?: string,
 *     SourceConfig?: array{
 *         GitHubSource?: array{RepositoryUrl?: string, ProductionBranch?: string, ...},
 *         GitLabSource?: array{RepositoryUrl?: string, Owner?: string, ProductionBranch?: string, ...},
 *         ...,
 *     },
 *     Web?: array{
 *         BuildConfig?: array{InstallCommand?: string, BuildCommand?: string, RootDirectory?: string, OutputDirectory?: string, ...},
 *         ...,
 *     },
 *     Backend?: array{MigrationsDirectory?: string, ...},
 *     DefaultEnvironmentsConfiguration?: list<array{
 *         EnvironmentType?: 'PREVIEW'|'PRODUCTION',
 *         EnvironmentPermissionsConfig?: array,
 *         EnvironmentNetworkConfig?: array,
 *         Backend?: array,
 *         ...,
 *     }>,
 *     Tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createDeployment(array $args = [])
 * @phpstan-method \Aws\Result createDeployment(array{
 *     AppName?: string,
 *     EnvironmentName?: string,
 *     SourceConfig?: array{
 *         GitSource?: array{GitRef?: string, ...},
 *         ManualUploadSource?: array{SourceUploadId?: string, SourceType?: 'PREBUILT_ARTIFACT'|'SOURCE_CODE', ...},
 *         ...,
 *     },
 *     Description?: string,
 *     Tags?: array<string, string>,
 *     BranchArn?: string,
 *     PublishableKeyAction?: 'CREATE_NEW'|'REUSE',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createDeploymentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createDeploymentAsync(array{
 *     AppName?: string,
 *     EnvironmentName?: string,
 *     SourceConfig?: array{
 *         GitSource?: array{GitRef?: string, ...},
 *         ManualUploadSource?: array{SourceUploadId?: string, SourceType?: 'PREBUILT_ARTIFACT'|'SOURCE_CODE', ...},
 *         ...,
 *     },
 *     Description?: string,
 *     Tags?: array<string, string>,
 *     BranchArn?: string,
 *     PublishableKeyAction?: 'CREATE_NEW'|'REUSE',
 *     ...,
 * } $args = [])
 * @method \Aws\Result createDomainAssociation(array $args = [])
 * @phpstan-method \Aws\Result createDomainAssociation(array{
 *     AppName?: string,
 *     DomainName?: string,
 *     Routing?: array{
 *         alias?: array{AliasArn?: string, ...},
 *         redirect?: array{TargetUrl?: string, StatusCode?: 'HTTP_301'|'HTTP_302'|'HTTP_307'|'HTTP_308', ...},
 *         ...,
 *     },
 *     DnsManagementType?: 'MANUAL'|'NS_DELEGATION'|'ROUTE_53',
 *     Tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createDomainAssociationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createDomainAssociationAsync(array{
 *     AppName?: string,
 *     DomainName?: string,
 *     Routing?: array{
 *         alias?: array{AliasArn?: string, ...},
 *         redirect?: array{TargetUrl?: string, StatusCode?: 'HTTP_301'|'HTTP_302'|'HTTP_307'|'HTTP_308', ...},
 *         ...,
 *     },
 *     DnsManagementType?: 'MANUAL'|'NS_DELEGATION'|'ROUTE_53',
 *     Tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createEnvironment(array $args = [])
 * @phpstan-method \Aws\Result createEnvironment(array{
 *     AppName?: string,
 *     EnvironmentName?: string,
 *     EnvironmentRoleArn?: string,
 *     EnvironmentRolePermissionMode?: 'FULL'|'SCOPED',
 *     SourceConfig?: array{
 *         GitSource?: array{
 *             BranchMatchPatterns?: list<string>,
 *             DeploymentTriggerEvents?: list<'FORK_PULL_REQUEST'|'PULL_REQUEST'|'PUSH'>,
 *             ...,
 *         },
 *         ...,
 *     },
 *     GradualRolloutConfig?: array{
 *         PresetConfig?: array{
 *             Preset?: 'ALL_AT_ONCE'|'CANARY_10_PERCENT_15_MINUTES'|'CANARY_10_PERCENT_30_MINUTES'|'CANARY_10_PERCENT_5_MINUTES'|'LINEAR_10_PERCENT_EVERY_10_MINUTES'|'LINEAR_10_PERCENT_EVERY_1_MINUTE'|'LINEAR_10_PERCENT_EVERY_3_MINUTES',
 *             ...,
 *         },
 *         ...,
 *     },
 *     Tags?: array<string, string>,
 *     Web?: array{
 *         EnvironmentAliasConfig?: array{RoutingMode?: 'AUTO_ROUTE_TO_LATEST'|'MANUAL', ...},
 *         SkewProtectionConfig?: array{Status?: 'DISABLED'|'ENABLED', CookieMaxAgeSeconds?: int, ...},
 *         ...,
 *     },
 *     NetworkConfig?: array{BuildNetworkConnectorArn?: string, ComputeNetworkConnectorArn?: string, ...},
 *     Backend?: array{Auth?: string, Database?: array{MaxBackendCapacityUnits?: int, BackupRetentionDays?: int, ...}, ...},
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createEnvironmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createEnvironmentAsync(array{
 *     AppName?: string,
 *     EnvironmentName?: string,
 *     EnvironmentRoleArn?: string,
 *     EnvironmentRolePermissionMode?: 'FULL'|'SCOPED',
 *     SourceConfig?: array{
 *         GitSource?: array{
 *             BranchMatchPatterns?: list<string>,
 *             DeploymentTriggerEvents?: list<'FORK_PULL_REQUEST'|'PULL_REQUEST'|'PUSH'>,
 *             ...,
 *         },
 *         ...,
 *     },
 *     GradualRolloutConfig?: array{
 *         PresetConfig?: array{
 *             Preset?: 'ALL_AT_ONCE'|'CANARY_10_PERCENT_15_MINUTES'|'CANARY_10_PERCENT_30_MINUTES'|'CANARY_10_PERCENT_5_MINUTES'|'LINEAR_10_PERCENT_EVERY_10_MINUTES'|'LINEAR_10_PERCENT_EVERY_1_MINUTE'|'LINEAR_10_PERCENT_EVERY_3_MINUTES',
 *             ...,
 *         },
 *         ...,
 *     },
 *     Tags?: array<string, string>,
 *     Web?: array{
 *         EnvironmentAliasConfig?: array{RoutingMode?: 'AUTO_ROUTE_TO_LATEST'|'MANUAL', ...},
 *         SkewProtectionConfig?: array{Status?: 'DISABLED'|'ENABLED', CookieMaxAgeSeconds?: int, ...},
 *         ...,
 *     },
 *     NetworkConfig?: array{BuildNetworkConnectorArn?: string, ComputeNetworkConnectorArn?: string, ...},
 *     Backend?: array{Auth?: string, Database?: array{MaxBackendCapacityUnits?: int, BackupRetentionDays?: int, ...}, ...},
 *     ...,
 * } $args = [])
 * @method \Aws\Result createIntegrationConfiguration(array $args = [])
 * @phpstan-method \Aws\Result createIntegrationConfiguration(array{
 *     IntegrationName?: string,
 *     IntegrationTypeId?: string,
 *     ResourceConfiguration?: array{
 *         S3?: array{BucketArn?: string, ...},
 *         Dsql?: array{ClusterArn?: string, DatabaseUser?: string, ...},
 *         Bedrock?: array{RegionName?: string, ModelId?: string, ...},
 *         Custom?: array{ResourceArn?: string, ...},
 *         ...,
 *     },
 *     Tags?: array<string, string>,
 *     EnvironmentVariables?: list<array{Key?: string, KeyOverride?: string, Value?: string, Type?: 'PLAINTEXT'|'SENSITIVE', ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createIntegrationConfigurationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createIntegrationConfigurationAsync(array{
 *     IntegrationName?: string,
 *     IntegrationTypeId?: string,
 *     ResourceConfiguration?: array{
 *         S3?: array{BucketArn?: string, ...},
 *         Dsql?: array{ClusterArn?: string, DatabaseUser?: string, ...},
 *         Bedrock?: array{RegionName?: string, ModelId?: string, ...},
 *         Custom?: array{ResourceArn?: string, ...},
 *         ...,
 *     },
 *     Tags?: array<string, string>,
 *     EnvironmentVariables?: list<array{Key?: string, KeyOverride?: string, Value?: string, Type?: 'PLAINTEXT'|'SENSITIVE', ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createIntegrationConnection(array $args = [])
 * @phpstan-method \Aws\Result createIntegrationConnection(array{IntegrationArn?: string, EnvironmentArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise createIntegrationConnectionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createIntegrationConnectionAsync(array{IntegrationArn?: string, EnvironmentArn?: string, ...} $args = [])
 * @method \Aws\Result createNetworkConnector(array $args = [])
 * @phpstan-method \Aws\Result createNetworkConnector(array{
 *     NetworkConnectorName?: string,
 *     SubnetIds?: list<string>,
 *     SecurityGroupIds?: list<string>,
 *     NetworkConnectorRoleArn?: string,
 *     Tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createNetworkConnectorAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createNetworkConnectorAsync(array{
 *     NetworkConnectorName?: string,
 *     SubnetIds?: list<string>,
 *     SecurityGroupIds?: list<string>,
 *     NetworkConnectorRoleArn?: string,
 *     Tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createSourceUpload(array $args = [])
 * @phpstan-method \Aws\Result createSourceUpload(array{ZipUpload?: array{Digest?: string, ...}, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise createSourceUploadAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createSourceUploadAsync(array{ZipUpload?: array{Digest?: string, ...}, ...} $args = [])
 * @method \Aws\Result deleteAlias(array $args = [])
 * @phpstan-method \Aws\Result deleteAlias(array{AppName?: string, EnvironmentName?: string, AliasName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteAliasAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteAliasAsync(array{AppName?: string, EnvironmentName?: string, AliasName?: string, ...} $args = [])
 * @method \Aws\Result deleteApp(array $args = [])
 * @phpstan-method \Aws\Result deleteApp(array{AppName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteAppAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteAppAsync(array{AppName?: string, ...} $args = [])
 * @method \Aws\Result deleteBackendFromApp(array $args = [])
 * @phpstan-method \Aws\Result deleteBackendFromApp(array{AppName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteBackendFromAppAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteBackendFromAppAsync(array{AppName?: string, ...} $args = [])
 * @method \Aws\Result deleteBranch(array $args = [])
 * @phpstan-method \Aws\Result deleteBranch(array{AppName?: string, EnvironmentName?: string, BranchName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteBranchAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteBranchAsync(array{AppName?: string, EnvironmentName?: string, BranchName?: string, ...} $args = [])
 * @method \Aws\Result deleteDeployment(array $args = [])
 * @phpstan-method \Aws\Result deleteDeployment(array{AppName?: string, EnvironmentName?: string, DeploymentId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteDeploymentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteDeploymentAsync(array{AppName?: string, EnvironmentName?: string, DeploymentId?: string, ...} $args = [])
 * @method \Aws\Result deleteDomainAssociation(array $args = [])
 * @phpstan-method \Aws\Result deleteDomainAssociation(array{AppName?: string, DomainName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteDomainAssociationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteDomainAssociationAsync(array{AppName?: string, DomainName?: string, ...} $args = [])
 * @method \Aws\Result deleteEnvironment(array $args = [])
 * @phpstan-method \Aws\Result deleteEnvironment(array{AppName?: string, EnvironmentName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteEnvironmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteEnvironmentAsync(array{AppName?: string, EnvironmentName?: string, ...} $args = [])
 * @method \Aws\Result deleteEnvironmentVariables(array $args = [])
 * @phpstan-method \Aws\Result deleteEnvironmentVariables(array{AppName?: string, EnvironmentName?: string, Keys?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteEnvironmentVariablesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteEnvironmentVariablesAsync(array{AppName?: string, EnvironmentName?: string, Keys?: list<string>, ...} $args = [])
 * @method \Aws\Result deleteGitConnection(array $args = [])
 * @phpstan-method \Aws\Result deleteGitConnection(array{Provider?: 'GITHUB'|'GITLAB', Owner?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteGitConnectionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteGitConnectionAsync(array{Provider?: 'GITHUB'|'GITLAB', Owner?: string, ...} $args = [])
 * @method \Aws\Result deleteIdentityProviderConfig(array $args = [])
 * @phpstan-method \Aws\Result deleteIdentityProviderConfig(array{AppName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteIdentityProviderConfigAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteIdentityProviderConfigAsync(array{AppName?: string, ...} $args = [])
 * @method \Aws\Result deleteIntegrationConfiguration(array $args = [])
 * @phpstan-method \Aws\Result deleteIntegrationConfiguration(array{IntegrationName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteIntegrationConfigurationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteIntegrationConfigurationAsync(array{IntegrationName?: string, ...} $args = [])
 * @method \Aws\Result deleteIntegrationConnection(array $args = [])
 * @phpstan-method \Aws\Result deleteIntegrationConnection(array{ConnectionId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteIntegrationConnectionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteIntegrationConnectionAsync(array{ConnectionId?: string, ...} $args = [])
 * @method \Aws\Result deleteNetworkConnector(array $args = [])
 * @phpstan-method \Aws\Result deleteNetworkConnector(array{NetworkConnectorName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteNetworkConnectorAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteNetworkConnectorAsync(array{NetworkConnectorName?: string, ...} $args = [])
 * @method \Aws\Result deleteSourceUpload(array $args = [])
 * @phpstan-method \Aws\Result deleteSourceUpload(array{SourceUploadId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteSourceUploadAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteSourceUploadAsync(array{SourceUploadId?: string, ...} $args = [])
 * @method \Aws\Result disableAccessControl(array $args = [])
 * @phpstan-method \Aws\Result disableAccessControl(array{AppName?: string, EnvironmentName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise disableAccessControlAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise disableAccessControlAsync(array{AppName?: string, EnvironmentName?: string, ...} $args = [])
 * @method \Aws\Result enableAccessControl(array $args = [])
 * @phpstan-method \Aws\Result enableAccessControl(array{
 *     AppName?: string,
 *     EnvironmentName?: string,
 *     Scope?: 'ALL_DEPLOYMENTS'|'NON_ACTIVE_DEPLOYMENTS',
 *     Rule?: array{AnyAuthenticatedUser?: array, UserClaims?: list<array>, ...},
 *     ClientToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise enableAccessControlAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise enableAccessControlAsync(array{
 *     AppName?: string,
 *     EnvironmentName?: string,
 *     Scope?: 'ALL_DEPLOYMENTS'|'NON_ACTIVE_DEPLOYMENTS',
 *     Rule?: array{AnyAuthenticatedUser?: array, UserClaims?: list<array>, ...},
 *     ClientToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result getAccessControl(array $args = [])
 * @phpstan-method \Aws\Result getAccessControl(array{AppName?: string, EnvironmentName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getAccessControlAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAccessControlAsync(array{AppName?: string, EnvironmentName?: string, ...} $args = [])
 * @method \Aws\Result getAlias(array $args = [])
 * @phpstan-method \Aws\Result getAlias(array{AppName?: string, EnvironmentName?: string, AliasName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getAliasAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAliasAsync(array{AppName?: string, EnvironmentName?: string, AliasName?: string, ...} $args = [])
 * @method \Aws\Result getApiKey(array $args = [])
 * @phpstan-method \Aws\Result getApiKey(array{BranchArn?: string, ApiKeyId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getApiKeyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getApiKeyAsync(array{BranchArn?: string, ApiKeyId?: string, ...} $args = [])
 * @method \Aws\Result getApp(array $args = [])
 * @phpstan-method \Aws\Result getApp(array{AppName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getAppAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAppAsync(array{AppName?: string, ...} $args = [])
 * @method \Aws\Result getBranch(array $args = [])
 * @phpstan-method \Aws\Result getBranch(array{AppName?: string, EnvironmentName?: string, BranchName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getBranchAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getBranchAsync(array{AppName?: string, EnvironmentName?: string, BranchName?: string, ...} $args = [])
 * @method \Aws\Result getDeployment(array $args = [])
 * @phpstan-method \Aws\Result getDeployment(array{AppName?: string, EnvironmentName?: string, DeploymentId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getDeploymentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getDeploymentAsync(array{AppName?: string, EnvironmentName?: string, DeploymentId?: string, ...} $args = [])
 * @method \Aws\Result getDomainAssociation(array $args = [])
 * @phpstan-method \Aws\Result getDomainAssociation(array{AppName?: string, DomainName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getDomainAssociationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getDomainAssociationAsync(array{AppName?: string, DomainName?: string, ...} $args = [])
 * @method \Aws\Result getDomainConnectUrl(array $args = [])
 * @phpstan-method \Aws\Result getDomainConnectUrl(array{AppName?: string, DomainName?: string, CallbackUrl?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getDomainConnectUrlAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getDomainConnectUrlAsync(array{AppName?: string, DomainName?: string, CallbackUrl?: string, ...} $args = [])
 * @method \Aws\Result getEnvironment(array $args = [])
 * @phpstan-method \Aws\Result getEnvironment(array{AppName?: string, EnvironmentName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getEnvironmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getEnvironmentAsync(array{AppName?: string, EnvironmentName?: string, ...} $args = [])
 * @method \Aws\Result getEnvironmentsForNetworkConnector(array $args = [])
 * @phpstan-method \Aws\Result getEnvironmentsForNetworkConnector(array{NetworkConnectorName?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getEnvironmentsForNetworkConnectorAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getEnvironmentsForNetworkConnectorAsync(array{NetworkConnectorName?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result getFile(array $args = [])
 * @phpstan-method \Aws\Result getFile(array{
 *     Provider?: 'GITHUB'|'GITLAB',
 *     Owner?: string,
 *     RepositoryName?: string,
 *     RepositoryPath?: string,
 *     FilePath?: string,
 *     Branch?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise getFileAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getFileAsync(array{
 *     Provider?: 'GITHUB'|'GITLAB',
 *     Owner?: string,
 *     RepositoryName?: string,
 *     RepositoryPath?: string,
 *     FilePath?: string,
 *     Branch?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result getFolder(array $args = [])
 * @phpstan-method \Aws\Result getFolder(array{
 *     Provider?: 'GITHUB'|'GITLAB',
 *     Owner?: string,
 *     RepositoryName?: string,
 *     RepositoryPath?: string,
 *     FolderPath?: string,
 *     Branch?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise getFolderAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getFolderAsync(array{
 *     Provider?: 'GITHUB'|'GITLAB',
 *     Owner?: string,
 *     RepositoryName?: string,
 *     RepositoryPath?: string,
 *     FolderPath?: string,
 *     Branch?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result getIdentityProviderConfig(array $args = [])
 * @phpstan-method \Aws\Result getIdentityProviderConfig(array{AppName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getIdentityProviderConfigAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getIdentityProviderConfigAsync(array{AppName?: string, ...} $args = [])
 * @method \Aws\Result getIntegrationConfiguration(array $args = [])
 * @phpstan-method \Aws\Result getIntegrationConfiguration(array{IntegrationName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getIntegrationConfigurationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getIntegrationConfigurationAsync(array{IntegrationName?: string, ...} $args = [])
 * @method \Aws\Result getIntegrationConnection(array $args = [])
 * @phpstan-method \Aws\Result getIntegrationConnection(array{ConnectionId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getIntegrationConnectionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getIntegrationConnectionAsync(array{ConnectionId?: string, ...} $args = [])
 * @method \Aws\Result getNetworkConnector(array $args = [])
 * @phpstan-method \Aws\Result getNetworkConnector(array{NetworkConnectorName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getNetworkConnectorAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getNetworkConnectorAsync(array{NetworkConnectorName?: string, ...} $args = [])
 * @method \Aws\Result getRestoreWindow(array $args = [])
 * @phpstan-method \Aws\Result getRestoreWindow(array{BranchArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getRestoreWindowAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getRestoreWindowAsync(array{BranchArn?: string, ...} $args = [])
 * @method \Aws\Result getSourceUpload(array $args = [])
 * @phpstan-method \Aws\Result getSourceUpload(array{SourceUploadId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getSourceUploadAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getSourceUploadAsync(array{SourceUploadId?: string, ...} $args = [])
 * @method \Aws\Result listAccessControls(array $args = [])
 * @phpstan-method \Aws\Result listAccessControls(array{AppName?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listAccessControlsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listAccessControlsAsync(array{AppName?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listAliases(array $args = [])
 * @phpstan-method \Aws\Result listAliases(array{AppName?: string, EnvironmentName?: string, NextToken?: string, MaxResults?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listAliasesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listAliasesAsync(array{AppName?: string, EnvironmentName?: string, NextToken?: string, MaxResults?: int, ...} $args = [])
 * @method \Aws\Result listApiKeys(array $args = [])
 * @phpstan-method \Aws\Result listApiKeys(array{BranchArn?: string, Status?: 'ACTIVE'|'INACTIVE', MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listApiKeysAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listApiKeysAsync(array{BranchArn?: string, Status?: 'ACTIVE'|'INACTIVE', MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listApps(array $args = [])
 * @phpstan-method \Aws\Result listApps(array{MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listAppsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listAppsAsync(array{MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listBranches(array $args = [])
 * @phpstan-method \Aws\Result listBranches(array{AppName?: string, EnvironmentName?: string, NextToken?: string, MaxResults?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listBranchesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listBranchesAsync(array{AppName?: string, EnvironmentName?: string, NextToken?: string, MaxResults?: int, ...} $args = [])
 * @method \Aws\Result listDeploymentsForApp(array $args = [])
 * @phpstan-method \Aws\Result listDeploymentsForApp(array{AppName?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listDeploymentsForAppAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listDeploymentsForAppAsync(array{AppName?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listDeploymentsForEnvironment(array $args = [])
 * @phpstan-method \Aws\Result listDeploymentsForEnvironment(array{AppName?: string, EnvironmentName?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listDeploymentsForEnvironmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listDeploymentsForEnvironmentAsync(array{AppName?: string, EnvironmentName?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listDomainAssociationsForAccount(array $args = [])
 * @phpstan-method \Aws\Result listDomainAssociationsForAccount(array{MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listDomainAssociationsForAccountAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listDomainAssociationsForAccountAsync(array{MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listDomainAssociationsForApp(array $args = [])
 * @phpstan-method \Aws\Result listDomainAssociationsForApp(array{AppName?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listDomainAssociationsForAppAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listDomainAssociationsForAppAsync(array{AppName?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listEnvironmentVariables(array $args = [])
 * @phpstan-method \Aws\Result listEnvironmentVariables(array{AppName?: string, EnvironmentName?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listEnvironmentVariablesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listEnvironmentVariablesAsync(array{AppName?: string, EnvironmentName?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listEnvironments(array $args = [])
 * @phpstan-method \Aws\Result listEnvironments(array{AppName?: string, NextToken?: string, MaxResults?: int, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listEnvironmentsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listEnvironmentsAsync(array{AppName?: string, NextToken?: string, MaxResults?: int, ...} $args = [])
 * @method \Aws\Result listGitBranches(array $args = [])
 * @phpstan-method \Aws\Result listGitBranches(array{
 *     Provider?: 'GITHUB'|'GITLAB',
 *     Owner?: string,
 *     RepositoryName?: string,
 *     RepositoryPath?: string,
 *     MaxResults?: int,
 *     NextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listGitBranchesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listGitBranchesAsync(array{
 *     Provider?: 'GITHUB'|'GITLAB',
 *     Owner?: string,
 *     RepositoryName?: string,
 *     RepositoryPath?: string,
 *     MaxResults?: int,
 *     NextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listGitConnections(array $args = [])
 * @phpstan-method \Aws\Result listGitConnections(array{MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listGitConnectionsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listGitConnectionsAsync(array{MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listIntegrationConfigurations(array $args = [])
 * @phpstan-method \Aws\Result listIntegrationConfigurations(array{MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listIntegrationConfigurationsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listIntegrationConfigurationsAsync(array{MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listIntegrationConnections(array $args = [])
 * @phpstan-method \Aws\Result listIntegrationConnections(array{IntegrationArn?: string, EnvironmentArn?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listIntegrationConnectionsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listIntegrationConnectionsAsync(array{IntegrationArn?: string, EnvironmentArn?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listIntegrationTypes(array $args = [])
 * @phpstan-method \Aws\Result listIntegrationTypes(array{MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listIntegrationTypesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listIntegrationTypesAsync(array{MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listNetworkConnectors(array $args = [])
 * @phpstan-method \Aws\Result listNetworkConnectors(array{
 *     StatusFilter?: 'ACTIVE'|'CREATE_FAILED'|'CREATING'|'DELETE_FAILED'|'DELETING'|'UPDATE_FAILED'|'UPDATING',
 *     MaxResults?: int,
 *     NextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listNetworkConnectorsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listNetworkConnectorsAsync(array{
 *     StatusFilter?: 'ACTIVE'|'CREATE_FAILED'|'CREATING'|'DELETE_FAILED'|'DELETING'|'UPDATE_FAILED'|'UPDATING',
 *     MaxResults?: int,
 *     NextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listPlanViolations(array $args = [])
 * @phpstan-method \Aws\Result listPlanViolations(array{TargetPlan?: 'BASIC'|'PRO', MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listPlanViolationsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listPlanViolationsAsync(array{TargetPlan?: 'BASIC'|'PRO', MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listRepositories(array $args = [])
 * @phpstan-method \Aws\Result listRepositories(array{Provider?: 'GITHUB'|'GITLAB', Owner?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listRepositoriesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listRepositoriesAsync(array{Provider?: 'GITHUB'|'GITLAB', Owner?: string, MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listSourceUploads(array $args = [])
 * @phpstan-method \Aws\Result listSourceUploads(array{MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listSourceUploadsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listSourceUploadsAsync(array{MaxResults?: int, NextToken?: string, ...} $args = [])
 * @method \Aws\Result listTagsForResource(array $args = [])
 * @phpstan-method \Aws\Result listTagsForResource(array{resourceArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array{resourceArn?: string, ...} $args = [])
 * @method \Aws\Result putEnvironmentVariables(array $args = [])
 * @phpstan-method \Aws\Result putEnvironmentVariables(array{
 *     AppName?: string,
 *     EnvironmentName?: string,
 *     EnvironmentVariables?: list<array{
 *         Key?: string,
 *         Value?: string,
 *         Type?: 'PLAINTEXT'|'SENSITIVE',
 *         Comment?: string,
 *         Scope?: 'ALL'|'BACKEND'|'BUILD'|'RUNTIME',
 *         ...,
 *     }>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise putEnvironmentVariablesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putEnvironmentVariablesAsync(array{
 *     AppName?: string,
 *     EnvironmentName?: string,
 *     EnvironmentVariables?: list<array{
 *         Key?: string,
 *         Value?: string,
 *         Type?: 'PLAINTEXT'|'SENSITIVE',
 *         Comment?: string,
 *         Scope?: 'ALL'|'BACKEND'|'BUILD'|'RUNTIME',
 *         ...,
 *     }>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result putIdentityProviderConfig(array $args = [])
 * @phpstan-method \Aws\Result putIdentityProviderConfig(array{
 *     AppName?: string,
 *     IdentityProviderName?: string,
 *     IdentityProviderConfig?: array{
 *         Oidc?: array{
 *             IssuerUrl?: string,
 *             ClientId?: string,
 *             ClientSecret?: string,
 *             TokenType?: 'ACCESS'|'ID',
 *             TokenValidations?: list<string>,
 *             AuthorizationEndpoint?: string,
 *             TokenEndpoint?: string,
 *             GrantType?: 'CODE'|'CODE_WITH_PKCE',
 *             RefreshTokenStrategy?: 'NO_SCOPE'|'OFFLINE_ACCESS_SCOPE',
 *             AuthorizeRequestParams?: array<string, string>,
 *             TokenRequestParams?: array<string, string>,
 *             ...,
 *         },
 *         IamIdentityCenter?: array{InstanceArn?: string, GroupId?: string, ...},
 *         ...,
 *     },
 *     ClientToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise putIdentityProviderConfigAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putIdentityProviderConfigAsync(array{
 *     AppName?: string,
 *     IdentityProviderName?: string,
 *     IdentityProviderConfig?: array{
 *         Oidc?: array{
 *             IssuerUrl?: string,
 *             ClientId?: string,
 *             ClientSecret?: string,
 *             TokenType?: 'ACCESS'|'ID',
 *             TokenValidations?: list<string>,
 *             AuthorizationEndpoint?: string,
 *             TokenEndpoint?: string,
 *             GrantType?: 'CODE'|'CODE_WITH_PKCE',
 *             RefreshTokenStrategy?: 'NO_SCOPE'|'OFFLINE_ACCESS_SCOPE',
 *             AuthorizeRequestParams?: array<string, string>,
 *             TokenRequestParams?: array<string, string>,
 *             ...,
 *         },
 *         IamIdentityCenter?: array{InstanceArn?: string, GroupId?: string, ...},
 *         ...,
 *     },
 *     ClientToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result resetCache(array $args = [])
 * @phpstan-method \Aws\Result resetCache(array{AppName?: string, EnvironmentName?: string, DeploymentId?: string, CacheTags?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise resetCacheAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise resetCacheAsync(array{AppName?: string, EnvironmentName?: string, DeploymentId?: string, CacheTags?: list<string>, ...} $args = [])
 * @method \Aws\Result restoreBranch(array $args = [])
 * @phpstan-method \Aws\Result restoreBranch(array{BranchArn?: string, RestoreToTime?: int|string|\DateTimeInterface, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise restoreBranchAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise restoreBranchAsync(array{BranchArn?: string, RestoreToTime?: int|string|\DateTimeInterface, ...} $args = [])
 * @method \Aws\Result resumeBackend(array $args = [])
 * @phpstan-method \Aws\Result resumeBackend(array{AppName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise resumeBackendAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise resumeBackendAsync(array{AppName?: string, ...} $args = [])
 * @method \Aws\Result revokeApiKey(array $args = [])
 * @phpstan-method \Aws\Result revokeApiKey(array{BranchArn?: string, ApiKeyId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise revokeApiKeyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise revokeApiKeyAsync(array{BranchArn?: string, ApiKeyId?: string, ...} $args = [])
 * @method \Aws\Result rotateIdentityProviderSecret(array $args = [])
 * @phpstan-method \Aws\Result rotateIdentityProviderSecret(array{AppName?: string, ClientSecret?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise rotateIdentityProviderSecretAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise rotateIdentityProviderSecretAsync(array{AppName?: string, ClientSecret?: string, ...} $args = [])
 * @method \Aws\Result startAuthorizationFlow(array $args = [])
 * @phpstan-method \Aws\Result startAuthorizationFlow(array{Provider?: 'GITHUB'|'GITLAB', RedirectUrl?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise startAuthorizationFlowAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startAuthorizationFlowAsync(array{Provider?: 'GITHUB'|'GITLAB', RedirectUrl?: string, ...} $args = [])
 * @method \Aws\Result startCacheRevalidation(array $args = [])
 * @phpstan-method \Aws\Result startCacheRevalidation(array{
 *     AppName?: string,
 *     EnvironmentName?: string,
 *     DeploymentId?: string,
 *     CacheTags?: list<string>,
 *     ExpirationPeriodSeconds?: int,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise startCacheRevalidationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise startCacheRevalidationAsync(array{
 *     AppName?: string,
 *     EnvironmentName?: string,
 *     DeploymentId?: string,
 *     CacheTags?: list<string>,
 *     ExpirationPeriodSeconds?: int,
 *     ...,
 * } $args = [])
 * @method \Aws\Result tagResource(array $args = [])
 * @phpstan-method \Aws\Result tagResource(array{resourceArn?: string, Tags?: array<string, string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise tagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise tagResourceAsync(array{resourceArn?: string, Tags?: array<string, string>, ...} $args = [])
 * @method \Aws\Result untagResource(array $args = [])
 * @phpstan-method \Aws\Result untagResource(array{resourceArn?: string, TagKeys?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise untagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise untagResourceAsync(array{resourceArn?: string, TagKeys?: list<string>, ...} $args = [])
 * @method \Aws\Result updateAccessControl(array $args = [])
 * @phpstan-method \Aws\Result updateAccessControl(array{
 *     AppName?: string,
 *     EnvironmentName?: string,
 *     Scope?: 'ALL_DEPLOYMENTS'|'NON_ACTIVE_DEPLOYMENTS',
 *     Rule?: array{AnyAuthenticatedUser?: array, UserClaims?: list<array>, ...},
 *     ClientToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateAccessControlAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateAccessControlAsync(array{
 *     AppName?: string,
 *     EnvironmentName?: string,
 *     Scope?: 'ALL_DEPLOYMENTS'|'NON_ACTIVE_DEPLOYMENTS',
 *     Rule?: array{AnyAuthenticatedUser?: array, UserClaims?: list<array>, ...},
 *     ClientToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateAliasRouting(array $args = [])
 * @phpstan-method \Aws\Result updateAliasRouting(array{
 *     AppName?: string,
 *     EnvironmentName?: string,
 *     AliasName?: string,
 *     RoutingConfig?: list<array{DeploymentId?: string, Weight?: int, ...}>,
 *     GradualRolloutConfig?: array{
 *         PresetConfig?: array{
 *             Preset?: 'ALL_AT_ONCE'|'CANARY_10_PERCENT_15_MINUTES'|'CANARY_10_PERCENT_30_MINUTES'|'CANARY_10_PERCENT_5_MINUTES'|'LINEAR_10_PERCENT_EVERY_10_MINUTES'|'LINEAR_10_PERCENT_EVERY_1_MINUTE'|'LINEAR_10_PERCENT_EVERY_3_MINUTES',
 *             ...,
 *         },
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateAliasRoutingAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateAliasRoutingAsync(array{
 *     AppName?: string,
 *     EnvironmentName?: string,
 *     AliasName?: string,
 *     RoutingConfig?: list<array{DeploymentId?: string, Weight?: int, ...}>,
 *     GradualRolloutConfig?: array{
 *         PresetConfig?: array{
 *             Preset?: 'ALL_AT_ONCE'|'CANARY_10_PERCENT_15_MINUTES'|'CANARY_10_PERCENT_30_MINUTES'|'CANARY_10_PERCENT_5_MINUTES'|'LINEAR_10_PERCENT_EVERY_10_MINUTES'|'LINEAR_10_PERCENT_EVERY_1_MINUTE'|'LINEAR_10_PERCENT_EVERY_3_MINUTES',
 *             ...,
 *         },
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateApp(array $args = [])
 * @phpstan-method \Aws\Result updateApp(array{
 *     AppName?: string,
 *     SourceConfig?: array{
 *         GitHubSource?: array{RepositoryUrl?: string, ...},
 *         GitLabSource?: array{RepositoryUrl?: string, Owner?: string, ...},
 *         NoSource?: array,
 *         ...,
 *     },
 *     Web?: array{
 *         BuildConfig?: array{InstallCommand?: string, BuildCommand?: string, RootDirectory?: string, OutputDirectory?: string, ...},
 *         ...,
 *     },
 *     Backend?: array{MigrationsDirectory?: string, ...},
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateAppAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateAppAsync(array{
 *     AppName?: string,
 *     SourceConfig?: array{
 *         GitHubSource?: array{RepositoryUrl?: string, ...},
 *         GitLabSource?: array{RepositoryUrl?: string, Owner?: string, ...},
 *         NoSource?: array,
 *         ...,
 *     },
 *     Web?: array{
 *         BuildConfig?: array{InstallCommand?: string, BuildCommand?: string, RootDirectory?: string, OutputDirectory?: string, ...},
 *         ...,
 *     },
 *     Backend?: array{MigrationsDirectory?: string, ...},
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateDomainAssociation(array $args = [])
 * @phpstan-method \Aws\Result updateDomainAssociation(array{
 *     AppName?: string,
 *     DomainName?: string,
 *     Routing?: array{
 *         alias?: array{AliasArn?: string, ...},
 *         redirect?: array{TargetUrl?: string, StatusCode?: 'HTTP_301'|'HTTP_302'|'HTTP_307'|'HTTP_308', ...},
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateDomainAssociationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateDomainAssociationAsync(array{
 *     AppName?: string,
 *     DomainName?: string,
 *     Routing?: array{
 *         alias?: array{AliasArn?: string, ...},
 *         redirect?: array{TargetUrl?: string, StatusCode?: 'HTTP_301'|'HTTP_302'|'HTTP_307'|'HTTP_308', ...},
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateEnvironment(array $args = [])
 * @phpstan-method \Aws\Result updateEnvironment(array{
 *     AppName?: string,
 *     EnvironmentName?: string,
 *     EnvironmentRoleArn?: string,
 *     EnvironmentRolePermissionMode?: 'FULL'|'SCOPED',
 *     SourceConfig?: array{
 *         GitSource?: array{
 *             BranchMatchPatterns?: list<string>,
 *             DeploymentTriggerEvents?: list<'FORK_PULL_REQUEST'|'PULL_REQUEST'|'PUSH'>,
 *             ...,
 *         },
 *         NoSource?: array,
 *         ...,
 *     },
 *     WafLogConfigs?: list<array{CloudWatchLogsConfig?: array, S3Config?: array, ...}>,
 *     GradualRolloutConfig?: array{
 *         PresetConfig?: array{
 *             Preset?: 'ALL_AT_ONCE'|'CANARY_10_PERCENT_15_MINUTES'|'CANARY_10_PERCENT_30_MINUTES'|'CANARY_10_PERCENT_5_MINUTES'|'LINEAR_10_PERCENT_EVERY_10_MINUTES'|'LINEAR_10_PERCENT_EVERY_1_MINUTE'|'LINEAR_10_PERCENT_EVERY_3_MINUTES',
 *             ...,
 *         },
 *         ...,
 *     },
 *     Web?: array{
 *         AccessLogConfig?: array{CloudWatchLogsConfig?: array, S3Config?: array, ...},
 *         EnvironmentAliasConfig?: array{RoutingMode?: 'AUTO_ROUTE_TO_LATEST'|'MANUAL', ...},
 *         SkewProtectionConfig?: array{Status?: 'DISABLED'|'ENABLED', CookieMaxAgeSeconds?: int, ...},
 *         ...,
 *     },
 *     Backend?: array{
 *         Auth?: string,
 *         Database?: array{MaxBackendCapacityUnits?: int, BackupRetentionDays?: int, ...},
 *         DatabaseLogConfig?: array{CloudWatchLogsConfig?: array, S3Config?: array, ...},
 *         ...,
 *     },
 *     NetworkConfig?: array{BuildNetworkConnectorArn?: string, ComputeNetworkConnectorArn?: string, ...},
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateEnvironmentAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateEnvironmentAsync(array{
 *     AppName?: string,
 *     EnvironmentName?: string,
 *     EnvironmentRoleArn?: string,
 *     EnvironmentRolePermissionMode?: 'FULL'|'SCOPED',
 *     SourceConfig?: array{
 *         GitSource?: array{
 *             BranchMatchPatterns?: list<string>,
 *             DeploymentTriggerEvents?: list<'FORK_PULL_REQUEST'|'PULL_REQUEST'|'PUSH'>,
 *             ...,
 *         },
 *         NoSource?: array,
 *         ...,
 *     },
 *     WafLogConfigs?: list<array{CloudWatchLogsConfig?: array, S3Config?: array, ...}>,
 *     GradualRolloutConfig?: array{
 *         PresetConfig?: array{
 *             Preset?: 'ALL_AT_ONCE'|'CANARY_10_PERCENT_15_MINUTES'|'CANARY_10_PERCENT_30_MINUTES'|'CANARY_10_PERCENT_5_MINUTES'|'LINEAR_10_PERCENT_EVERY_10_MINUTES'|'LINEAR_10_PERCENT_EVERY_1_MINUTE'|'LINEAR_10_PERCENT_EVERY_3_MINUTES',
 *             ...,
 *         },
 *         ...,
 *     },
 *     Web?: array{
 *         AccessLogConfig?: array{CloudWatchLogsConfig?: array, S3Config?: array, ...},
 *         EnvironmentAliasConfig?: array{RoutingMode?: 'AUTO_ROUTE_TO_LATEST'|'MANUAL', ...},
 *         SkewProtectionConfig?: array{Status?: 'DISABLED'|'ENABLED', CookieMaxAgeSeconds?: int, ...},
 *         ...,
 *     },
 *     Backend?: array{
 *         Auth?: string,
 *         Database?: array{MaxBackendCapacityUnits?: int, BackupRetentionDays?: int, ...},
 *         DatabaseLogConfig?: array{CloudWatchLogsConfig?: array, S3Config?: array, ...},
 *         ...,
 *     },
 *     NetworkConfig?: array{BuildNetworkConnectorArn?: string, ComputeNetworkConnectorArn?: string, ...},
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateIntegrationConfiguration(array $args = [])
 * @phpstan-method \Aws\Result updateIntegrationConfiguration(array{
 *     IntegrationName?: string,
 *     IntegrationTypeId?: string,
 *     ResourceConfiguration?: array{
 *         S3?: array{BucketArn?: string, ...},
 *         Dsql?: array{ClusterArn?: string, DatabaseUser?: string, ...},
 *         Bedrock?: array{RegionName?: string, ModelId?: string, ...},
 *         Custom?: array{ResourceArn?: string, ...},
 *         ...,
 *     },
 *     EnvironmentVariables?: list<array{Key?: string, KeyOverride?: string, Value?: string, Type?: 'PLAINTEXT'|'SENSITIVE', ...}>,
 *     RemoveEnvironmentVariableKeys?: list<string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateIntegrationConfigurationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateIntegrationConfigurationAsync(array{
 *     IntegrationName?: string,
 *     IntegrationTypeId?: string,
 *     ResourceConfiguration?: array{
 *         S3?: array{BucketArn?: string, ...},
 *         Dsql?: array{ClusterArn?: string, DatabaseUser?: string, ...},
 *         Bedrock?: array{RegionName?: string, ModelId?: string, ...},
 *         Custom?: array{ResourceArn?: string, ...},
 *         ...,
 *     },
 *     EnvironmentVariables?: list<array{Key?: string, KeyOverride?: string, Value?: string, Type?: 'PLAINTEXT'|'SENSITIVE', ...}>,
 *     RemoveEnvironmentVariableKeys?: list<string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateNetworkConnector(array $args = [])
 * @phpstan-method \Aws\Result updateNetworkConnector(array{
 *     NetworkConnectorName?: string,
 *     SubnetIds?: list<string>,
 *     SecurityGroupIds?: list<string>,
 *     NetworkConnectorRoleArn?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateNetworkConnectorAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateNetworkConnectorAsync(array{
 *     NetworkConnectorName?: string,
 *     SubnetIds?: list<string>,
 *     SecurityGroupIds?: list<string>,
 *     NetworkConnectorRoleArn?: string,
 *     ...,
 * } $args = [])
 */
class AmplifyGen3Client extends AwsClient {}
