<?php
namespace Aws\Test\CloudTrail;

use Aws\CloudTrail\LogFileReader;
use Aws\Result;
use Aws\Test\UsesServiceTrait;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(LogFileReader::class)]
class LogFileReaderTest extends TestCase
{
    use UsesServiceTrait;

    #[DataProvider('dataForLogReadingTest')]
    public function testCorrectlyReadsLogFiles(string $responseBody, int $recordCount): void
    {
        $s3Client = $this->getTestClient('s3', [
            'version' => 'latest',
            'region'  => 'us-east-1'
        ]);
        $this->addMockResults($s3Client, [
            new Result(['Body' => $responseBody])
        ]);
        $reader = new LogFileReader($s3Client);
        $records = $reader->read('test-bucket', 'test-key');
        $this->assertCount($recordCount, $records);
    }

    public static function dataForLogReadingTest(): array
    {
        return [
            ['{"Records":[{"foo":"1"},{"bar":"2"},{"baz":"3"}]}', 3],
            ['{"Records":[]}', 0],
            ['', 0],
        ];
    }
}
