<?php
namespace Aws\Test\Signature;

use Aws\Credentials\Credentials;
use Aws\Signature\EventStreamSigner;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(EventStreamSigner::class)]
class EventStreamSignerTest extends TestCase
{
    /**
     * Expected frames were produced by @smithy/signature-v4 and
     * @aws-sdk/eventstream-handler-node with the same inputs.
     */
    public function testChainsSignaturesLikeReferenceImplementation()
    {
        $signer = new EventStreamSigner(
            new Credentials('AKID', 'SECRET'),
            'us-east-1',
            'bedrock',
            str_repeat('a', 64)
        );
        $event = hex2bin('000000770000004bcfde7bae0b3a6576656e742d747970650700056368756e6b0d3a636f6e74656e742d747970650700106170706c69636174696f6e2f6a736f6e0d3a6d6573736167652d747970650700056576656e747b226279746573223a2265794a6c646d56756443493665333139227d1a75916f');

        $this->assertSame(
            '000000ca0000004329523f39053a64617465080000018bcfe5687b103a6368756e6b2d7369676e61747572650600208947732307749014d885a87dc93a9d2efc20a8a06d29d15f7cd9e0fa591f7953' . bin2hex($event) . '830e3d1c',
            bin2hex($signer->sign($event, 1700000000123))
        );
        // The end-of-stream frame is chained to the previous signature.
        $this->assertSame(
            '0000005300000043f5447a58053a64617465080000018bcfe5687b103a6368756e6b2d7369676e6174757265060020dbad36679dc6d40064a9295be17b42951af122624189e85eaad9662da9e164c7e6e43cca',
            bin2hex($signer->sign('', 1700000000123))
        );
    }
}
