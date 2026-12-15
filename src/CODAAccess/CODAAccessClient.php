<?php
namespace Aws\CODAAccess;

use Aws\AwsClient;

/**
 * This client is used to interact with the **AWS IAM CODA Access** service.
 * @method \Aws\Result issueGrantContext(array $args = [])
 * @phpstan-method \Aws\Result issueGrantContext(array{AccessGroupArn?: string, CapabilityGrantArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise issueGrantContextAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise issueGrantContextAsync(array{AccessGroupArn?: string, CapabilityGrantArn?: string, ...} $args = [])
 */
class CODAAccessClient extends AwsClient {}
