<?php

namespace ChromeDevtoolsProtocol\Model\Tracing;

/**
 * Response to Tracing.clone command.
 *
 * @generated This file has been auto-generated, do not edit.
 *
 * @author Jakub Kulhan <jakub.kulhan@gmail.com>
 */
final class CloneResponse implements \JsonSerializable
{
	/**
	 * A handle of the stream that holds the snapshot as an uncompressed Perfetto protobuf trace, regardless of the session's `streamFormat` and `streamCompression`.
	 *
	 * @var string
	 */
	public $stream;


	/**
	 * @param object $data
	 * @return static
	 */
	public static function fromJson($data)
	{
		$instance = new static();
		if (isset($data->stream)) {
			$instance->stream = (string)$data->stream;
		}
		return $instance;
	}


	#[\ReturnTypeWillChange]
	public function jsonSerialize()
	{
		$data = new \stdClass();
		if ($this->stream !== null) {
			$data->stream = $this->stream;
		}
		return $data;
	}
}
