<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        /**
         * Run the migrations.
         */
        public function up(): void {
            Schema::create('link_clicks', function(Blueprint $table) {
                $table->bigIncrements('id');
                $table->foreignId('short_link_id')->constrained()->cascadeOnDelete();
                $table->ipAddress('ip');
                $table->timestamp('clicked_at');

                $table->index(['short_link_id', 'clicked_at']);
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void {
            Schema::dropIfExists('link_clicks');
        }
    };
