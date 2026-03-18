<?php
/**
 * LanguageModel
 * Handles loading and saving PHP translation arrays
 */
class LanguageModel extends Model {
    
    public function getTranslations(string $lang): array {
        $file = base_app . "app/lang/{$lang}.php";
        if (file_exists($file)) {
            return include $file;
        }
        return [];
    }

    public function saveTranslations(string $lang, array $data): bool {
        $file = base_app . "app/lang/{$lang}.php";
        
        $content = "<?php\n";
        $content .= "// " . ($lang === 'en' ? 'English' : 'Luganda') . " Translations\n";
        $content .= "return [\n";
        
        foreach ($data as $key => $val) {
            $safeVal = str_replace("'", "\'", $val);
            $content .= "    '{$key}' => '{$safeVal}',\n";
        }
        
        $content .= "];\n";
        
        return (bool)file_put_contents($file, $content);
    }

    public function getAll(): array {
        $en = $this->getTranslations('en');
        $lg = $this->getTranslations('lg');
        
        $merged = [];
        $allKeys = array_unique(array_merge(array_keys($en), array_keys($lg)));
        
        foreach ($allKeys as $key) {
            $merged[] = [
                'key' => $key,
                'en'  => $en[$key] ?? '',
                'lg'  => $lg[$key] ?? ''
            ];
        }
        
        return $merged;
    }
}
