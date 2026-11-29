<?php
/**
 * Copyright (c) 2011, BigCommerce Pty. Ltd. <http://www.bigcommerce.com>
 * All rights reserved.
 * 
 * This library is free software; refer to the terms in the LICENSE file found
 * with this source code for details about modification and redistribution.
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/TestServer.php';

abstract class HttpTestCase extends \PHPUnit\Framework\TestCase
{
	/**
	 * Base URL of the local test server, which serves the endpoints
	 * defined in test/fixtures/router.php.
	 *
	 * @return string
	 */
	public static function host()
	{
		return TestServer::instance()->url();
	}
}
