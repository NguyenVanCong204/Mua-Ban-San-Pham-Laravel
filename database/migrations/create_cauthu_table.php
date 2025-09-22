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
        Schema::create('cauthu', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('ten_cau_thu');
            $table->integer('tuoi');
            $table->string('quoc_tich');
            $table->string('vi_tri');
            $table->decimal('luong',15,2);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cauthu');
    }
};
