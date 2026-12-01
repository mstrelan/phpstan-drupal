<?php

declare(strict_types=1);

namespace mglaman\PHPStanDrupal\Tests\Drupal;

use mglaman\PHPStanDrupal\Drupal\DrupalSite;
use mglaman\PHPStanDrupal\Drupal\Extension;
use PHPUnit\Framework\TestCase;

final class DrupalSiteTest extends TestCase
{

    public function testGetEntityTypesOnlyScansEntityDirectories(): void
    {
        $site = new class extends DrupalSite {
            public function getRoot(): string
            {
                return __DIR__ . '/data/entity-type-site';
            }

            public function getModules(): array
            {
                return [new Extension($this->getRoot(), 'module', 'modules/scanned/scanned.info.yml')];
            }
        };

        self::assertSame([
            'core_thing' => ['class' => 'Drupal\Core\Thing\Entity\CoreThing'],
            'module_thing' => ['class' => 'Drupal\scanned\Entity\Sub\ModuleThing'],
        ], $site->getEntityTypes());
    }
}
