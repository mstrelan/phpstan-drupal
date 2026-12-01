<?php

declare(strict_types=1);

namespace Drupal\discovery_test\Entity;

use Drupal\Core\Entity\Attribute\ContentEntityType;

#[ContentEntityType(id: self::ID, label: 'Dynamic')]
class DynamicId {

  const ID = 'dynamic';

}
