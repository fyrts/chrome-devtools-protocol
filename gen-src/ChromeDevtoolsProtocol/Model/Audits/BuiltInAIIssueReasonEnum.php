<?php

namespace ChromeDevtoolsProtocol\Model\Audits;

/**
 * Represents the reason a Built-in AI API operation failed.
 *
 * @generated This file has been auto-generated, do not edit.
 *
 * @author Jakub Kulhan <jakub.kulhan@gmail.com>
 */
final class BuiltInAIIssueReasonEnum
{
	public const UNSUPPORTED_LANGUAGE = 'UnsupportedLanguage';
	public const UNSUPPORTED_DEVICE = 'UnsupportedDevice';
	public const DISALLOWED_BY_POLICY = 'DisallowedByPolicy';
	public const INVALID_STORAGE_PARTITION = 'InvalidStoragePartition';
	public const OFFLINE = 'Offline';
	public const DATA_SAVER_ENABLED = 'DataSaverEnabled';
	public const METERED_CONNECTION_BLOCKED = 'MeteredConnectionBlocked';
	public const DOWNLOAD_FAILED = 'DownloadFailed';
	public const INSUFFICIENT_DISK_SPACE = 'InsufficientDiskSpace';
	public const LANGUAGE_PACK_LIMIT_EXCEEDED = 'LanguagePackLimitExceeded';
	public const SERVICE_LIMIT_EXCEEDED = 'ServiceLimitExceeded';
	public const INITIALIZATION_FAILED = 'InitializationFailed';
}
