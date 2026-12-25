<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class RecipeImageService
{
    private const USER_AGENT = 'DapurPintarAI/1.0 (https://localhost)';

    private const STOP_WORDS_ID = [
        'resep', 'kreasi', 'masakan', 'menu', 'gurih', 'enak', 'lezat', 'nikmat',
        'spesial', 'sederhana', 'praktis', 'sehat', 'rumahan', 'ala', 'simpel',
        'sedap', 'mantap', 'hangat', 'cepat', 'mudah', 'dan', 'dengan', 'yang',
    ];

    /**
     * Kamus terjemahan bahan/hidangan Indonesia ke Inggris.
     */
    private const ID_TO_EN_MAP = [
        'udang' => 'shrimp',
        'cumi' => 'squid',
        'ikan' => 'fish',
        'ayam' => 'chicken',
        'sapi' => 'beef',
        'daging' => 'beef',
        'kambing' => 'lamb',
        'bebek' => 'duck',
        'telur' => 'egg',
        'kentang' => 'potato',
        'nasi' => 'rice',
        'goreng' => 'fried',
        'bakar' => 'grilled',
        'tumis' => 'stir fry',
        'kuah' => 'soup',
        'sup' => 'soup',
        'asam' => 'sour',
        'pedas' => 'spicy',
        'kecap' => 'soy sauce',
        'lada' => 'pepper',
        'hitam' => 'black',
        'paprika' => 'pepper',
        'sayur' => 'vegetable',
        'wortel' => 'carrot',
        'brokoli' => 'broccoli',
        'kol' => 'cabbage',
        'mie' => 'noodle',
        'mi' => 'noodle',
        'jamur' => 'mushroom',
        'tahu' => 'tofu',
        'tempe' => 'tofu',
        'keju' => 'cheese',
        'sosis' => 'sausage',
        'katsu' => 'katsu',
        'perkedel' => 'perkedel',
    ];

    /**
     * Cari dan simpan foto makanan yang paling cocok dengan judul & bahan masakan.
     */
    public function resolveAndStoreImage(string $title, string $ingredients, ?string $englishKeyword = null): ?string
    {
        $remoteUrl = $this->findFoodImageUrl($title, $ingredients, $englishKeyword);

        if (empty($remoteUrl)) {
            return null;
        }

        return $this->downloadLocally($remoteUrl, $title) ?? $remoteUrl;
    }

    /**
     * Cari URL foto makanan paling relevan dengan skor kecocokan bahan & hidangan.
     */
    public function findFoodImageUrl(string $title, string $ingredients, ?string $englishKeyword = null): ?string
    {
        $enIngredients = $this->extractTranslatedIngredients($title . ' ' . $ingredients);
        $cleanTitle = $this->stripStopWords($title);

        // 1. Cek Wikipedia khusus hidangan Indonesia yang sangat spesifik (Perkedel, Asam Pedas, Katsu, Rendang, Soto)
        if ($url = $this->searchExactIndonesianDishOnWiki($cleanTitle)) {
            return $url;
        }

        // 2. Bangun kata kunci Inggris ringkas (2-3 kata inti) lalu cari di TheMealDB & Openverse
        $searchPhrases = $this->buildEnglishSearchPhrases($englishKeyword, $enIngredients, $cleanTitle);

        // 2a. Cari di TheMealDB dengan sistem skor kecocokan bahan (100% foto masakan matang)
        if ($url = $this->searchBestMealDbMatch($searchPhrases, $enIngredients)) {
            return $url;
        }

        // 2b. Cari di Openverse Creative Commons foto makanan (misal: "shrimp fried rice", "stir fry vegetables")
        foreach ($searchPhrases as $phrase) {
            if ($url = $this->searchOpenverseFood($phrase)) {
                return $url;
            }
        }

        // 3. Fallback bahan utama tunggal di TheMealDB (misal: shrimp, squid, fish, chicken, beef, vegetable, potato)
        foreach ($enIngredients as $token) {
            if ($url = $this->searchMealDbSimple($token)) {
                return $url;
            }
        }

        return $this->fetchRandomMealDbImage();
    }

    private function stripStopWords(string $text): string
    {
        $words = preg_split('/[\s,]+/', strtolower(trim($text))) ?: [];
        $filtered = array_filter($words, fn ($w) => strlen($w) >= 2 && !in_array($w, self::STOP_WORDS_ID, true));

        return trim(implode(' ', $filtered));
    }

    private function buildEnglishSearchPhrases(?string $englishKeyword, array $enIngredients, string $cleanTitle): array
    {
        $phrases = [];

        if (!empty($englishKeyword)) {
            $cleanEn = trim(preg_replace('/[^a-zA-Z\s]/', ' ', strtolower($englishKeyword)));
            $stopEn = ['delicious', 'gourmet', 'simple', 'healthy', 'indonesian', 'traditional', 'with', 'in', 'a', 'and', 'style', 'dish', 'meal', 'savory', 'crispy'];
            $words = array_values(array_filter(explode(' ', $cleanEn), fn ($w) => strlen($w) >= 3 && !in_array($w, $stopEn, true)));

            if (count($words) >= 3) {
                $phrases[] = implode(' ', array_slice($words, 0, 3));
            }
            if (count($words) >= 2) {
                $phrases[] = implode(' ', array_slice($words, 0, 2));
            }
            if (!empty($words)) {
                $phrases[] = $words[0];
            }
        }

        // Kombinasi bahan Inggris utama (misal "shrimp rice", "chicken rice", "vegetable egg")
        if (count($enIngredients) >= 2) {
            $phrases[] = $enIngredients[0] . ' ' . $enIngredients[1];
        }
        if (!empty($enIngredients[0])) {
            $phrases[] = $enIngredients[0];
        }

        // Jika judul Indonesia spesifik (misal "nasi goreng")
        if (str_contains($cleanTitle, 'nasi goreng')) {
            array_unshift($phrases, 'fried rice');
        }

        // Pastikan kombinasi udang + nasi juga mencari "fried rice" / "prawn"
        if (in_array('shrimp', $enIngredients, true)) {
            $phrases[] = 'prawn';
        }
        if (in_array('rice', $enIngredients, true) && !in_array('fried rice', $phrases, true)) {
            $phrases[] = 'fried rice';
        }

        return array_values(array_unique(array_filter($phrases)));
    }

    private function searchExactIndonesianDishOnWiki(string $cleanTitle): ?string
    {
        $exactDishes = [
            'perkedel' => ['id', 'Perkedel'],
            'asam pedas' => ['id', 'Asam pedas'],
            'asam padeh' => ['id', 'Asam pedas'],
            'nasi goreng' => ['id', 'Nasi goreng'],
            'katsu' => ['en', 'Chicken katsu'],
            'rendang' => ['id', 'Rendang'],
            'soto' => ['id', 'Soto (makanan)'],
            'gado' => ['id', 'Gado-gado'],
            'bakso' => ['id', 'Bakso'],
            'rawon' => ['id', 'Rawon'],
            'sate' => ['id', 'Sate'],
        ];

        foreach ($exactDishes as $needle => [$lang, $wikiTitle]) {
            if (str_contains($cleanTitle, $needle)) {
                try {
                    $res = Http::timeout(6)
                        ->withHeaders(['User-Agent' => self::USER_AGENT])
                        ->get("https://{$lang}.wikipedia.org/w/api.php", [
                            'action' => 'query',
                            'titles' => $wikiTitle,
                            'prop' => 'pageimages',
                            'piprop' => 'thumbnail',
                            'pithumbsize' => 800,
                            'format' => 'json',
                        ]);

                    if ($res->successful()) {
                        $pages = $res->json()['query']['pages'] ?? [];
                        foreach ($pages as $p) {
                            $src = $p['thumbnail']['source'] ?? '';
                            if ($src && !str_contains(strtolower($src), '.svg')) {
                                return $src;
                            }
                        }
                    }
                } catch (\Throwable $e) {
                    // lanjut ke sumber berikutnya
                }
            }
        }

        return null;
    }

    private function searchBestMealDbMatch(array $phrases, array $enIngredients): ?string
    {
        $candidates = [];
        $keywords = array_unique(array_merge($enIngredients, explode(' ', implode(' ', $phrases))));
        $keywords = array_filter($keywords, fn ($k) => strlen($k) >= 3);

        if (in_array('shrimp', $keywords, true)) {
            $keywords[] = 'prawn';
            $keywords[] = 'prawns';
        }
        if (in_array('squid', $keywords, true)) {
            $keywords[] = 'calamari';
        }

        foreach (array_slice($phrases, 0, 4) as $phrase) {
            foreach (['search.php?s=', 'filter.php?i='] as $endpoint) {
                try {
                    $res = Http::timeout(6)->get('https://www.themealdb.com/api/json/v1/1/' . $endpoint . urlencode($phrase));
                    if ($res->successful() && !empty($res->json()['meals'])) {
                        foreach ($res->json()['meals'] as $meal) {
                            if (empty($meal['strMealThumb']) || empty($meal['strMeal'])) {
                                continue;
                            }
                            $mealName = strtolower($meal['strMeal']);
                            $score = 0;
                            foreach ($keywords as $kw) {
                                if (str_contains($mealName, $kw)) {
                                    $score += in_array($kw, ['shrimp', 'prawn', 'prawns', 'squid', 'fish', 'chicken', 'beef', 'potato', 'vegetable', 'egg', 'katsu'], true) ? 3 : 1;
                                }
                            }
                            $candidates[$meal['idMeal']] = [
                                'score' => $score,
                                'thumb' => $meal['strMealThumb'],
                            ];
                        }
                    }
                } catch (\Throwable $e) {
                    // abaikan timeout
                }
            }
        }

        if (empty($candidates)) {
            return null;
        }

        usort($candidates, fn ($a, $b) => $b['score'] <=> $a['score']);

        if ($candidates[0]['score'] >= 1) {
            return $candidates[0]['thumb'];
        }

        return null;
    }

    private function searchOpenverseFood(string $query): ?string
    {
        try {
            $res = Http::timeout(6)->get('https://api.openverse.org/v1/images/', [
                'q' => $query,
                'category' => 'photograph',
                'page_size' => 5,
            ]);

            if (!$res->successful()) {
                return null;
            }

            foreach (($res->json()['results'] ?? []) as $item) {
                $url = $item['url'] ?? '';
                $title = strtolower($item['title'] ?? '');
                if (empty($url)) {
                    continue;
                }
                if (str_contains($title, 'menu') || str_contains($title, 'logo') || str_contains($title, 'sign')) {
                    continue;
                }
                return $url;
            }
        } catch (\Throwable $e) {
            return null;
        }

        return null;
    }

    private function searchMealDbSimple(string $query): ?string
    {
        foreach (['search.php?s=', 'filter.php?i='] as $endpoint) {
            try {
                $res = Http::timeout(6)->get('https://www.themealdb.com/api/json/v1/1/' . $endpoint . urlencode($query));
                if ($res->successful() && !empty($res->json()['meals'])) {
                    return $res->json()['meals'][0]['strMealThumb'] ?? null;
                }
            } catch (\Throwable $e) {
                // lanjut
            }
        }

        return null;
    }

    private function fetchRandomMealDbImage(): ?string
    {
        try {
            $res = Http::timeout(6)->get('https://www.themealdb.com/api/json/v1/1/random.php');
            if ($res->successful()) {
                return $res->json()['meals'][0]['strMealThumb'] ?? null;
            }
        } catch (\Throwable $e) {
            return null;
        }

        return null;
    }

    private function extractTranslatedIngredients(string $text): array
    {
        $clean = strtolower(preg_replace('/[^a-zA-Z\s]/', ' ', $text));
        $tokens = array_values(array_unique(array_filter(explode(' ', $clean))));

        $results = [];
        $priorityOrder = [
            'udang', 'cumi', 'ikan', 'ayam', 'sapi', 'daging', 'kambing', 'bebek',
            'katsu', 'perkedel', 'telur', 'kentang', 'mie', 'mi', 'tahu', 'tempe',
            'jamur', 'wortel', 'brokoli', 'kol', 'sayur', 'nasi', 'goreng', 'tumis', 'sup', 'kuah',
        ];

        foreach ($priorityOrder as $key) {
            if (in_array($key, $tokens, true) && isset(self::ID_TO_EN_MAP[$key])) {
                $val = self::ID_TO_EN_MAP[$key];
                if (!in_array($val, $results, true)) {
                    $results[] = $val;
                }
            }
        }

        return $results;
    }

    private function downloadLocally(string $url, string $title): ?string
    {
        try {
            $res = Http::timeout(10)
                ->withHeaders(['User-Agent' => self::USER_AGENT])
                ->get($url);

            if (!$res->successful()) {
                return null;
            }

            $contentType = strtolower($res->header('Content-Type') ?? '');
            $body = $res->body();

            if (!str_starts_with($contentType, 'image/') || strlen($body) < 3000) {
                return null;
            }

            $ext = match (true) {
                str_contains($contentType, 'png') => 'png',
                str_contains($contentType, 'webp') => 'webp',
                default => 'jpg',
            };

            $dir = public_path('images/recipes');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }

            $slug = Str::slug(Str::limit($title, 40, '')) ?: 'resep';
            $filename = $slug . '-' . Str::lower(Str::random(6)) . '.' . $ext;

            File::put($dir . DIRECTORY_SEPARATOR . $filename, $body);

            return '/images/recipes/' . $filename;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
