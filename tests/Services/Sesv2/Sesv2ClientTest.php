<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Services\Sesv2;

use Aws\Services\Sesv2\Exception\BadRequestException;
use Aws\Services\Sesv2\Exception\NotFoundException;
use Aws\Services\Sesv2\Exception\Sesv2Exception;
use Aws\Services\Sesv2\Input\GetEmailIdentityRequest;
use Aws\Services\Sesv2\Input\ListEmailIdentitiesRequest;
use Aws\Services\Sesv2\Input\SendEmailRequest;
use Aws\Services\Sesv2\Input\UntagResourceRequest;
use Aws\Services\Sesv2\Sesv2Client;
use Aws\Services\Sesv2\Sesv2ClientConfig;
use Aws\Services\Sesv2\Shape\Body;
use Aws\Services\Sesv2\Shape\Content;
use Aws\Services\Sesv2\Shape\Destination;
use Aws\Services\Sesv2\Shape\EmailContent;
use Aws\Services\Sesv2\Shape\Message;
use Aws\Tests\Utils\Http\MockHttpClient;
use Aws\Tests\Utils\TemporaryAwsEnvironment;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Smithy\Auth\Aws\AwsCredentials;

/**
 * Verify the generated SESv2 client against an in-memory HTTP client.
 *
 * Covers restJson1 path and query binding, JSON request and response
 * bodies, pagination, error type selection from `x-amzn-ErrorType` and
 * `__type`, SigV4 signing, and endpoint selection.
 */
final class Sesv2ClientTest extends TestCase
{
    private const IDENTITY_ARN = 'arn:aws:ses:us-west-2:123456789012:identity/example.com';

    public function testGetAccountParsesTheJsonBody(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '{"DedicatedIpAutoWarmupEnabled":true,"EnforcementStatus":"HEALTHY",'
            . '"ProductionAccessEnabled":false,"SendingEnabled":true,'
            . '"SendQuota":{"Max24HourSend":200.0,"MaxSendRate":1.0,"SentLast24Hours":3.0}}'
        );

        $result = $this->client($http)->getAccount();

        $request = $this->lastRequest($http);
        self::assertSame('GET', $request->getMethod());
        self::assertSame('/v2/email/account', $request->getUri()->getPath());
        self::assertTrue($result->dedicatedIpAutoWarmupEnabled);
        self::assertFalse($result->productionAccessEnabled);
        self::assertTrue($result->sendingEnabled);
        self::assertSame('HEALTHY', $result->enforcementStatus);
        $quota = $result->sendQuota;
        self::assertNotNull($quota);
        self::assertSame(200.0, $quota->max24HourSend);
        self::assertSame(1.0, $quota->maxSendRate);
        self::assertSame(3.0, $quota->sentLast24Hours);
    }

    public function testGetEmailIdentityEncodesThePathLabel(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '{"IdentityType":"EMAIL_ADDRESS","VerifiedForSendingStatus":true,'
            . '"FeedbackForwardingStatus":true,"VerificationStatus":"SUCCESS","Tags":[{"Key":"team","Value":"sdk"}]}'
        );

        $result = $this->client($http)->getEmailIdentity(new GetEmailIdentityRequest(
            emailIdentity: 'user+test@example.com'
        ));

        $request = $this->lastRequest($http);
        self::assertSame('GET', $request->getMethod());
        self::assertSame('/v2/email/identities/user%2Btest%40example.com', $request->getUri()->getPath());
        self::assertSame('EMAIL_ADDRESS', $result->identityType?->value);
        self::assertSame('SUCCESS', $result->verificationStatus?->value);
        self::assertTrue($result->verifiedForSendingStatus);
        self::assertSame('team', $result->tags[0]->key ?? null);
        self::assertSame('sdk', $result->tags[0]->value ?? null);
    }

    public function testUntagResourceBindsRepeatedQueryParameters(): void
    {
        $http = new MockHttpClient();
        $http->willReturn('{}');

        $this->client($http)->untagResource(new UntagResourceRequest(
            resourceArn: self::IDENTITY_ARN,
            tagKeys: ['team', 'env']
        ));

        $request = $this->lastRequest($http);
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame('/v2/email/tags', $request->getUri()->getPath());
        self::assertSame(
            'ResourceArn=' . \rawurlencode(self::IDENTITY_ARN) . '&TagKeys=team&TagKeys=env',
            $request->getUri()->getQuery()
        );
        self::assertSame('', (string) $request->getBody());
    }

    public function testSendEmailSerializesANestedJsonBody(): void
    {
        $http = new MockHttpClient();
        $http->willReturn('{"MessageId":"msg-1"}');

        $result = $this->client($http)->sendEmail(new SendEmailRequest(
            content: new EmailContent(simple: new Message(
                subject: new Content(data: 'Hello'),
                body: new Body(text: new Content(data: 'Hi there', charset: 'UTF-8'))
            )),
            fromEmailAddress: 'sender@example.com',
            destination: new Destination(toAddresses: ['to@example.com'], ccAddresses: ['cc@example.com'])
        ));

        $request = $this->lastRequest($http);
        self::assertSame('POST', $request->getMethod());
        self::assertSame('/v2/email/outbound-emails', $request->getUri()->getPath());
        self::assertSame('application/json', $request->getHeaderLine('content-type'));
        self::assertSame(
            [
                'Content' => ['Simple' => [
                    'Subject' => ['Data' => 'Hello'],
                    'Body' => ['Text' => ['Data' => 'Hi there', 'Charset' => 'UTF-8']],
                ]],
                'FromEmailAddress' => 'sender@example.com',
                'Destination' => ['ToAddresses' => ['to@example.com'], 'CcAddresses' => ['cc@example.com']],
            ],
            \json_decode((string) $request->getBody(), true)
        );
        self::assertSame('msg-1', $result->messageId);
    }

    public function testListEmailIdentitiesPaginatedFollowsNextToken(): void
    {
        $http = new MockHttpClient();
        $http->willReturn('{"EmailIdentities":[{"IdentityName":"one@example.com"}],"NextToken":"page-2"}');
        $http->willReturn('{"EmailIdentities":[{"IdentityName":"example.com","IdentityType":"DOMAIN"}]}');

        $names = [];
        $paginator = $this->client($http)->listEmailIdentitiesPaginated(new ListEmailIdentitiesRequest(pageSize: 1));
        foreach ($paginator as $page) {
            foreach ($page->emailIdentities ?? [] as $identity) {
                $names[] = $identity->identityName;
            }
        }

        self::assertSame(['one@example.com', 'example.com'], $names);
        $requests = $http->getSentRequests();
        self::assertCount(2, $requests);
        self::assertSame('POST', $requests[0]->getMethod());
        self::assertSame('/v2/email/list-identities', $requests[0]->getUri()->getPath());
        self::assertSame(['PageSize' => 1], \json_decode((string) $requests[0]->getBody(), true));
        self::assertSame(
            ['NextToken' => 'page-2', 'PageSize' => 1],
            \json_decode((string) $requests[1]->getBody(), true)
        );
    }

    public function testErrorTypeHeaderMapsToATypedException(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '{"message":"Email identity missing@example.com does not exist."}',
            404,
            [
                'x-amzn-errortype' => 'NotFoundException:http://internal.amazon.com/coral/com.amazonaws.sesv2/',
                'x-amzn-requestid' => 'req-1234',
            ]
        );

        try {
            $this->client($http)->getEmailIdentity(new GetEmailIdentityRequest(emailIdentity: 'missing@example.com'));
            self::fail('Expected a NotFoundException.');
        } catch (NotFoundException $e) {
            self::assertSame('NotFoundException', $e->getAwsErrorCode());
            self::assertSame('req-1234', $e->getAwsRequestId());
            self::assertSame(404, $e->getHttpStatusCode());
            self::assertSame('Email identity missing@example.com does not exist.', $e->getMessage());
        }
    }

    public function testBodyTypeFieldMapsToATypedException(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '{"__type":"com.amazonaws.sesv2#BadRequestException","message":"bad"}',
            400,
            ['x-amzn-requestid' => 'req-1234']
        );

        try {
            $this->client($http)->getAccount();
            self::fail('Expected a BadRequestException.');
        } catch (BadRequestException $e) {
            self::assertSame('BadRequestException', $e->getAwsErrorCode());
            self::assertSame('req-1234', $e->getAwsRequestId());
            self::assertSame(400, $e->getHttpStatusCode());
        }
    }

    public function testUnmodeledErrorMapsToTheServiceException(): void
    {
        $http = new MockHttpClient();
        $http->willReturn('{"message":"boom"}', 400, ['x-amzn-errortype' => 'SomethingNew']);

        try {
            $this->client($http)->getAccount();
            self::fail('Expected a Sesv2Exception.');
        } catch (Sesv2Exception $e) {
            self::assertNotInstanceOf(BadRequestException::class, $e);
            self::assertSame('SomethingNew', $e->getAwsErrorCode());
            self::assertSame(400, $e->getHttpStatusCode());
        }
    }

    public function testRequestIsSignedForSes(): void
    {
        $http = new MockHttpClient();
        $http->willReturn('{}');

        $this->client($http)->getAccount();

        $authorization = $this->lastRequest($http)->getHeaderLine('authorization');
        self::assertStringStartsWith('AWS4-HMAC-SHA256 Credential=AKID/', $authorization);
        self::assertStringContainsString('/us-west-2/ses/aws4_request', $authorization);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function endpointProvider(): iterable
    {
        yield 'us-west-2' => ['us-west-2', 'email.us-west-2.amazonaws.com'];
        yield 'eu-west-1' => ['eu-west-1', 'email.eu-west-1.amazonaws.com'];
        yield 'us-gov-west-1' => ['us-gov-west-1', 'email.us-gov-west-1.amazonaws.com'];
    }

    #[DataProvider('endpointProvider')]
    public function testEndpointSelection(string $region, string $host): void
    {
        $http = new MockHttpClient();
        $http->willReturn('{}');

        $this->client($http, $region)->getAccount();

        self::assertSame($host, $this->lastRequest($http)->getUri()->getHost());
    }

    private function client(MockHttpClient $http, string $region = 'us-west-2'): Sesv2Client
    {
        return TemporaryAwsEnvironment::run(
            static fn(): Sesv2Client => new Sesv2Client(new Sesv2ClientConfig(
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
}
