<?php

declare(strict_types=1);

namespace Drupal\discovery_test\Entity;

use Drupal\Core\Entity\Attribute\ContentEntityType;
use Drupal\discovery_test\WidgetStorage;

#[ContentEntityType(id: 'storage_constant', handlers: ['storage' => WidgetStorage::NAME])]
class StorageConstant {

}

#[ContentEntityType(id: 'storage_self', handlers: ['storage' => self::class])]
class StorageSelf {

}
