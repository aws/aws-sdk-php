<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Input;

use Aws\Services\Sts\Schemas;
use Aws\Services\Sts\Shape\webIdentityTokenSubjectModeType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class GetWebIdentityTokenRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#GetWebIdentityTokenRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AUDIENCE;
    private static Schema $SCHEMA_SIGNING_ALGORITHM;
    private static Schema $SCHEMA_DURATION_SECONDS;
    private static Schema $SCHEMA_SCOPE;
    private static Schema $SCHEMA_SUBJECT_MODE;
    private static Schema $SCHEMA_TAGS;

    public readonly ?webIdentityTokenSubjectModeType $subjectMode;

    /**
     * @param list<string>|null $audience
     * @param ?string $signingAlgorithm The cryptographic algorithm to use for signing the JSON Web Token (JWT). Valid
     *        values are RS256 (RSA with SHA-256) and ES384 (ECDSA using P-384 curve with SHA-384).
     * @param ?int $durationSeconds The duration, in seconds, for which the JSON Web Token (JWT) will remain valid. The
     *        value can range from 60 seconds (1 minute) to 3600 seconds (1 hour). If not specified, the default duration is
     * 300
     *        seconds (5 minutes). The token is designed to be short-lived and should be used for proof of identity, then
     * exchanged
     *        for credentials or short-lived tokens in the external service.
     * @param ?string $scope One or more OAuth 2.0 scope values to include in the JSON Web Token (JWT). Amazon Web Services
     *        STS copies the value exactly as you send it into the top-level scope claim of the token. If you don't specify
     * Scope,
     *        the token doesn't include a scope claim. Separate multiple values with a single space, as defined in RFC 6749,
     *        section 3.3 on the IETF website. Don't begin or end Scope with a space. Each scope value can contain printable
     * ASCII
     *        characters except spaces, double quotation marks ("), commas (,), and backslashes (\). You can't repeat a
     * scope
     *        value. Scope values are case sensitive. This means that read and READ are separate values. You can specify
     * Scope only
     *        when SubjectMode is OriginIdentity and you request exactly one audience. To specify Scope, the calling
     * principal must
     *        have permission for the sts:SetWebIdentityTokenScope action in addition to sts:GetWebIdentityToken. You can
     * use the
     *        multivalued sts:IdentityTokenScope condition key in a policy to control which scope values a principal can
     * request.
     * @param ?webIdentityTokenSubjectModeType $subjectMode Specifies which identity STS puts in the sub (subject) claim of
     *        the JSON Web Token (JWT). Valid values are AWSIdentity and OriginIdentity. If you don't specify a value,
     * Amazon Web
     *        Services STS uses AWSIdentity. AWSIdentity – The sub claim contains the ARN of the calling Amazon Web
     * Services
     *        principal. OriginIdentity – The sub claim contains the value of the aws:OriginIdentity/Subject key in the
     * trusted
     *        identity propagation context of the calling session. For example, this can identify the human user or workload
     * on
     *        whose behalf the calling session acts. Amazon Web Services STS also adds a subject_mode claim to the token. To
     * use
     *        OriginIdentity, the trusted identity propagation context of the calling session must contain the
     *        aws:OriginIdentity/Subject key and either the aws:OriginIdentity/Issuer key or the
     *        aws:OriginIdentity/FederatedProviderArn key. If it doesn't, or if the subject is blank, Amazon Web Services
     * STS
     *        rejects the request with a validation error. Amazon Web Services STS denies the request if the subject begins
     * with
     *        the text arn:, in any combination of uppercase and lowercase letters. Amazon Web Services STS also denies the
     * request
     *        if the subject begins or ends with a space, or contains a control, format, or separator character other than a
     * space.
     *        You can use the sts:SubjectMode condition key in a policy to control which subject modes a principal can
     * request.
     * @param list<\Aws\Services\Sts\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?array $audience = null,
        public readonly ?string $signingAlgorithm = null,
        public readonly ?int $durationSeconds = null,
        public readonly ?string $scope = null,
        webIdentityTokenSubjectModeType|string|null $subjectMode = null,
        public readonly ?array $tags = null
    ) {
        $this->subjectMode = $subjectMode === null || $subjectMode instanceof webIdentityTokenSubjectModeType ? $subjectMode : webIdentityTokenSubjectModeType::fromValue($subjectMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getWebIdentityTokenRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AUDIENCE = $m[0];
        self::$SCHEMA_SIGNING_ALGORITHM = $m[1];
        self::$SCHEMA_DURATION_SECONDS = $m[2];
        self::$SCHEMA_SCOPE = $m[3];
        self::$SCHEMA_SUBJECT_MODE = $m[4];
        self::$SCHEMA_TAGS = $m[5];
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
        if (isset($this->audience)) {
            $serializer->serializeList(self::$SCHEMA_AUDIENCE, $this->audience, 0);
        }
        if (isset($this->signingAlgorithm)) {
            $serializer->serializeString(self::$SCHEMA_SIGNING_ALGORITHM, $this->signingAlgorithm, 1);
        }
        if (isset($this->durationSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_DURATION_SECONDS, $this->durationSeconds, 2);
        }
        if (isset($this->scope)) {
            $serializer->serializeString(self::$SCHEMA_SCOPE, $this->scope, 3);
        }
        if (isset($this->subjectMode)) {
            $serializer->serializeString(self::$SCHEMA_SUBJECT_MODE, $this->subjectMode->value, 4);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->audience,
            1 => $this->signingAlgorithm,
            2 => $this->durationSeconds,
            3 => $this->scope,
            4 => $this->subjectMode,
            5 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->audience,
            $this->signingAlgorithm,
            $this->durationSeconds,
            $this->scope,
            $this->subjectMode,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
