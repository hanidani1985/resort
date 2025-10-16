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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->constrained()->cascadeOnDelete();
            $table->enum('category', ['rentsumba', 'dive', 'fishing', 'atv', 'spa', 'kitchen']);
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->json('images_json')->nullable();
            $table->string('status')->default('draft');
            $table->unsignedInteger('default_duration_min')->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->string('beds24_widget_url')->nullable();
            $table->unsignedBigInteger('start_location_id')->nullable();
            $table->unsignedBigInteger('end_location_id')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('service_pricing_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->enum('tier', ['public', 'member', 'owner', 'partner'])->default('public');
            $table->string('currency', 3);
            $table->unsignedBigInteger('price_minor');
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->date('date_start')->nullable();
            $table->date('date_end')->nullable();
            $table->json('days_of_week_json')->nullable();
            $table->json('location_pair_json')->nullable();
            $table->unsignedInteger('priority')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('service_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->timestamp('starts_at');
            $table->timestamp('ends_at')->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->unsignedInteger('booked')->default(0);
            $table->string('status')->default('scheduled');
            $table->json('meta_json')->nullable();
            $table->timestamps();
        });

        Schema::create('service_bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('session_id')->nullable()->constrained('service_sessions')->nullOnDelete();
            $table->foreignId('site_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled'])->default('pending');
            $table->unsignedBigInteger('linked_reservation_id')->nullable();
            $table->unsignedBigInteger('total_minor')->default(0);
            $table->string('currency', 3);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('service_bookings')->cascadeOnDelete();
            $table->enum('type', ['proforma', 'final'])->default('proforma');
            $table->string('number')->unique();
            $table->json('totals_json')->nullable();
            $table->string('status')->default('pending');
            $table->string('pdf_path')->nullable();
            $table->timestamps();
        });

        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('service_bookings')->cascadeOnDelete();
            $table->string('code')->unique();
            $table->string('qr_token')->unique();
            $table->enum('status', ['issued', 'redeemed', 'expired', 'void'])->default('issued');
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_to')->nullable();
            $table->string('pdf_path')->nullable();
            $table->timestamps();
        });

        Schema::create('contract_templates', function (Blueprint $table) {
            $table->id();
            $table->enum('scope', ['global', 'site', 'service'])->default('global');
            $table->unsignedBigInteger('service_id')->nullable();
            $table->unsignedBigInteger('site_id')->nullable();
            $table->string('name');
            $table->text('body_md');
            $table->json('variables_json')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('service_bookings')->cascadeOnDelete();
            $table->foreignId('template_id')->constrained('contract_templates')->cascadeOnDelete();
            $table->text('rendered_html');
            $table->string('pdf_path')->nullable();
            $table->enum('status', ['pending_signature', 'signed', 'void'])->default('pending_signature');
            $table->string('signer_name')->nullable();
            $table->string('signer_email')->nullable();
            $table->timestamp('signed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
        Schema::dropIfExists('contract_templates');
        Schema::dropIfExists('vouchers');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('service_bookings');
        Schema::dropIfExists('service_sessions');
        Schema::dropIfExists('service_pricing_rules');
        Schema::dropIfExists('services');
    }
};
