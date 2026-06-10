<?php

declare(strict_types=1);

use Hyperf\Database\Migrations\Migration;
use Hyperf\Database\Schema\Blueprint;
use Hyperf\Database\Schema\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 50)->comment('权限名称');
            $table->string('code', 100)->unique()->comment('权限编码');
            $table->string('type', 20)->default('api')->comment('类型:menu,button,api');
            $table->string('route', 255)->nullable()->comment('路由/路径');
            $table->unsignedBigInteger('parent_id')->default(0)->comment('父级ID');
            $table->integer('sort')->default(0)->comment('排序');
            $table->tinyInteger('status')->default(1)->comment('状态:1启用,0禁用');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['code', 'status']);
            $table->index(['parent_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
