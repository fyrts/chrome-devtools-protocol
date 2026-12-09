<?php

namespace ChromeDevtoolsProtocol\Model\Page;

/**
 * Request for Page.setInterceptFileChooserDialog command.
 *
 * @generated This file has been auto-generated, do not edit.
 *
 * @author Jakub Kulhan <jakub.kulhan@gmail.com>
 */
final class SetInterceptFileChooserDialogRequest implements \JsonSerializable
{
	/** @var bool */
	public $enabled;

	/**
	 * Deprecated: use `mode: "cancel"` instead. If true, cancels the dialog by emitting relevant events (if any) in addition to not showing it if the interception is enabled (default: false). Cannot be specified together with `mode`.
	 *
	 * @var bool|null
	 */
	public $cancel;

	/**
	 * Intercepts file chooser requests in the browser process instead of the renderer, allowing both `<input type="file">` and File System Access pickers (`showOpenFilePicker`, `showSaveFilePicker`, `showDirectoryPicker`) to be intercepted. `Page.fileChooserOpened` omits `backendNodeId` when `mode` is specified. - `handle`: emits `Page.fileChooserOpened` with `requestId` and waits for `Page.handleFileChooser` to accept or cancel the dialog. - `cancel`: emits `Page.fileChooserOpened` without `requestId` and cancels the dialog immediately. When omitted, falls back to legacy renderer-side interception. When multiple sessions on the same target specify `mode`, `Page.fileChooserOpened` is broadcast to all of them; if any session uses `mode: "cancel"`, `Page.fileChooserOpened` is emitted without `requestId` and the dialog is canceled immediately; otherwise the first `Page.handleFileChooser` response wins and the chooser is canceled once all participating sessions disable interception, call `Page.disable`, or disconnect. Mixing `mode` with legacy interception across different sessions on the same target is rejected with an error. If another intercepted chooser opens while one is pending, the earlier pending chooser is canceled (concurrent `<input type="file">` requests are instead rejected before interception). `mode: "handle"` requires local file access permissions. Ignored when `enabled` is false.
	 *
	 * @var string|null
	 */
	public $mode;


	/**
	 * @param object $data
	 * @return static
	 */
	public static function fromJson($data)
	{
		$instance = new static();
		if (isset($data->enabled)) {
			$instance->enabled = (bool)$data->enabled;
		}
		if (isset($data->cancel)) {
			$instance->cancel = (bool)$data->cancel;
		}
		if (isset($data->mode)) {
			$instance->mode = (string)$data->mode;
		}
		return $instance;
	}


	#[\ReturnTypeWillChange]
	public function jsonSerialize()
	{
		$data = new \stdClass();
		if ($this->enabled !== null) {
			$data->enabled = $this->enabled;
		}
		if ($this->cancel !== null) {
			$data->cancel = $this->cancel;
		}
		if ($this->mode !== null) {
			$data->mode = $this->mode;
		}
		return $data;
	}


	/**
	 * Create new instance using builder.
	 *
	 * @return SetInterceptFileChooserDialogRequestBuilder
	 */
	public static function builder(): SetInterceptFileChooserDialogRequestBuilder
	{
		return new SetInterceptFileChooserDialogRequestBuilder();
	}
}
