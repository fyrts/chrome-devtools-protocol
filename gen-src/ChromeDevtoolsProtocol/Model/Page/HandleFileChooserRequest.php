<?php

namespace ChromeDevtoolsProtocol\Model\Page;

/**
 * Request for Page.handleFileChooser command.
 *
 * @generated This file has been auto-generated, do not edit.
 *
 * @author Jakub Kulhan <jakub.kulhan@gmail.com>
 */
final class HandleFileChooserRequest implements \JsonSerializable
{
	/**
	 * Identifier from `Page.fileChooserOpened` for the file chooser request to handle.
	 *
	 * @var string
	 */
	public $requestId;

	/**
	 * Action to take: 'accept' to select `paths` (canceling the dialog if the paths cannot be selected for the requested dialog type) or 'cancel' to dismiss the dialog.
	 *
	 * @var string
	 */
	public $action;

	/**
	 * Non-empty array of absolute file or directory paths to select when action is 'accept'. The paths must not contain '.' or '..' components or null characters. On Windows, their components must not end with a dot or a space, a colon is only allowed in the drive letter, and the Win32 file and device namespace prefixes are not allowed. Required for `accept` and ignored for `cancel`.
	 *
	 * @var string[]|null
	 */
	public $paths;


	/**
	 * @param object $data
	 * @return static
	 */
	public static function fromJson($data)
	{
		$instance = new static();
		if (isset($data->requestId)) {
			$instance->requestId = (string)$data->requestId;
		}
		if (isset($data->action)) {
			$instance->action = (string)$data->action;
		}
		if (isset($data->paths)) {
			$instance->paths = [];
			foreach ($data->paths as $item) {
				$instance->paths[] = (string)$item;
			}
		}
		return $instance;
	}


	#[\ReturnTypeWillChange]
	public function jsonSerialize()
	{
		$data = new \stdClass();
		if ($this->requestId !== null) {
			$data->requestId = $this->requestId;
		}
		if ($this->action !== null) {
			$data->action = $this->action;
		}
		if ($this->paths !== null) {
			$data->paths = [];
			foreach ($this->paths as $item) {
				$data->paths[] = $item;
			}
		}
		return $data;
	}


	/**
	 * Create new instance using builder.
	 *
	 * @return HandleFileChooserRequestBuilder
	 */
	public static function builder(): HandleFileChooserRequestBuilder
	{
		return new HandleFileChooserRequestBuilder();
	}
}
