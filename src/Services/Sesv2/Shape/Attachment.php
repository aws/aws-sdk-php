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
 * Contains metadata and attachment raw content.
 */
final class Attachment implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#Attachment';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RAW_CONTENT;
    private static Schema $SCHEMA_FILE_NAME;
    private static Schema $SCHEMA_CONTENT_DISPOSITION;
    private static Schema $SCHEMA_CONTENT_DESCRIPTION;
    private static Schema $SCHEMA_CONTENT_ID;
    private static Schema $SCHEMA_CONTENT_TRANSFER_ENCODING;
    private static Schema $SCHEMA_CONTENT_TYPE;

    public readonly ?AttachmentContentDisposition $contentDisposition;
    public readonly ?AttachmentContentTransferEncoding $contentTransferEncoding;

    /**
     * @param ?string $rawContent The raw data of the attachment. It needs to be base64-encoded if you are accessing Amazon
     *        SES directly through the HTTPS interface. If you are accessing Amazon SES using an Amazon Web Services SDK,
     * the SDK
     *        takes care of the base 64-encoding for you.
     * @param ?string $fileName The file name for the attachment as it will appear in the email. Amazon SES restricts
     *        certain file extensions. To ensure attachments are accepted, check the Unsupported attachment types in the
     * Amazon SES
     *        Developer Guide.
     * @param ?AttachmentContentDisposition $contentDisposition A standard descriptor indicating how the attachment should
     *        be rendered in the email. Supported values: ATTACHMENT or INLINE.
     * @param ?string $contentDescription A brief description of the attachment content.
     * @param ?string $contentId Unique identifier for the attachment, used for referencing attachments with INLINE
     *        disposition in HTML content.
     * @param ?AttachmentContentTransferEncoding $contentTransferEncoding Specifies how the attachment is encoded. Supported
     *        values: BASE64, QUOTED_PRINTABLE, SEVEN_BIT.
     * @param ?string $contentType The MIME type of the attachment. Example: application/pdf, image/jpeg
     */
    public function __construct(
        public readonly ?string $rawContent = null,
        public readonly ?string $fileName = null,
        AttachmentContentDisposition|string|null $contentDisposition = null,
        public readonly ?string $contentDescription = null,
        public readonly ?string $contentId = null,
        AttachmentContentTransferEncoding|string|null $contentTransferEncoding = null,
        public readonly ?string $contentType = null
    ) {
        $this->contentDisposition = $contentDisposition === null || $contentDisposition instanceof AttachmentContentDisposition ? $contentDisposition : AttachmentContentDisposition::fromValue($contentDisposition);
        $this->contentTransferEncoding = $contentTransferEncoding === null || $contentTransferEncoding instanceof AttachmentContentTransferEncoding ? $contentTransferEncoding : AttachmentContentTransferEncoding::fromValue($contentTransferEncoding);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::attachment();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RAW_CONTENT = $m[0];
        self::$SCHEMA_FILE_NAME = $m[1];
        self::$SCHEMA_CONTENT_DISPOSITION = $m[2];
        self::$SCHEMA_CONTENT_DESCRIPTION = $m[3];
        self::$SCHEMA_CONTENT_ID = $m[4];
        self::$SCHEMA_CONTENT_TRANSFER_ENCODING = $m[5];
        self::$SCHEMA_CONTENT_TYPE = $m[6];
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
        if (isset($this->rawContent)) {
            $serializer->serializeBlob(self::$SCHEMA_RAW_CONTENT, $this->rawContent, 0);
        }
        if (isset($this->fileName)) {
            $serializer->serializeString(self::$SCHEMA_FILE_NAME, $this->fileName, 1);
        }
        if (isset($this->contentDisposition)) {
            $serializer->serializeString(self::$SCHEMA_CONTENT_DISPOSITION, $this->contentDisposition->value, 2);
        }
        if (isset($this->contentDescription)) {
            $serializer->serializeString(self::$SCHEMA_CONTENT_DESCRIPTION, $this->contentDescription, 3);
        }
        if (isset($this->contentId)) {
            $serializer->serializeString(self::$SCHEMA_CONTENT_ID, $this->contentId, 4);
        }
        if (isset($this->contentTransferEncoding)) {
            $serializer->serializeString(self::$SCHEMA_CONTENT_TRANSFER_ENCODING, $this->contentTransferEncoding->value, 5);
        }
        if (isset($this->contentType)) {
            $serializer->serializeString(self::$SCHEMA_CONTENT_TYPE, $this->contentType, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->rawContent,
            1 => $this->fileName,
            2 => $this->contentDisposition,
            3 => $this->contentDescription,
            4 => $this->contentId,
            5 => $this->contentTransferEncoding,
            6 => $this->contentType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->rawContent,
            $this->fileName,
            $this->contentDisposition,
            $this->contentDescription,
            $this->contentId,
            $this->contentTransferEncoding,
            $this->contentType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
