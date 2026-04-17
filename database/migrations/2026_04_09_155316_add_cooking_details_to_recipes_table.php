<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recipes', function (Blueprint $table) {
            $table->integer('cooking_time')->nullable()->after('image'); // время в минутах
            $table->integer('servings')->default(4)->after('cooking_time'); // порции
            $table->string('difficulty')->default('средняя')->after('servings'); // сложность
            $table->text('steps')->nullable()->after('description'); // пошаговое приготовление
        });
    }

    public function down(): void
    {
        Schema::table('recipes', function (Blueprint $table) {
            $table->dropColumn(['cooking_time', 'servings', 'difficulty', 'steps']);
        });
    }
};