<?php
namespace Aws\Test\Crypto;

use Aws\Crypto\KmsMaterialsProvider;
use Aws\Kms\KmsClient;
use Aws\Result;
use Aws\Test\UsesServiceTrait;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(KmsMaterialsProvider::class)]
class KmsMaterialsProviderTest extends TestCase
{
    use UsesServiceTrait;

    public function testProviderBasics(): void
    {
        /** @var KmsClient $client */
        $client = $this->getTestClient('Kms', []);
        $keyId = '11111111-2222-3333-4444-555555555555';

        $provider = new KmsMaterialsProvider($client, $keyId);

        $this->assertEquals(
            ['kms_cmk_id' => $keyId],
            $provider->getMaterialsDescription()
        );
        $this->assertSame('kms', $provider->getWrapAlgorithmName());
    }

    public function testEncryptCek(): void
    {
        /** @var KmsClient $client */
        $client = $this->getTestClient('Kms', []);
        $keyId = '11111111-2222-3333-4444-555555555555';
        $this->addMockResults($client, [
            new Result(['CiphertextBlob' => 'encrypted'])
        ]);

        $provider = new KmsMaterialsProvider($client, $keyId);
        $this->assertSame(
            base64_encode('encrypted'),
            $provider->encryptCek(
                'plaintext',
                $provider->getMaterialsDescription()
            )
        );
    }

    public function testDecryptCek(): void
    {
        /** @var KmsClient $client */
        $client = $this->getTestClient('Kms', []);
        $keyId = '11111111-2222-3333-4444-555555555555';
        $this->addMockResults($client, [
            new Result(['Plaintext' => 'plaintext'])
        ]);

        $provider = new KmsMaterialsProvider($client, $keyId);
        $this->assertSame(
            'plaintext',
            $provider->decryptCek(
                'encrypted',
                $provider->getMaterialsDescription()
            )
        );
    }
}
