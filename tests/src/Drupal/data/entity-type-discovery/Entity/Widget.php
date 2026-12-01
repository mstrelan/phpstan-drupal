<?php

declare(strict_types=1);

namespace Drupal\discovery_test\Entity;

use Drupal\Core\Entity\Attribute\ContentEntityType;
use Drupal\Core\Entity\ContentEntityBase;
use Drupal\discovery_test\WidgetStorage;

/**
 * A docblock between the attribute and the class.
 */
#[ContentEntityType(
  id: 'widget',
  label: 'Widget',
  handlers: [
    'storage' => WidgetStorage::class,
    'access' => \Drupal\Core\Entity\EntityAccessControlHandler::class,
  ],
  )]
/**
 * Another docblock.
 */
final class Widget extends ContentEntityBase {

}
