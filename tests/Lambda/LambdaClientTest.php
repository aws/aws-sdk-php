<?php
namespace Aws\Test\Lambda;

use Aws\Lambda\LambdaClient;
use Aws\Result;
use DMS\PHPUnitExtensions\ArraySubset\ArraySubsetAsserts;
use GuzzleHttp\Promise;
use GuzzleHttp\Promise\PromiseInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;

#[CoversClass(LambdaClient::class)]
class LambdaClientTest extends TestCase
{
    use ArraySubsetAsserts;

    public function testsAddsDefaultCurlOptions(): void
    {
        if (!extension_loaded('curl')) {
            $this->markTestSkipped('Test skipped on no cURL extension');
        }

        $client = new LambdaClient([
            'region' => 'us-east-1',
            'version' => 'latest'
        ]);

        $list = $client->getHandlerList();
        $list->setHandler(function ($command, $request): PromiseInterface {
            $this->assertArraySubset(
                [
                    'curl' => [
                        CURLOPT_TCP_KEEPALIVE => 1,
                    ],
                ],
                $command['@http']
            );
            return Promise\Create::promiseFor(new Result([]));
        });

        $client->listFunctions();
    }

    public function testsSkipsDefaultCurlOptionsWhenResponseIsStreamed(): void
    {
        if (!extension_loaded('curl')) {
            $this->markTestSkipped('Test skipped on no cURL extension');
        }

        $client = new LambdaClient([
            'region' => 'us-east-1',
            'version' => 'latest'
        ]);

        $list = $client->getHandlerList();
        $list->setHandler(function ($command, $request): PromiseInterface {
            $this->assertArrayNotHasKey('curl', $command['@http']);

            return Promise\Create::promiseFor(new Result([]));
        });

        $client->invokeWithResponseStream([
            'FunctionName' => 'test',
            'Payload' => '{}'
        ]);
    }
}
