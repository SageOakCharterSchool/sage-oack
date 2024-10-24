<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('multi_table_fields', function (Blueprint $table) {
            $table->index(['cycle_id', 'table_id', 'student_id', 'teacher_id'],'multi_index_1');
            $table->index(['cycle_id', 'table_id', 'column', 'student_id','teacher_id'],'multi_index_2');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('multi_table_index', function (Blueprint $table) {
            //
        });
    }
};
