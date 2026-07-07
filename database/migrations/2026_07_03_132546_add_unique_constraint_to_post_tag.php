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
        schema::table('post_tag', function (Blueprint $table) {
            $table->Unique(['post_id', 'tag_id']);//1,1دخله ما يسمح يدخل نفس الـ post_id و tag_id مرة ثانية
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       schema::table('post_tag', function (Blueprint $table) {
            $table->dropUnique(['post_id', 'tag_id']);//1,1دخله مرة ثانية عشان نقدر نحذفها
        });
    }
};
