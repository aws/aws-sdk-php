<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * An object that contains information about the DKIM authentication status for an email identity. Amazon SES determines
 * the authentication status by searching for specific records in the DNS configuration for the domain. If you used Easy
 * DKIM to set up DKIM authentication, Amazon SES tries to find three unique CNAME records in the DNS configuration for
 * your domain. If you provided a public key to perform DKIM authentication, Amazon SES tries to find a TXT record that
 * uses the selector that you specified. The value of the TXT record must be a public key that's paired with the private
 * key that you specified in the process of creating the identity
 */
final class DkimAttributes implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#DkimAttributes';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SIGNING_ENABLED;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_TOKENS;
    private static Schema $SCHEMA_SIGNING_HOSTED_ZONE;
    private static Schema $SCHEMA_SIGNING_ATTRIBUTES_ORIGIN;
    private static Schema $SCHEMA_NEXT_SIGNING_KEY_LENGTH;
    private static Schema $SCHEMA_CURRENT_SIGNING_KEY_LENGTH;
    private static Schema $SCHEMA_LAST_KEY_GENERATION_TIMESTAMP;

    public readonly bool $signingEnabled;
    public readonly ?DkimStatus $status;
    public readonly ?DkimSigningAttributesOrigin $signingAttributesOrigin;
    public readonly ?DkimSigningKeyLength $nextSigningKeyLength;
    public readonly ?DkimSigningKeyLength $currentSigningKeyLength;

    /**
     * @param ?bool $signingEnabled If the value is true, then the messages that you send from the identity are signed using
     *        DKIM. If the value is false, then the messages that you send from the identity aren't DKIM-signed.
     * @param ?DkimStatus $status Describes whether or not Amazon SES has successfully located the DKIM records in the DNS
     *        records for the domain. The status can be one of the following: PENDING – The verification process was
     * initiated,
     *        but Amazon SES hasn't yet detected the DKIM records in the DNS configuration for the domain. SUCCESS – The
     *        verification process completed successfully. FAILED – The verification process failed. This typically occurs
     * when
     *        Amazon SES fails to find the DKIM records in the DNS configuration of the domain. TEMPORARY_FAILURE – A
     * temporary
     *        issue is preventing Amazon SES from determining the DKIM authentication status of the domain. NOT_STARTED –
     * The
     *        DKIM verification process hasn't been initiated for the domain.
     * @param list<string>|null $tokens
     * @param ?string $signingHostedZone The hosted zone where Amazon SES publishes the DKIM public key TXT records for this
     *        email identity. This value indicates the DNS zone that customers must reference when configuring their CNAME
     * records
     *        for DKIM authentication. When configuring DKIM for your domain, create CNAME records in your DNS that point to
     * the
     *        selectors in this hosted zone. For example: selector1._domainkey.yourdomain.com CNAME selector1.
     *        selector2._domainkey.yourdomain.com CNAME selector2. selector3._domainkey.yourdomain.com CNAME selector3.
     * @param ?DkimSigningAttributesOrigin $signingAttributesOrigin A string that indicates how DKIM was configured for the
     *        identity. These are the possible values: AWS_SES – Indicates that DKIM was configured for the identity by
     * using
     *        Easy DKIM. EXTERNAL – Indicates that DKIM was configured for the identity by using Bring Your Own DKIM
     * (BYODKIM).
     *        AWS_SES_ – Indicates that DKIM was configured for the identity by replicating the signing attributes of a
     * parent
     *        identity in another Amazon Web Services Region, using Deterministic Easy-DKIM (DEED). is the Amazon Web
     * Services
     *        Region of the parent identity, in uppercase with each hyphen replaced by an underscore. Amazon SES uses this
     * format
     *        for every Amazon Web Services Region in which it supports DEED. For example, a parent identity in us-east-1 is
     *        reported as AWS_SES_US_EAST_1.
     * @param ?DkimSigningKeyLength $nextSigningKeyLength [Easy DKIM] The key length of the future DKIM key pair to be
     *        generated. This can be changed at most once per day.
     * @param ?DkimSigningKeyLength $currentSigningKeyLength [Easy DKIM] The key length of the DKIM key pair in use.
     * @param ?float $lastKeyGenerationTimestamp [Easy DKIM] The last time a key pair was generated for this identity.
     */
    public function __construct(
        ?bool $signingEnabled = null,
        DkimStatus|string|null $status = null,
        public readonly ?array $tokens = null,
        public readonly ?string $signingHostedZone = null,
        DkimSigningAttributesOrigin|string|null $signingAttributesOrigin = null,
        DkimSigningKeyLength|string|null $nextSigningKeyLength = null,
        DkimSigningKeyLength|string|null $currentSigningKeyLength = null,
        public readonly ?float $lastKeyGenerationTimestamp = null
    ) {
        $this->signingEnabled = $signingEnabled ?? false;
        $this->status = $status === null || $status instanceof DkimStatus ? $status : DkimStatus::fromValue($status);
        $this->signingAttributesOrigin = $signingAttributesOrigin === null || $signingAttributesOrigin instanceof DkimSigningAttributesOrigin ? $signingAttributesOrigin : DkimSigningAttributesOrigin::fromValue($signingAttributesOrigin);
        $this->nextSigningKeyLength = $nextSigningKeyLength === null || $nextSigningKeyLength instanceof DkimSigningKeyLength ? $nextSigningKeyLength : DkimSigningKeyLength::fromValue($nextSigningKeyLength);
        $this->currentSigningKeyLength = $currentSigningKeyLength === null || $currentSigningKeyLength instanceof DkimSigningKeyLength ? $currentSigningKeyLength : DkimSigningKeyLength::fromValue($currentSigningKeyLength);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::dkimAttributes();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SIGNING_ENABLED = $m[0];
        self::$SCHEMA_STATUS = $m[1];
        self::$SCHEMA_TOKENS = $m[2];
        self::$SCHEMA_SIGNING_HOSTED_ZONE = $m[3];
        self::$SCHEMA_SIGNING_ATTRIBUTES_ORIGIN = $m[4];
        self::$SCHEMA_NEXT_SIGNING_KEY_LENGTH = $m[5];
        self::$SCHEMA_CURRENT_SIGNING_KEY_LENGTH = $m[6];
        self::$SCHEMA_LAST_KEY_GENERATION_TIMESTAMP = $m[7];
        return self::$SCHEMA = $s;
    }

    /**
     * Get the shape schema for this instance.
     */
    public function getSchema(): Schema
    {
        return self::schema();
    }

    /**
     * Serialize the shape to the desired wire format.
     *
     * @return void
     */
    public function serialize(ShapeSerializerInterface $serializer, int $idx): void
    {
        $serializer->serializeStruct(self::schema(), $this, $idx);
    }

    /**
     * Serialize the shape members to the desired wire format.
     *
     * @return void
     */
    public function serializeMembers(ShapeSerializerInterface $serializer): void
    {
        $serializer->serializeBoolean(self::$SCHEMA_SIGNING_ENABLED, $this->signingEnabled, 0);
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 1);
        }
        if (isset($this->tokens)) {
            $serializer->serializeList(self::$SCHEMA_TOKENS, $this->tokens, 2);
        }
        if (isset($this->signingHostedZone)) {
            $serializer->serializeString(self::$SCHEMA_SIGNING_HOSTED_ZONE, $this->signingHostedZone, 3);
        }
        if (isset($this->signingAttributesOrigin)) {
            $serializer->serializeString(self::$SCHEMA_SIGNING_ATTRIBUTES_ORIGIN, $this->signingAttributesOrigin->value, 4);
        }
        if (isset($this->nextSigningKeyLength)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_SIGNING_KEY_LENGTH, $this->nextSigningKeyLength->value, 5);
        }
        if (isset($this->currentSigningKeyLength)) {
            $serializer->serializeString(self::$SCHEMA_CURRENT_SIGNING_KEY_LENGTH, $this->currentSigningKeyLength->value, 6);
        }
        if (isset($this->lastKeyGenerationTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_KEY_GENERATION_TIMESTAMP, $this->lastKeyGenerationTimestamp, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->signingEnabled,
            1 => $this->status,
            2 => $this->tokens,
            3 => $this->signingHostedZone,
            4 => $this->signingAttributesOrigin,
            5 => $this->nextSigningKeyLength,
            6 => $this->currentSigningKeyLength,
            7 => $this->lastKeyGenerationTimestamp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->signingEnabled,
            $this->status,
            $this->tokens,
            $this->signingHostedZone,
            $this->signingAttributesOrigin,
            $this->nextSigningKeyLength,
            $this->currentSigningKeyLength,
            $this->lastKeyGenerationTimestamp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
