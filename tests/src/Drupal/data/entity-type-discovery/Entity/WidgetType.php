<?php

declare(strict_types=1);

namespace Drupal\discovery_test\Entity;

use Drupal\Core\Entity\Attribute\ConfigEntityType as Config;
use Drupal\Core\Config\Entity\ConfigEntityBundleBase;

#[Config(id: 'widget_type', label: 'Widget type')]
class WidgetType extends ConfigEntityBundleBase {

}
