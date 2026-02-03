<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            $table->string('membership_access')->default('Beginner');
        });

        // Populate existing rows based on their order within each type
        $articles = DB::table('contents')->where('type', 'article')->orderBy('id')->get();
        foreach ($articles as $index => $article) {
            $i = $index + 1;

            if ($i <= 3) {
                $access = 'Beginner';
            } elseif ($i <= 10) {
                $access = 'Advance';
            } else {
                $access = 'Royal';
            }

            DB::table('contents')->where('id', $article->id)->update(['membership_access' => $access]);
        }

        $videos = DB::table('contents')->where('type', 'video')->orderBy('id')->get();
        foreach ($videos as $index => $video) {
            $i = $index + 1;

            if ($i <= 3) {
                $access = 'Beginner';
            } elseif ($i <= 10) {
                $access = 'Advance';
            } else {
                $access = 'Royal';
            }

            DB::table('contents')->where('id', $video->id)->update(['membership_access' => $access]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            $table->dropColumn('membership_access');
        });
    }
};
