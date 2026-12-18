<?php
namespace Aws\Api\Serializer;

use Aws\Api\StructureShape;
use Aws\Api\Service;

/**
 * @internal
 */
class RestXmlSerializer extends RestSerializer
{
    /**
     * Replacements applied to the root element of the serialized body.
     *
     * XMLWriter leaves these characters raw in character data, where a
     * parser may normalize them (CR and LF are XML 1.0 line ends, NEL is an
     * XML 1.1 line end) or treat them as line endings (U+2028). Writing them
     * as numeric character references preserves them verbatim. Backslash
     * sequences such as a literal "\r" are two ordinary characters and are
     * left untouched.
     *
     * @var array<string, string>
     */
    private const ROOT_ELEMENT_REPLACEMENTS = [
        "'" => '&apos;',
        "\r" => '&#13;',
        "\n" => '&#10;',
        "\xC2\x85" => '&#133;',      // U+0085 NEXT LINE
        "\xE2\x80\xA8" => '&#8232;', // U+2028 LINE SEPARATOR
    ];

    /** @var XmlBody */
    private $xmlBody;

    /**
     * @param Service $api      Service API description
     * @param string  $endpoint Endpoint to connect to
     * @param XmlBody $xmlBody  Optional XML formatter to use
     */
    public function __construct(
        Service $api,
        $endpoint,
        ?XmlBody $xmlBody = null
    ) {
        parent::__construct($api, $endpoint);
        $this->xmlBody = $xmlBody ?: new XmlBody($api);
    }

    protected function payload(StructureShape $member, array $value, array &$opts)
    {
        $opts['headers']['Content-Type'] = 'application/xml';
        $body = $this->getXmlBody($member, $value);
        $opts['headers']['Content-Length'] = (string) strlen($body);
        $opts['body'] = $body;
    }

    /**
     * Builds the XML body and encodes the characters listed in
     * ROOT_ELEMENT_REPLACEMENTS as character references.
     *
     * Only the root element is rewritten. The newlines XMLWriter writes
     * around it are not character data, and a character reference is not
     * allowed in the prolog or epilog.
     *
     * @param StructureShape $member
     * @param array $value
     * @return string
     */
    private function getXmlBody(StructureShape $member, array $value)
    {
        $xmlBody = $this->xmlBody->build($member, $value);

        $declarationEnd = strpos($xmlBody, '?>');
        $rootStart = strpos(
            $xmlBody,
            '<',
            $declarationEnd === false ? 0 : $declarationEnd + 2
        );
        $rootEnd = strrpos($xmlBody, '>');
        if ($rootStart === false || $rootEnd === false || $rootEnd < $rootStart) {
            return $xmlBody;
        }

        return substr($xmlBody, 0, $rootStart)
            . strtr(
                substr($xmlBody, $rootStart, $rootEnd + 1 - $rootStart),
                self::ROOT_ELEMENT_REPLACEMENTS
            )
            . substr($xmlBody, $rootEnd + 1);
    }
}
