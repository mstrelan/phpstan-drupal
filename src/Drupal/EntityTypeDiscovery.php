<?php declare(strict_types=1);

namespace mglaman\PHPStanDrupal\Drupal;

use FilesystemIterator;
use PhpParser\Error;
use PhpParser\Node;
use PhpParser\NodeFinder;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor\NameResolver;
use PhpParser\Parser;
use PhpParser\ParserFactory;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;
use function file_get_contents;
use function in_array;
use function is_dir;
use function ksort;
use function ltrim;
use function sort;
use function str_contains;

/**
 * Finds entity types from the EntityType attribute and its core subclasses.
 *
 * The files are parsed, not loaded, so this works before the bootstrap. Only
 * a literal ID and a storage handler given as a class constant or a string
 * are read. Entity types declared with annotations, with an attribute class
 * from outside core, or changed by hook_entity_type_alter(), are not found.
 *
 * When two classes declare the same ID, the first one found wins: directories
 * in the order given, then files in path order, then classes in file order.
 * Drupal keeps the last one, but only among installed modules, which aren't
 * known here. Files that don't parse are skipped.
 */
final class EntityTypeDiscovery
{

    private const ATTRIBUTES = [
        'Drupal\Core\Entity\Attribute\EntityType',
        'Drupal\Core\Entity\Attribute\ContentEntityType',
        'Drupal\Core\Entity\Attribute\ConfigEntityType',
    ];

    private Parser $parser;

    private NodeFinder $nodeFinder;

    public function __construct()
    {
        $this->parser = (new ParserFactory())->createForHostVersion();
        $this->nodeFinder = new NodeFinder();
    }

    /**
     * @param list<string> $directories
     *   Absolute paths to scan recursively.
     *
     * @return array<string, array{class: string, storage?: string}>
     *   Entity type definitions keyed by entity type ID, sorted by ID.
     */
    public function discover(array $directories): array
    {
        $entityTypes = [];
        foreach ($directories as $directory) {
            foreach ($this->getFiles($directory) as $path) {
                $code = file_get_contents($path);
                // Every supported attribute name ends in EntityType, whether
                // it is imported, aliased or written fully qualified.
                if ($code === false || !str_contains($code, 'EntityType')) {
                    continue;
                }
                $entityTypes += $this->discoverInCode($code);
            }
        }
        ksort($entityTypes);
        return $entityTypes;
    }

    /**
     * @return list<string>
     */
    private function getFiles(string $directory): array
    {
        if (!is_dir($directory)) {
            return [];
        }
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS | FilesystemIterator::UNIX_PATHS),
            RecursiveIteratorIterator::LEAVES_ONLY,
            RecursiveIteratorIterator::CATCH_GET_CHILD
        );
        $files = [];
        /** @var SplFileInfo $file */
        foreach ($iterator as $file) {
            if ($file->getExtension() === 'php') {
                $files[] = $file->getPathname();
            }
        }
        // The directory order depends on the filesystem.
        sort($files);
        return $files;
    }

    /**
     * @return array<string, array{class: string, storage?: string}>
     */
    private function discoverInCode(string $code): array
    {
        try {
            $nodes = $this->parser->parse($code);
        } catch (Error) {
            return [];
        }
        if ($nodes === null) {
            return [];
        }
        $nodes = (new NodeTraverser(new NameResolver()))->traverse($nodes);

        $entityTypes = [];
        /** @var Node\Stmt\Class_ $class */
        foreach ($this->nodeFinder->findInstanceOf($nodes, Node\Stmt\Class_::class) as $class) {
            if ($class->namespacedName === null) {
                continue;
            }
            $attribute = $this->getEntityTypeAttribute($class);
            if ($attribute === null) {
                continue;
            }
            $id = null;
            $definition = ['class' => $class->namespacedName->toString()];
            foreach ($attribute->args as $position => $arg) {
                $name = $arg->name?->toString();
                if (($name === 'id' || ($name === null && $position === 0)) && $arg->value instanceof Node\Scalar\String_) {
                    $id = $arg->value->value;
                }
                if ($name === 'handlers' && $arg->value instanceof Node\Expr\Array_) {
                    $storage = $this->getStorage($arg->value);
                    if ($storage !== null) {
                        $definition['storage'] = $storage;
                    }
                }
            }
            if ($id !== null) {
                $entityTypes += [$id => $definition];
            }
        }
        return $entityTypes;
    }

    /**
     * Returns the first entity type attribute, as Drupal only reads that one.
     */
    private function getEntityTypeAttribute(Node\Stmt\Class_ $class): ?Node\Attribute
    {
        foreach ($class->attrGroups as $group) {
            foreach ($group->attrs as $attribute) {
                if (in_array($attribute->name->toString(), self::ATTRIBUTES, true)) {
                    return $attribute;
                }
            }
        }
        return null;
    }

    private function getStorage(Node\Expr\Array_ $handlers): ?string
    {
        foreach ($handlers->items as $item) {
            if (!$item->key instanceof Node\Scalar\String_ || $item->key->value !== 'storage') {
                continue;
            }
            $value = $item->value;
            if ($value instanceof Node\Scalar\String_) {
                return ltrim($value->value, '\\');
            }
            if ($value instanceof Node\Expr\ClassConstFetch
                && $value->class instanceof Node\Name
                && !$value->class->isSpecialClassName()
                && $value->name instanceof Node\Identifier
                && $value->name->toLowerString() === 'class'
            ) {
                return $value->class->toString();
            }
            return null;
        }
        return null;
    }
}
