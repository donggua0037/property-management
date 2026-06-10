<?php

declare(strict_types=1);

use Hyperf\Database\Migrations\Migration;
use Hyperf\Database\Schema\Blueprint;
use Hyperf\Database\Schema\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 100)->comment('项目名称');
            $table->string('code', 50)->unique()->comment('项目编码');
            $table->string('address', 255)->nullable()->comment('地址');
            $table->string('city', 50)->nullable()->comment('城市');
            $table->string('province', 50)->nullable()->comment('省份');
            $table->string('contact_person', 50)->nullable()->comment('联系人');
            $table->string('contact_phone', 20)->nullable()->comment('联系电话');
            $table->text('description')->nullable()->comment('项目描述');
            $table->tinyInteger('status')->default(1)->comment('状态:1启用,0禁用');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['code', 'status']);
            $table->index(['name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
