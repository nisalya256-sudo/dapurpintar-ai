<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Recipe;
use App\Services\RecipeImageService;

class RecipeController extends Controller
{
    private const GUEST_RECIPE_LIMIT = 2;

    private function databaseFailureResponse(QueryException $exception, string $operation)
    {
        $sqlState = (string) $exception->getCode();
        $databaseError = strtolower($exception->getPrevious()?->getMessage() ?? '');

        Log::error('Recipe database operation failed.', [
            'operation' => $operation,
            'exception_class' => get_class($exception),
            'sql_state' => $sqlState,
            'connection' => $exception->getConnectionName(),
            'query' => $exception->getSql(),
            'database_error' => $exception->getPrevious()?->getMessage(),
        ]);

        $missingTable = in_array($sqlState, ['42P01', '42S02'], true)
            || str_contains($databaseError, 'no such table');

        $message = $missingTable
            ? 'Skema database belum lengkap: tabel yang diperlukan tidak tersedia. Jalankan php artisan migrate --force, lalu coba lagi.'
            : 'Operasi database gagal. Periksa koneksi database dan log Laravel untuk detailnya.';

        return response($message, 503);
    }

    /**
     * Hitung jumlah resep yang sudah diminta oleh tamu (berdasarkan session & cookie).
     */
    private function getGuestRecipeCount(Request $request): int
    {
        $sessionCount = $request->hasSession() ? (int) $request->session()->get('guest_recipe_count', 0) : 0;
        $cookieCount = (int) $request->cookie('dp_guest_recipes', 0);

        return max($sessionCount, $cookieCount);
    }

    public function index(Request $request)
    {
        try {
            $recipes = Recipe::latest()->get();
        } catch (QueryException $exception) {
            return $this->databaseFailureResponse($exception, 'list recipes');
        }

        $guestLimit = self::GUEST_RECIPE_LIMIT;
        $guestUsed = auth()->check() ? 0 : $this->getGuestRecipeCount($request);
        $guestRemaining = max(0, $guestLimit - $guestUsed);
        $isGuestLimited = !auth()->check() && $guestRemaining === 0;

        return view('recipes.index', compact(
            'recipes',
            'guestLimit',
            'guestUsed',
            'guestRemaining',
            'isGuestLimited'
        ));
    }

    public function store(Request $request)
    {
        if (!auth()->check() && $this->getGuestRecipeCount($request) >= self::GUEST_RECIPE_LIMIT) {
            return redirect()->route('login')->with(
                'warning',
                'Kuota coba gratis (2 resep) untuk tamu sudah habis. Silakan masuk atau daftar akun untuk terus membuat resep AI tanpa batas!'
            );
        }

        $validated = $request->validate([
            'ingredients' => ['required', 'string', 'max:500'],
        ], [
            'ingredients.required' => 'Masukkan minimal satu bahan terlebih dahulu!',
        ]);

        $userInput = $validated['ingredients'];
        $apiKey = env('GEMINI_API_KEY');
        $rawText = null;

        // Prompt terstruktur untuk menghasilkan resep dan visual masakan
        $prompt = "Buatkan resep masakan yang lezat, praktis, dan terstruktur berdasarkan bahan: {$userInput}.\n" .
                  "PENTING: Gunakan format persis berikut:\n" .
                  "Baris 1: Tuliskan nama hidangan saja tanpa tanda baca markdown (contoh: Nasi Goreng Ayam Kecap)\n" .
                  "Baris 2: [IMAGE_KEYWORD] tuliskan 2-3 kata kunci nama hidangan tersebut dalam bahasa Inggris yang sederhana dan akurat untuk pencarian foto (contoh: [IMAGE_KEYWORD] shrimp fried rice)\n" .
                  "Baris berikutnya: Resep lengkap dalam bahasa Indonesia dengan Bahan dan Langkah Memasak.";

        // Coba panggil model Gemini (mendukung gemini-3.5-flash-lite / gemini-3.5-flash)
        $models = ['gemini-3.5-flash-lite', 'gemini-3.5-flash'];
        
        foreach ($models as $model) {
            try {
                $response = Http::withOptions(['timeout' => 20])
                    ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . $apiKey, [
                        'contents' => [
                            [
                                'parts' => [
                                    ['text' => $prompt]
                                ]
                            ]
                        ]
                    ]);

                if ($response->successful()) {
                    $aiResult = $response->json();
                    if (!empty($aiResult['candidates'][0]['content']['parts'][0]['text'])) {
                        $rawText = $aiResult['candidates'][0]['content']['parts'][0]['text'];
                        break;
                    }
                }
            } catch (\Exception $e) {
                // Lanjut ke model berikutnya jika timeout / error
            }
        }

        $title = 'Resep Kreasi ' . $userInput;
        $imageKeyword = $userInput . ' gourmet cooked dish';
        $recipeContent = $rawText;

        if (!empty($rawText)) {
            $lines = explode("\n", trim($rawText));
            
            // Ambil judul dari baris pertama
            if (isset($lines[0])) {
                $cleanTitle = trim(preg_replace('/^[#*\s]+|[#*\s]+$/', '', $lines[0]));
                if (!empty($cleanTitle) && strlen($cleanTitle) < 100) {
                    $title = $cleanTitle;
                }
            }

            // Ambil kata kunci gambar masakan
            foreach ($lines as $idx => $line) {
                if (stripos($line, '[IMAGE_KEYWORD]') !== false) {
                    $cleanKw = trim(str_ireplace('[IMAGE_KEYWORD]', '', $line));
                    if (!empty($cleanKw)) {
                        $imageKeyword = $cleanKw;
                    }
                    unset($lines[$idx]);
                    if (isset($lines[0])) {
                        unset($lines[0]);
                    }
                    $recipeContent = trim(implode("\n", $lines));
                    break;
                }
            }
        } else {
            // Jika API tidak merespon / kuota habis, gunakan template otomatis agar tidak kosong
            $recipeContent = "### Rekomendasi Resep DapurPintar AI\n\n" .
                             "**Bahan Utama:** " . $userInput . "\n\n" .
                             "**Bahan Tambahan:** Minyak goreng, garam, gula, bawang merah, bawang putih, dan penyedap rasa secukupnya.\n\n" .
                             "**Cara Memasak:**\n" .
                             "1. Cuci bersih semua bahan utama yang disiapkan.\n" .
                             "2. Iris tipis bumbu bawang merah dan bawang putih.\n" .
                             "3. Panaskan wajan dengan 2 sendok makan minyak goreng di atas api sedang.\n" .
                             "4. Tumis bumbu hingga tercium aroma harum.\n" .
                             "5. Masukkan bahan utama (" . $userInput . "), aduk rata hingga setengah matang.\n" .
                             "6. Beri sedikit garam, gula, dan penyedap rasa sesuai selera.\n" .
                             "7. Masak selama 10-15 menit hingga matang sempurna.\n" .
                             "8. Angkat dan sajikan selagi hangat!";
        }

        // Cari dan simpan foto hidangan masakan yang relevan (tersimpan lokal agar selalu tampil cepat)
        $imageService = new RecipeImageService();
        $imageUrl = $imageService->resolveAndStoreImage($title, $userInput, $imageKeyword);

        // Simpan ke database
        try {
            Recipe::create([
                'user_id' => auth()->id(),
                'title' => $title,
                'ingredients' => $userInput,
                'content' => $recipeContent,
                'image_url' => $imageUrl
            ]);
        } catch (QueryException $exception) {
            return $this->databaseFailureResponse($exception, 'store recipe');
        }

        $redirect = redirect()->route('recipes.index');

        if (!auth()->check()) {
            $newGuestCount = $this->getGuestRecipeCount($request) + 1;
            if ($request->hasSession()) {
                $request->session()->put('guest_recipe_count', $newGuestCount);
            }
            $redirect->withCookie(cookie('dp_guest_recipes', (string) $newGuestCount, 60 * 24 * 30));
        }

        return $redirect;
    }

    public function destroy($id)
    {
        try {
            $recipe = Recipe::findOrFail($id);

            if (!empty($recipe->image_url) && str_starts_with($recipe->image_url, '/images/recipes/')) {
                $localPath = public_path(ltrim($recipe->image_url, '/'));
                if (File::exists($localPath)) {
                    File::delete($localPath);
                }
            }

            $recipe->delete();
        } catch (QueryException $exception) {
            return $this->databaseFailureResponse($exception, 'delete recipe');
        }

        return redirect()->back();
    }
}