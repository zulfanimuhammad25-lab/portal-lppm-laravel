<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grants', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->string('category', 30)->index();
            $table->string('scheme', 120);
            $table->string('funding_source', 150);
            $table->decimal('budget_max', 15, 2)->nullable();
            $table->smallInteger('fiscal_year')->index();
            $table->date('open_date');
            $table->date('deadline_date')->index();
            $table->string('status', 20)->default('draft')->index();
            $table->text('summary');
            $table->text('description');
            $table->string('guideline_url', 500)->nullable();
            $table->string('banner_path', 255)->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grants');
    }
};
