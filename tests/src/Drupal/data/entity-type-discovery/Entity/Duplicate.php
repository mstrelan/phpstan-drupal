<?php

declare(strict_types=1);

namespace Drupal\discovery_test\Entity;

use Drupal\Core\Entity\Attribute\ContentEntityType;

#[ContentEntityType(id: 'duplicate')]
class DuplicateFirst {

}

#[ContentEntityType(id: 'duplicate')]
class DuplicateSecond {

}
