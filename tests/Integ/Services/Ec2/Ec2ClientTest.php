<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Integ\Services\Ec2;

use Aws\Services\Ec2\Ec2Client;
use Aws\Services\Ec2\Ec2ClientConfig;
use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\CreateKeyPairRequest;
use Aws\Services\Ec2\Input\CreateSecurityGroupRequest;
use Aws\Services\Ec2\Input\CreateTagsRequest;
use Aws\Services\Ec2\Input\DeleteKeyPairRequest;
use Aws\Services\Ec2\Input\DeleteSecurityGroupRequest;
use Aws\Services\Ec2\Input\DescribeAvailabilityZonesRequest;
use Aws\Services\Ec2\Input\DescribeKeyPairsRequest;
use Aws\Services\Ec2\Input\DescribeRegionsRequest;
use Aws\Services\Ec2\Input\DescribeSecurityGroupsRequest;
use Aws\Services\Ec2\Input\DescribeTagsRequest;
use Aws\Services\Ec2\Input\DescribeVpcsRequest;
use Aws\Services\Ec2\Output\DescribeKeyPairsResult;
use Aws\Services\Ec2\Output\DescribeSecurityGroupsResult;
use Aws\Services\Ec2\Shape\Filter;
use Aws\Services\Ec2\Shape\Tag;
use Aws\Services\Ec2\Shape\TagSpecification;
use Aws\Tests\Integ\Utils\IntegEnvironment;
use Aws\Tests\Integ\Utils\RecordingHttpClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Run the EC2 client against real EC2.
 *
 * Uses the default credential chain and `AWS_REGION` (default us-west-2).
 * Every test is skipped when no credentials are found.
 *
 * Only free calls are made: describe calls, DryRun checks, and create and
 * delete pairs of a security group and a key pair, which cost nothing. No
 * instance, address, volume or gateway is ever created. Each created
 * resource is deleted in a `finally` block, so a failed test leaves nothing
 * behind. The security group test needs a default VPC and is skipped
 * without one. Key material is never printed.
 */
final class Ec2ClientTest extends TestCase
{
    private const TAG_KEY = 'aws-sdk-php-v4-integ';

    private static string $region;

    public static function setUpBeforeClass(): void
    {
        $missing = IntegEnvironment::missingCredentials();
        if ($missing !== null) {
            self::markTestSkipped('No AWS credentials for EC2 integration tests: ' . $missing);
        }

        self::$region = IntegEnvironment::region();
    }

    public function testDescribeRegions(): void
    {
        $http = new RecordingHttpClient();

        $result = self::client($http)->describeRegions(new DescribeRegionsRequest(
            regionNames: [self::$region]
        ));

        $regions = $result->regions ?? [];
        self::assertCount(1, $regions);
        $region = $regions[0];
        self::assertSame(self::$region, $region->regionName);
        self::assertSame('ec2.' . self::$region . '.amazonaws.com', $region->endpoint);
        self::assertSame('ec2.' . self::$region . '.amazonaws.com', $http->lastHost());
        self::assertContains('authorization', $http->lastHeaderNames());
    }

    public function testDescribeRegionsWithAFilter(): void
    {
        $result = self::client()->describeRegions(new DescribeRegionsRequest(
            filters: [new Filter(name: 'region-name', values: [self::$region, 'us-east-1'])]
        ));

        $names = [];
        foreach ($result->regions ?? [] as $region) {
            $names[] = (string) $region->regionName;
        }
        \sort($names);
        $expected = \array_values(\array_unique([self::$region, 'us-east-1']));
        \sort($expected);
        self::assertSame($expected, $names);
    }

    public function testDescribeAvailabilityZones(): void
    {
        $result = self::client()->describeAvailabilityZones(new DescribeAvailabilityZonesRequest());

        $zones = $result->availabilityZones ?? [];
        self::assertNotEmpty($zones);
        foreach ($zones as $zone) {
            self::assertSame(self::$region, $zone->regionName);
            self::assertSame(self::$region, \substr((string) $zone->zoneName, 0, \strlen(self::$region)));
            self::assertNotSame('', (string) $zone->zoneId);
        }
    }

    public function testDescribeVpcsPaginated(): void
    {
        $pages = 0;
        $ids = [];
        foreach (self::client()->describeVpcsPaginated(new DescribeVpcsRequest(maxResults: 5))->withMaxItems(10) as $page) {
            $pages++;
            foreach ($page->vpcs ?? [] as $vpc) {
                self::assertStringStartsWith('vpc-', (string) $vpc->vpcId);
                $ids[] = (string) $vpc->vpcId;
            }
        }

        self::assertGreaterThanOrEqual(1, $pages);
        self::assertSame(\array_values(\array_unique($ids)), $ids);
    }

    /**
     * @param \Closure(Ec2Client): mixed $call
     */
    #[DataProvider('dryRunCalls')]
    public function testDryRunReportsDryRunOperation(\Closure $call): void
    {
        try {
            $call(self::client());
            self::fail('A DryRun call should fail with DryRunOperation.');
        } catch (Ec2Exception $e) {
            self::assertSame('DryRunOperation', $e->getAwsErrorCode());
            self::assertSame(412, $e->getHttpStatusCode());
            self::assertNotSame('', (string) $e->getAwsRequestId());
        }
    }

    /**
     * @return array<string, array{\Closure(Ec2Client): mixed}>
     */
    public static function dryRunCalls(): array
    {
        return [
            'DescribeRegions' => [
                static fn (Ec2Client $client): mixed => $client->describeRegions(
                    new DescribeRegionsRequest(dryRun: true)
                ),
            ],
            'CreateSecurityGroup' => [
                static fn (Ec2Client $client): mixed => $client->createSecurityGroup(new CreateSecurityGroupRequest(
                    description: 'aws-sdk-php v4 integration test',
                    groupName: 'aws-sdk-php-v4-integ-dry-run',
                    dryRun: true
                )),
            ],
            'CreateKeyPair' => [
                static fn (Ec2Client $client): mixed => $client->createKeyPair(new CreateKeyPairRequest(
                    keyName: 'aws-sdk-php-v4-integ-dry-run',
                    dryRun: true
                )),
            ],
        ];
    }

    public function testDescribeMalformedSecurityGroupIdFails(): void
    {
        try {
            self::client()->describeSecurityGroups(new DescribeSecurityGroupsRequest(
                groupIds: ['sg-not-hex!']
            ));
            self::fail('DescribeSecurityGroups with a malformed ID should fail.');
        } catch (Ec2Exception $e) {
            self::assertSame('InvalidGroupId.Malformed', $e->getAwsErrorCode());
            self::assertSame(400, $e->getHttpStatusCode());
            self::assertNotSame('', (string) $e->getAwsRequestId());
        }
    }

    public function testDescribeVpcThatDoesNotExistFails(): void
    {
        try {
            self::client()->describeVpcs(new DescribeVpcsRequest(
                vpcIds: ['vpc-0' . \bin2hex(\random_bytes(8))]
            ));
            self::fail('DescribeVpcs for a missing VPC should fail.');
        } catch (Ec2Exception $e) {
            self::assertSame('InvalidVpcID.NotFound', $e->getAwsErrorCode());
            self::assertSame(400, $e->getHttpStatusCode());
        }
    }

    public function testSecurityGroupLifecycle(): void
    {
        $client = self::client();
        $vpcId = self::defaultVpcId($client);
        $name = self::resourceName('sg');
        $groupId = null;
        try {
            $created = $client->createSecurityGroup(new CreateSecurityGroupRequest(
                description: 'aws-sdk-php v4 integration test',
                groupName: $name,
                vpcId: $vpcId,
                tagSpecifications: [new TagSpecification(
                    resourceType: 'security-group',
                    tags: [new Tag(key: self::TAG_KEY, value: 'created')]
                )]
            ));
            $groupId = $created->groupId;
            self::assertStringStartsWith('sg-', (string) $groupId);

            $exists = $client->waitUntilSecurityGroupExists(
                new DescribeSecurityGroupsRequest(groupIds: [(string) $groupId]),
                60
            );
            self::assertInstanceOf(DescribeSecurityGroupsResult::class, $exists->output);
            $group = $exists->output->securityGroups[0] ?? null;
            self::assertNotNull($group);
            self::assertSame($name, $group->groupName);
            self::assertSame($vpcId, $group->vpcId);

            $client->createTags(new CreateTagsRequest(
                resources: [(string) $groupId],
                tags: [new Tag(key: 'extra', value: 'value')]
            ));

            $tags = [];
            foreach ($client->describeTags(new DescribeTagsRequest(
                filters: [new Filter(name: 'resource-id', values: [(string) $groupId])]
            ))->tags ?? [] as $tag) {
                self::assertSame($groupId, $tag->resourceId);
                self::assertSame('security-group', $tag->resourceType?->value);
                $tags[(string) $tag->key] = $tag->value;
            }
            \ksort($tags);
            self::assertSame(['aws-sdk-php-v4-integ' => 'created', 'extra' => 'value'], $tags);

            $deleted = $client->deleteSecurityGroup(new DeleteSecurityGroupRequest(groupId: $groupId));
            $groupId = null;
            self::assertTrue($deleted->return);
        } finally {
            self::deleteSecurityGroup($client, $groupId, $name, $vpcId);
        }
    }

    public function testKeyPairLifecycle(): void
    {
        $client = self::client();
        $name = self::resourceName('key');
        try {
            $created = $client->createKeyPair(new CreateKeyPairRequest(
                keyName: $name,
                keyType: 'ed25519',
                tagSpecifications: [new TagSpecification(
                    resourceType: 'key-pair',
                    tags: [new Tag(key: self::TAG_KEY, value: 'created')]
                )]
            ));

            self::assertSame($name, $created->keyName);
            self::assertStringStartsWith('key-', (string) $created->keyPairId);
            self::assertNotSame('', (string) $created->keyFingerprint);
            self::assertTrue(
                \str_contains((string) $created->keyMaterial, 'PRIVATE KEY'),
                'CreateKeyPair returned no private key.'
            );

            $exists = $client->waitUntilKeyPairExists(new DescribeKeyPairsRequest(keyNames: [$name]), 60);
            self::assertInstanceOf(DescribeKeyPairsResult::class, $exists->output);
            $info = $exists->output->keyPairs[0] ?? null;
            self::assertNotNull($info);
            self::assertSame($created->keyPairId, $info->keyPairId);
            self::assertSame('ed25519', $info->keyType?->value);
            self::assertSame(self::TAG_KEY, $info->tags[0]->key ?? null);

            $described = $client->describeKeyPairs(new DescribeKeyPairsRequest(
                keyPairIds: [(string) $created->keyPairId],
                includePublicKey: true
            ));
            self::assertStringStartsWith('ssh-ed25519 ', (string) ($described->keyPairs[0]->publicKey ?? ''));
        } finally {
            // DeleteKeyPair succeeds for a name that does not exist.
            $client->deleteKeyPair(new DeleteKeyPairRequest(keyName: $name));
        }

        try {
            $client->describeKeyPairs(new DescribeKeyPairsRequest(keyNames: [$name]));
            self::fail('DescribeKeyPairs for a deleted key pair should fail.');
        } catch (Ec2Exception $e) {
            self::assertSame('InvalidKeyPair.NotFound', $e->getAwsErrorCode());
        }
    }

    private static function defaultVpcId(Ec2Client $client): string
    {
        $vpcs = $client->describeVpcs(new DescribeVpcsRequest(
            filters: [new Filter(name: 'is-default', values: ['true'])]
        ))->vpcs ?? [];
        $vpcId = $vpcs[0]->vpcId ?? null;
        if ($vpcId === null) {
            self::markTestSkipped('No default VPC in ' . self::$region . '.');
        }

        return $vpcId;
    }

    /**
     * Delete the group by ID, or find it by name when the create call failed
     * before its ID was known.
     */
    private static function deleteSecurityGroup(
        Ec2Client $client,
        ?string $groupId,
        string $name,
        string $vpcId
    ): void
    {
        $ids = $groupId === null ? [] : [$groupId];
        if ($groupId === null) {
            $found = $client->describeSecurityGroups(new DescribeSecurityGroupsRequest(filters: [
                new Filter(name: 'group-name', values: [$name]),
                new Filter(name: 'vpc-id', values: [$vpcId]),
            ]));
            foreach ($found->securityGroups ?? [] as $group) {
                $ids[] = (string) $group->groupId;
            }
        }

        foreach ($ids as $id) {
            $client->deleteSecurityGroup(new DeleteSecurityGroupRequest(groupId: $id));
        }
    }

    private static function resourceName(string $label): string
    {
        return 'aws-sdk-php-v4-integ-' . $label . '-' . \bin2hex(\random_bytes(4));
    }

    private static function client(?RecordingHttpClient $http = null): Ec2Client
    {
        return new Ec2Client(new Ec2ClientConfig(
            region: self::$region,
            httpClient: $http
        ));
    }
}
