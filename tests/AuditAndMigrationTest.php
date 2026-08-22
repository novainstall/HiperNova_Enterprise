<?php

namespace NovaSEOAI\Tests;

use PHPUnit\Framework\TestCase;
use NovaSEOAI\Audit\AuditCrawler;
use NovaSEOAI\Integrations\MigrationEngine;

class AuditAndMigrationTest extends TestCase {
    public function test_audit_crawler() {
        $crawler = new AuditCrawler();
        $audit = $crawler->crawl_url('https://example.com/test');
        $this->assertEquals(200, $audit['status_code']);
        $this->assertEquals(92.0, $audit['technical_score']);
        $this->assertCount(1, $audit['issues']);
    }

    public function test_migration_engine() {
        $migration = new MigrationEngine();
        $import = $migration->import_from_plugin('Rank Math');
        $this->assertEquals('Rank Math', $import['plugin']);
        $this->assertEquals(45, $import['imported_titles']);
        $this->assertEquals('SUCCESS', $import['status']);
    }
}
