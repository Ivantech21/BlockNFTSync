<?php
/**
 * Tests for BlockNFTSync
 */

use PHPUnit\Framework\TestCase;
use Blocknftsync\Blocknftsync;

class BlocknftsyncTest extends TestCase {
    private Blocknftsync $instance;

    protected function setUp(): void {
        $this->instance = new Blocknftsync(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Blocknftsync::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
