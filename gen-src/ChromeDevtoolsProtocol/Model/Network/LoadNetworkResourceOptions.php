<?php

namespace ChromeDevtoolsProtocol\Model\Network;

/**
 * An options object that may be extended later to better support CORS, CORB and streaming.
 *
 * @generated This file has been auto-generated, do not edit.
 *
 * @author Jakub Kulhan <jakub.kulhan@gmail.com>
 */
final class LoadNetworkResourceOptions implements \JsonSerializable
{
	/** @var bool */
	public $disableCache;

	/** @var bool */
	public $includeCredentials;

	/**
	 * Loader id of the document to get the resource for. If specified, the command fails unless that document is still the current document of the frame. If omitted, the resource is fetched on behalf of whichever document is current in the frame. Ignored for worker targets.
	 *
	 * @var string
	 */
	public $loaderId;


	/**
	 * @param object $data
	 * @return static
	 */
	public static function fromJson($data)
	{
		$instance = new static();
		if (isset($data->disableCache)) {
			$instance->disableCache = (bool)$data->disableCache;
		}
		if (isset($data->includeCredentials)) {
			$instance->includeCredentials = (bool)$data->includeCredentials;
		}
		if (isset($data->loaderId)) {
			$instance->loaderId = (string)$data->loaderId;
		}
		return $instance;
	}


	#[\ReturnTypeWillChange]
	public function jsonSerialize()
	{
		$data = new \stdClass();
		if ($this->disableCache !== null) {
			$data->disableCache = $this->disableCache;
		}
		if ($this->includeCredentials !== null) {
			$data->includeCredentials = $this->includeCredentials;
		}
		if ($this->loaderId !== null) {
			$data->loaderId = $this->loaderId;
		}
		return $data;
	}
}
