<?php declare(strict_types=1);

namespace Drupal\phpstan_fixtures\Entity;

use Drupal\Core\Entity\Attribute\ContentEntityType;
use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\phpstan_fixtures\CustomContentEntityStorage;

#[ContentEntityType(
  id: 'attribute_entity_mapped_without_storage',
  label: new TranslatableMarkup('Attribute entity mapped without storage'),
  handlers: [
    'storage' => CustomContentEntityStorage::class,
  ],
)]
final class AttributeEntityMappedWithoutStorage extends ContentEntityBase {

}
