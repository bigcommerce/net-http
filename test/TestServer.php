<?php
/**
 * Copyright (c) 2011, BigCommerce Pty. Ltd. <http://www.bigcommerce.com>
 * All rights reserved.
 *
 * This library is free software; refer to the terms in the LICENSE file found
 * with this source code for details about modification and redistribution.
 */

/**
 * A local web server (PHP's built-in one, running test/fixtures/router.php)
 * that gives the HTTP client tests something deterministic to talk to.
 */
class TestServer
{
	const ADDRESS = '127.0.0.1';
	const STARTUP_TIMEOUT_SECONDS = 5;

	/** @var TestServer|null */
	private static $instance;

	/** @var resource */
	private $process;

	/** @var int */
	private $port;

	/**
	 * The shared server, started on first use and stopped when PHP exits.
	 *
	 * @return TestServer
	 */
	public static function instance()
	{
		if (self::$instance === null) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct()
	{
		$this->port = $this->findFreePort();
		$this->process = $this->launch();
		register_shutdown_function([$this, 'stop']);
		$this->waitUntilListening();
	}

	/**
	 * @return string e.g. http://127.0.0.1:54321
	 */
	public function url()
	{
		return 'http://' . self::ADDRESS . ':' . $this->port;
	}

	public function stop()
	{
		if (is_resource($this->process)) {
			proc_terminate($this->process);
			proc_close($this->process);
		}
	}

	private function findFreePort()
	{
		$socket = stream_socket_server('tcp://' . self::ADDRESS . ':0', $errno, $errstr);
		if (!$socket) {
			throw new RuntimeException("Unable to find a free port: $errstr");
		}
		$name = stream_socket_get_name($socket, false);
		fclose($socket);

		return (int)substr(strrchr($name, ':'), 1);
	}

	private function launch()
	{
		$command = [PHP_BINARY, '-S', self::ADDRESS . ':' . $this->port, __DIR__ . '/fixtures/router.php'];
		$silent = [0 => ['file', '/dev/null', 'r'], 1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']];

		$process = proc_open($command, $silent, $pipes);
		if (!is_resource($process)) {
			throw new RuntimeException('Unable to start the test web server');
		}
		return $process;
	}

	private function waitUntilListening()
	{
		$deadline = microtime(true) + self::STARTUP_TIMEOUT_SECONDS;
		while (microtime(true) < $deadline) {
			$connection = @fsockopen(self::ADDRESS, $this->port, $errno, $errstr, 0.1);
			if ($connection) {
				fclose($connection);
				return;
			}
			usleep(50000);
		}
		$this->stop();
		throw new RuntimeException('Test web server did not start within ' . self::STARTUP_TIMEOUT_SECONDS . 's');
	}
}
