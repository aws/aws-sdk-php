# AWS SDK for PHP V4

> [!IMPORTANT]
> AWS SDK for PHP V4 is in developer preview (4.0.0-alpha). APIs can change
> before general availability. Keep using
> [Version 3](https://github.com/aws/aws-sdk-php/tree/master) for production
> workloads.

V4 gives you typed clients, requests, results, errors and configuration. Each
AWS service is its own Composer package, and all of them share
`aws-sdk/core`. The runtime is built on the open source
[Smithy PHP](https://github.com/smithy-lang/smithy-php) packages.

## Requirements

- PHP 8.2 or later
- Composer
- AWS credentials and an AWS Region

## Install

Install only the services you use. Preview versions are alpha, so allow alpha
packages or name the version:

```bash
composer require aws-sdk/s3:^4.0@alpha
```

Or, for the whole project:

```bash
composer config minimum-stability alpha
composer config prefer-stable true
composer require aws-sdk/s3
```

## Packages in the preview

| Service | Package |
| --- | --- |
| Amazon S3 | `aws-sdk/s3` |
| AWS STS | `aws-sdk/sts` |
| AWS Lambda | `aws-sdk/lambda` |
| Amazon EC2 | `aws-sdk/ec2` |
| AWS IAM Identity Center (SSO) | `aws-sdk/sso` |
| AWS IAM Identity Center (SSO OIDC) | `aws-sdk/sso-oidc` |
| Amazon SES (SESv2) | `aws-sdk/sesv2` |
| Amazon SQS | `aws-sdk/sqs` |
| AWS IAM | `aws-sdk/iam` |
| Amazon SNS | `aws-sdk/sns` |

Two more packages support them:

| Package | Contents |
| --- | --- |
| `aws-sdk/core` | Shared client code. Every service package requires it. |
| `aws-sdk/credentials` | Credential providers that call AWS: assume role, web identity and IAM Identity Center sessions. |

## Make your first call

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use Aws\Services\S3\Input\PutObjectRequest;
use Aws\Services\S3\S3Client;
use Aws\Services\S3\S3ClientConfig;

$s3 = new S3Client(new S3ClientConfig(region: 'us-west-2'));

foreach ($s3->listBuckets()->buckets ?? [] as $bucket) {
    echo $bucket->name . PHP_EOL;
}

$s3->putObject(new PutObjectRequest(
    bucket: 'amzn-s3-demo-bucket',
    key: 'hello.txt',
    body: 'Hello from PHP!',
));
```

Credentials come from the default chain: environment variables, the shared
`~/.aws/config` and `~/.aws/credentials` files, web identity, IAM Identity
Center sessions, assume role, a credential process, container credentials and
Amazon EC2 instance metadata.

## Not supported in the preview

- **Other services.** Only the ten services above are included.
- **Event streams**, such as Lambda response streaming.
- **Streaming bodies in the dynamic client.** `AwsDynamicClient` rejects
  operations with a streaming input or output member. Generated clients
  support streaming bodies.
- **Presigned URLs.**
- **High-level S3 helpers.**
- **SigV4a signing.**
- **S3 Express.**
- **Retry modes `adaptive` and `legacy`.** Only `standard` is accepted.
- **Legacy IAM Identity Center profiles.** Profiles with `sso_start_url` and
  no `sso_session` fail with an error. Only the `sso_session` format works.
- **Login credentials** (`aws login`).
- **Other `credential_source` values.** Assume role profiles accept
  `Environment`, `Ec2InstanceMetadata` and `EcsContainer`.

## Share feedback

Read
[How to provide feedback](https://github.com/aws/aws-sdk-php/blob/docs-v4-preview/docs/feedback.md),
then start or join a
[GitHub Discussion](https://github.com/aws/aws-sdk-php/discussions).

Please report potential security issues privately as described in
[SECURITY.md](SECURITY.md).

## License

This project is licensed under the Apache License 2.0. See
[LICENSE](LICENSE).
