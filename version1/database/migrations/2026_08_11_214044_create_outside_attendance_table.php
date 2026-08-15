<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('outside_attendance', function (Blueprint $table) {

            $table->id();

            /*
             |----------------------------------------------------------
             | Employee
             | employees.id is INT(11), so use unsignedInteger()
             |----------------------------------------------------------
             */
            $table->unsignedInteger('employee_id');

            $table->foreign('employee_id')
                ->references('id')
                ->on('employees')
                ->onDelete('cascade');

            /*
             |----------------------------------------------------------
             | Outside Work Assignment
             |----------------------------------------------------------
             */
            $table->string('location_name');
            $table->text('address');

            $table->date('work_date');

            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();

            $table->text('reason')->nullable();

            /*
             |----------------------------------------------------------
             | Secure Email Punch Link
             |----------------------------------------------------------
             */
            $table->string('punch_token', 100)->unique();

            /*
             |----------------------------------------------------------
             | Employee GPS Punch
             |----------------------------------------------------------
             */
            $table->decimal('punch_latitude', 10, 7)->nullable();
            $table->decimal('punch_longitude', 10, 7)->nullable();
            $table->decimal('punch_accuracy', 10, 2)->nullable();

            $table->timestamp('punched_at')->nullable();

            /*
             |----------------------------------------------------------
             | Admin Verification
             |----------------------------------------------------------
             */
            $table->boolean('location_verified')->default(false);

            $table->unsignedInteger('verified_by')->nullable();

            $table->foreign('verified_by')
                ->references('id')
                ->on('employees')
                ->nullOnDelete();

            $table->timestamp('verified_at')->nullable();

            $table->text('verification_remarks')->nullable();

            /*
             |----------------------------------------------------------
             | Status
             |----------------------------------------------------------
             */
            $table->boolean('status')->default(true);

            /*
             |----------------------------------------------------------
             | Created By Admin
             |----------------------------------------------------------
             */
            $table->unsignedInteger('created_by')->nullable();

            $table->foreign('created_by')
                ->references('id')
                ->on('employees')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outside_attendance');
    }
};
