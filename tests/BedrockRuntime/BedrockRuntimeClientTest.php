<?php
namespace Aws\Test\BedrockRuntime;

use Aws\BedrockRuntime\BedrockRuntimeClient;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(BedrockRuntimeClient::class)]
class BedrockRuntimeClientTest extends TestCase
{
    public function testBidirectionalStreamRequiresModelId()
    {
        $client = new BedrockRuntimeClient([
            'region' => 'us-east-1',
            'credentials' => ['key' => 'foo', 'secret' => 'bar'],
        ]);

        $this->expectException(\InvalidArgumentException::class);
        $client->invokeModelWithBidirectionalStream([]);
    }
}
