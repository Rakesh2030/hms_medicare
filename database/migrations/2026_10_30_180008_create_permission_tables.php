<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = config('permission.table_names');
        $columns = config('permission.column_names');
        $roleKey = $columns['role_pivot_key'] ?? 'role_id';
        $permissionKey = $columns['permission_pivot_key'] ?? 'permission_id';

        Schema::create($tables['permissions'], function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('guard_name');
            $table->timestamps();
            $table->unique(['name', 'guard_name']);
        });

        Schema::create($tables['roles'], function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('guard_name');
            $table->timestamps();
            $table->unique(['name', 'guard_name']);
        });

        Schema::create($tables['model_has_permissions'], function (Blueprint $table) use ($tables, $columns, $permissionKey) {
            $table->unsignedBigInteger($permissionKey);
            $table->string('model_type');
            $table->unsignedBigInteger($columns['model_morph_key']);
            $table->index([$columns['model_morph_key'], 'model_type']);
            $table->foreign($permissionKey)->references('id')->on($tables['permissions'])->cascadeOnDelete();
            $table->primary([$permissionKey, $columns['model_morph_key'], 'model_type']);
        });

        Schema::create($tables['model_has_roles'], function (Blueprint $table) use ($tables, $columns, $roleKey) {
            $table->unsignedBigInteger($roleKey);
            $table->string('model_type');
            $table->unsignedBigInteger($columns['model_morph_key']);
            $table->index([$columns['model_morph_key'], 'model_type']);
            $table->foreign($roleKey)->references('id')->on($tables['roles'])->cascadeOnDelete();
            $table->primary([$roleKey, $columns['model_morph_key'], 'model_type']);
        });

        Schema::create($tables['role_has_permissions'], function (Blueprint $table) use ($tables, $roleKey, $permissionKey) {
            $table->unsignedBigInteger($permissionKey);
            $table->unsignedBigInteger($roleKey);
            $table->foreign($permissionKey)->references('id')->on($tables['permissions'])->cascadeOnDelete();
            $table->foreign($roleKey)->references('id')->on($tables['roles'])->cascadeOnDelete();
            $table->primary([$permissionKey, $roleKey]);
        });
    }

    public function down(): void
    {
        $tables = config('permission.table_names');
        Schema::dropIfExists($tables['role_has_permissions']);
        Schema::dropIfExists($tables['model_has_roles']);
        Schema::dropIfExists($tables['model_has_permissions']);
        Schema::dropIfExists($tables['roles']);
        Schema::dropIfExists($tables['permissions']);
    }
};
