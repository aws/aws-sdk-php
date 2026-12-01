<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\EmailContent;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A request to perform a predictive inbox placement test. Predictive inbox placement tests can help you predict how
 * your messages will be handled by various email providers around the world. When you perform a predictive inbox
 * placement test, you provide a sample message that contains the content that you plan to send to your customers. We
 * send that message to special email addresses spread across several major email providers around the world. The test
 * takes about 24 hours to complete. When the test is complete, you can use the GetDeliverabilityTestReport operation to
 * view the results of the test.
 */
final class CreateDeliverabilityTestReportRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#CreateDeliverabilityTestReportRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FROM_EMAIL_ADDRESS;
    private static Schema $SCHEMA_CONTENT;
    private static Schema $SCHEMA_REPORT_NAME;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $fromEmailAddress The email address that the predictive inbox placement test email was sent from.
     * @param ?EmailContent $content The HTML body of the message that you sent when you performed the predictive inbox
     *        placement test.
     * @param ?string $reportName A unique name that helps you to identify the predictive inbox placement test when you
     *        retrieve the results.
     * @param list<\Aws\Services\Sesv2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $fromEmailAddress = null,
        public readonly ?EmailContent $content = null,
        public readonly ?string $reportName = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createDeliverabilityTestReportRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FROM_EMAIL_ADDRESS = $m[0];
        self::$SCHEMA_CONTENT = $m[1];
        self::$SCHEMA_REPORT_NAME = $m[2];
        self::$SCHEMA_TAGS = $m[3];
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
        if (isset($this->fromEmailAddress)) {
            $serializer->serializeString(self::$SCHEMA_FROM_EMAIL_ADDRESS, $this->fromEmailAddress, 0);
        }
        if (isset($this->content)) {
            $serializer->serializeStruct(self::$SCHEMA_CONTENT, $this->content, 1);
        }
        if (isset($this->reportName)) {
            $serializer->serializeString(self::$SCHEMA_REPORT_NAME, $this->reportName, 2);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->fromEmailAddress,
            1 => $this->content,
            2 => $this->reportName,
            3 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->fromEmailAddress,
            $this->content,
            $this->reportName,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
