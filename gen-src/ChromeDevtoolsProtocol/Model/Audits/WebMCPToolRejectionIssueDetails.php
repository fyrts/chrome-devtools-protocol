<?php

namespace ChromeDevtoolsProtocol\Model\Audits;

/**
 * Details for issues about WebMCP script tools that were rejected and not exposed to an agent.
 *
 * @generated This file has been auto-generated, do not edit.
 *
 * @author Jakub Kulhan <jakub.kulhan@gmail.com>
 */
final class WebMCPToolRejectionIssueDetails implements \JsonSerializable
{
	/**
	 * Reason why the tool set was rejected.
	 *
	 * @var string
	 */
	public $reason;

	/**
	 * Names of the rejected tools.
	 *
	 * @var string[]
	 */
	public $toolNames;

	/**
	 * The frame that declared the rejected tools.
	 *
	 * @var string
	 */
	public $frameId;


	/**
	 * @param object $data
	 * @return static
	 */
	public static function fromJson($data)
	{
		$instance = new static();
		if (isset($data->reason)) {
			$instance->reason = (string)$data->reason;
		}
		if (isset($data->toolNames)) {
			$instance->toolNames = [];
			foreach ($data->toolNames as $item) {
				$instance->toolNames[] = (string)$item;
			}
		}
		if (isset($data->frameId)) {
			$instance->frameId = (string)$data->frameId;
		}
		return $instance;
	}


	#[\ReturnTypeWillChange]
	public function jsonSerialize()
	{
		$data = new \stdClass();
		if ($this->reason !== null) {
			$data->reason = $this->reason;
		}
		if ($this->toolNames !== null) {
			$data->toolNames = [];
			foreach ($this->toolNames as $item) {
				$data->toolNames[] = $item;
			}
		}
		if ($this->frameId !== null) {
			$data->frameId = $this->frameId;
		}
		return $data;
	}
}
