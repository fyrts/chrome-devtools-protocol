<?php

namespace ChromeDevtoolsProtocol\Model\Audits;

/**
 * This issue reports a failure from a Built-in AI API.
 *
 * @generated This file has been auto-generated, do not edit.
 *
 * @author Jakub Kulhan <jakub.kulhan@gmail.com>
 */
final class BuiltInAIIssueDetails implements \JsonSerializable
{
	/**
	 * The Built-in AI API that reported this issue.
	 *
	 * @var string
	 */
	public $api;

	/**
	 * Specific failure category for the Built-in AI operation.
	 *
	 * @var string
	 */
	public $reason;

	/**
	 * The requested BCP 47 source language tag. Omitted for APIs without language pairs or when empty.
	 *
	 * @var string|null
	 */
	public $sourceLanguage;

	/**
	 * The requested BCP 47 target language tag. Omitted for APIs without language pairs or when empty.
	 *
	 * @var string|null
	 */
	public $targetLanguage;

	/**
	 * The JavaScript source location where the Built-in AI call originated. Omitted when the call stack location is unavailable or incomplete (no valid 1-based line and column).
	 *
	 * @var SourceCodeLocation|null
	 */
	public $sourceCodeLocation;


	/**
	 * @param object $data
	 * @return static
	 */
	public static function fromJson($data)
	{
		$instance = new static();
		if (isset($data->api)) {
			$instance->api = (string)$data->api;
		}
		if (isset($data->reason)) {
			$instance->reason = (string)$data->reason;
		}
		if (isset($data->sourceLanguage)) {
			$instance->sourceLanguage = (string)$data->sourceLanguage;
		}
		if (isset($data->targetLanguage)) {
			$instance->targetLanguage = (string)$data->targetLanguage;
		}
		if (isset($data->sourceCodeLocation)) {
			$instance->sourceCodeLocation = SourceCodeLocation::fromJson($data->sourceCodeLocation);
		}
		return $instance;
	}


	#[\ReturnTypeWillChange]
	public function jsonSerialize()
	{
		$data = new \stdClass();
		if ($this->api !== null) {
			$data->api = $this->api;
		}
		if ($this->reason !== null) {
			$data->reason = $this->reason;
		}
		if ($this->sourceLanguage !== null) {
			$data->sourceLanguage = $this->sourceLanguage;
		}
		if ($this->targetLanguage !== null) {
			$data->targetLanguage = $this->targetLanguage;
		}
		if ($this->sourceCodeLocation !== null) {
			$data->sourceCodeLocation = $this->sourceCodeLocation->jsonSerialize();
		}
		return $data;
	}
}
