<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    // file: database/migrations/xxxx_xx_xx_xxxxxx_create_posts_table.php

public function up()
{
    Schema::create('posts', function (Blueprint $table) {
        $table->id(); // Kolom ID otomatis (primary key, auto-increment)
        $table->string('title'); // Kolom untuk judul (VARCHAR)
        $table->text('body'); // Kolom untuk isi konten (TEXT)
        $table->timestamps(); // Kolom created_at dan updated_at otomatis
    });
}
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('posts');
    }
}
