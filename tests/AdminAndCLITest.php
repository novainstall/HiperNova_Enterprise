<?php

namespace NovaSEOAI\Tests;

use PHPUnit\Framework\TestCase;
use NovaSEOAI\CLI\Command;
use NovaSEOAI\Modules\Dashboard\DashboardController;

class AdminAndCLITest extends TestCase {
    public function test_cli_command_instantiation() {
        $cli = new Command();
        $this->assertInstanceOf(Command::class, $cli);
    }

    public function test_dashboard_controller_instantiation() {
        $dashboard = new DashboardController();
        $this->assertInstanceOf(DashboardController::class, $dashboard);
    }
}
