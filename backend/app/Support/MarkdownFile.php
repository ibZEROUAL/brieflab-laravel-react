<?php

namespace App\Support;

use Symfony\Component\Yaml\Yaml;

/**
 * Fichier markdown découpé en front matter YAML (métadonnées) et corps.
 *
 * ---
 * titre: Mon document
 * type: guide
 * ---
 * # Contenu markdown…
 */
final readonly class MarkdownFile
{
    private const FRONT_MATTER_PATTERN = '/\A(?:\xEF\xBB\xBF)?---\R(.*?)\R---\R?(.*)\z/s';

    /**
     * @param  array<string, mixed>  $meta
     */
    public function __construct(
        public array $meta,
        public string $body,
    ) {}

    public static function parse(string $raw): self
    {
        if (! preg_match(self::FRONT_MATTER_PATTERN, $raw, $matches)) {
            return new self([], trim($raw));
        }

        $meta = Yaml::parse($matches[1]);

        return new self(is_array($meta) ? $meta : [], trim($matches[2]));
    }

    public static function fromPath(string $path): self
    {
        return self::parse((string) file_get_contents($path));
    }
}
