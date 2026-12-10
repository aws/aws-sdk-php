<?php
namespace Aws\BedrockRuntime;

use Aws\Api\Parser\DecodingEventStreamIterator;
use Aws\Api\Serializer\EventStreamEncoder;
use Aws\BedrockRuntime\Exception\BedrockRuntimeException;
use Aws\Command;
use Aws\Exception\EventStreamDataException;
use Aws\Signature\EventStreamSigner;
use GuzzleHttp\Psr7\Utils;
use Psr\Http\Message\RequestInterface;

/**
 * A full-duplex InvokeModelWithBidirectionalStream session (e.g. Amazon Nova
 * Sonic) over HTTP/2, driven by curl.
 *
 * Input events are sent while output events are being received:
 *
 *     $stream = $client->invokeModelWithBidirectionalStream(['modelId' => '...']);
 *     $stream->send(['event' => ['sessionStart' => [...]]]);
 *     while (!$stream->isDone()) {
 *         foreach ($stream->receive(0.05) as $bytes) { ... }
 *         // send more audio, then eventually $stream->close();
 *     }
 */
class BidirectionalStream
{
    private const OPERATION = 'InvokeModelWithBidirectionalStream';

    /** @var \CurlMultiHandle */
    private $multi;
    /** @var \CurlHandle */
    private $handle;
    private string $outgoing = '';
    private string $incoming = '';
    private string $errorBody = '';
    /** @var array<string|\Throwable> */
    private array $received = [];
    private array $responseHeaders = [];
    private int $status = 0;
    private bool $inputClosed = false;
    private bool $done = false;

    /**
     * @param RequestInterface  $request     Signed initial request, without body.
     * @param EventStreamSigner $signer      Signer seeded with the request signature.
     * @param array             $curlOptions Extra curl options (e.g. proxy).
     */
    public function __construct(
        RequestInterface $request,
        private EventStreamSigner $signer,
        array $curlOptions = []
    ) {
        $headers = ['Expect:'];
        foreach ($request->getHeaders() as $name => $values) {
            $headers[] = $name . ': ' . implode(', ', $values);
        }

        $this->handle = curl_init();
        curl_setopt_array($this->handle, $curlOptions + [
            CURLOPT_URL => (string) $request->getUri(),
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_2TLS,
            // UPLOAD streams a body of unknown length from the read callback.
            CURLOPT_UPLOAD => true,
            CURLOPT_CUSTOMREQUEST => $request->getMethod(),
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_READFUNCTION => fn($ch, $fd, int $length) => $this->onRead($length),
            CURLOPT_WRITEFUNCTION => fn($ch, string $data) => $this->onWrite($data),
            CURLOPT_HEADERFUNCTION => fn($ch, string $line) => $this->onHeader($line),
        ]);
        $this->multi = curl_multi_init();
        curl_multi_add_handle($this->multi, $this->handle);
        $this->pump(0);
    }

    public function __destruct()
    {
        $this->release();
    }

    /**
     * Sends one input event. Arrays are JSON encoded; strings are sent as is.
     */
    public function send(array|string $event): void
    {
        if ($this->inputClosed || $this->done) {
            throw new \LogicException('The input stream is already closed.');
        }
        $bytes = is_array($event) ? json_encode($event, JSON_THROW_ON_ERROR) : $event;
        $this->write(EventStreamEncoder::encode([
            ':event-type' => ['string', 'chunk'],
            ':content-type' => ['string', 'application/json'],
            ':message-type' => ['string', 'event'],
        ], json_encode(['bytes' => base64_encode($bytes)], JSON_THROW_ON_ERROR)));
    }

    /**
     * Ends the input stream. Output events can still be received.
     */
    public function close(): void
    {
        if ($this->inputClosed || $this->done) {
            return;
        }
        $this->write('');
        $this->inputClosed = true;
    }

    /**
     * Returns the output events (decoded "bytes" of each chunk) received so
     * far, waiting up to $timeout seconds for at least one.
     *
     * @return string[]
     * @throws EventStreamDataException  On an exception event from the service.
     * @throws BedrockRuntimeException   On an HTTP or transport error.
     */
    public function receive(float $timeout = 0.0): array
    {
        $deadline = microtime(true) + $timeout;
        do {
            $this->pump(max(0.0, $deadline - microtime(true)));
        } while (!$this->received && !$this->done && microtime(true) < $deadline);

        $events = [];
        while ($this->received) {
            $event = array_shift($this->received);
            if ($event instanceof \Throwable) {
                throw $event;
            }
            $events[] = $event;
        }

        return $events;
    }

    /**
     * True once the response has ended and every event has been received.
     */
    public function isDone(): bool
    {
        return $this->done && !$this->received;
    }

    private function write(string $payload): void
    {
        $this->outgoing .= $this->signer->sign($payload);
        curl_pause($this->handle, CURLPAUSE_CONT);
        $this->pump(0);
    }

    private function pump(float $timeout): void
    {
        if ($this->done) {
            return;
        }
        curl_multi_exec($this->multi, $running);
        if ($running && $timeout > 0) {
            curl_multi_select($this->multi, $timeout);
            curl_multi_exec($this->multi, $running);
        }
        if (!$running) {
            $this->finish();
        }
    }

    private function onRead(int $length): string|int
    {
        if ($this->outgoing === '') {
            return $this->inputClosed ? '' : CURL_READFUNC_PAUSE;
        }
        $chunk = substr($this->outgoing, 0, $length);
        $this->outgoing = substr($this->outgoing, strlen($chunk));

        return $chunk;
    }

    private function onHeader(string $line): int
    {
        if (preg_match('#^HTTP/\S+ (\d{3})#', $line, $m)) {
            $this->status = (int) $m[1];
            $this->responseHeaders = [];
        } elseif (str_contains($line, ':')) {
            [$name, $value] = explode(':', $line, 2);
            $this->responseHeaders[strtolower(trim($name))] = trim($value);
        }

        return strlen($line);
    }

    private function onWrite(string $data): int
    {
        if ($this->status !== 200) {
            $this->errorBody .= $data;
            return strlen($data);
        }

        $this->incoming .= $data;
        try {
            while (strlen($this->incoming) >= 4) {
                $length = unpack('N', $this->incoming)[1];
                if (strlen($this->incoming) < $length) {
                    break;
                }
                $frame = substr($this->incoming, 0, $length);
                $this->incoming = substr($this->incoming, $length);
                $this->received[] = $this->parseFrame($frame);
            }
        } catch (\Throwable $e) {
            // Surface decoding errors from receive(); throwing here would abort curl blindly.
            $this->received[] = $e;
            return 0;
        }

        return strlen($data);
    }

    private function parseFrame(string $frame): string|\Throwable
    {
        $message = (new DecodingEventStreamIterator(Utils::streamFor($frame)))->current();
        $headers = $message['headers'];
        $payload = (string) $message['payload'];

        switch ($headers[':message-type'] ?? null) {
            case 'event':
                $data = json_decode($payload, true);
                return base64_decode($data['bytes'] ?? '');
            case 'exception':
                $data = json_decode($payload, true) ?: [];
                return new EventStreamDataException(
                    $headers[':exception-type'] ?? 'UnknownException',
                    $data['message'] ?? $payload,
                    $data
                );
            default:
                return new EventStreamDataException(
                    $headers[':error-code'] ?? 'UnknownError',
                    $headers[':error-message'] ?? $payload
                );
        }
    }

    private function finish(): void
    {
        $this->done = true;
        $info = curl_multi_info_read($this->multi);
        $curlError = $info && $info['result'] !== CURLE_OK
            ? curl_strerror($info['result']) . ': ' . curl_error($this->handle)
            : null;
        $this->release();

        if ($this->status === 200 && $curlError === null) {
            return;
        }
        $error = json_decode($this->errorBody, true) ?: [];
        $this->received[] = new BedrockRuntimeException(
            $error['message'] ?? $error['Message'] ?? $curlError ?? $this->errorBody,
            new Command(self::OPERATION),
            [
                'code' => isset($this->responseHeaders['x-amzn-errortype'])
                    ? explode(':', $this->responseHeaders['x-amzn-errortype'])[0]
                    : null,
                'request_id' => $this->responseHeaders['x-amzn-requestid'] ?? null,
                'body' => $error,
            ]
        );
    }

    private function release(): void
    {
        if ($this->multi === null) {
            return;
        }
        curl_multi_remove_handle($this->multi, $this->handle);
        curl_multi_close($this->multi);
        $this->multi = null;
        $this->handle = null;
    }
}
