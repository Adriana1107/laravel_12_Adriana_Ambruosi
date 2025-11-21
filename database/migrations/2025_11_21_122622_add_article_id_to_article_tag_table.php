<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
    {
        Schema::table('article_tag', function (Blueprint $table) {
            if (!Schema::hasColumn('article_tag', 'article_id')) {
                $table->unsignedBigInteger('article_id');
            }

            if (!Schema::hasColumn('article_tag', 'tag_id')) {
                $table->unsignedBigInteger('tag_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('article_tag', function (Blueprint $table) {
            if (Schema::hasColumn('article_tag', 'article_id')) {
                $table->dropColumn('article_id');
            }
            if (Schema::hasColumn('article_tag', 'tag_id')) {
                $table->dropColumn('tag_id');
            }
        });
    }
};
