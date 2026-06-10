<?php

declare(strict_types=1);

use Hyperf\Database\Migrations\Migration;
use Hyperf\Database\Schema\Blueprint;
use Hyperf\Database\Schema\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('buildings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('project_id')->comment('所属项目ID');
            $table->string('name', 100)->comment('楼栋名称');
            $table->string('code', 50)->unique()->comment('楼栋编码');
            $table->integer('floors')->default(0)->comment('楼层数');
            $table->integer('units')->default(0)->comment('单元数');
            $table->integer('total_rooms')->default(0)->comment('房间总数');
            $table->string('address', 255)->nullable()->comment('地址');
            $table->text('description')->nullable()->comment('描述');
            $table->tinyInteger('status')->default(1)->comment('状态:1启用,0禁用');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_id', 'status']);
            $table->index(['code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buildings');
    }
};
