<?php
namespace Aws\MarketplaceReporting;

use Aws\AwsClient;

/**
 * This client is used to interact with the **AWS Marketplace Reporting Service** service.
 * @method \Aws\Result createDataSubscription(array $args = [])
 * @phpstan-method \Aws\Result createDataSubscription(array{
 *     datasetIdentifier?: string,
 *     deliveryMethod?: 'S3',
 *     s3Arn?: string,
 *     kmsKeyArn?: string,
 *     clientToken?: string,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createDataSubscriptionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createDataSubscriptionAsync(array{
 *     datasetIdentifier?: string,
 *     deliveryMethod?: 'S3',
 *     s3Arn?: string,
 *     kmsKeyArn?: string,
 *     clientToken?: string,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result deleteDataSubscription(array $args = [])
 * @phpstan-method \Aws\Result deleteDataSubscription(array{dataSubscriptionIdentifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteDataSubscriptionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteDataSubscriptionAsync(array{dataSubscriptionIdentifier?: string, ...} $args = [])
 * @method \Aws\Result getBuyerDashboard(array $args = [])
 * @phpstan-method \Aws\Result getBuyerDashboard(array{dashboardIdentifier?: string, embeddingDomains?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getBuyerDashboardAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getBuyerDashboardAsync(array{dashboardIdentifier?: string, embeddingDomains?: list<string>, ...} $args = [])
 * @method \Aws\Result getDataSubscription(array $args = [])
 * @phpstan-method \Aws\Result getDataSubscription(array{dataSubscriptionIdentifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getDataSubscriptionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getDataSubscriptionAsync(array{dataSubscriptionIdentifier?: string, ...} $args = [])
 * @method \Aws\Result listDataSubscriptions(array $args = [])
 * @phpstan-method \Aws\Result listDataSubscriptions(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listDataSubscriptionsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listDataSubscriptionsAsync(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listTagsForResource(array $args = [])
 * @phpstan-method \Aws\Result listTagsForResource(array{resourceArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array{resourceArn?: string, ...} $args = [])
 * @method \Aws\Result tagResource(array $args = [])
 * @phpstan-method \Aws\Result tagResource(array{resourceArn?: string, tags?: array<string, string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise tagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise tagResourceAsync(array{resourceArn?: string, tags?: array<string, string>, ...} $args = [])
 * @method \Aws\Result untagResource(array $args = [])
 * @phpstan-method \Aws\Result untagResource(array{resourceArn?: string, tagKeys?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise untagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise untagResourceAsync(array{resourceArn?: string, tagKeys?: list<string>, ...} $args = [])
 */
class MarketplaceReportingClient extends AwsClient {}
