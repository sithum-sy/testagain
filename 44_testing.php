<?php

// Unit: isolated tests for single functions/classes. Fast feedback.
//   Tools: PHPUnit, Pest, Mockery (mocks/stubs).
// Integration: multiple components together (DB, repositories, controllers).
//   Use a test DB (SQLite in-memory or dedicated test schema), run migrations.
// System (E2E): full end-to-end flows via HTTP or UI. Tools: Cypress, Selenium, Postman.
// UAT: stakeholder-driven acceptance on a staging environment; manual or scripted checks.

// PHPUnit unit example:


use PHPUnit\Framework\TestCase;

class SampleServiceTest extends TestCase
{
	public function testSimple()
	{
		$dep = $this->createMock(SomeDependency::class);
		$dep->method('call')->willReturn(true);
		$svc = new SampleService($dep);
		$this->assertTrue($svc->doThing());
	}
}


// Quick PowerShell commands (project root):
// composer require --dev phpunit/phpunit ^9
// vendor\bin\phpunit --testsuite Unit
// vendor\bin\phpunit          # run all tests

// Notes: keep unit tests small and mocked; run integration tests with fresh migrations;
// keep system tests minimal and high-value; use UAT for final business sign-off.



