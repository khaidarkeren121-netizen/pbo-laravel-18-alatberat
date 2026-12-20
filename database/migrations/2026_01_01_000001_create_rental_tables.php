<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->string('role')->default('user'));
        Schema::create('customers', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('company')->nullable(); $t->string('phone'); $t->string('address')->nullable(); $t->timestamps();
        });
        Schema::create('operators', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('phone'); $t->string('license_no'); $t->string('status')->default('tersedia'); $t->timestamps();
        });
        Schema::create('equipments', function (Blueprint $t) {
            $t->id(); $t->string('code')->unique(); $t->string('name'); $t->string('type');
            $t->decimal('daily_rate', 14, 0); $t->string('status')->default('tersedia');
            $t->decimal('bucket_capacity', 6, 2)->nullable(); $t->unsignedInteger('max_load_ton')->nullable(); $t->timestamps();
        });
        Schema::create('rentals', function (Blueprint $t) {
            $t->id();
            $t->foreignId('equipment_id')->constrained('equipments');
            $t->foreignId('operator_id')->constrained('operators');
            $t->foreignId('customer_id')->constrained('customers');
            $t->foreignId('user_id')->constrained('users');
            $t->string('project_location'); $t->date('start_date'); $t->unsignedInteger('days'); $t->date('due_date');
            $t->decimal('rental_fee', 14, 0); $t->decimal('mobilization_fee', 14, 0);
            $t->string('status')->default('berjalan'); $t->date('returned_at')->nullable();
            $t->unsignedInteger('late_days')->default(0);
            $t->decimal('penalty', 14, 0)->default(0); $t->decimal('damage_fee', 14, 0)->default(0); $t->decimal('total', 14, 0)->default(0);
            $t->timestamps();
        });
        Schema::create('inspections', function (Blueprint $t) {
            $t->id(); $t->foreignId('rental_id')->constrained('rentals');
            $t->string('phase'); $t->string('kondisi'); $t->text('catatan')->nullable(); $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspections'); Schema::dropIfExists('rentals'); Schema::dropIfExists('equipments');
        Schema::dropIfExists('operators'); Schema::dropIfExists('customers');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
