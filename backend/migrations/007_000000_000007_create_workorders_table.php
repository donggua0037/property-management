<?php

declare(strict_types=1);

use Hyperf\Database\Migrations\Migration;
use Hyperf\Database\Schema\Blueprint;
use Hyperf\Database\Schema\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('workorders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('workorder_no', 50)->unique()->comment('工单号');
            $table->string('title', 255)->comment('工单标题');
            $table->text('content')->nullable()->comment('工单内容');
            $table->string('type', 20)->default('report')->comment('类型:repair,report');
            $table->string('priority', 20)->default('NORMAL')->comment('优先级:LOW,NORMAL,HIGH,URGENT');
            $table->string('status', 20)->default('PENDING')->comment('状态:PENDING,ASSIGNED,PROCESSING,COMPLETED,CLOSED');
            $table->unsignedBigInteger('submitter_id')->comment('提交人ID');
            $table->unsignedBigInteger('assignee_id')->nullable()->comment('处理人ID');
            $table->unsignedBigInteger('project_id')->comment('项目ID');
            $table->string('location', 255)->nullable()->comment('具体位置');
            $table->integer('version')->default(1)->comment('乐观锁版本号');
            $table->timestamp('completed_at')->nullable()->comment('完成时间');
            $table->timestamp('closed_at')->nullable()->comment('关闭时间');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'created_at']);
            $table->index(['submitter_id', 'status']);
            $table->index(['assignee_id', 'status']);
            $table->index(['project_id']);
            $table->index(['type', 'priority']);
            $table->index('workorder_no');
        });

        Schema::create('workorder_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('workorder_id')->comment('工单ID');
            $table->unsignedBigInteger('operator_id')->comment('操作人ID');
            $table->string('action', 50)->comment('操作:created,assigned,grabbed,processing,completed,closed,cancelled,remark');
            $table->text('remark')->nullable()->comment('备注');
            $table->string('from_status', 20)->nullable()->comment('变更前状态');
            $table->string('to_status', 20)->nullable()->comment('变更后状态');
            $table->timestamps();

            $table->index(['workorder_id', 'created_at']);
            $table->index(['operator_id']);
            $table->index(['action']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workorder_logs');
        Schema::dropIfExists('workorders');
    }
};
