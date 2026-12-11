<?php

namespace App\Models;

use App\Traits\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * A page of a headless (external) website managed from the CMS.
 *
 * kind = "system": the page is built in the front end's code. The CMS manages its
 *                  SEO overrides, visibility and `content`: replacement wording and
 *                  pictures for the fields the website lists as editable
 *                  (GET {website}/api/cms/content). A field left out keeps the
 *                  website's original text.
 * kind = "custom": the page is built entirely from CMS content blocks (a "form"
 *                  block connects any Form Center form) and is rendered by the
 *                  front end's catch-all page renderer.
 *
 * Every editable attribute lives in the `draft` JSON; publishing copies it to
 * `published`, which is all the public API ever serves.
 */
class WebsitePage extends Model
{
    use BelongsToOrganization;

    public const KIND_SYSTEM = 'system';

    public const KIND_CUSTOM = 'custom';

    public const BLOCK_TYPES = ['hero', 'rich_text', 'image_text', 'features', 'stats', 'faq', 'form', 'cta'];

    protected $fillable = ['organization_id', 'kind', 'path', 'draft', 'published', 'published_at', 'sort_order'];

    protected $casts = [
        'draft' => 'array',
        'published' => 'array',
        'published_at' => 'datetime',
    ];

    public static function blankDraft(): array
    {
        return [
            'title' => '',
            'path' => '',
            'hidden' => false,
            'seo' => ['title' => '', 'description' => '', 'og_image' => '', 'noindex' => false],
            'blocks' => [],
            'content' => [],
        ];
    }

    /** Normalise and validate-by-construction an incoming draft payload. */
    public static function normaliseDraft(array $input, string $kind): array
    {
        $blank = self::blankDraft();
        $draft = array_replace_recursive($blank, array_intersect_key($input, $blank));

        $draft['title'] = Str::limit(trim((string) $draft['title']), 160, '');
        $draft['path'] = self::normalisePath((string) $draft['path']);
        $draft['hidden'] = (bool) $draft['hidden'];

        $draft['seo']['noindex'] = (bool) $draft['seo']['noindex'];
        foreach (['title', 'description', 'og_image'] as $key) {
            $draft['seo'][$key] = Str::limit(trim((string) $draft['seo'][$key]), 500, '');
        }

        $draft = self::normaliseVisibility($draft, $kind);

        // System pages are rendered by code; blocks are only meaningful for custom pages,
        // and editable wording (content) only for system pages.
        $draft['blocks'] = $kind === self::KIND_CUSTOM ? self::normaliseBlocks($input['blocks'] ?? []) : [];
        $draft['content'] = $kind === self::KIND_SYSTEM ? self::normaliseContent($input['content'] ?? []) : [];

        return $draft;
    }

    /**
     * The editor offers visibility as one choice, so the two stored flags must agree.
     *
     * Built-in pages: "Hidden from search" = hidden + noindex (both mean "no index, not in
     * the sitemap" for a page rendered by code). A page with only one flag set is treated
     * as hidden and both flags are switched on.
     * Custom pages: `hidden` takes the page offline (404), which also implies noindex.
     * `noindex` alone keeps the page reachable but out of search and the sitemap.
     */
    public static function normaliseVisibility(array $draft, string $kind): array
    {
        if ($kind === self::KIND_SYSTEM) {
            $hide = $draft['hidden'] || $draft['seo']['noindex'];
            $draft['hidden'] = $hide;
            $draft['seo']['noindex'] = $hide;
        } elseif ($draft['hidden']) {
            $draft['seo']['noindex'] = true;
        }

        return $draft;
    }

    public static function normalisePath(string $path): string
    {
        $path = Str::lower(trim($path));
        $path = preg_replace('#[^a-z0-9/_-]+#', '-', $path) ?? '';
        $path = '/'.trim(preg_replace('#/+#', '/', $path) ?? '', '/-');

        return $path;
    }

    private static function normaliseBlocks(mixed $blocks): array
    {
        if (! is_array($blocks)) {
            return [];
        }

        $clean = [];
        foreach (array_slice(array_values($blocks), 0, 40) as $block) {
            if (! is_array($block) || ! in_array($block['type'] ?? null, self::BLOCK_TYPES, true)) {
                continue;
            }

            $clean[] = [
                'id' => preg_match('/^[a-z0-9]{6,32}$/', (string) ($block['id'] ?? '')) ? $block['id'] : Str::lower(Str::random(10)),
                'type' => $block['type'],
                'data' => self::cleanValue($block['data'] ?? [], 0),
            ];
        }

        return $clean;
    }

    /**
     * Built-in page wording: field key => text, or a list of items (each item: field key => text).
     * Only fields that differ from the website's original are sent; empty values are dropped so the
     * website falls back to its own text.
     */
    private static function normaliseContent(mixed $content): array
    {
        if (! is_array($content)) {
            return [];
        }

        $clean = [];
        foreach (array_slice($content, 0, 300, true) as $key => $value) {
            if (! is_string($key) || ! preg_match('/^[a-z][a-z0-9_]{0,63}$/', $key)) {
                continue;
            }
            if (is_string($value)) {
                if (trim($value) !== '') {
                    $clean[$key] = Str::limit($value, 20000, '');
                }
            } elseif (is_array($value) && array_is_list($value)) {
                $items = [];
                foreach (array_slice($value, 0, 60) as $item) {
                    if (! is_array($item)) {
                        continue;
                    }
                    $row = [];
                    foreach (array_slice($item, 0, 30, true) as $k => $v) {
                        if (is_string($k) && preg_match('/^[a-z][a-z0-9_]{0,63}$/', $k) && is_scalar($v)) {
                            $row[$k] = Str::limit((string) $v, 20000, '');
                        }
                    }
                    $items[] = $row;
                }
                $clean[$key] = $items;
            }
        }
        ksort($clean);

        return $clean;
    }

    /** Keep block data to plain strings/bools/numbers/lists, bounded in depth and size. */
    private static function cleanValue(mixed $value, int $depth): mixed
    {
        if (is_array($value)) {
            if ($depth > 3) {
                return [];
            }
            $out = [];
            foreach (array_slice($value, 0, 60, true) as $k => $v) {
                $key = is_int($k) ? $k : Str::limit(preg_replace('/[^a-z0-9_]/i', '', (string) $k) ?? '', 40, '');
                $out[$key] = self::cleanValue($v, $depth + 1);
            }

            return array_is_list($value) ? array_values($out) : $out;
        }

        if (is_bool($value) || is_int($value) || is_float($value) || $value === null) {
            return $value;
        }

        return Str::limit((string) $value, 20000, '');
    }

    public function isPublished(): bool
    {
        return ! empty($this->published);
    }

    public function hasUnpublishedChanges(): bool
    {
        return json_encode($this->draft) !== json_encode($this->published);
    }

    public function publish(): void
    {
        $this->published = $this->draft;
        $this->path = $this->draft['path'] ?? $this->path;
        $this->published_at = now();
        $this->save();
    }

    public function discard(): void
    {
        if ($this->published) {
            $this->draft = $this->published;
            $this->save();
        }
    }

    /** Admin-facing representation. */
    public function toAdminArray(): array
    {
        return [
            'id' => $this->id,
            'kind' => $this->kind,
            'draft' => $this->draft,
            'is_published' => $this->isPublished(),
            'has_changes' => $this->hasUnpublishedChanges(),
            'published_path' => $this->path,
            'published_at' => $this->published_at?->toIso8601String(),
            'sort_order' => $this->sort_order,
        ];
    }

    /** Public API representation of one version (draft or published). */
    public static function toPublicArray(self $page, array $version): array
    {
        return [
            'id' => $page->id,
            'kind' => $page->kind,
            'path' => $version['path'] ?? $page->path,
            'title' => $version['title'] ?? '',
            'hidden' => (bool) ($version['hidden'] ?? false),
            'seo' => $version['seo'] ?? [],
            'blocks' => $version['blocks'] ?? [],
            // An object even when empty, so the website can always read content[key].
            'content' => (object) ($version['content'] ?? []),
            'updated_at' => ($page->published_at ?? $page->updated_at)?->toIso8601String(),
        ];
    }
}
