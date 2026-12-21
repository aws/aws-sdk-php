<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Input;

use Aws\Services\Sts\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class IssueWorkloadIdentityContextRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#IssueWorkloadIdentityContextRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ATTESTATION_DOCUMENT;
    private static Schema $SCHEMA_WORKLOAD_IDENTITY_TEMPLATE_ARN;
    private static Schema $SCHEMA_TARGET_ROLE_ARN;
    private static Schema $SCHEMA_DURATION_SECONDS;
    private static Schema $SCHEMA_SESSION_DURATION_SECONDS;

    /**
     * @param ?string $attestationDocument The facts that the calling service attests about the workload, as a JSON object.
     *        The keys and value types that the document can contain are set for each calling service. The document must be
     * a
     *        single JSON object of up to 2,048 characters, with at least one key. Each value is a non-empty string of
     * printable
     *        characters. Amazon Web Services STS records the attestation document in the CloudTrail event for the request,
     * so
     *        don't put secrets in it. If the document isn't valid, the request fails with
     * InvalidAttestationDocumentException.
     * @param ?string $workloadIdentityTemplateArn The Amazon Resource Name (ARN) of the workload identity template that
     *        Amazon Web Services STS uses to build the identity of the workload from the attested values. The ARN of a
     * template
     *        that an organization owns contains the organization ID in place of the account ID. If you don't specify a
     * template,
     *        the request fails with a validation error.
     * @param ?string $targetRoleArn The Amazon Resource Name (ARN) of the role that the calling service assumes with the
     *        context. The role must be in the account that owns the template. For a template that an organization owns, the
     * role
     *        must be in the source account. If the role doesn't exist or is in another account, the request fails with
     *        AccessDenied. If you don't specify a role, the response contains only the Subject and the ProviderArn, with no
     *        context assertion to pass to AssumeRole.
     * @param ?int $durationSeconds The time, in seconds, during which the calling service can pass the context to
     *        AssumeRole. The value can range from 60 seconds (1 minute) to 300 seconds (5 minutes). If you don't specify a
     * value,
     *        the value is 60 seconds.
     * @param ?int $sessionDurationSeconds The longest time, in seconds, that a role session from this context can last,
     *        counted from when Amazon Web Services STS issues the context. The value can range from 900 seconds (15
     * minutes) to
     *        43,200 seconds (12 hours). The role session that AssumeRole returns ends at the earlier of this time and the
     * session
     *        duration that the AssumeRole request sets. If you don't specify a value, the context doesn't limit the session
     *        duration.
     */
    public function __construct(
        public readonly ?string $attestationDocument = null,
        public readonly ?string $workloadIdentityTemplateArn = null,
        public readonly ?string $targetRoleArn = null,
        public readonly ?int $durationSeconds = null,
        public readonly ?int $sessionDurationSeconds = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::issueWorkloadIdentityContextRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ATTESTATION_DOCUMENT = $m[0];
        self::$SCHEMA_WORKLOAD_IDENTITY_TEMPLATE_ARN = $m[1];
        self::$SCHEMA_TARGET_ROLE_ARN = $m[2];
        self::$SCHEMA_DURATION_SECONDS = $m[3];
        self::$SCHEMA_SESSION_DURATION_SECONDS = $m[4];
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
        if (isset($this->attestationDocument)) {
            $serializer->serializeString(self::$SCHEMA_ATTESTATION_DOCUMENT, $this->attestationDocument, 0);
        }
        if (isset($this->workloadIdentityTemplateArn)) {
            $serializer->serializeString(self::$SCHEMA_WORKLOAD_IDENTITY_TEMPLATE_ARN, $this->workloadIdentityTemplateArn, 1);
        }
        if (isset($this->targetRoleArn)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_ROLE_ARN, $this->targetRoleArn, 2);
        }
        if (isset($this->durationSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_DURATION_SECONDS, $this->durationSeconds, 3);
        }
        if (isset($this->sessionDurationSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_DURATION_SECONDS, $this->sessionDurationSeconds, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->attestationDocument,
            1 => $this->workloadIdentityTemplateArn,
            2 => $this->targetRoleArn,
            3 => $this->durationSeconds,
            4 => $this->sessionDurationSeconds,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->attestationDocument,
            $this->workloadIdentityTemplateArn,
            $this->targetRoleArn,
            $this->durationSeconds,
            $this->sessionDurationSeconds
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
