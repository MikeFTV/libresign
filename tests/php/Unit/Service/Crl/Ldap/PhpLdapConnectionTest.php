<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode coop and contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Libresign\Tests\Unit\Service\Crl\Ldap;

use OCA\Libresign\Service\Crl\Ldap\PhpLdapConnection;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PhpLdapConnectionTest extends TestCase {
	#[DataProvider('provideUris')]
	public function testBuildUri(string $host, int $port, string $expected): void {
		$this->assertSame($expected, PhpLdapConnection::buildUri($host, $port));
	}

	public static function provideUris(): array {
		return [
			'plain ldap' => ['ldap.example.com', 389, 'ldap://ldap.example.com:389'],
			'custom port' => ['ldap.example.com', 3268, 'ldap://ldap.example.com:3268'],
			'port 636 stays ldap' => ['ldap.example.com', 636, 'ldap://ldap.example.com:636'],
			'ipv6 already bracketed' => ['[2001:db8::1]', 389, 'ldap://[2001:db8::1]:389'],
			'ipv6 bare' => ['2001:db8::1', 389, 'ldap://[2001:db8::1]:389'],
		];
	}
}
