<?php

declare(strict_types=1);

namespace mglaman\PHPStanDrupal\Tests\Drupal;

use mglaman\PHPStanDrupal\Drupal\EntityTypeDiscovery;
use PHPUnit\Framework\TestCase;

final class EntityTypeDiscoveryTest extends TestCase
{

    public function testDiscover(): void
    {
        $entityTypes = (new EntityTypeDiscovery())->discover([
            __DIR__ . '/data/entity-type-discovery',
            __DIR__ . '/data/entity-type-discovery-clash',
            __DIR__ . '/data/does-not-exist',
        ]);

        self::assertSame([
            'base_attribute' => [
                'class' => 'Drupal\discovery_test\Entity\BaseAttribute',
                'storage' => 'Drupal\discovery_test\StringStorage',
            ],
            'duplicate' => [
                'class' => 'Drupal\discovery_test\Entity\DuplicateFirst',
            ],
            'group_use' => [
                'class' => 'Drupal\discovery_test\Entity\GroupUse',
            ],
            'partial_namespace' => [
                'class' => 'Drupal\discovery_test\Entity\PartialNamespace',
            ],
            'positional' => [
                'class' => 'Drupal\discovery_test\Entity\Positional',
            ],
            'storage_constant' => [
                'class' => 'Drupal\discovery_test\Entity\StorageConstant',
            ],
            'storage_self' => [
                'class' => 'Drupal\discovery_test\Entity\StorageSelf',
            ],
            'widget' => [
                'class' => 'Drupal\discovery_test\Entity\Widget',
                'storage' => 'Drupal\discovery_test\WidgetStorage',
            ],
            'widget_type' => [
                'class' => 'Drupal\discovery_test\Entity\WidgetType',
            ],
        ], $entityTypes);
    }
}
