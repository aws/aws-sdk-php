<?php
namespace Aws\PartnerCentralAnalytics;

use Aws\AwsClient;

/**
 * This client is used to interact with the **Partner Central Analytics API** service.
 * @method \Aws\Result createDataSubscription(array $args = [])
 * @phpstan-method \Aws\Result createDataSubscription(array{
 *     catalog?: string,
 *     datasetName?: string,
 *     deliveryMethod?: 'S3',
 *     s3Arn?: string,
 *     kmsKeyArn?: string,
 *     clientToken?: string,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createDataSubscriptionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createDataSubscriptionAsync(array{
 *     catalog?: string,
 *     datasetName?: string,
 *     deliveryMethod?: 'S3',
 *     s3Arn?: string,
 *     kmsKeyArn?: string,
 *     clientToken?: string,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result deleteDataSubscription(array $args = [])
 * @phpstan-method \Aws\Result deleteDataSubscription(array{catalog?: string, dataSubscriptionIdentifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteDataSubscriptionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteDataSubscriptionAsync(array{catalog?: string, dataSubscriptionIdentifier?: string, ...} $args = [])
 * @method \Aws\Result getDataSubscription(array $args = [])
 * @phpstan-method \Aws\Result getDataSubscription(array{catalog?: string, dataSubscriptionIdentifier?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getDataSubscriptionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getDataSubscriptionAsync(array{catalog?: string, dataSubscriptionIdentifier?: string, ...} $args = [])
 * @method \Aws\Result listDataSubscriptions(array $args = [])
 * @phpstan-method \Aws\Result listDataSubscriptions(array{catalog?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listDataSubscriptionsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listDataSubscriptionsAsync(array{catalog?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listTagsForResource(array $args = [])
 * @phpstan-method \Aws\Result listTagsForResource(array{resourceArn?: string, catalog?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array{resourceArn?: string, catalog?: string, ...} $args = [])
 * @method \Aws\Result tagResource(array $args = [])
 * @phpstan-method \Aws\Result tagResource(array{resourceArn?: string, catalog?: string, tags?: array<string, string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise tagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise tagResourceAsync(array{resourceArn?: string, catalog?: string, tags?: array<string, string>, ...} $args = [])
 * @method \Aws\Result untagResource(array $args = [])
 * @phpstan-method \Aws\Result untagResource(array{resourceArn?: string, catalog?: string, tagKeys?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise untagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise untagResourceAsync(array{resourceArn?: string, catalog?: string, tagKeys?: list<string>, ...} $args = [])
 */
class PartnerCentralAnalyticsClient extends AwsClient {}
