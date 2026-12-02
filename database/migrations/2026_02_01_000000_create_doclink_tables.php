<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('organization_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });

        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('slug', 80)->unique();
            $table->string('name');
            $table->string('qualification')->nullable();
            $table->string('specialty')->nullable();
            $table->string('registration_no', 60)->nullable();
            $table->text('bio')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('languages')->nullable();
            $table->unsignedInteger('fee_cents')->default(0);
            $table->unsignedInteger('online_fee_cents')->default(0);
            $table->unsignedSmallInteger('slot_minutes')->default(20);
            $table->boolean('accepts_clinic')->default(true);
            $table->boolean('accepts_online')->default(false);
            $table->json('working_hours')->nullable();
            $table->string('calendar_token', 40)->unique();
            $table->boolean('public')->default(true);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('patient_no');
            $table->string('card_token', 40)->unique();
            $table->string('name');
            $table->string('phone_key', 30); // digits only, the unique identity of a patient file
            $table->string('phone', 40);
            $table->string('email')->nullable();
            $table->string('gender', 12)->nullable();
            $table->date('dob')->nullable();
            $table->string('address')->nullable();
            $table->text('alerts')->nullable(); // allergies, chronic conditions
            $table->date('first_visit_on')->nullable();
            $table->string('first_visit_reason')->nullable();
            $table->timestamps();
            $table->unique(['organization_id', 'phone_key']);
            $table->unique(['organization_id', 'patient_no']);
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_id')->nullable()->constrained()->nullOnDelete();
            $table->string('token', 40)->unique();
            $table->string('name');
            $table->string('phone', 40);
            $table->string('phone_key', 30);
            $table->string('email')->nullable();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->string('type', 12)->default('clinic'); // clinic | online
            $table->string('reason')->nullable();
            $table->string('source', 12)->default('online'); // online | reception
            $table->string('status', 14)->default('booked'); // booked | checked_in | completed | cancelled | no_show
            $table->unsignedInteger('fee_cents')->default(0);
            $table->boolean('paid')->default(false);
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamp('reminded_at')->nullable();
            $table->timestamps();
            $table->index(['organization_id', 'starts_at']);
            $table->index(['doctor_id', 'starts_at']);
        });

        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();
            $table->date('visited_on');
            $table->string('type', 12)->default('clinic');
            $table->text('complaint')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('notes')->nullable();
            $table->text('advice')->nullable();
            $table->date('follow_up_on')->nullable();
            $table->string('status', 12)->default('open'); // open | completed
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['patient_id', 'visited_on']);
        });

        Schema::create('prescription_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->constrained()->cascadeOnDelete();
            $table->string('medicine');
            $table->string('dosage', 80)->nullable();
            $table->string('frequency', 80)->nullable();
            $table->string('duration', 80)->nullable();
            $table->string('instructions')->nullable();
            $table->unsignedSmallInteger('sort')->default(0);
        });

        Schema::create('patient_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('visit_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('path'); // private disk
            $table->string('mime', 80)->nullable();
            $table->unsignedInteger('size')->default(0);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('transaction_id')->nullable(); // ledger entry (none when the fee is waived)
            $table->unsignedInteger('amount_cents')->default(0);
            $table->string('method', 16)->default('cash'); // cash | card | bank_transfer | online
            $table->string('transaction_ref', 120)->nullable();
            $table->string('bank_name', 120)->nullable();
            $table->string('waived_reason', 120)->nullable();
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['payments', 'patient_documents', 'prescription_items', 'visits', 'appointments', 'patients', 'doctors'] as $t) {
            Schema::dropIfExists($t);
        }
        Schema::table('users', fn (Blueprint $table) => $table->dropConstrainedForeignId('organization_id'));
    }
};
