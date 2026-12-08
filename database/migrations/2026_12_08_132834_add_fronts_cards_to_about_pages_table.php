<?php

use App\Models\AboutPage;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('about_pages', function (Blueprint $table) {
            $table->json('fronts_cards')->nullable()->after('fronts_image_alt');
        });

        if (! Schema::hasTable('about_pages')) {
            return;
        }

        $defaults = AboutPage::defaultFrontCards();
        $cards = $defaults;

        if (Schema::hasTable('solutions')) {
            $solutions = DB::table('solutions')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['name', 'intro', 'link_label']);

            if ($solutions->isNotEmpty()) {
                $cards = $solutions
                    ->map(static fn (object $solution): array => [
                        'title' => (string) $solution->name,
                        'text' => (string) $solution->intro,
                        'link_label' => (string) $solution->link_label,
                        'link_url' => '/contato',
                    ])
                    ->values()
                    ->all();
            }
        }

        foreach (DB::table('about_pages')->select('id')->cursor() as $page) {
            DB::table('about_pages')->where('id', $page->id)->update([
                'fronts_cards' => json_encode($cards, JSON_UNESCAPED_UNICODE),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('about_pages', function (Blueprint $table) {
            $table->dropColumn('fronts_cards');
        });
    }
};
