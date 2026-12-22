# Changelog

## 4.0.0-alpha.2 - 2026-12-22

### Breaking changes

- **s3, sts, lambda, ec2, sso, sso-oidc, sesv2, sqs, iam, sns**: Generated paginators for operations without modeled items or page size no longer offer withMaxItems(); only item paginators do.

### Enhancements

- **core, credentials, s3, sts, lambda, ec2, sso, sso-oidc, sesv2, sqs, iam, sns**: Require smithy-php 0.1.0-RC.12 and regenerate the preview services.
- **s3, sts, lambda, ec2, sso, sso-oidc, sesv2, sqs, iam, sns**: Declare modeled errors and the service exception with @throws on client operation methods.

## 4.0.0-alpha.1 - 2026-12-21

### Features

- **core, credentials**: The default credential chain follows the modular credential chains specification, with `AwsCredentialSource` cases in specification order. `ProfileKeysProvider` (`ProfileStaticKeys`, `ProfileSessionKeys`) and `ProfileCredentialProcessProvider` (`ProfileCredentialProcess`) read profile credentials; profile keys come before `credential_process` and defer to a profile role. `StsWebIdentityProvider` serves `WebIdentityTokenEnv` or `ProfileWebIdentity`. `StsAssumeRoleProvider` takes `(clientFactory, refreshWindowSeconds)`, applies to profiles with `credential_process`, and raises `InvalidArgumentException` during chain assembly for invalid source profiles, cycles and missing source providers. `Environment`, `EcsContainer`, `Ec2InstanceMetadata`, `ProfileWebIdentity`, `ProfileSsoSession` and `ProfileCredentialProcess` serve as named sources for assume role. An explicitly selected profile keeps environment credentials out of the chain. Environment credentials are read once and kept for the life of the chain. Environment credentials include `AWS_ACCOUNT_ID`, profile keys include `aws_account_id`, and assumed-role credentials carry the account ID.

### Enhancements

- **core, credentials, s3, sts, lambda, ec2, sso, sso-oidc, sns, sesv2, iam, sqs**: Require smithy-php 0.1.0-RC.11 and regenerate the preview services.
- **s3, sts, lambda, ec2, sesv2, iam**: Update the s3, sts, lambda, ec2, sesv2 and iam clients to the latest service models.

### Bug fixes

- **core**: Mask environment values, shared-config secret keys and container or metadata tokens in var_dump and print_r output of client config state.

### Documentation

- **all packages**: Use the AWS IAM Identity Center service names in the README.
- **all packages**: Document the 4.0.0-alpha developer preview: the ten service packages, install steps and what the preview does not support.

### Miscellaneous

- **core, credentials, s3, sts, lambda, ec2, sso, sso-oidc, sns, sesv2, iam, sqs**: Add LICENSE and NOTICE files to every split package.
