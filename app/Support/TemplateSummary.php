<?php

namespace App\Support;

use App\Models\Template;

class TemplateSummary
{
    public static function sections(Template $template): array
    {
        return collect($template->form_schema['sections'] ?? [])
            ->map(fn(array $section): string => $section['label'] ?? $section['key'])
            ->values()
            ->all();
    }

    public static function fieldCount(Template $template): int
    {
        return collect($template->form_schema['sections'] ?? [])
            ->sum(fn(array $section): int => collect($section['fields'] ?? [])
                ->reject(fn(array $field): bool => $field['derived'] ?? false)
                ->count());
    }

    public static function text(Template $template): string
    {
        return count(self::sections($template)) . ' bagian · ' . self::fieldCount($template) . ' isian';
    }
}
