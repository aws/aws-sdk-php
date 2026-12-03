<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs;

use Aws\Services\Sqs\Exception\BatchEntryIdsNotDistinctException;
use Aws\Services\Sqs\Exception\BatchRequestTooLongException;
use Aws\Services\Sqs\Exception\EmptyBatchRequestException;
use Aws\Services\Sqs\Exception\InvalidAddressException;
use Aws\Services\Sqs\Exception\InvalidAttributeNameException;
use Aws\Services\Sqs\Exception\InvalidAttributeValueException;
use Aws\Services\Sqs\Exception\InvalidBatchEntryIdException;
use Aws\Services\Sqs\Exception\InvalidIdFormatException;
use Aws\Services\Sqs\Exception\InvalidMessageContentsException;
use Aws\Services\Sqs\Exception\InvalidSecurityException;
use Aws\Services\Sqs\Exception\KmsAccessDeniedException;
use Aws\Services\Sqs\Exception\KmsDisabledException;
use Aws\Services\Sqs\Exception\KmsInvalidKeyUsageException;
use Aws\Services\Sqs\Exception\KmsInvalidStateException;
use Aws\Services\Sqs\Exception\KmsNotFoundException;
use Aws\Services\Sqs\Exception\KmsOptInRequiredException;
use Aws\Services\Sqs\Exception\KmsThrottledException;
use Aws\Services\Sqs\Exception\MessageNotInflightException;
use Aws\Services\Sqs\Exception\OverLimitException;
use Aws\Services\Sqs\Exception\PurgeQueueInProgressException;
use Aws\Services\Sqs\Exception\QueueDeletedRecentlyException;
use Aws\Services\Sqs\Exception\QueueDoesNotExistException;
use Aws\Services\Sqs\Exception\QueueNameExistsException;
use Aws\Services\Sqs\Exception\ReceiptHandleIsInvalidException;
use Aws\Services\Sqs\Exception\RequestThrottledException;
use Aws\Services\Sqs\Exception\ResourceNotFoundException;
use Aws\Services\Sqs\Exception\TooManyEntriesInBatchRequestException;
use Aws\Services\Sqs\Exception\UnsupportedOperationException;
use Aws\Services\Sqs\Input\AddPermissionRequest;
use Aws\Services\Sqs\Input\CancelMessageMoveTaskRequest;
use Aws\Services\Sqs\Input\ChangeMessageVisibilityBatchRequest;
use Aws\Services\Sqs\Input\ChangeMessageVisibilityRequest;
use Aws\Services\Sqs\Input\CreateQueueRequest;
use Aws\Services\Sqs\Input\DeleteMessageBatchRequest;
use Aws\Services\Sqs\Input\DeleteMessageRequest;
use Aws\Services\Sqs\Input\DeleteQueueRequest;
use Aws\Services\Sqs\Input\GetQueueAttributesRequest;
use Aws\Services\Sqs\Input\GetQueueUrlRequest;
use Aws\Services\Sqs\Input\ListDeadLetterSourceQueuesRequest;
use Aws\Services\Sqs\Input\ListMessageMoveTasksRequest;
use Aws\Services\Sqs\Input\ListQueueTagsRequest;
use Aws\Services\Sqs\Input\ListQueuesRequest;
use Aws\Services\Sqs\Input\PurgeQueueRequest;
use Aws\Services\Sqs\Input\ReceiveMessageRequest;
use Aws\Services\Sqs\Input\RemovePermissionRequest;
use Aws\Services\Sqs\Input\SendMessageBatchRequest;
use Aws\Services\Sqs\Input\SendMessageRequest;
use Aws\Services\Sqs\Input\SetQueueAttributesRequest;
use Aws\Services\Sqs\Input\StartMessageMoveTaskRequest;
use Aws\Services\Sqs\Input\TagQueueRequest;
use Aws\Services\Sqs\Input\UntagQueueRequest;
use Aws\Services\Sqs\Output\CancelMessageMoveTaskResult;
use Aws\Services\Sqs\Output\ChangeMessageVisibilityBatchResult;
use Aws\Services\Sqs\Output\CreateQueueResult;
use Aws\Services\Sqs\Output\DeleteMessageBatchResult;
use Aws\Services\Sqs\Output\GetQueueAttributesResult;
use Aws\Services\Sqs\Output\GetQueueUrlResult;
use Aws\Services\Sqs\Output\ListDeadLetterSourceQueuesResult;
use Aws\Services\Sqs\Output\ListMessageMoveTasksResult;
use Aws\Services\Sqs\Output\ListQueueTagsResult;
use Aws\Services\Sqs\Output\ListQueuesResult;
use Aws\Services\Sqs\Output\ReceiveMessageResult;
use Aws\Services\Sqs\Output\SendMessageBatchResult;
use Aws\Services\Sqs\Output\SendMessageResult;
use Aws\Services\Sqs\Output\StartMessageMoveTaskResult;
use Aws\Services\Sqs\Shape\BatchResultErrorEntry;
use Aws\Services\Sqs\Shape\ChangeMessageVisibilityBatchRequestEntry;
use Aws\Services\Sqs\Shape\ChangeMessageVisibilityBatchResultEntry;
use Aws\Services\Sqs\Shape\DeleteMessageBatchRequestEntry;
use Aws\Services\Sqs\Shape\DeleteMessageBatchResultEntry;
use Aws\Services\Sqs\Shape\ListMessageMoveTasksResultEntry;
use Aws\Services\Sqs\Shape\Message;
use Aws\Services\Sqs\Shape\MessageAttributeValue;
use Aws\Services\Sqs\Shape\MessageSystemAttributeName;
use Aws\Services\Sqs\Shape\MessageSystemAttributeNameForSends;
use Aws\Services\Sqs\Shape\MessageSystemAttributeValue;
use Aws\Services\Sqs\Shape\QueueAttributeName;
use Aws\Services\Sqs\Shape\SendMessageBatchRequestEntry;
use Aws\Services\Sqs\Shape\SendMessageBatchResultEntry;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Shape\ShapeType;

/**
 * Centralized schema registry for all shapes in this service.
 *
 * Stores Schema objects as lazy public static properties.
 * Each structure has a dedicated member initializer.
 */
final class Schemas
{
    public static Schema $AddPermissionRequest;
    public static Schema $BatchEntryIdsNotDistinctException;
    public static Schema $BatchRequestTooLongException;
    public static Schema $BatchResultErrorEntry;
    public static Schema $CancelMessageMoveTaskRequest;
    public static Schema $CancelMessageMoveTaskResult;
    public static Schema $ChangeMessageVisibilityBatchRequest;
    public static Schema $ChangeMessageVisibilityBatchRequestEntry;
    public static Schema $ChangeMessageVisibilityBatchResult;
    public static Schema $ChangeMessageVisibilityBatchResultEntry;
    public static Schema $ChangeMessageVisibilityRequest;
    public static Schema $CreateQueueRequest;
    public static Schema $CreateQueueResult;
    public static Schema $DeleteMessageBatchRequest;
    public static Schema $DeleteMessageBatchRequestEntry;
    public static Schema $DeleteMessageBatchResult;
    public static Schema $DeleteMessageBatchResultEntry;
    public static Schema $DeleteMessageRequest;
    public static Schema $DeleteQueueRequest;
    public static Schema $EmptyBatchRequestException;
    public static Schema $GetQueueAttributesRequest;
    public static Schema $GetQueueAttributesResult;
    public static Schema $GetQueueUrlRequest;
    public static Schema $GetQueueUrlResult;
    public static Schema $InvalidAddressException;
    public static Schema $InvalidAttributeNameException;
    public static Schema $InvalidAttributeValueException;
    public static Schema $InvalidBatchEntryIdException;
    public static Schema $InvalidIdFormatException;
    public static Schema $InvalidMessageContentsException;
    public static Schema $InvalidSecurityException;
    public static Schema $KmsAccessDeniedException;
    public static Schema $KmsDisabledException;
    public static Schema $KmsInvalidKeyUsageException;
    public static Schema $KmsInvalidStateException;
    public static Schema $KmsNotFoundException;
    public static Schema $KmsOptInRequiredException;
    public static Schema $KmsThrottledException;
    public static Schema $ListDeadLetterSourceQueuesRequest;
    public static Schema $ListDeadLetterSourceQueuesResult;
    public static Schema $ListMessageMoveTasksRequest;
    public static Schema $ListMessageMoveTasksResult;
    public static Schema $ListMessageMoveTasksResultEntry;
    public static Schema $ListQueueTagsRequest;
    public static Schema $ListQueueTagsResult;
    public static Schema $ListQueuesRequest;
    public static Schema $ListQueuesResult;
    public static Schema $Message;
    public static Schema $MessageAttributeValue;
    public static Schema $MessageNotInflightException;
    public static Schema $MessageSystemAttributeValue;
    public static Schema $OverLimitException;
    public static Schema $PurgeQueueInProgressException;
    public static Schema $PurgeQueueRequest;
    public static Schema $QueueDeletedRecentlyException;
    public static Schema $QueueDoesNotExistException;
    public static Schema $QueueNameExistsException;
    public static Schema $ReceiptHandleIsInvalidException;
    public static Schema $ReceiveMessageRequest;
    public static Schema $ReceiveMessageResult;
    public static Schema $RemovePermissionRequest;
    public static Schema $RequestThrottledException;
    public static Schema $ResourceNotFoundException;
    public static Schema $SendMessageBatchRequest;
    public static Schema $SendMessageBatchRequestEntry;
    public static Schema $SendMessageBatchResult;
    public static Schema $SendMessageBatchResultEntry;
    public static Schema $SendMessageRequest;
    public static Schema $SendMessageResult;
    public static Schema $SetQueueAttributesRequest;
    public static Schema $StartMessageMoveTaskRequest;
    public static Schema $StartMessageMoveTaskResult;
    public static Schema $TagQueueRequest;
    public static Schema $TooManyEntriesInBatchRequestException;
    public static Schema $UnsupportedOperationException;
    public static Schema $UntagQueueRequest;
    public static Schema $MessageSystemAttributeName;
    public static Schema $MessageSystemAttributeNameForSends;
    public static Schema $QueueAttributeName;

    public static function addPermissionRequest(): Schema
    {
        if (isset(self::$AddPermissionRequest)) {
            return self::$AddPermissionRequest;
        }

        return self::$AddPermissionRequest = new Schema(
            id: 'com.amazonaws.sqs#AddPermissionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#AddPermissionRequest$QueueUrl', type: ShapeType::String_, memberName: 'QueueUrl', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#AddPermissionRequest$Label', type: ShapeType::String_, memberName: 'Label', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#AddPermissionRequest$AWSAccountIds', type: ShapeType::List_, memberName: 'AWSAccountIds', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sqs#AWSAccountIdList$member'] ??= new Schema(id: 'com.amazonaws.sqs#AWSAccountIdList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [0 => 'AWSAccountId', 3 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sqs#AddPermissionRequest$Actions', type: ShapeType::List_, memberName: 'Actions', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.sqs#ActionNameList$member'] ??= new Schema(id: 'com.amazonaws.sqs#ActionNameList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [0 => 'ActionName', 3 => true, 14 => true])
            ],
            targetClass: AddPermissionRequest::class
        );
    }

    public static function batchEntryIdsNotDistinctException(): Schema
    {
        if (isset(self::$BatchEntryIdsNotDistinctException)) {
            return self::$BatchEntryIdsNotDistinctException;
        }

        return self::$BatchEntryIdsNotDistinctException = new Schema(
            id: 'com.amazonaws.sqs#BatchEntryIdsNotDistinct',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#BatchEntryIdsNotDistinct$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: BatchEntryIdsNotDistinctException::class
        );
    }

    public static function batchRequestTooLongException(): Schema
    {
        if (isset(self::$BatchRequestTooLongException)) {
            return self::$BatchRequestTooLongException;
        }

        return self::$BatchRequestTooLongException = new Schema(
            id: 'com.amazonaws.sqs#BatchRequestTooLong',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#BatchRequestTooLong$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: BatchRequestTooLongException::class
        );
    }

    public static function batchResultErrorEntry(): Schema
    {
        if (isset(self::$BatchResultErrorEntry)) {
            return self::$BatchResultErrorEntry;
        }

        return self::$BatchResultErrorEntry = new Schema(
            id: 'com.amazonaws.sqs#BatchResultErrorEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#BatchResultErrorEntry$Id', type: ShapeType::String_, memberName: 'Id', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#BatchResultErrorEntry$SenderFault', type: ShapeType::Boolean, memberName: 'SenderFault', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#BatchResultErrorEntry$Code', type: ShapeType::String_, memberName: 'Code', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#BatchResultErrorEntry$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 3)
            ],
            targetClass: BatchResultErrorEntry::class
        );
    }

    public static function cancelMessageMoveTaskRequest(): Schema
    {
        if (isset(self::$CancelMessageMoveTaskRequest)) {
            return self::$CancelMessageMoveTaskRequest;
        }

        return self::$CancelMessageMoveTaskRequest = new Schema(
            id: 'com.amazonaws.sqs#CancelMessageMoveTaskRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#CancelMessageMoveTaskRequest$TaskHandle', type: ShapeType::String_, memberName: 'TaskHandle', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: CancelMessageMoveTaskRequest::class
        );
    }

    public static function cancelMessageMoveTaskResult(): Schema
    {
        if (isset(self::$CancelMessageMoveTaskResult)) {
            return self::$CancelMessageMoveTaskResult;
        }

        return self::$CancelMessageMoveTaskResult = new Schema(
            id: 'com.amazonaws.sqs#CancelMessageMoveTaskResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#CancelMessageMoveTaskResult$ApproximateNumberOfMessagesMoved', type: ShapeType::Long, memberName: 'ApproximateNumberOfMessagesMoved', memberIndex: 0)
            ],
            targetClass: CancelMessageMoveTaskResult::class
        );
    }

    public static function changeMessageVisibilityBatchRequest(): Schema
    {
        if (isset(self::$ChangeMessageVisibilityBatchRequest)) {
            return self::$ChangeMessageVisibilityBatchRequest;
        }

        return self::$ChangeMessageVisibilityBatchRequest = new Schema(
            id: 'com.amazonaws.sqs#ChangeMessageVisibilityBatchRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#ChangeMessageVisibilityBatchRequest$QueueUrl', type: ShapeType::String_, memberName: 'QueueUrl', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#ChangeMessageVisibilityBatchRequest$Entries', type: ShapeType::List_, memberName: 'Entries', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sqs#ChangeMessageVisibilityBatchRequestEntryList$member'] ??= new Schema(id: 'com.amazonaws.sqs#ChangeMessageVisibilityBatchRequestEntryList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::changeMessageVisibilityBatchRequestEntry()->getMembers(), targetClass: ChangeMessageVisibilityBatchRequestEntry::class), traits: [0 => 'ChangeMessageVisibilityBatchRequestEntry', 3 => true, 14 => true])
            ],
            targetClass: ChangeMessageVisibilityBatchRequest::class
        );
    }

    public static function changeMessageVisibilityBatchRequestEntry(): Schema
    {
        if (isset(self::$ChangeMessageVisibilityBatchRequestEntry)) {
            return self::$ChangeMessageVisibilityBatchRequestEntry;
        }

        return self::$ChangeMessageVisibilityBatchRequestEntry = new Schema(
            id: 'com.amazonaws.sqs#ChangeMessageVisibilityBatchRequestEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#ChangeMessageVisibilityBatchRequestEntry$Id', type: ShapeType::String_, memberName: 'Id', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#ChangeMessageVisibilityBatchRequestEntry$ReceiptHandle', type: ShapeType::String_, memberName: 'ReceiptHandle', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#ChangeMessageVisibilityBatchRequestEntry$VisibilityTimeout', type: ShapeType::Integer, memberName: 'VisibilityTimeout', memberIndex: 2)
            ],
            targetClass: ChangeMessageVisibilityBatchRequestEntry::class
        );
    }

    public static function changeMessageVisibilityBatchResult(): Schema
    {
        if (isset(self::$ChangeMessageVisibilityBatchResult)) {
            return self::$ChangeMessageVisibilityBatchResult;
        }

        return self::$ChangeMessageVisibilityBatchResult = new Schema(
            id: 'com.amazonaws.sqs#ChangeMessageVisibilityBatchResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#ChangeMessageVisibilityBatchResult$Successful', type: ShapeType::List_, memberName: 'Successful', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sqs#ChangeMessageVisibilityBatchResultEntryList$member'] ??= new Schema(id: 'com.amazonaws.sqs#ChangeMessageVisibilityBatchResultEntryList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::changeMessageVisibilityBatchResultEntry()->getMembers(), targetClass: ChangeMessageVisibilityBatchResultEntry::class), traits: [0 => 'ChangeMessageVisibilityBatchResultEntry', 3 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sqs#ChangeMessageVisibilityBatchResult$Failed', type: ShapeType::List_, memberName: 'Failed', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sqs#BatchResultErrorEntryList$member'] ??= new Schema(id: 'com.amazonaws.sqs#BatchResultErrorEntryList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::batchResultErrorEntry()->getMembers(), targetClass: BatchResultErrorEntry::class), traits: [0 => 'BatchResultErrorEntry', 3 => true, 14 => true])
            ],
            targetClass: ChangeMessageVisibilityBatchResult::class
        );
    }

    public static function changeMessageVisibilityBatchResultEntry(): Schema
    {
        if (isset(self::$ChangeMessageVisibilityBatchResultEntry)) {
            return self::$ChangeMessageVisibilityBatchResultEntry;
        }

        return self::$ChangeMessageVisibilityBatchResultEntry = new Schema(
            id: 'com.amazonaws.sqs#ChangeMessageVisibilityBatchResultEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#ChangeMessageVisibilityBatchResultEntry$Id', type: ShapeType::String_, memberName: 'Id', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: ChangeMessageVisibilityBatchResultEntry::class
        );
    }

    public static function changeMessageVisibilityRequest(): Schema
    {
        if (isset(self::$ChangeMessageVisibilityRequest)) {
            return self::$ChangeMessageVisibilityRequest;
        }

        return self::$ChangeMessageVisibilityRequest = new Schema(
            id: 'com.amazonaws.sqs#ChangeMessageVisibilityRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#ChangeMessageVisibilityRequest$QueueUrl', type: ShapeType::String_, memberName: 'QueueUrl', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#ChangeMessageVisibilityRequest$ReceiptHandle', type: ShapeType::String_, memberName: 'ReceiptHandle', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#ChangeMessageVisibilityRequest$VisibilityTimeout', type: ShapeType::Integer, memberName: 'VisibilityTimeout', memberIndex: 2, traits: [14 => true])
            ],
            targetClass: ChangeMessageVisibilityRequest::class
        );
    }

    public static function createQueueRequest(): Schema
    {
        if (isset(self::$CreateQueueRequest)) {
            return self::$CreateQueueRequest;
        }

        return self::$CreateQueueRequest = new Schema(
            id: 'com.amazonaws.sqs#CreateQueueRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#CreateQueueRequest$QueueName', type: ShapeType::String_, memberName: 'QueueName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#CreateQueueRequest$Attributes', type: ShapeType::Map, memberName: 'Attributes', memberIndex: 1, mapKey: SchemasMembers::$shared['com.amazonaws.sqs#QueueAttributeMap$key'] ??= new Schema(id: 'com.amazonaws.sqs#QueueAttributeMap$key', type: ShapeType::Enum, memberName: 'key', memberIndex: 0, traits: [0 => 'Name']), mapValue: SchemasMembers::$shared['com.amazonaws.sqs#QueueAttributeMap$value'] ??= new Schema(id: 'com.amazonaws.sqs#QueueAttributeMap$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1, traits: [0 => 'Value']), traits: [0 => 'Attribute', 3 => true]),
                new Schema(id: 'com.amazonaws.sqs#CreateQueueRequest$tags', type: ShapeType::Map, memberName: 'tags', memberIndex: 2, mapKey: SchemasMembers::$shared['com.amazonaws.sqs#TagMap$key'] ??= new Schema(id: 'com.amazonaws.sqs#TagMap$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0, traits: [0 => 'Key']), mapValue: SchemasMembers::$shared['com.amazonaws.sqs#TagMap$value'] ??= new Schema(id: 'com.amazonaws.sqs#TagMap$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1, traits: [0 => 'Value']), traits: [0 => 'Tag', 3 => true])
            ],
            targetClass: CreateQueueRequest::class
        );
    }

    public static function createQueueResult(): Schema
    {
        if (isset(self::$CreateQueueResult)) {
            return self::$CreateQueueResult;
        }

        return self::$CreateQueueResult = new Schema(
            id: 'com.amazonaws.sqs#CreateQueueResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#CreateQueueResult$QueueUrl', type: ShapeType::String_, memberName: 'QueueUrl', memberIndex: 0)
            ],
            targetClass: CreateQueueResult::class
        );
    }

    public static function deleteMessageBatchRequest(): Schema
    {
        if (isset(self::$DeleteMessageBatchRequest)) {
            return self::$DeleteMessageBatchRequest;
        }

        return self::$DeleteMessageBatchRequest = new Schema(
            id: 'com.amazonaws.sqs#DeleteMessageBatchRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#DeleteMessageBatchRequest$QueueUrl', type: ShapeType::String_, memberName: 'QueueUrl', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#DeleteMessageBatchRequest$Entries', type: ShapeType::List_, memberName: 'Entries', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sqs#DeleteMessageBatchRequestEntryList$member'] ??= new Schema(id: 'com.amazonaws.sqs#DeleteMessageBatchRequestEntryList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::deleteMessageBatchRequestEntry()->getMembers(), targetClass: DeleteMessageBatchRequestEntry::class), traits: [0 => 'DeleteMessageBatchRequestEntry', 3 => true, 14 => true])
            ],
            targetClass: DeleteMessageBatchRequest::class
        );
    }

    public static function deleteMessageBatchRequestEntry(): Schema
    {
        if (isset(self::$DeleteMessageBatchRequestEntry)) {
            return self::$DeleteMessageBatchRequestEntry;
        }

        return self::$DeleteMessageBatchRequestEntry = new Schema(
            id: 'com.amazonaws.sqs#DeleteMessageBatchRequestEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#DeleteMessageBatchRequestEntry$Id', type: ShapeType::String_, memberName: 'Id', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#DeleteMessageBatchRequestEntry$ReceiptHandle', type: ShapeType::String_, memberName: 'ReceiptHandle', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: DeleteMessageBatchRequestEntry::class
        );
    }

    public static function deleteMessageBatchResult(): Schema
    {
        if (isset(self::$DeleteMessageBatchResult)) {
            return self::$DeleteMessageBatchResult;
        }

        return self::$DeleteMessageBatchResult = new Schema(
            id: 'com.amazonaws.sqs#DeleteMessageBatchResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#DeleteMessageBatchResult$Successful', type: ShapeType::List_, memberName: 'Successful', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sqs#DeleteMessageBatchResultEntryList$member'] ??= new Schema(id: 'com.amazonaws.sqs#DeleteMessageBatchResultEntryList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::deleteMessageBatchResultEntry()->getMembers(), targetClass: DeleteMessageBatchResultEntry::class), traits: [0 => 'DeleteMessageBatchResultEntry', 3 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sqs#DeleteMessageBatchResult$Failed', type: ShapeType::List_, memberName: 'Failed', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sqs#BatchResultErrorEntryList$member'] ??= new Schema(id: 'com.amazonaws.sqs#BatchResultErrorEntryList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::batchResultErrorEntry()->getMembers(), targetClass: BatchResultErrorEntry::class), traits: [0 => 'BatchResultErrorEntry', 3 => true, 14 => true])
            ],
            targetClass: DeleteMessageBatchResult::class
        );
    }

    public static function deleteMessageBatchResultEntry(): Schema
    {
        if (isset(self::$DeleteMessageBatchResultEntry)) {
            return self::$DeleteMessageBatchResultEntry;
        }

        return self::$DeleteMessageBatchResultEntry = new Schema(
            id: 'com.amazonaws.sqs#DeleteMessageBatchResultEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#DeleteMessageBatchResultEntry$Id', type: ShapeType::String_, memberName: 'Id', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteMessageBatchResultEntry::class
        );
    }

    public static function deleteMessageRequest(): Schema
    {
        if (isset(self::$DeleteMessageRequest)) {
            return self::$DeleteMessageRequest;
        }

        return self::$DeleteMessageRequest = new Schema(
            id: 'com.amazonaws.sqs#DeleteMessageRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#DeleteMessageRequest$QueueUrl', type: ShapeType::String_, memberName: 'QueueUrl', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#DeleteMessageRequest$ReceiptHandle', type: ShapeType::String_, memberName: 'ReceiptHandle', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: DeleteMessageRequest::class
        );
    }

    public static function deleteQueueRequest(): Schema
    {
        if (isset(self::$DeleteQueueRequest)) {
            return self::$DeleteQueueRequest;
        }

        return self::$DeleteQueueRequest = new Schema(
            id: 'com.amazonaws.sqs#DeleteQueueRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#DeleteQueueRequest$QueueUrl', type: ShapeType::String_, memberName: 'QueueUrl', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteQueueRequest::class
        );
    }

    public static function emptyBatchRequestException(): Schema
    {
        if (isset(self::$EmptyBatchRequestException)) {
            return self::$EmptyBatchRequestException;
        }

        return self::$EmptyBatchRequestException = new Schema(
            id: 'com.amazonaws.sqs#EmptyBatchRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#EmptyBatchRequest$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: EmptyBatchRequestException::class
        );
    }

    public static function getQueueAttributesRequest(): Schema
    {
        if (isset(self::$GetQueueAttributesRequest)) {
            return self::$GetQueueAttributesRequest;
        }

        return self::$GetQueueAttributesRequest = new Schema(
            id: 'com.amazonaws.sqs#GetQueueAttributesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#GetQueueAttributesRequest$QueueUrl', type: ShapeType::String_, memberName: 'QueueUrl', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#GetQueueAttributesRequest$AttributeNames', type: ShapeType::List_, memberName: 'AttributeNames', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sqs#AttributeNameList$member'] ??= new Schema(id: 'com.amazonaws.sqs#AttributeNameList$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: QueueAttributeName::class), traits: [0 => 'AttributeName', 3 => true])
            ],
            targetClass: GetQueueAttributesRequest::class
        );
    }

    public static function getQueueAttributesResult(): Schema
    {
        if (isset(self::$GetQueueAttributesResult)) {
            return self::$GetQueueAttributesResult;
        }

        return self::$GetQueueAttributesResult = new Schema(
            id: 'com.amazonaws.sqs#GetQueueAttributesResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#GetQueueAttributesResult$Attributes', type: ShapeType::Map, memberName: 'Attributes', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.sqs#QueueAttributeMap$key'] ??= new Schema(id: 'com.amazonaws.sqs#QueueAttributeMap$key', type: ShapeType::Enum, memberName: 'key', memberIndex: 0, traits: [0 => 'Name']), mapValue: SchemasMembers::$shared['com.amazonaws.sqs#QueueAttributeMap$value'] ??= new Schema(id: 'com.amazonaws.sqs#QueueAttributeMap$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1, traits: [0 => 'Value']), traits: [0 => 'Attribute', 3 => true])
            ],
            targetClass: GetQueueAttributesResult::class
        );
    }

    public static function getQueueUrlRequest(): Schema
    {
        if (isset(self::$GetQueueUrlRequest)) {
            return self::$GetQueueUrlRequest;
        }

        return self::$GetQueueUrlRequest = new Schema(
            id: 'com.amazonaws.sqs#GetQueueUrlRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#GetQueueUrlRequest$QueueName', type: ShapeType::String_, memberName: 'QueueName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#GetQueueUrlRequest$QueueOwnerAWSAccountId', type: ShapeType::String_, memberName: 'QueueOwnerAWSAccountId', memberIndex: 1)
            ],
            targetClass: GetQueueUrlRequest::class
        );
    }

    public static function getQueueUrlResult(): Schema
    {
        if (isset(self::$GetQueueUrlResult)) {
            return self::$GetQueueUrlResult;
        }

        return self::$GetQueueUrlResult = new Schema(
            id: 'com.amazonaws.sqs#GetQueueUrlResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#GetQueueUrlResult$QueueUrl', type: ShapeType::String_, memberName: 'QueueUrl', memberIndex: 0)
            ],
            targetClass: GetQueueUrlResult::class
        );
    }

    public static function invalidAddressException(): Schema
    {
        if (isset(self::$InvalidAddressException)) {
            return self::$InvalidAddressException;
        }

        return self::$InvalidAddressException = new Schema(
            id: 'com.amazonaws.sqs#InvalidAddress',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#InvalidAddress$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidAddressException::class
        );
    }

    public static function invalidAttributeNameException(): Schema
    {
        if (isset(self::$InvalidAttributeNameException)) {
            return self::$InvalidAttributeNameException;
        }

        return self::$InvalidAttributeNameException = new Schema(
            id: 'com.amazonaws.sqs#InvalidAttributeName',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#InvalidAttributeName$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidAttributeNameException::class
        );
    }

    public static function invalidAttributeValueException(): Schema
    {
        if (isset(self::$InvalidAttributeValueException)) {
            return self::$InvalidAttributeValueException;
        }

        return self::$InvalidAttributeValueException = new Schema(
            id: 'com.amazonaws.sqs#InvalidAttributeValue',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#InvalidAttributeValue$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidAttributeValueException::class
        );
    }

    public static function invalidBatchEntryIdException(): Schema
    {
        if (isset(self::$InvalidBatchEntryIdException)) {
            return self::$InvalidBatchEntryIdException;
        }

        return self::$InvalidBatchEntryIdException = new Schema(
            id: 'com.amazonaws.sqs#InvalidBatchEntryId',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#InvalidBatchEntryId$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidBatchEntryIdException::class
        );
    }

    public static function invalidIdFormatException(): Schema
    {
        if (isset(self::$InvalidIdFormatException)) {
            return self::$InvalidIdFormatException;
        }

        return self::$InvalidIdFormatException = new Schema(
            id: 'com.amazonaws.sqs#InvalidIdFormat',
            type: ShapeType::Structure,
            members: [
            ], traits: [23 => 'client'],
            targetClass: InvalidIdFormatException::class
        );
    }

    public static function invalidMessageContentsException(): Schema
    {
        if (isset(self::$InvalidMessageContentsException)) {
            return self::$InvalidMessageContentsException;
        }

        return self::$InvalidMessageContentsException = new Schema(
            id: 'com.amazonaws.sqs#InvalidMessageContents',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#InvalidMessageContents$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidMessageContentsException::class
        );
    }

    public static function invalidSecurityException(): Schema
    {
        if (isset(self::$InvalidSecurityException)) {
            return self::$InvalidSecurityException;
        }

        return self::$InvalidSecurityException = new Schema(
            id: 'com.amazonaws.sqs#InvalidSecurity',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#InvalidSecurity$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidSecurityException::class
        );
    }

    public static function kmsAccessDeniedException(): Schema
    {
        if (isset(self::$KmsAccessDeniedException)) {
            return self::$KmsAccessDeniedException;
        }

        return self::$KmsAccessDeniedException = new Schema(
            id: 'com.amazonaws.sqs#KmsAccessDenied',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#KmsAccessDenied$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: KmsAccessDeniedException::class
        );
    }

    public static function kmsDisabledException(): Schema
    {
        if (isset(self::$KmsDisabledException)) {
            return self::$KmsDisabledException;
        }

        return self::$KmsDisabledException = new Schema(
            id: 'com.amazonaws.sqs#KmsDisabled',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#KmsDisabled$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: KmsDisabledException::class
        );
    }

    public static function kmsInvalidKeyUsageException(): Schema
    {
        if (isset(self::$KmsInvalidKeyUsageException)) {
            return self::$KmsInvalidKeyUsageException;
        }

        return self::$KmsInvalidKeyUsageException = new Schema(
            id: 'com.amazonaws.sqs#KmsInvalidKeyUsage',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#KmsInvalidKeyUsage$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: KmsInvalidKeyUsageException::class
        );
    }

    public static function kmsInvalidStateException(): Schema
    {
        if (isset(self::$KmsInvalidStateException)) {
            return self::$KmsInvalidStateException;
        }

        return self::$KmsInvalidStateException = new Schema(
            id: 'com.amazonaws.sqs#KmsInvalidState',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#KmsInvalidState$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: KmsInvalidStateException::class
        );
    }

    public static function kmsNotFoundException(): Schema
    {
        if (isset(self::$KmsNotFoundException)) {
            return self::$KmsNotFoundException;
        }

        return self::$KmsNotFoundException = new Schema(
            id: 'com.amazonaws.sqs#KmsNotFound',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#KmsNotFound$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: KmsNotFoundException::class
        );
    }

    public static function kmsOptInRequiredException(): Schema
    {
        if (isset(self::$KmsOptInRequiredException)) {
            return self::$KmsOptInRequiredException;
        }

        return self::$KmsOptInRequiredException = new Schema(
            id: 'com.amazonaws.sqs#KmsOptInRequired',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#KmsOptInRequired$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: KmsOptInRequiredException::class
        );
    }

    public static function kmsThrottledException(): Schema
    {
        if (isset(self::$KmsThrottledException)) {
            return self::$KmsThrottledException;
        }

        return self::$KmsThrottledException = new Schema(
            id: 'com.amazonaws.sqs#KmsThrottled',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#KmsThrottled$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: KmsThrottledException::class
        );
    }

    public static function listDeadLetterSourceQueuesRequest(): Schema
    {
        if (isset(self::$ListDeadLetterSourceQueuesRequest)) {
            return self::$ListDeadLetterSourceQueuesRequest;
        }

        return self::$ListDeadLetterSourceQueuesRequest = new Schema(
            id: 'com.amazonaws.sqs#ListDeadLetterSourceQueuesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#ListDeadLetterSourceQueuesRequest$QueueUrl', type: ShapeType::String_, memberName: 'QueueUrl', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#ListDeadLetterSourceQueuesRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sqs#ListDeadLetterSourceQueuesRequest$MaxResults', type: ShapeType::Integer, memberName: 'MaxResults', memberIndex: 2)
            ],
            targetClass: ListDeadLetterSourceQueuesRequest::class
        );
    }

    public static function listDeadLetterSourceQueuesResult(): Schema
    {
        if (isset(self::$ListDeadLetterSourceQueuesResult)) {
            return self::$ListDeadLetterSourceQueuesResult;
        }

        return self::$ListDeadLetterSourceQueuesResult = new Schema(
            id: 'com.amazonaws.sqs#ListDeadLetterSourceQueuesResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#ListDeadLetterSourceQueuesResult$queueUrls', type: ShapeType::List_, memberName: 'queueUrls', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sqs#QueueUrlList$member'] ??= new Schema(id: 'com.amazonaws.sqs#QueueUrlList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [0 => 'QueueUrl', 3 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sqs#ListDeadLetterSourceQueuesResult$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListDeadLetterSourceQueuesResult::class
        );
    }

    public static function listMessageMoveTasksRequest(): Schema
    {
        if (isset(self::$ListMessageMoveTasksRequest)) {
            return self::$ListMessageMoveTasksRequest;
        }

        return self::$ListMessageMoveTasksRequest = new Schema(
            id: 'com.amazonaws.sqs#ListMessageMoveTasksRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#ListMessageMoveTasksRequest$SourceArn', type: ShapeType::String_, memberName: 'SourceArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#ListMessageMoveTasksRequest$MaxResults', type: ShapeType::Integer, memberName: 'MaxResults', memberIndex: 1)
            ],
            targetClass: ListMessageMoveTasksRequest::class
        );
    }

    public static function listMessageMoveTasksResult(): Schema
    {
        if (isset(self::$ListMessageMoveTasksResult)) {
            return self::$ListMessageMoveTasksResult;
        }

        return self::$ListMessageMoveTasksResult = new Schema(
            id: 'com.amazonaws.sqs#ListMessageMoveTasksResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#ListMessageMoveTasksResult$Results', type: ShapeType::List_, memberName: 'Results', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sqs#ListMessageMoveTasksResultEntryList$member'] ??= new Schema(id: 'com.amazonaws.sqs#ListMessageMoveTasksResultEntryList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::listMessageMoveTasksResultEntry()->getMembers(), targetClass: ListMessageMoveTasksResultEntry::class), traits: [0 => 'ListMessageMoveTasksResultEntry', 3 => true])
            ], traits: [0 => 'ListMessageMoveTasksResult'],
            targetClass: ListMessageMoveTasksResult::class
        );
    }

    public static function listMessageMoveTasksResultEntry(): Schema
    {
        if (isset(self::$ListMessageMoveTasksResultEntry)) {
            return self::$ListMessageMoveTasksResultEntry;
        }

        return self::$ListMessageMoveTasksResultEntry = new Schema(
            id: 'com.amazonaws.sqs#ListMessageMoveTasksResultEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#ListMessageMoveTasksResultEntry$ApproximateNumberOfMessagesMoved', type: ShapeType::Long, memberName: 'ApproximateNumberOfMessagesMoved', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sqs#ListMessageMoveTasksResultEntry$StartedTimestamp', type: ShapeType::Long, memberName: 'StartedTimestamp', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sqs#ListMessageMoveTasksResultEntry$TaskHandle', type: ShapeType::String_, memberName: 'TaskHandle', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sqs#ListMessageMoveTasksResultEntry$Status', type: ShapeType::String_, memberName: 'Status', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sqs#ListMessageMoveTasksResultEntry$SourceArn', type: ShapeType::String_, memberName: 'SourceArn', memberIndex: 4),
                new Schema(id: 'com.amazonaws.sqs#ListMessageMoveTasksResultEntry$DestinationArn', type: ShapeType::String_, memberName: 'DestinationArn', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sqs#ListMessageMoveTasksResultEntry$MaxNumberOfMessagesPerSecond', type: ShapeType::Integer, memberName: 'MaxNumberOfMessagesPerSecond', memberIndex: 6),
                new Schema(id: 'com.amazonaws.sqs#ListMessageMoveTasksResultEntry$ApproximateNumberOfMessagesToMove', type: ShapeType::Long, memberName: 'ApproximateNumberOfMessagesToMove', memberIndex: 7),
                new Schema(id: 'com.amazonaws.sqs#ListMessageMoveTasksResultEntry$FailureReason', type: ShapeType::String_, memberName: 'FailureReason', memberIndex: 8)
            ],
            targetClass: ListMessageMoveTasksResultEntry::class
        );
    }

    public static function listQueueTagsRequest(): Schema
    {
        if (isset(self::$ListQueueTagsRequest)) {
            return self::$ListQueueTagsRequest;
        }

        return self::$ListQueueTagsRequest = new Schema(
            id: 'com.amazonaws.sqs#ListQueueTagsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#ListQueueTagsRequest$QueueUrl', type: ShapeType::String_, memberName: 'QueueUrl', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: ListQueueTagsRequest::class
        );
    }

    public static function listQueueTagsResult(): Schema
    {
        if (isset(self::$ListQueueTagsResult)) {
            return self::$ListQueueTagsResult;
        }

        return self::$ListQueueTagsResult = new Schema(
            id: 'com.amazonaws.sqs#ListQueueTagsResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#ListQueueTagsResult$Tags', type: ShapeType::Map, memberName: 'Tags', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.sqs#TagMap$key'] ??= new Schema(id: 'com.amazonaws.sqs#TagMap$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0, traits: [0 => 'Key']), mapValue: SchemasMembers::$shared['com.amazonaws.sqs#TagMap$value'] ??= new Schema(id: 'com.amazonaws.sqs#TagMap$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1, traits: [0 => 'Value']), traits: [0 => 'Tag', 3 => true])
            ],
            targetClass: ListQueueTagsResult::class
        );
    }

    public static function listQueuesRequest(): Schema
    {
        if (isset(self::$ListQueuesRequest)) {
            return self::$ListQueuesRequest;
        }

        return self::$ListQueuesRequest = new Schema(
            id: 'com.amazonaws.sqs#ListQueuesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#ListQueuesRequest$QueueNamePrefix', type: ShapeType::String_, memberName: 'QueueNamePrefix', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sqs#ListQueuesRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sqs#ListQueuesRequest$MaxResults', type: ShapeType::Integer, memberName: 'MaxResults', memberIndex: 2)
            ],
            targetClass: ListQueuesRequest::class
        );
    }

    public static function listQueuesResult(): Schema
    {
        if (isset(self::$ListQueuesResult)) {
            return self::$ListQueuesResult;
        }

        return self::$ListQueuesResult = new Schema(
            id: 'com.amazonaws.sqs#ListQueuesResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#ListQueuesResult$QueueUrls', type: ShapeType::List_, memberName: 'QueueUrls', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sqs#QueueUrlList$member'] ??= new Schema(id: 'com.amazonaws.sqs#QueueUrlList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [0 => 'QueueUrl', 3 => true]),
                new Schema(id: 'com.amazonaws.sqs#ListQueuesResult$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListQueuesResult::class
        );
    }

    public static function message(): Schema
    {
        if (isset(self::$Message)) {
            return self::$Message;
        }

        return self::$Message = new Schema(
            id: 'com.amazonaws.sqs#Message',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#Message$MessageId', type: ShapeType::String_, memberName: 'MessageId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sqs#Message$ReceiptHandle', type: ShapeType::String_, memberName: 'ReceiptHandle', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sqs#Message$MD5OfBody', type: ShapeType::String_, memberName: 'MD5OfBody', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sqs#Message$Body', type: ShapeType::String_, memberName: 'Body', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sqs#Message$Attributes', type: ShapeType::Map, memberName: 'Attributes', memberIndex: 4, mapKey: SchemasMembers::$shared['com.amazonaws.sqs#MessageSystemAttributeMap$key'] ??= new Schema(id: 'com.amazonaws.sqs#MessageSystemAttributeMap$key', type: ShapeType::Enum, memberName: 'key', memberIndex: 0, traits: [0 => 'Name']), mapValue: SchemasMembers::$shared['com.amazonaws.sqs#MessageSystemAttributeMap$value'] ??= new Schema(id: 'com.amazonaws.sqs#MessageSystemAttributeMap$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1, traits: [0 => 'Value']), traits: [0 => 'Attribute', 3 => true]),
                new Schema(id: 'com.amazonaws.sqs#Message$MD5OfMessageAttributes', type: ShapeType::String_, memberName: 'MD5OfMessageAttributes', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sqs#Message$MessageAttributes', type: ShapeType::Map, memberName: 'MessageAttributes', memberIndex: 6, mapKey: SchemasMembers::$shared['com.amazonaws.sqs#MessageBodyAttributeMap$key'] ??= new Schema(id: 'com.amazonaws.sqs#MessageBodyAttributeMap$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0, traits: [0 => 'Name']), mapValue: SchemasMembers::$shared['com.amazonaws.sqs#MessageBodyAttributeMap$value'] ??= new Schema(id: 'com.amazonaws.sqs#MessageBodyAttributeMap$value', type: ShapeType::Structure, memberName: 'value', memberIndex: 1, members: self::messageAttributeValue()->getMembers(), traits: [0 => 'Value'], targetClass: MessageAttributeValue::class), traits: [0 => 'MessageAttribute', 3 => true])
            ],
            targetClass: Message::class
        );
    }

    public static function messageAttributeValue(): Schema
    {
        if (isset(self::$MessageAttributeValue)) {
            return self::$MessageAttributeValue;
        }

        return self::$MessageAttributeValue = new Schema(
            id: 'com.amazonaws.sqs#MessageAttributeValue',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#MessageAttributeValue$DataType', type: ShapeType::String_, memberName: 'DataType', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#MessageAttributeValue$StringValue', type: ShapeType::String_, memberName: 'StringValue', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sqs#MessageAttributeValue$BinaryValue', type: ShapeType::Blob, memberName: 'BinaryValue', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sqs#MessageAttributeValue$StringListValues', type: ShapeType::List_, memberName: 'StringListValues', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.sqs#StringList$member'] ??= new Schema(id: 'com.amazonaws.sqs#StringList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0, traits: [0 => 'StringListValue']), traits: [0 => 'StringListValue', 3 => true]),
                new Schema(id: 'com.amazonaws.sqs#MessageAttributeValue$BinaryListValues', type: ShapeType::List_, memberName: 'BinaryListValues', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.sqs#BinaryList$member'] ??= new Schema(id: 'com.amazonaws.sqs#BinaryList$member', type: ShapeType::Blob, memberName: 'member', memberIndex: 0, traits: [0 => 'BinaryListValue']), traits: [0 => 'BinaryListValue', 3 => true])
            ],
            targetClass: MessageAttributeValue::class
        );
    }

    public static function messageNotInflightException(): Schema
    {
        if (isset(self::$MessageNotInflightException)) {
            return self::$MessageNotInflightException;
        }

        return self::$MessageNotInflightException = new Schema(
            id: 'com.amazonaws.sqs#MessageNotInflight',
            type: ShapeType::Structure,
            members: [
            ], traits: [23 => 'client'],
            targetClass: MessageNotInflightException::class
        );
    }

    public static function messageSystemAttributeValue(): Schema
    {
        if (isset(self::$MessageSystemAttributeValue)) {
            return self::$MessageSystemAttributeValue;
        }

        return self::$MessageSystemAttributeValue = new Schema(
            id: 'com.amazonaws.sqs#MessageSystemAttributeValue',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#MessageSystemAttributeValue$DataType', type: ShapeType::String_, memberName: 'DataType', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#MessageSystemAttributeValue$StringValue', type: ShapeType::String_, memberName: 'StringValue', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sqs#MessageSystemAttributeValue$BinaryValue', type: ShapeType::Blob, memberName: 'BinaryValue', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sqs#MessageSystemAttributeValue$StringListValues', type: ShapeType::List_, memberName: 'StringListValues', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.sqs#StringList$member'] ??= new Schema(id: 'com.amazonaws.sqs#StringList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0, traits: [0 => 'StringListValue']), traits: [0 => 'StringListValue', 3 => true]),
                new Schema(id: 'com.amazonaws.sqs#MessageSystemAttributeValue$BinaryListValues', type: ShapeType::List_, memberName: 'BinaryListValues', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.sqs#BinaryList$member'] ??= new Schema(id: 'com.amazonaws.sqs#BinaryList$member', type: ShapeType::Blob, memberName: 'member', memberIndex: 0, traits: [0 => 'BinaryListValue']), traits: [0 => 'BinaryListValue', 3 => true])
            ],
            targetClass: MessageSystemAttributeValue::class
        );
    }

    public static function overLimitException(): Schema
    {
        if (isset(self::$OverLimitException)) {
            return self::$OverLimitException;
        }

        return self::$OverLimitException = new Schema(
            id: 'com.amazonaws.sqs#OverLimit',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#OverLimit$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: OverLimitException::class
        );
    }

    public static function purgeQueueInProgressException(): Schema
    {
        if (isset(self::$PurgeQueueInProgressException)) {
            return self::$PurgeQueueInProgressException;
        }

        return self::$PurgeQueueInProgressException = new Schema(
            id: 'com.amazonaws.sqs#PurgeQueueInProgress',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#PurgeQueueInProgress$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: PurgeQueueInProgressException::class
        );
    }

    public static function purgeQueueRequest(): Schema
    {
        if (isset(self::$PurgeQueueRequest)) {
            return self::$PurgeQueueRequest;
        }

        return self::$PurgeQueueRequest = new Schema(
            id: 'com.amazonaws.sqs#PurgeQueueRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#PurgeQueueRequest$QueueUrl', type: ShapeType::String_, memberName: 'QueueUrl', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: PurgeQueueRequest::class
        );
    }

    public static function queueDeletedRecentlyException(): Schema
    {
        if (isset(self::$QueueDeletedRecentlyException)) {
            return self::$QueueDeletedRecentlyException;
        }

        return self::$QueueDeletedRecentlyException = new Schema(
            id: 'com.amazonaws.sqs#QueueDeletedRecently',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#QueueDeletedRecently$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: QueueDeletedRecentlyException::class
        );
    }

    public static function queueDoesNotExistException(): Schema
    {
        if (isset(self::$QueueDoesNotExistException)) {
            return self::$QueueDoesNotExistException;
        }

        return self::$QueueDoesNotExistException = new Schema(
            id: 'com.amazonaws.sqs#QueueDoesNotExist',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#QueueDoesNotExist$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: QueueDoesNotExistException::class
        );
    }

    public static function queueNameExistsException(): Schema
    {
        if (isset(self::$QueueNameExistsException)) {
            return self::$QueueNameExistsException;
        }

        return self::$QueueNameExistsException = new Schema(
            id: 'com.amazonaws.sqs#QueueNameExists',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#QueueNameExists$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: QueueNameExistsException::class
        );
    }

    public static function receiptHandleIsInvalidException(): Schema
    {
        if (isset(self::$ReceiptHandleIsInvalidException)) {
            return self::$ReceiptHandleIsInvalidException;
        }

        return self::$ReceiptHandleIsInvalidException = new Schema(
            id: 'com.amazonaws.sqs#ReceiptHandleIsInvalid',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#ReceiptHandleIsInvalid$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: ReceiptHandleIsInvalidException::class
        );
    }

    public static function receiveMessageRequest(): Schema
    {
        if (isset(self::$ReceiveMessageRequest)) {
            return self::$ReceiveMessageRequest;
        }

        return self::$ReceiveMessageRequest = new Schema(
            id: 'com.amazonaws.sqs#ReceiveMessageRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#ReceiveMessageRequest$QueueUrl', type: ShapeType::String_, memberName: 'QueueUrl', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#ReceiveMessageRequest$AttributeNames', type: ShapeType::List_, memberName: 'AttributeNames', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sqs#AttributeNameList$member'] ??= new Schema(id: 'com.amazonaws.sqs#AttributeNameList$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: QueueAttributeName::class), traits: [0 => 'AttributeName', 3 => true]),
                new Schema(id: 'com.amazonaws.sqs#ReceiveMessageRequest$MessageSystemAttributeNames', type: ShapeType::List_, memberName: 'MessageSystemAttributeNames', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sqs#MessageSystemAttributeList$member'] ??= new Schema(id: 'com.amazonaws.sqs#MessageSystemAttributeList$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: MessageSystemAttributeName::class), traits: [0 => 'AttributeName', 3 => true]),
                new Schema(id: 'com.amazonaws.sqs#ReceiveMessageRequest$MessageAttributeNames', type: ShapeType::List_, memberName: 'MessageAttributeNames', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.sqs#MessageAttributeNameList$member'] ??= new Schema(id: 'com.amazonaws.sqs#MessageAttributeNameList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [0 => 'MessageAttributeName', 3 => true]),
                new Schema(id: 'com.amazonaws.sqs#ReceiveMessageRequest$MaxNumberOfMessages', type: ShapeType::Integer, memberName: 'MaxNumberOfMessages', memberIndex: 4),
                new Schema(id: 'com.amazonaws.sqs#ReceiveMessageRequest$VisibilityTimeout', type: ShapeType::Integer, memberName: 'VisibilityTimeout', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sqs#ReceiveMessageRequest$WaitTimeSeconds', type: ShapeType::Integer, memberName: 'WaitTimeSeconds', memberIndex: 6),
                new Schema(id: 'com.amazonaws.sqs#ReceiveMessageRequest$ReceiveRequestAttemptId', type: ShapeType::String_, memberName: 'ReceiveRequestAttemptId', memberIndex: 7)
            ],
            targetClass: ReceiveMessageRequest::class
        );
    }

    public static function receiveMessageResult(): Schema
    {
        if (isset(self::$ReceiveMessageResult)) {
            return self::$ReceiveMessageResult;
        }

        return self::$ReceiveMessageResult = new Schema(
            id: 'com.amazonaws.sqs#ReceiveMessageResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#ReceiveMessageResult$Messages', type: ShapeType::List_, memberName: 'Messages', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sqs#MessageList$member'] ??= new Schema(id: 'com.amazonaws.sqs#MessageList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::message()->getMembers(), targetClass: Message::class), traits: [0 => 'Message', 3 => true])
            ],
            targetClass: ReceiveMessageResult::class
        );
    }

    public static function removePermissionRequest(): Schema
    {
        if (isset(self::$RemovePermissionRequest)) {
            return self::$RemovePermissionRequest;
        }

        return self::$RemovePermissionRequest = new Schema(
            id: 'com.amazonaws.sqs#RemovePermissionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#RemovePermissionRequest$QueueUrl', type: ShapeType::String_, memberName: 'QueueUrl', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#RemovePermissionRequest$Label', type: ShapeType::String_, memberName: 'Label', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: RemovePermissionRequest::class
        );
    }

    public static function requestThrottledException(): Schema
    {
        if (isset(self::$RequestThrottledException)) {
            return self::$RequestThrottledException;
        }

        return self::$RequestThrottledException = new Schema(
            id: 'com.amazonaws.sqs#RequestThrottled',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#RequestThrottled$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: RequestThrottledException::class
        );
    }

    public static function resourceNotFoundException(): Schema
    {
        if (isset(self::$ResourceNotFoundException)) {
            return self::$ResourceNotFoundException;
        }

        return self::$ResourceNotFoundException = new Schema(
            id: 'com.amazonaws.sqs#ResourceNotFoundException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#ResourceNotFoundException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: ResourceNotFoundException::class
        );
    }

    public static function sendMessageBatchRequest(): Schema
    {
        if (isset(self::$SendMessageBatchRequest)) {
            return self::$SendMessageBatchRequest;
        }

        return self::$SendMessageBatchRequest = new Schema(
            id: 'com.amazonaws.sqs#SendMessageBatchRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#SendMessageBatchRequest$QueueUrl', type: ShapeType::String_, memberName: 'QueueUrl', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#SendMessageBatchRequest$Entries', type: ShapeType::List_, memberName: 'Entries', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sqs#SendMessageBatchRequestEntryList$member'] ??= new Schema(id: 'com.amazonaws.sqs#SendMessageBatchRequestEntryList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::sendMessageBatchRequestEntry()->getMembers(), targetClass: SendMessageBatchRequestEntry::class), traits: [0 => 'SendMessageBatchRequestEntry', 3 => true, 14 => true])
            ],
            targetClass: SendMessageBatchRequest::class
        );
    }

    public static function sendMessageBatchRequestEntry(): Schema
    {
        if (isset(self::$SendMessageBatchRequestEntry)) {
            return self::$SendMessageBatchRequestEntry;
        }

        return self::$SendMessageBatchRequestEntry = new Schema(
            id: 'com.amazonaws.sqs#SendMessageBatchRequestEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#SendMessageBatchRequestEntry$Id', type: ShapeType::String_, memberName: 'Id', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#SendMessageBatchRequestEntry$MessageBody', type: ShapeType::String_, memberName: 'MessageBody', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#SendMessageBatchRequestEntry$DelaySeconds', type: ShapeType::Integer, memberName: 'DelaySeconds', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sqs#SendMessageBatchRequestEntry$MessageAttributes', type: ShapeType::Map, memberName: 'MessageAttributes', memberIndex: 3, mapKey: SchemasMembers::$shared['com.amazonaws.sqs#MessageBodyAttributeMap$key'] ??= new Schema(id: 'com.amazonaws.sqs#MessageBodyAttributeMap$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0, traits: [0 => 'Name']), mapValue: SchemasMembers::$shared['com.amazonaws.sqs#MessageBodyAttributeMap$value'] ??= new Schema(id: 'com.amazonaws.sqs#MessageBodyAttributeMap$value', type: ShapeType::Structure, memberName: 'value', memberIndex: 1, members: self::messageAttributeValue()->getMembers(), traits: [0 => 'Value'], targetClass: MessageAttributeValue::class), traits: [0 => 'MessageAttribute', 3 => true]),
                new Schema(id: 'com.amazonaws.sqs#SendMessageBatchRequestEntry$MessageSystemAttributes', type: ShapeType::Map, memberName: 'MessageSystemAttributes', memberIndex: 4, mapKey: SchemasMembers::$shared['com.amazonaws.sqs#MessageBodySystemAttributeMap$key'] ??= new Schema(id: 'com.amazonaws.sqs#MessageBodySystemAttributeMap$key', type: ShapeType::Enum, memberName: 'key', memberIndex: 0, traits: [0 => 'Name']), mapValue: SchemasMembers::$shared['com.amazonaws.sqs#MessageBodySystemAttributeMap$value'] ??= new Schema(id: 'com.amazonaws.sqs#MessageBodySystemAttributeMap$value', type: ShapeType::Structure, memberName: 'value', memberIndex: 1, members: self::messageSystemAttributeValue()->getMembers(), traits: [0 => 'Value'], targetClass: MessageSystemAttributeValue::class), traits: [0 => 'MessageSystemAttribute', 3 => true]),
                new Schema(id: 'com.amazonaws.sqs#SendMessageBatchRequestEntry$MessageDeduplicationId', type: ShapeType::String_, memberName: 'MessageDeduplicationId', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sqs#SendMessageBatchRequestEntry$MessageGroupId', type: ShapeType::String_, memberName: 'MessageGroupId', memberIndex: 6)
            ],
            targetClass: SendMessageBatchRequestEntry::class
        );
    }

    public static function sendMessageBatchResult(): Schema
    {
        if (isset(self::$SendMessageBatchResult)) {
            return self::$SendMessageBatchResult;
        }

        return self::$SendMessageBatchResult = new Schema(
            id: 'com.amazonaws.sqs#SendMessageBatchResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#SendMessageBatchResult$Successful', type: ShapeType::List_, memberName: 'Successful', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sqs#SendMessageBatchResultEntryList$member'] ??= new Schema(id: 'com.amazonaws.sqs#SendMessageBatchResultEntryList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::sendMessageBatchResultEntry()->getMembers(), targetClass: SendMessageBatchResultEntry::class), traits: [0 => 'SendMessageBatchResultEntry', 3 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sqs#SendMessageBatchResult$Failed', type: ShapeType::List_, memberName: 'Failed', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sqs#BatchResultErrorEntryList$member'] ??= new Schema(id: 'com.amazonaws.sqs#BatchResultErrorEntryList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::batchResultErrorEntry()->getMembers(), targetClass: BatchResultErrorEntry::class), traits: [0 => 'BatchResultErrorEntry', 3 => true, 14 => true])
            ],
            targetClass: SendMessageBatchResult::class
        );
    }

    public static function sendMessageBatchResultEntry(): Schema
    {
        if (isset(self::$SendMessageBatchResultEntry)) {
            return self::$SendMessageBatchResultEntry;
        }

        return self::$SendMessageBatchResultEntry = new Schema(
            id: 'com.amazonaws.sqs#SendMessageBatchResultEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#SendMessageBatchResultEntry$Id', type: ShapeType::String_, memberName: 'Id', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#SendMessageBatchResultEntry$MessageId', type: ShapeType::String_, memberName: 'MessageId', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#SendMessageBatchResultEntry$MD5OfMessageBody', type: ShapeType::String_, memberName: 'MD5OfMessageBody', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#SendMessageBatchResultEntry$MD5OfMessageAttributes', type: ShapeType::String_, memberName: 'MD5OfMessageAttributes', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sqs#SendMessageBatchResultEntry$MD5OfMessageSystemAttributes', type: ShapeType::String_, memberName: 'MD5OfMessageSystemAttributes', memberIndex: 4),
                new Schema(id: 'com.amazonaws.sqs#SendMessageBatchResultEntry$SequenceNumber', type: ShapeType::String_, memberName: 'SequenceNumber', memberIndex: 5)
            ],
            targetClass: SendMessageBatchResultEntry::class
        );
    }

    public static function sendMessageRequest(): Schema
    {
        if (isset(self::$SendMessageRequest)) {
            return self::$SendMessageRequest;
        }

        return self::$SendMessageRequest = new Schema(
            id: 'com.amazonaws.sqs#SendMessageRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#SendMessageRequest$QueueUrl', type: ShapeType::String_, memberName: 'QueueUrl', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#SendMessageRequest$MessageBody', type: ShapeType::String_, memberName: 'MessageBody', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#SendMessageRequest$DelaySeconds', type: ShapeType::Integer, memberName: 'DelaySeconds', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sqs#SendMessageRequest$MessageAttributes', type: ShapeType::Map, memberName: 'MessageAttributes', memberIndex: 3, mapKey: SchemasMembers::$shared['com.amazonaws.sqs#MessageBodyAttributeMap$key'] ??= new Schema(id: 'com.amazonaws.sqs#MessageBodyAttributeMap$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0, traits: [0 => 'Name']), mapValue: SchemasMembers::$shared['com.amazonaws.sqs#MessageBodyAttributeMap$value'] ??= new Schema(id: 'com.amazonaws.sqs#MessageBodyAttributeMap$value', type: ShapeType::Structure, memberName: 'value', memberIndex: 1, members: self::messageAttributeValue()->getMembers(), traits: [0 => 'Value'], targetClass: MessageAttributeValue::class), traits: [0 => 'MessageAttribute', 3 => true]),
                new Schema(id: 'com.amazonaws.sqs#SendMessageRequest$MessageSystemAttributes', type: ShapeType::Map, memberName: 'MessageSystemAttributes', memberIndex: 4, mapKey: SchemasMembers::$shared['com.amazonaws.sqs#MessageBodySystemAttributeMap$key'] ??= new Schema(id: 'com.amazonaws.sqs#MessageBodySystemAttributeMap$key', type: ShapeType::Enum, memberName: 'key', memberIndex: 0, traits: [0 => 'Name']), mapValue: SchemasMembers::$shared['com.amazonaws.sqs#MessageBodySystemAttributeMap$value'] ??= new Schema(id: 'com.amazonaws.sqs#MessageBodySystemAttributeMap$value', type: ShapeType::Structure, memberName: 'value', memberIndex: 1, members: self::messageSystemAttributeValue()->getMembers(), traits: [0 => 'Value'], targetClass: MessageSystemAttributeValue::class), traits: [0 => 'MessageSystemAttribute', 3 => true]),
                new Schema(id: 'com.amazonaws.sqs#SendMessageRequest$MessageDeduplicationId', type: ShapeType::String_, memberName: 'MessageDeduplicationId', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sqs#SendMessageRequest$MessageGroupId', type: ShapeType::String_, memberName: 'MessageGroupId', memberIndex: 6)
            ],
            targetClass: SendMessageRequest::class
        );
    }

    public static function sendMessageResult(): Schema
    {
        if (isset(self::$SendMessageResult)) {
            return self::$SendMessageResult;
        }

        return self::$SendMessageResult = new Schema(
            id: 'com.amazonaws.sqs#SendMessageResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#SendMessageResult$MD5OfMessageBody', type: ShapeType::String_, memberName: 'MD5OfMessageBody', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sqs#SendMessageResult$MD5OfMessageAttributes', type: ShapeType::String_, memberName: 'MD5OfMessageAttributes', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sqs#SendMessageResult$MD5OfMessageSystemAttributes', type: ShapeType::String_, memberName: 'MD5OfMessageSystemAttributes', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sqs#SendMessageResult$MessageId', type: ShapeType::String_, memberName: 'MessageId', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sqs#SendMessageResult$SequenceNumber', type: ShapeType::String_, memberName: 'SequenceNumber', memberIndex: 4)
            ],
            targetClass: SendMessageResult::class
        );
    }

    public static function setQueueAttributesRequest(): Schema
    {
        if (isset(self::$SetQueueAttributesRequest)) {
            return self::$SetQueueAttributesRequest;
        }

        return self::$SetQueueAttributesRequest = new Schema(
            id: 'com.amazonaws.sqs#SetQueueAttributesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#SetQueueAttributesRequest$QueueUrl', type: ShapeType::String_, memberName: 'QueueUrl', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#SetQueueAttributesRequest$Attributes', type: ShapeType::Map, memberName: 'Attributes', memberIndex: 1, mapKey: SchemasMembers::$shared['com.amazonaws.sqs#QueueAttributeMap$key'] ??= new Schema(id: 'com.amazonaws.sqs#QueueAttributeMap$key', type: ShapeType::Enum, memberName: 'key', memberIndex: 0, traits: [0 => 'Name']), mapValue: SchemasMembers::$shared['com.amazonaws.sqs#QueueAttributeMap$value'] ??= new Schema(id: 'com.amazonaws.sqs#QueueAttributeMap$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1, traits: [0 => 'Value']), traits: [0 => 'Attribute', 3 => true, 14 => true])
            ],
            targetClass: SetQueueAttributesRequest::class
        );
    }

    public static function startMessageMoveTaskRequest(): Schema
    {
        if (isset(self::$StartMessageMoveTaskRequest)) {
            return self::$StartMessageMoveTaskRequest;
        }

        return self::$StartMessageMoveTaskRequest = new Schema(
            id: 'com.amazonaws.sqs#StartMessageMoveTaskRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#StartMessageMoveTaskRequest$SourceArn', type: ShapeType::String_, memberName: 'SourceArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#StartMessageMoveTaskRequest$DestinationArn', type: ShapeType::String_, memberName: 'DestinationArn', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sqs#StartMessageMoveTaskRequest$MaxNumberOfMessagesPerSecond', type: ShapeType::Integer, memberName: 'MaxNumberOfMessagesPerSecond', memberIndex: 2)
            ],
            targetClass: StartMessageMoveTaskRequest::class
        );
    }

    public static function startMessageMoveTaskResult(): Schema
    {
        if (isset(self::$StartMessageMoveTaskResult)) {
            return self::$StartMessageMoveTaskResult;
        }

        return self::$StartMessageMoveTaskResult = new Schema(
            id: 'com.amazonaws.sqs#StartMessageMoveTaskResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#StartMessageMoveTaskResult$TaskHandle', type: ShapeType::String_, memberName: 'TaskHandle', memberIndex: 0)
            ],
            targetClass: StartMessageMoveTaskResult::class
        );
    }

    public static function tagQueueRequest(): Schema
    {
        if (isset(self::$TagQueueRequest)) {
            return self::$TagQueueRequest;
        }

        return self::$TagQueueRequest = new Schema(
            id: 'com.amazonaws.sqs#TagQueueRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#TagQueueRequest$QueueUrl', type: ShapeType::String_, memberName: 'QueueUrl', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#TagQueueRequest$Tags', type: ShapeType::Map, memberName: 'Tags', memberIndex: 1, mapKey: SchemasMembers::$shared['com.amazonaws.sqs#TagMap$key'] ??= new Schema(id: 'com.amazonaws.sqs#TagMap$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0, traits: [0 => 'Key']), mapValue: SchemasMembers::$shared['com.amazonaws.sqs#TagMap$value'] ??= new Schema(id: 'com.amazonaws.sqs#TagMap$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1, traits: [0 => 'Value']), traits: [0 => 'Tag', 3 => true, 14 => true])
            ],
            targetClass: TagQueueRequest::class
        );
    }

    public static function tooManyEntriesInBatchRequestException(): Schema
    {
        if (isset(self::$TooManyEntriesInBatchRequestException)) {
            return self::$TooManyEntriesInBatchRequestException;
        }

        return self::$TooManyEntriesInBatchRequestException = new Schema(
            id: 'com.amazonaws.sqs#TooManyEntriesInBatchRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#TooManyEntriesInBatchRequest$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: TooManyEntriesInBatchRequestException::class
        );
    }

    public static function unsupportedOperationException(): Schema
    {
        if (isset(self::$UnsupportedOperationException)) {
            return self::$UnsupportedOperationException;
        }

        return self::$UnsupportedOperationException = new Schema(
            id: 'com.amazonaws.sqs#UnsupportedOperation',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#UnsupportedOperation$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: UnsupportedOperationException::class
        );
    }

    public static function untagQueueRequest(): Schema
    {
        if (isset(self::$UntagQueueRequest)) {
            return self::$UntagQueueRequest;
        }

        return self::$UntagQueueRequest = new Schema(
            id: 'com.amazonaws.sqs#UntagQueueRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sqs#UntagQueueRequest$QueueUrl', type: ShapeType::String_, memberName: 'QueueUrl', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sqs#UntagQueueRequest$TagKeys', type: ShapeType::List_, memberName: 'TagKeys', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sqs#TagKeyList$member'] ??= new Schema(id: 'com.amazonaws.sqs#TagKeyList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [0 => 'TagKey', 3 => true, 14 => true])
            ],
            targetClass: UntagQueueRequest::class
        );
    }

    public static function messageSystemAttributeName(): Schema
    {
        if (isset(self::$MessageSystemAttributeName)) {
            return self::$MessageSystemAttributeName;
        }

        return self::$MessageSystemAttributeName = new Schema(
            id: 'com.amazonaws.sqs#MessageSystemAttributeName',
            type: ShapeType::Enum,
            targetClass: MessageSystemAttributeName::class
        );
    }

    public static function messageSystemAttributeNameForSends(): Schema
    {
        if (isset(self::$MessageSystemAttributeNameForSends)) {
            return self::$MessageSystemAttributeNameForSends;
        }

        return self::$MessageSystemAttributeNameForSends = new Schema(
            id: 'com.amazonaws.sqs#MessageSystemAttributeNameForSends',
            type: ShapeType::Enum,
            targetClass: MessageSystemAttributeNameForSends::class
        );
    }

    public static function queueAttributeName(): Schema
    {
        if (isset(self::$QueueAttributeName)) {
            return self::$QueueAttributeName;
        }

        return self::$QueueAttributeName = new Schema(
            id: 'com.amazonaws.sqs#QueueAttributeName',
            type: ShapeType::Enum,
            targetClass: QueueAttributeName::class
        );
    }

}

/**
 * Shared list and map member schemas for this service, keyed by member ID.
 *
 * Held here rather than on Schemas so no generated shape property can collide with it.
 */
final class SchemasMembers
{
    /** @var array<string, Schema> */
    public static array $shared = [];
}
