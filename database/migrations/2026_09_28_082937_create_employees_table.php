<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->integer('eno')->unique();
            $table->string('name');
            $table->string('designation');
            $table->string('department');
            $table->string('Email');
            $table->date('Dob');
            $table->enum("gender", ['M', 'F']);
            $table->decimal('salary', 10, 2);
            $table->date('joining_date');
            $table->enum('status', ['active', 'Inactive']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
