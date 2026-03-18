<?php class BlogModel extends Model {

    public function getAll(int $limit = 0, bool $featuredOnly = false, string $category = ''): array {
        return $this->callSP('sp_get_blogs', [$limit, (int)$featuredOnly, $category]);
    }

    public function getBySlug(string $slug): ?array {
        return $this->callSPRow('sp_get_blog_by_slug', [$slug]);
    }

    public function save(int $id, array $d, string $bannerPath = ''): ?array {
        $slug = $id === 0 ? $this->slugify($d['title']) : ($d['slug'] ?? $this->slugify($d['title']));
        return $this->callSPRow('sp_save_blog', [
            $id, $d['title'], $slug, $d['content'] ?? '',
            $d['excerpt'] ?? substr(strip_tags($d['content'] ?? ''), 0, 200),
            $bannerPath, $d['category'] ?? 'News',
            $d['meta_description'] ?? '', $d['keywords'] ?? '',
            $d['author_id'] ?? null,
            (int)($d['is_featured'] ?? 0), (int)($d['status'] ?? 1),
        ]);
    }

    public function delete(int $id): array {
        return $this->callSPRow('sp_delete_blog', [$id]) ?? [];
    }

    public function incrementViews(int $id): void {
        $this->callSPExec('sp_increment_blog_views', [$id]);
    }

    private function slugify(string $text): string {
        $text = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $text)));
        return rtrim($text, '-') . '-' . time();
    }
}
