<?php

namespace ChromeDevtoolsProtocol\Model\Page;

use ChromeDevtoolsProtocol\Exception\BuilderException;

/**
 * @generated This file has been auto-generated, do not edit.
 *
 * @author Jakub Kulhan <jakub.kulhan@gmail.com>
 */
final class HandleFileChooserRequestBuilder
{
	private $requestId;
	private $action;
	private $paths;


	/**
	 * Validate non-optional parameters and return new instance.
	 */
	public function build(): HandleFileChooserRequest
	{
		$instance = new HandleFileChooserRequest();
		if ($this->requestId === null) {
			throw new BuilderException('Property [requestId] is required.');
		}
		$instance->requestId = $this->requestId;
		if ($this->action === null) {
			throw new BuilderException('Property [action] is required.');
		}
		$instance->action = $this->action;
		$instance->paths = $this->paths;
		return $instance;
	}


	/**
	 * @param string $requestId
	 *
	 * @return self
	 */
	public function setRequestId($requestId): self
	{
		$this->requestId = $requestId;
		return $this;
	}


	/**
	 * @param string $action
	 *
	 * @return self
	 */
	public function setAction($action): self
	{
		$this->action = $action;
		return $this;
	}


	/**
	 * @param string[]|null $paths
	 *
	 * @return self
	 */
	public function setPaths($paths): self
	{
		$this->paths = $paths;
		return $this;
	}
}
