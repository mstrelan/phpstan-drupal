<?php declare(strict_types=1);

namespace mglaman\PHPStanDrupal\Drupal;

use PHPStan\Analyser\ResultCache\ResultCacheValueExtension;
use function hash;
use function serialize;

/**
 * Re-analyzes the files asking about an entity type when its discovery changes.
 *
 * The key is the entity type ID, or ALL for files that compare against every
 * entity type. Only discovered entity types count: the configured mapping is
 * part of the PHPStan configuration, which already invalidates the cache.
 */
final class EntityTypeResultCacheValueExtension implements ResultCacheValueExtension
{

    public const ALL = '*';

    private const MISSING = 'missing';

    public function __construct(
        private readonly DrupalSite $site
    ) {
    }

    public function getValue(string $key): string
    {
        $entityTypes = $this->site->getEntityTypes();
        if ($key === self::ALL) {
            return hash('sha256', serialize($entityTypes));
        }
        if (!isset($entityTypes[$key])) {
            return self::MISSING;
        }
        return hash('sha256', serialize($entityTypes[$key]));
    }

    public function keyToResultCache(string $key): string
    {
        return $key;
    }

    public function keyFromResultCache(string $storedKey): string
    {
        return $storedKey;
    }
}
