<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const BRAND_REPLACEMENTS = [
        ['Astro Kundan', 'Astrologer Kundan Swami'],
        ['ASTRO KUNDAN', 'ASTROLOGER KUNDAN SWAMI'],
    ];

    public function up(): void
    {
        foreach (self::BRAND_REPLACEMENTS as [$oldName, $newName]) {
            $this->replaceBrandText($oldName, $newName);
        }
        $this->flushSettingCache();
    }

    public function down(): void
    {
        foreach (array_reverse(self::BRAND_REPLACEMENTS) as [$oldName, $newName]) {
            $this->replaceBrandText($newName, $oldName);
        }
        $this->flushSettingCache();
    }

    private function replaceBrandText(string $oldName, string $newName): void
    {
        $columnsByTable = [
            'settings' => ['value'],
            'categories' => ['name', 'description'],
            'pages' => ['title', 'content'],
            'posts' => ['title', 'content'],
            'services' => ['title', 'description', 'content'],
            'seo_metadatas' => [
                'meta_title', 'meta_description', 'meta_keywords', 'focus_keyword',
                'og_title', 'og_description', 'faqs', 'schema_data',
            ],
        ];

        foreach ($columnsByTable as $table => $columns) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            foreach ($columns as $column) {
                if (!Schema::hasColumn($table, $column)) {
                    continue;
                }

                $query = DB::table($table)
                    ->select(['id', $column])
                    ->whereNotNull($column)
                    ->orderBy('id');

                if (!in_array($column, ['faqs', 'schema_data'], true)) {
                    $query->where($column, 'like', '%' . $oldName . '%');
                }

                $query->chunkById(100, function ($rows) use ($table, $column, $oldName, $newName) {
                    foreach ($rows as $row) {
                        $originalValue = (string) $row->{$column};
                        if (!str_contains($originalValue, $oldName)) {
                            continue;
                        }

                        $updatedValue = str_replace($oldName, $newName, $originalValue);

                        DB::table($table)
                            ->where('id', $row->id)
                            ->update([$column => $updatedValue]);
                    }
                });
            }
        }
    }

    private function flushSettingCache(): void
    {
        if (!Schema::hasTable('settings')) {
            return;
        }

        foreach (DB::table('settings')->pluck('key') as $key) {
            Cache::forget('setting.' . $key);
        }
    }
};
