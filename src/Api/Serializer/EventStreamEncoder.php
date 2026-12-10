<?php
namespace Aws\Api\Serializer;

/**
 * @internal Encodes a single message of the binary
 * application/vnd.amazon.eventstream format.
 */
final class EventStreamEncoder
{
    /**
     * @param array<string, array{0: 'bytes'|'string'|'timestamp', 1: string|int}> $headers
     *        Header name => [type, value]. Timestamps are epoch milliseconds.
     */
    public static function encode(array $headers, string $payload): string
    {
        $headerBytes = self::encodeHeaders($headers);
        $prelude = pack('NN', 16 + strlen($headerBytes) + strlen($payload), strlen($headerBytes));
        $message = $prelude . pack('N', crc32($prelude)) . $headerBytes . $payload;

        return $message . pack('N', crc32($message));
    }

    /**
     * @param array<string, array{0: 'bytes'|'string'|'timestamp', 1: string|int}> $headers
     */
    public static function encodeHeaders(array $headers): string
    {
        $bytes = '';
        foreach ($headers as $name => [$type, $value]) {
            $bytes .= chr(strlen($name)) . $name . match ($type) {
                'bytes' => "\x06" . pack('n', strlen($value)) . $value,
                'string' => "\x07" . pack('n', strlen($value)) . $value,
                'timestamp' => "\x08" . pack('J', $value),
            };
        }

        return $bytes;
    }
}
