<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Services\Iam;

use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\IamClient;
use Aws\Services\Iam\IamClientConfig;
use Aws\Services\Iam\Input\CreateRoleRequest;
use Aws\Services\Iam\Input\GetRoleRequest;
use Aws\Services\Iam\Input\ListRolesRequest;
use Aws\Services\Iam\Input\SimulatePrincipalPolicyRequest;
use Aws\Services\Iam\Shape\PolicyIdentifier;
use Aws\Services\Iam\Shape\PolicyIdentifierPolicyType;
use Aws\Services\Iam\Shape\Tag;
use Aws\Tests\Utils\Http\MockHttpClient;
use Aws\Tests\Utils\TemporaryAwsEnvironment;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Smithy\Auth\Aws\AwsCredentials;

/**
 * Verify the generated IAM client against an in-memory HTTP client.
 *
 * Covers awsQuery request serialization (Action and Version, `member.N`
 * lists, union list members), `<...Result>` and `<ResponseMetadata>`
 * response unwrapping, `entry` maps, the `<ErrorResponse>` error body,
 * Marker pagination, SigV4 signing for the global endpoint, and endpoint
 * selection.
 */
final class IamClientTest extends TestCase
{
    private const NS = 'https://iam.amazonaws.com/doc/2010-05-08/';
    private const ROLE_ARN = 'arn:aws:iam::123456789012:role/my-role';

    public function testCreateRoleSerializesTagsAsMembers(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->response('CreateRole', '<Role>' . $this->roleXml('my-role') . '</Role>'));

        $result = $this->client($http)->createRole(new CreateRoleRequest(
            roleName: 'my-role',
            assumeRolePolicyDocument: '{"Version":"2012-10-17"}',
            path: '/test/',
            maxSessionDuration: 3600,
            tags: [new Tag(key: 'team', value: 'sdk'), new Tag(key: 'env', value: 'test')]
        ));

        $request = $this->lastRequest($http);
        self::assertSame('POST', $request->getMethod());
        self::assertSame('/', $request->getUri()->getPath());
        self::assertSame(['application/x-www-form-urlencoded'], $request->getHeader('content-type'));
        self::assertSame(
            [
                'Action' => 'CreateRole',
                'Version' => '2010-05-08',
                'RoleName' => 'my-role',
                'AssumeRolePolicyDocument' => '{"Version":"2012-10-17"}',
                'Path' => '/test/',
                'MaxSessionDuration' => '3600',
                'Tags.member.1.Key' => 'team',
                'Tags.member.1.Value' => 'sdk',
                'Tags.member.2.Key' => 'env',
                'Tags.member.2.Value' => 'test',
            ],
            $this->form($request)
        );
        $role = $result->role;
        self::assertNotNull($role);
        self::assertSame('my-role', $role->roleName);
        self::assertSame(self::ROLE_ARN, $role->arn);
    }

    public function testUnionListMembersSerializeByTag(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->response(
            'SimulatePrincipalPolicy',
            '<EvaluationResults/><IsTruncated>false</IsTruncated>'
        ));

        $this->client($http)->simulatePrincipalPolicy(new SimulatePrincipalPolicyRequest(
            policySourceArn: self::ROLE_ARN,
            actionNames: ['s3:GetObject'],
            policyExclusionList: [
                PolicyIdentifier::policyType(PolicyIdentifierPolicyType::awsManaged()),
                PolicyIdentifier::policyArn('arn:aws:iam::aws:policy/ReadOnlyAccess'),
            ]
        ));

        self::assertSame(
            [
                'Action' => 'SimulatePrincipalPolicy',
                'Version' => '2010-05-08',
                'PolicySourceArn' => self::ROLE_ARN,
                'ActionNames.member.1' => 's3:GetObject',
                'PolicyExclusionList.member.1.PolicyType' => 'aws-managed',
                'PolicyExclusionList.member.2.PolicyArn' => 'arn:aws:iam::aws:policy/ReadOnlyAccess',
            ],
            $this->form($this->lastRequest($http))
        );
    }

    public function testResponseMapParsesFromEntryElements(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->response(
            'GetAccountSummary',
            '<SummaryMap>'
            . '<entry><key>Users</key><value>3</value></entry>'
            . '<entry><key>Roles</key><value>12</value></entry>'
            . '</SummaryMap>'
        ));

        $result = $this->client($http)->getAccountSummary();

        self::assertSame(
            ['Action' => 'GetAccountSummary', 'Version' => '2010-05-08'],
            $this->form($this->lastRequest($http))
        );
        self::assertSame(['Users' => 3, 'Roles' => 12], $result->summaryMap);
    }

    public function testListRolesPaginatedFollowsMarker(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->rolesXml('one', 'page-2'));
        $http->willReturn($this->rolesXml('two', null));

        $names = [];
        foreach ($this->client($http)->listRolesPaginated(new ListRolesRequest(maxItems: 1)) as $page) {
            foreach ($page->roles ?? [] as $role) {
                $names[] = $role->roleName;
            }
        }

        self::assertSame(['one', 'two'], $names);
        $requests = $http->getSentRequests();
        self::assertCount(2, $requests);
        self::assertSame(
            ['Action' => 'ListRoles', 'Version' => '2010-05-08', 'MaxItems' => '1'],
            $this->form($requests[0])
        );
        self::assertSame('page-2', $this->form($requests[1])['Marker'] ?? null);
    }

    public function testModeledErrorCodeMapsToATypedException(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->errorXml('NoSuchEntity', 'The role with name missing cannot be found.'), 404);

        try {
            $this->client($http)->getRole(new GetRoleRequest(roleName: 'missing'));
            self::fail('Expected a NoSuchEntityException.');
        } catch (NoSuchEntityException $e) {
            self::assertSame('NoSuchEntity', $e->getAwsErrorCode());
            self::assertSame('req-1234', $e->getAwsRequestId());
            self::assertSame(404, $e->getHttpStatusCode());
            self::assertSame('The role with name missing cannot be found.', $e->getMessage());
        }
    }

    public function testUnmodeledErrorCodeMapsToTheServiceException(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->errorXml('SomethingNew', 'boom'), 400);

        try {
            $this->client($http)->getAccountSummary();
            self::fail('Expected an IamException.');
        } catch (IamException $e) {
            self::assertNotInstanceOf(NoSuchEntityException::class, $e);
            self::assertSame('SomethingNew', $e->getAwsErrorCode());
            self::assertSame('req-1234', $e->getAwsRequestId());
            self::assertSame(400, $e->getHttpStatusCode());
        }
    }

    public function testRequestIsSignedForTheGlobalIamEndpoint(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->response('GetAccountSummary', '<SummaryMap/>'));

        $this->client($http)->getAccountSummary();

        $authorization = $this->lastRequest($http)->getHeaderLine('authorization');
        self::assertStringStartsWith('AWS4-HMAC-SHA256 Credential=AKID/', $authorization);
        self::assertStringContainsString('/us-east-1/iam/aws4_request', $authorization);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function endpointProvider(): iterable
    {
        yield 'us-west-2' => ['us-west-2', 'iam.amazonaws.com'];
        yield 'eu-west-1' => ['eu-west-1', 'iam.amazonaws.com'];
        yield 'cn-north-1' => ['cn-north-1', 'iam.cn-north-1.amazonaws.com.cn'];
    }

    #[DataProvider('endpointProvider')]
    public function testEndpointSelection(string $region, string $host): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->response('GetAccountSummary', '<SummaryMap/>'));

        $this->client($http, $region)->getAccountSummary();

        self::assertSame($host, $this->lastRequest($http)->getUri()->getHost());
    }

    private function client(MockHttpClient $http, string $region = 'us-west-2'): IamClient
    {
        return TemporaryAwsEnvironment::run(
            static fn(): IamClient => new IamClient(new IamClientConfig(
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

    private function response(string $operation, string $result): string
    {
        return '<' . $operation . 'Response xmlns="' . self::NS . '">'
            . '<' . $operation . 'Result>' . $result . '</' . $operation . 'Result>'
            . '<ResponseMetadata><RequestId>req-1234</RequestId></ResponseMetadata>'
            . '</' . $operation . 'Response>';
    }

    private function roleXml(string $name): string
    {
        return '<Path>/</Path><RoleName>' . $name . '</RoleName><RoleId>AROAEXAMPLE</RoleId>'
            . '<Arn>arn:aws:iam::123456789012:role/' . $name . '</Arn>'
            . '<CreateDate>2026-01-01T00:00:00Z</CreateDate>';
    }

    private function rolesXml(string $name, ?string $marker): string
    {
        return $this->response(
            'ListRoles',
            '<Roles><member>' . $this->roleXml($name) . '</member></Roles>'
            . '<IsTruncated>' . ($marker === null ? 'false' : 'true') . '</IsTruncated>'
            . ($marker === null ? '' : '<Marker>' . $marker . '</Marker>')
        );
    }

    private function errorXml(string $code, string $message): string
    {
        return '<?xml version="1.0" encoding="UTF-8"?>'
            . '<ErrorResponse xmlns="' . self::NS . '"><Error><Type>Sender</Type>'
            . '<Code>' . $code . '</Code><Message>' . $message . '</Message></Error>'
            . '<RequestId>req-1234</RequestId></ErrorResponse>';
    }
}
