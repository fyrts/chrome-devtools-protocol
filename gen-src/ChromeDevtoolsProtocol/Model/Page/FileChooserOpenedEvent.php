<?php

namespace ChromeDevtoolsProtocol\Model\Page;

/**
 * Emitted only when `page.interceptFileChooser` is enabled.
 *
 * @generated This file has been auto-generated, do not edit.
 *
 * @author Jakub Kulhan <jakub.kulhan@gmail.com>
 */
final class FileChooserOpenedEvent implements \JsonSerializable
{
	/**
	 * Id of the frame containing input node.
	 *
	 * @var string
	 */
	public $frameId;

	/**
	 * Input mode.
	 *
	 * @var string
	 */
	public $mode;

	/**
	 * Input node id. Only present for file choosers opened via an `<input type="file">` element.
	 *
	 * @var int
	 */
	public $backendNodeId;

	/**
	 * File chooser dialog type. Only present when intercepted in the browser via `Page.setInterceptFileChooserDialog` with `mode`.
	 *
	 * @var string|null
	 */
	public $type;

	/**
	 * Identifier for this file chooser request, to be passed back to `Page.handleFileChooser`. Only present when intercepted in the browser via `Page.setInterceptFileChooserDialog` with `mode: "handle"` (and no session on the target uses `mode: "cancel"`).
	 *
	 * @var string|null
	 */
	public $requestId;


	/**
	 * @param object $data
	 * @return static
	 */
	public static function fromJson($data)
	{
		$instance = new static();
		if (isset($data->frameId)) {
			$instance->frameId = (string)$data->frameId;
		}
		if (isset($data->mode)) {
			$instance->mode = (string)$data->mode;
		}
		if (isset($data->backendNodeId)) {
			$instance->backendNodeId = (int)$data->backendNodeId;
		}
		if (isset($data->type)) {
			$instance->type = (string)$data->type;
		}
		if (isset($data->requestId)) {
			$instance->requestId = (string)$data->requestId;
		}
		return $instance;
	}


	#[\ReturnTypeWillChange]
	public function jsonSerialize()
	{
		$data = new \stdClass();
		if ($this->frameId !== null) {
			$data->frameId = $this->frameId;
		}
		if ($this->mode !== null) {
			$data->mode = $this->mode;
		}
		if ($this->backendNodeId !== null) {
			$data->backendNodeId = $this->backendNodeId;
		}
		if ($this->type !== null) {
			$data->type = $this->type;
		}
		if ($this->requestId !== null) {
			$data->requestId = $this->requestId;
		}
		return $data;
	}
}
