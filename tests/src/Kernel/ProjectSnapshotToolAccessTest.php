<?php

declare(strict_types=1);

namespace Drupal\Tests\project_context_connector\Kernel;

use Composer\InstalledVersions;
use Drupal\KernelTests\KernelTestBase;
use Drupal\Tests\user\Traits\UserCreationTrait;

/**
 * Tests who can run the snapshot tool.
 *
 * @group project_context_connector
 */
final class ProjectSnapshotToolAccessTest extends KernelTestBase {

  use UserCreationTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'user', 'tool', 'project_context_connector'];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    if (!InstalledVersions::isInstalled('drupal/tool')) {
      $this->markTestSkipped('drupal/tool is optional and is not installed.');
    }
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installConfig(['system', 'project_context_connector']);
  }

  /**
   * Tests that only an account with the snapshot permission has access.
   */
  public function testToolRequiresSnapshotPermission(): void {
    // User 1 bypasses permission checks, so use it up first.
    $this->createUser([]);
    $denied = $this->createUser([]);
    $allowed = $this->createUser(['access project context snapshot']);
    $tool = $this->container->get('plugin.manager.tool')->createInstance('project_context_snapshot');

    $this->assertFalse($tool->access($denied));
    $this->assertTrue($tool->access($allowed));
  }

}
