<?php

declare(strict_types=1);

use Hyperf\Database\Migrations\Migration;
use Hyperf\Database\Schema\Blueprint;
use Hyperf\Database\Schema\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('username', 50)->unique()->comment('用户名');
            $table->string('password', 255)->comment('密码');
            $table->string('real_name', 50)->nullable()->comment('真实姓名');
            $table->string('phone', 20)->nullable()->unique()->comment('手机号');
            $table->string('email', 100)->nullable()->unique()->comment('邮箱');
            $table->string('avatar', 255)->nullable()->comment('头像');
            $table->tinyInteger('status')->default(1)->comment('状态:1启用,0禁用');
            $table->timestamp('last_login_at')->nullable()->comment('最后登录时间');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['username', 'status']);
            $table->index(['phone']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
