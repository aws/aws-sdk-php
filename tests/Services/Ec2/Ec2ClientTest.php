<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Services\Ec2;

use Aws\Services\Ec2\Ec2Client;
use Aws\Services\Ec2\Ec2ClientConfig;
use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\CreateSecurityGroupRequest;
use Aws\Services\Ec2\Input\CreateTagsRequest;
use Aws\Services\Ec2\Input\DescribeRegionsRequest;
use Aws\Services\Ec2\Input\DescribeSecurityGroupsRequest;
use Aws\Services\Ec2\Input\DescribeVpcsRequest;
use Aws\Services\Ec2\Shape\Filter;
use Aws\Services\Ec2\Shape\Tag;
use Aws\Services\Ec2\Shape\TagSpecification;
use Aws\Tests\Utils\Http\MockHttpClient;
use Aws\Tests\Utils\TemporaryAwsEnvironment;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Smithy\Auth\Aws\AwsCredentials;

/**
 * Verify the generated EC2 client against an in-memory HTTP client.
 *
 * Covers ec2Query request serialization (flattened `Name.N` lists, nested
 * structures, booleans), response parsing, the EC2 error body
 * (`<Response><Errors><Error>`), DryRun error mapping, pagination, SigV4
 * signing, and endpoint selection.
 */
final class Ec2ClientTest extends TestCase
{
    private const NS = 'http://ec2.amazonaws.com/doc/2016-11-15/';

    public function testListsSerializeAsNumberedMembers(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->securityGroupsXml());

        $this->client($http)->describeSecurityGroups(new DescribeSecurityGroupsRequest(
            groupIds: ['sg-0123456789abcdef0', 'sg-0123456789abcdef1'],
            filters: [new Filter(name: 'vpc-id', values: ['vpc-11111111', 'vpc-22222222'])]
        ));

        $request = $this->lastRequest($http);
        self::assertSame('POST', $request->getMethod());
        self::assertSame(['application/x-www-form-urlencoded'], $request->getHeader('content-type'));
        self::assertSame(
            [
                'Action' => 'DescribeSecurityGroups',
                'Version' => '2016-11-15',
                'GroupId.1' => 'sg-0123456789abcdef0',
                'GroupId.2' => 'sg-0123456789abcdef1',
                'Filter.1.Name' => 'vpc-id',
                'Filter.1.Value.1' => 'vpc-11111111',
                'Filter.1.Value.2' => 'vpc-22222222',
            ],
            $this->form($request)
        );
    }

    public function testNestedStructuresAndBooleansSerialize(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '<CreateSecurityGroupResponse xmlns="' . self::NS . '"><requestId>req-1234</requestId>'
            . '<groupId>sg-0123456789abcdef0</groupId></CreateSecurityGroupResponse>'
        );

        $result = $this->client($http)->createSecurityGroup(new CreateSecurityGroupRequest(
            description: 'test group',
            groupName: 'test',
            vpcId: 'vpc-11111111',
            tagSpecifications: [new TagSpecification(
                resourceType: 'security-group',
                tags: [new Tag(key: 'team', value: 'sdk')]
            )],
            dryRun: false
        ));

        self::assertSame(
            [
                'Action' => 'CreateSecurityGroup',
                'Version' => '2016-11-15',
                'GroupDescription' => 'test group',
                'GroupName' => 'test',
                'VpcId' => 'vpc-11111111',
                'TagSpecification.1.ResourceType' => 'security-group',
                'TagSpecification.1.Tag.1.Key' => 'team',
                'TagSpecification.1.Tag.1.Value' => 'sdk',
                'DryRun' => 'false',
            ],
            $this->form($this->lastRequest($http))
        );
        self::assertSame('sg-0123456789abcdef0', $result->groupId);
    }

    public function testCreateTagsSerializesResourcesAndTags(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '<CreateTagsResponse xmlns="' . self::NS . '"><requestId>req-1234</requestId>'
            . '<return>true</return></CreateTagsResponse>'
        );

        $this->client($http)->createTags(new CreateTagsRequest(
            resources: ['sg-0123456789abcdef0'],
            tags: [new Tag(key: 'a', value: '1'), new Tag(key: 'b', value: '2')]
        ));

        self::assertSame(
            [
                'Action' => 'CreateTags',
                'Version' => '2016-11-15',
                'ResourceId.1' => 'sg-0123456789abcdef0',
                'Tag.1.Key' => 'a',
                'Tag.1.Value' => '1',
                'Tag.2.Key' => 'b',
                'Tag.2.Value' => '2',
            ],
            $this->form($this->lastRequest($http))
        );
    }

    public function testResponseListsParseFromItemElements(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->securityGroupsXml());

        $result = $this->client($http)->describeSecurityGroups(new DescribeSecurityGroupsRequest());

        $groups = $result->securityGroups ?? [];
        self::assertCount(2, $groups);
        self::assertSame('sg-0123456789abcdef0', $groups[0]->groupId);
        self::assertSame('first', $groups[0]->groupName);
        self::assertSame('the first group', $groups[0]->description);
        self::assertSame('123456789012', $groups[0]->ownerId);
        self::assertSame('team', $groups[0]->tags[0]->key ?? null);
        self::assertSame('sdk', $groups[0]->tags[0]->value ?? null);
        self::assertSame('sg-0123456789abcdef1', $groups[1]->groupId);
    }

    public function testDescribeRegionsParsesRegionInfo(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '<DescribeRegionsResponse xmlns="' . self::NS . '"><requestId>req-1234</requestId><regionInfo>'
            . '<item><regionName>us-west-2</regionName><regionEndpoint>ec2.us-west-2.amazonaws.com</regionEndpoint>'
            . '<optInStatus>opt-in-not-required</optInStatus></item>'
            . '</regionInfo></DescribeRegionsResponse>'
        );

        $result = $this->client($http)->describeRegions(new DescribeRegionsRequest(regionNames: ['us-west-2']));

        self::assertSame(
            ['Action' => 'DescribeRegions', 'Version' => '2016-11-15', 'RegionName.1' => 'us-west-2'],
            $this->form($this->lastRequest($http))
        );
        $regions = $result->regions ?? [];
        self::assertCount(1, $regions);
        self::assertSame('us-west-2', $regions[0]->regionName);
        self::assertSame('ec2.us-west-2.amazonaws.com', $regions[0]->endpoint);
        self::assertSame('opt-in-not-required', $regions[0]->optInStatus);
    }

    public function testEc2ErrorBodyMapsToTheServiceException(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->errorXml('InvalidGroup.NotFound', 'The security group does not exist'), 400);

        try {
            $this->client($http)->describeSecurityGroups(new DescribeSecurityGroupsRequest(
                groupIds: ['sg-0123456789abcdef0']
            ));
            self::fail('Expected an Ec2Exception.');
        } catch (Ec2Exception $e) {
            self::assertSame('InvalidGroup.NotFound', $e->getAwsErrorCode());
            self::assertSame('req-1234', $e->getAwsRequestId());
            self::assertSame(400, $e->getHttpStatusCode());
            self::assertSame('The security group does not exist', $e->getMessage());
        }
    }

    public function testDryRunMapsToDryRunOperation(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            $this->errorXml('DryRunOperation', 'Request would have succeeded, but DryRun flag is set.'),
            412
        );

        try {
            $this->client($http)->describeRegions(new DescribeRegionsRequest(dryRun: true));
            self::fail('Expected a DryRunOperation error.');
        } catch (Ec2Exception $e) {
            self::assertSame('DryRunOperation', $e->getAwsErrorCode());
            self::assertSame(412, $e->getHttpStatusCode());
            self::assertSame('req-1234', $e->getAwsRequestId());
        }

        self::assertSame(
            ['Action' => 'DescribeRegions', 'Version' => '2016-11-15', 'DryRun' => 'true'],
            $this->form($this->lastRequest($http))
        );
    }

    public function testPaginatorFollowsNextToken(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->vpcsXml('vpc-11111111', 'page-2'));
        $http->willReturn($this->vpcsXml('vpc-22222222', null));

        $ids = [];
        foreach ($this->client($http)->describeVpcsPaginated(new DescribeVpcsRequest(maxResults: 5)) as $page) {
            foreach ($page->vpcs ?? [] as $vpc) {
                $ids[] = $vpc->vpcId;
            }
        }

        self::assertSame(['vpc-11111111', 'vpc-22222222'], $ids);
        $requests = $http->getSentRequests();
        self::assertCount(2, $requests);
        self::assertArrayNotHasKey('NextToken', $this->form($requests[0]));
        self::assertSame('page-2', $this->form($requests[1])['NextToken'] ?? null);
        self::assertSame('5', $this->form($requests[1])['MaxResults'] ?? null);
    }

    public function testRequestIsSignedForEc2(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->securityGroupsXml());

        $this->client($http)->describeSecurityGroups(new DescribeSecurityGroupsRequest());

        $authorization = $this->lastRequest($http)->getHeaderLine('authorization');
        self::assertStringContainsString('/us-west-2/ec2/aws4_request', $authorization);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function endpointProvider(): iterable
    {
        yield 'us-west-2' => ['us-west-2', 'ec2.us-west-2.amazonaws.com'];
        yield 'us-east-1' => ['us-east-1', 'ec2.us-east-1.amazonaws.com'];
        yield 'eu-west-1' => ['eu-west-1', 'ec2.eu-west-1.amazonaws.com'];
    }

    #[DataProvider('endpointProvider')]
    public function testEndpointSelection(string $region, string $host): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->securityGroupsXml());

        $this->client($http, $region)->describeSecurityGroups(new DescribeSecurityGroupsRequest());

        self::assertSame($host, $this->lastRequest($http)->getUri()->getHost());
    }

    private function client(MockHttpClient $http, string $region = 'us-west-2'): Ec2Client
    {
        return TemporaryAwsEnvironment::run(
            static fn(): Ec2Client => new Ec2Client(new Ec2ClientConfig(
                region: $region,
                credentials: new AwsCredentials('AKID', 'SECRET'),
                httpClient: $http
            ))
        );
    }

    private function lastRequest(MockHttpClient $http): RequestInterface
    {
        $request = $http->getLastRequest();
        self::assertNotNull($request);

        return $request;
    }

    /**
     * Decode a form-encoded request body.
     *
     * @return array<string, string>
     */
    private function form(RequestInterface $request): array
    {
        $fields = [];
        foreach (\explode('&', (string) $request->getBody()) as $pair) {
            [$name, $value] = \explode('=', $pair, 2) + [1 => ''];
            $fields[\urldecode($name)] = \urldecode($value);
        }

        return $fields;
    }

    private function securityGroupsXml(): string
    {
        return '<DescribeSecurityGroupsResponse xmlns="' . self::NS . '"><requestId>req-1234</requestId>'
            . '<securityGroupInfo>'
            . '<item><ownerId>123456789012</ownerId><groupId>sg-0123456789abcdef0</groupId>'
            . '<groupName>first</groupName><groupDescription>the first group</groupDescription>'
            . '<vpcId>vpc-11111111</vpcId><tagSet><item><key>team</key><value>sdk</value></item></tagSet></item>'
            . '<item><ownerId>123456789012</ownerId><groupId>sg-0123456789abcdef1</groupId>'
            . '<groupName>second</groupName><groupDescription>the second group</groupDescription></item>'
            . '</securityGroupInfo></DescribeSecurityGroupsResponse>';
    }

    private function vpcsXml(string $vpcId, ?string $nextToken): string
    {
        return '<DescribeVpcsResponse xmlns="' . self::NS . '"><requestId>req-1234</requestId>'
            . '<vpcSet><item><vpcId>' . $vpcId . '</vpcId><ownerId>123456789012</ownerId></item></vpcSet>'
            . ($nextToken === null ? '' : '<nextToken>' . $nextToken . '</nextToken>')
            . '</DescribeVpcsResponse>';
    }

    private function errorXml(string $code, string $message): string
    {
        return '<?xml version="1.0" encoding="UTF-8"?>'
            . '<Response><Errors><Error><Code>' . $code . '</Code><Message>' . $message . '</Message>'
            . '</Error></Errors><RequestID>req-1234</RequestID></Response>';
    }
}
