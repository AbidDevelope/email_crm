<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('campaigns', function (Blueprint $table) {
            $table->id();

        $table->string('name');
        $table->string('subject');
        $table->string('sender_name');
        $table->string('sender_email');
        $table->longText('content')->nullable();
        $table->string('status')->default('draft');
        $table->timestamp('scheduled_at')->nullable();

        // This is the fix!
        // $table->unsignedBigInteger('smtp_config_id');
        // $table->foreign('smtp_config_id')
        //       ->references('id')
        //       ->on('smtp_configs')
        //       ->onDelete('cascade');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
