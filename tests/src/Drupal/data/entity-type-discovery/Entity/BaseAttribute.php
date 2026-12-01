<?php

declare(strict_types=1);

namespace Drupal\discovery_test\Entity;

use Drupal\Core\Entity\Attribute\EntityType;

#[EntityType(id: 'base_attribute', handlers: ['storage' => '\Drupal\discovery_test\StringStorage'])]
class BaseAttribute {

}
