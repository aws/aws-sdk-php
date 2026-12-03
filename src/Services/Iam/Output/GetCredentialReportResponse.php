<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Output;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\ReportFormatType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the response to a successful GetCredentialReport request.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetCredentialReportResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GetCredentialReportResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONTENT;
    private static Schema $SCHEMA_REPORT_FORMAT;
    private static Schema $SCHEMA_GENERATED_TIME;

    public readonly ?ReportFormatType $reportFormat;

    /**
     * @param ?string $content Contains the credential report. The report is Base64-encoded.
     * @param ?ReportFormatType $reportFormat The format (MIME type) of the credential report.
     * @param ?float $generatedTime The date and time when the credential report was created, in ISO 8601 date-time format.
     */
    public function __construct(
        public readonly ?string $content = null,
        ReportFormatType|string|null $reportFormat = null,
        public readonly ?float $generatedTime = null
    ) {
        $this->reportFormat = $reportFormat === null || $reportFormat instanceof ReportFormatType ? $reportFormat : ReportFormatType::fromValue($reportFormat);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getCredentialReportResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONTENT = $m[0];
        self::$SCHEMA_REPORT_FORMAT = $m[1];
        self::$SCHEMA_GENERATED_TIME = $m[2];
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
        if (isset($this->content)) {
            $serializer->serializeBlob(self::$SCHEMA_CONTENT, $this->content, 0);
        }
        if (isset($this->reportFormat)) {
            $serializer->serializeString(self::$SCHEMA_REPORT_FORMAT, $this->reportFormat->value, 1);
        }
        if (isset($this->generatedTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_GENERATED_TIME, $this->generatedTime, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->content,
            1 => $this->reportFormat,
            2 => $this->generatedTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->content,
            $this->reportFormat,
            $this->generatedTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
