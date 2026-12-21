<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah peranan 'CEO' pada jadual users (tambah kolum jika belum wujud)
        if (Schema::hasTable('users')) {
            if (!Schema::hasColumn('users', 'role')) {
                DB::statement("ALTER TABLE `users` ADD COLUMN `role` ENUM('HR', 'LEADER', 'STAFF', 'CEO') NOT NULL DEFAULT 'STAFF'");
            } else {
                DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('HR', 'LEADER', 'STAFF', 'CEO') NOT NULL DEFAULT 'STAFF'");
            }
        }

        // 2. Tambah kolum tahap kesukaran tugasan (EASY / HARD) pada tasks_etracker
        if (Schema::hasTable('tasks_etracker')) {
            Schema::table('tasks_etracker', function (Blueprint $table) {
                if (!Schema::hasColumn('tasks_etracker', 'difficulty')) {
                    $table->enum('difficulty', ['EASY', 'HARD'])->default('EASY')->after('project_name');
                }
            });
        }

        // 3. Tambah kolum remark & half_year pada monthly_evaluations
        if (Schema::hasTable('monthly_evaluations')) {
            Schema::table('monthly_evaluations', function (Blueprint $table) {
                if (!Schema::hasColumn('monthly_evaluations', 'remark')) {
                    $table->text('remark')->nullable()->after('criteria_scores');
                }
                if (!Schema::hasColumn('monthly_evaluations', 'half_year')) {
                    $table->string('half_year', 10)->nullable()->after('evaluation_year'); // Contoh: H1, H2
                }
            });
        }

        // 4. Jadual Komponen Weightage Dinamik (HR boleh tambah/edit kriteria custom)
        if (!Schema::hasTable('kpi_components')) {
            Schema::create('kpi_components', function (Blueprint $table) {
                $table->id('component_id');
                $table->string('component_code', 50)->unique();
                $table->string('component_name', 100);
                $table->decimal('weightage', 5, 2)->default(0.00);
                $table->text('description')->nullable();
                $table->boolean('is_system')->default(false);
                $table->boolean('is_active')->default(true);
                $table->string('created_by', 20)->nullable();
                $table->timestamps();
            });

            $setting = Schema::hasTable('kpi_settings') ? DB::table('kpi_settings')->first() : null;
            DB::table('kpi_components')->insert([
                [
                    'component_code' => 'TASKS',
                    'component_name' => 'Task Completion',
                    'weightage'      => $setting->tasks_weightage ?? 40.00,
                    'description'    => 'Automated completion score from e-Tracker tasks',
                    'is_system'      => true,
                    'is_active'      => true,
                    'created_by'     => 'ILM1001',
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ],
                [
                    'component_code' => 'ATTENDANCE',
                    'component_name' => 'Attendance & Discipline',
                    'weightage'      => $setting->attendance_weightage ?? 20.00,
                    'description'    => 'Attendance score adjusted by unapproved emergency leaves',
                    'is_system'      => true,
                    'is_active'      => true,
                    'created_by'     => 'ILM1001',
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ],
                [
                    'component_code' => 'LEADER',
                    'component_name' => 'Leader Evaluation',
                    'weightage'      => $setting->leader_weightage ?? 40.00,
                    'description'    => 'Qualitative performance evaluation by Department Leader',
                    'is_system'      => true,
                    'is_active'      => true,
                    'created_by'     => 'ILM1001',
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ],
            ]);
        }

        // 5. Jadual Pecahan Markah Setiap Komponen Weightage (untuk HR Report & Slip)
        if (!Schema::hasTable('evaluation_component_scores')) {
            Schema::create('evaluation_component_scores', function (Blueprint $table) {
                $table->id();
                $table->integer('evaluation_id');
                $table->unsignedBigInteger('component_id');
                $table->decimal('score_obtained', 5, 2)->default(0.00);
                $table->decimal('max_weightage', 5, 2)->default(0.00);
                $table->text('component_remark')->nullable();
                $table->timestamps();

                $table->unique(['evaluation_id', 'component_id'], 'uq_eval_component');
                if (Schema::hasTable('monthly_evaluations')) {
                    $table->foreign('evaluation_id')
                          ->references('evaluation_id')->on('monthly_evaluations')
                          ->onDelete('cascade')->onUpdate('cascade');
                }
                $table->foreign('component_id')
                      ->references('component_id')->on('kpi_components')
                      ->onDelete('cascade')->onUpdate('cascade');
            });
        }

        // 6. Jadual Penghantaran Laporan Individu Staf oleh Leader kepada HR
        if (!Schema::hasTable('staff_hr_reports')) {
            Schema::create('staff_hr_reports', function (Blueprint $table) {
                $table->id('staff_report_id');
                $table->string('worker_id', 20);
                $table->string('department_name', 100);
                $table->string('quarter', 10); // Q1, Q2, Q3, Q4
                $table->unsignedSmallInteger('evaluation_year');
                $table->decimal('quarter_avg_score', 5, 2)->default(0.00);
                $table->text('leader_summary_remark')->nullable();
                $table->string('submitted_by', 20);
                $table->timestamp('submitted_at')->useCurrent();

                $table->unique(['worker_id', 'quarter', 'evaluation_year'], 'uq_staff_quarter_report');
                if (Schema::hasTable('users') && Schema::hasColumn('users', 'worker_id')) {
                    $table->foreign('worker_id')
                          ->references('worker_id')->on('users')
                          ->onDelete('cascade')->onUpdate('cascade');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_hr_reports');
        Schema::dropIfExists('evaluation_component_scores');
        Schema::dropIfExists('kpi_components');

        if (Schema::hasTable('monthly_evaluations')) {
            Schema::table('monthly_evaluations', function (Blueprint $table) {
                $cols = array_filter(['remark', 'half_year'], fn ($c) => Schema::hasColumn('monthly_evaluations', $c));
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('tasks_etracker')) {
            Schema::table('tasks_etracker', function (Blueprint $table) {
                if (Schema::hasColumn('tasks_etracker', 'difficulty')) {
                    $table->dropColumn('difficulty');
                }
            });
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role')) {
            DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('HR', 'LEADER', 'STAFF') NOT NULL DEFAULT 'STAFF'");
        }
    }
};