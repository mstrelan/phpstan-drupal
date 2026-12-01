<?php

declare(strict_types=1);

namespace mglaman\PHPStanDrupal\Tests\Drupal;

use mglaman\PHPStanDrupal\Drupal\DrupalSite;
use mglaman\PHPStanDrupal\Drupal\EntityDataRepository;
use PHPUnit\Framework\TestCase;

final class EntityDataRepositoryTest extends TestCase
{

    public function testGetUnknownEntityTypeIdIsNotRemembered(): void
    {
        $repository = new EntityDataRepository([
            'node' => ['class' => 'Drupal\node\Entity\Node'],
        ]);

        self::assertNull($repository->get('nodee')->getClassType());
        self::assertSame(['node'], $repository->getAllEntityTypeIds());
    }

    public function testGetKnownEntityTypeId(): void
    {
        $repository = new EntityDataRepository([
            'node' => ['class' => 'Drupal\node\Entity\Node'],
        ]);

        self::assertSame('Drupal\node\Entity\Node', $repository->get('node')->getClassType()?->getClassName());
        self::assertNull($repository->get('nodee')->getClassType());
    }

    public function testConfiguredMappingWinsOverDiscovered(): void
    {
        $site = $this->createMock(DrupalSite::class);
        $site->method('getEntityTypes')->willReturn([
            'entity_view_display' => ['class' => 'Drupal\Core\Entity\Entity\EntityViewDisplay'],
            'widget' => ['class' => 'Drupal\discovery_test\Entity\Widget'],
        ]);
        $repository = new EntityDataRepository([
            'entity_view_display' => ['class' => 'Drupal\layout_builder\Entity\LayoutBuilderEntityViewDisplay'],
        ], $site);

        self::assertSame('Drupal\layout_builder\Entity\LayoutBuilderEntityViewDisplay', $repository->get('entity_view_display')->getClassType()?->getClassName());
        self::assertSame('Drupal\discovery_test\Entity\Widget', $repository->get('widget')->getClassType()?->getClassName());
    }

    public function testEmptyMapping(): void
    {
        self::assertSame([], (new EntityDataRepository([]))->getAllEntityTypeIds());
    }
}
