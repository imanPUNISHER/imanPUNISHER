<?php

use App\Support\EnglishContent;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->string('title_en')->nullable();
            $table->longText('body_en')->nullable();
            $table->string('meta_title_en')->nullable();
            $table->string('meta_description_en', 300)->nullable();
        });

        Schema::table('portfolios', function (Blueprint $table) {
            $table->string('title_en')->nullable();
            $table->string('excerpt_en', 300)->nullable();
            $table->text('description_en')->nullable();
            $table->string('client_name_en')->nullable();
        });

        foreach (EnglishContent::pages() as $slug => $page) {
            DB::table('pages')->where('slug', $slug)->whereNull('title_en')->update([
                'title_en' => $page['title_en'],
                'body_en' => $page['body_en'],
                'meta_title_en' => $page['meta_title_en'],
                'meta_description_en' => $page['meta_description_en'],
            ]);
        }

        foreach (EnglishContent::portfolios() as $project) {
            DB::table('portfolios')->where('slug', $project['slug'])->whereNull('title_en')->update([
                'title_en' => $project['title_en'],
                'excerpt_en' => $project['excerpt_en'],
                'description_en' => $project['description_en'],
                'client_name_en' => $project['client_name_en'],
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'body_en', 'meta_title_en', 'meta_description_en']);
        });

        Schema::table('portfolios', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'excerpt_en', 'description_en', 'client_name_en']);
        });
    }
};
