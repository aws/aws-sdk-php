<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Output;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\ErrorDetails;
use Aws\Services\Iam\Shape\jobStatusType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetOrganizationsAccessReportResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GetOrganizationsAccessReportResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_JOB_STATUS;
    private static Schema $SCHEMA_JOB_CREATION_DATE;
    private static Schema $SCHEMA_IS_TRUNCATED;
    private static Schema $SCHEMA_JOB_COMPLETION_DATE;
    private static Schema $SCHEMA_NUMBER_OF_SERVICES_ACCESSIBLE;
    private static Schema $SCHEMA_NUMBER_OF_SERVICES_NOT_ACCESSED;
    private static Schema $SCHEMA_ACCESS_DETAILS;
    private static Schema $SCHEMA_MARKER;
    private static Schema $SCHEMA_ERROR_DETAILS;

    public readonly ?jobStatusType $jobStatus;
    public readonly bool $isTruncated;

    /**
     * @param ?jobStatusType $jobStatus The status of the job.
     * @param ?float $jobCreationDate The date and time, in ISO 8601 date-time format, when the report job was created.
     * @param ?bool $isTruncated A flag that indicates whether there are more items to return. If your results were
     *        truncated, you can make a subsequent pagination request using the Marker request parameter to retrieve more
     * items.
     *        Note that IAM might return fewer than the MaxItems number of results even when there are more results
     * available. We
     *        recommend that you check IsTruncated after every call to ensure that you receive all your results.
     * @param ?float $jobCompletionDate The date and time, in ISO 8601 date-time format, when the generated report job was
     *        completed or failed. This field is null if the job is still in progress, as indicated by a job status value of
     *        IN_PROGRESS.
     * @param ?int $numberOfServicesAccessible The number of services that the applicable SCPs allow account principals to
     *        access.
     * @param ?int $numberOfServicesNotAccessed The number of services that account principals are allowed but did not
     *        attempt to access.
     * @param list<\Aws\Services\Iam\Shape\AccessDetail>|null $accessDetails
     * @param ?string $marker When IsTruncated is true, this element is present and contains the value to use for the Marker
     *        parameter in a subsequent pagination request.
     */
    public function __construct(
        jobStatusType|string|null $jobStatus = null,
        public readonly ?float $jobCreationDate = null,
        ?bool $isTruncated = null,
        public readonly ?float $jobCompletionDate = null,
        public readonly ?int $numberOfServicesAccessible = null,
        public readonly ?int $numberOfServicesNotAccessed = null,
        public readonly ?array $accessDetails = null,
        public readonly ?string $marker = null,
        public readonly ?ErrorDetails $errorDetails = null
    ) {
        $this->jobStatus = $jobStatus === null || $jobStatus instanceof jobStatusType ? $jobStatus : jobStatusType::fromValue($jobStatus);
        $this->isTruncated = $isTruncated ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getOrganizationsAccessReportResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_JOB_STATUS = $m[0];
        self::$SCHEMA_JOB_CREATION_DATE = $m[1];
        self::$SCHEMA_IS_TRUNCATED = $m[2];
        self::$SCHEMA_JOB_COMPLETION_DATE = $m[3];
        self::$SCHEMA_NUMBER_OF_SERVICES_ACCESSIBLE = $m[4];
        self::$SCHEMA_NUMBER_OF_SERVICES_NOT_ACCESSED = $m[5];
        self::$SCHEMA_ACCESS_DETAILS = $m[6];
        self::$SCHEMA_MARKER = $m[7];
        self::$SCHEMA_ERROR_DETAILS = $m[8];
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
        if (isset($this->jobStatus)) {
            $serializer->serializeString(self::$SCHEMA_JOB_STATUS, $this->jobStatus->value, 0);
        }
        if (isset($this->jobCreationDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_JOB_CREATION_DATE, $this->jobCreationDate, 1);
        }
        $serializer->serializeBoolean(self::$SCHEMA_IS_TRUNCATED, $this->isTruncated, 2);
        if (isset($this->jobCompletionDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_JOB_COMPLETION_DATE, $this->jobCompletionDate, 3);
        }
        if (isset($this->numberOfServicesAccessible)) {
            $serializer->serializeInteger(self::$SCHEMA_NUMBER_OF_SERVICES_ACCESSIBLE, $this->numberOfServicesAccessible, 4);
        }
        if (isset($this->numberOfServicesNotAccessed)) {
            $serializer->serializeInteger(self::$SCHEMA_NUMBER_OF_SERVICES_NOT_ACCESSED, $this->numberOfServicesNotAccessed, 5);
        }
        if (isset($this->accessDetails)) {
            $serializer->serializeList(self::$SCHEMA_ACCESS_DETAILS, $this->accessDetails, 6);
        }
        if (isset($this->marker)) {
            $serializer->serializeString(self::$SCHEMA_MARKER, $this->marker, 7);
        }
        if (isset($this->errorDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_ERROR_DETAILS, $this->errorDetails, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->jobStatus,
            1 => $this->jobCreationDate,
            2 => $this->isTruncated,
            3 => $this->jobCompletionDate,
            4 => $this->numberOfServicesAccessible,
            5 => $this->numberOfServicesNotAccessed,
            6 => $this->accessDetails,
            7 => $this->marker,
            8 => $this->errorDetails,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->jobStatus,
            $this->jobCreationDate,
            $this->isTruncated,
            $this->jobCompletionDate,
            $this->numberOfServicesAccessible,
            $this->numberOfServicesNotAccessed,
            $this->accessDetails,
            $this->marker,
            $this->errorDetails
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
