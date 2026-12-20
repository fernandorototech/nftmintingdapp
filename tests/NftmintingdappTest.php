<?php
/**
 * Tests for nftmintingdapp
 */

use PHPUnit\Framework\TestCase;
use Nftmintingdapp\Nftmintingdapp;

class NftmintingdappTest extends TestCase {
    private Nftmintingdapp $instance;

    protected function setUp(): void {
        $this->instance = new Nftmintingdapp(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Nftmintingdapp::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
