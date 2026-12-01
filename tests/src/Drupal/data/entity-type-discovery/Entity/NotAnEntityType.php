<?php

declare(strict_types=1);

namespace Drupal\discovery_test\Entity;

use Drupal\Core\Entity\Attribute\Bundle;

// Mentions ContentEntityType( in a comment only.
#[Bundle(entityType: 'widget', bundle: 'red')]
class NotAnEntityType extends Widget {

}
