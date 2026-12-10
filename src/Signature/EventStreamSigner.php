<?php
namespace Aws\Signature;

use Aws\Api\Serializer\EventStreamEncoder;
use Aws\Credentials\CredentialsInterface;

/**
 * @internal Signs the messages of an input event stream with chained
 * SigV4 signatures (AWS4-HMAC-SHA256-PAYLOAD). Each message is wrapped in an
 * envelope carrying :date and :chunk-signature headers; the first signature
 * is chained to the seed signature of the initial HTTP request.
 */
final class EventStreamSigner
{
    use SignatureTrait;

    public function __construct(
        private CredentialsInterface $credentials,
        private string $region,
        private string $service,
        private string $priorSignature
    ) {
    }

    /**
     * Returns the signed envelope for $payload. An empty payload is the
     * end-of-stream frame.
     */
    public function sign(string $payload, ?int $timestampMs = null): string
    {
        $timestampMs ??= (int) floor(microtime(true) * 1000);
        $dateHeader = [':date' => ['timestamp', $timestampMs]];
        $longDate = gmdate(SignatureV4::ISO8601_BASIC, intdiv($timestampMs, 1000));
        $shortDate = substr($longDate, 0, 8);

        $stringToSign = implode("\n", [
            'AWS4-HMAC-SHA256-PAYLOAD',
            $longDate,
            $this->createScope($shortDate, $this->region, $this->service),
            $this->priorSignature,
            hash('sha256', EventStreamEncoder::encodeHeaders($dateHeader)),
            hash('sha256', $payload),
        ]);
        $signature = hash_hmac('sha256', $stringToSign, $this->getSigningKey(
            $shortDate,
            $this->region,
            $this->service,
            $this->credentials->getSecretKey()
        ), true);
        $this->priorSignature = bin2hex($signature);

        return EventStreamEncoder::encode(
            $dateHeader + [':chunk-signature' => ['bytes', $signature]],
            $payload
        );
    }
}
