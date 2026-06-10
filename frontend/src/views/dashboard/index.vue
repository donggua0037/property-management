<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import type { Workorder } from '@/types/workorder'
import { mockWorkorders } from '@/mock/data'
import StatusTag from '@/components/StatusTag.vue'
import { formatWorkorderType, formatDate } from '@/utils/format'

const router = useRouter()

const stats = ref({
  total: 1024,
  pending: 23,
  completed: 856,
  monthlyNew: 86
})

const statusData = ref([
  { label: '待分派', key: 'PENDING', count: 23, color: '#f56c6c' },
  { label: '已分派', key: 'ASSIGNED', count: 45, color: '#e6a23c' },
  { label: '处理中', key: 'PROCESSING', count: 100, color: '#409eff' },
  { label: '已完成', key: 'COMPLETED', count: 856, color: '#67c23a' },
  { label: '已关闭', key: 'CLOSED', count: 0, color: '#909399' }
])

const totalCount = computed(() => statusData.value.reduce((sum, item) => sum + item.count, 0))

function getPercent(count: number): number {
  if (totalCount.value === 0) return 0
  return Math.round((count / totalCount.value) * 100)
}

const trendData = ref([
  { date: '06-03', count: 8 },
  { date: '06-04', count: 12 },
  { date: '06-05', count: 15 },
  { date: '06-06', count: 10 },
  { date: '06-07', count: 18 },
  { date: '06-08', count: 14 },
  { date: '06-09', count: 9 }
])

const maxTrendCount = computed(() => Math.max(...trendData.value.map(item => item.count)))

function getBarHeight(count: number): number {
  if (maxTrendCount.value === 0) return 0
  return (count / maxTrendCount.value) * 100
}

const recentWorkorders = computed<Workorder[]>(() => mockWorkorders.slice(0, 5))

function goDetail(id: number) {
  router.push(`/workorder/detail/${id}`)
}
</script>

<template>
  <div class="page">
    <div class="stat-grid">
      <el-card class="stat-card">
        <div class="stat-item stat-total">
          <div class="stat-label">总工单数</div>
          <div class="stat-value">{{ stats.total }}</div>
        </div>
      </el-card>
      <el-card class="stat-card">
        <div class="stat-item stat-pending">
          <div class="stat-label">待处理</div>
          <div class="stat-value">{{ stats.pending }}</div>
        </div>
      </el-card>
      <el-card class="stat-card">
        <div class="stat-item stat-completed">
          <div class="stat-label">已完成</div>
          <div class="stat-value">{{ stats.completed }}</div>
        </div>
      </el-card>
      <el-card class="stat-card">
        <div class="stat-item stat-monthly">
          <div class="stat-label">本月新增</div>
          <div class="stat-value">{{ stats.monthlyNew }}</div>
        </div>
      </el-card>
    </div>

    <div class="chart-grid">
      <el-card>
        <template #header>
          <div class="card-header">工单状态分布</div>
        </template>
        <div class="pie-chart">
          <div class="pie-legend">
            <div v-for="item in statusData" :key="item.key" class="pie-row">
              <div class="pie-dot" :style="{ backgroundColor: item.color }"></div>
              <div class="pie-label">{{ item.label }}</div>
              <div class="pie-count">{{ item.count }}</div>
              <div class="pie-bar-wrap">
                <div class="pie-bar" :style="{ width: getPercent(item.count) + '%', backgroundColor: item.color }"></div>
              </div>
              <div class="pie-percent">{{ getPercent(item.count) }}%</div>
            </div>
          </div>
        </div>
      </el-card>

      <el-card>
        <template #header>
          <div class="card-header">最近7天工单趋势</div>
        </template>
        <div class="bar-chart">
          <div class="bar-row">
            <div v-for="item in trendData" :key="item.date" class="bar-item">
              <div class="bar-value">{{ item.count }}</div>
              <div class="bar-outer">
                <div class="bar-inner" :style="{ height: getBarHeight(item.count) + '%' }"></div>
              </div>
              <div class="bar-label">{{ item.date }}</div>
            </div>
          </div>
        </div>
      </el-card>
    </div>

    <el-card>
      <template #header>
        <div class="card-header">最新工单</div>
      </template>
      <el-table :data="recentWorkorders" stripe style="width: 100%">
        <el-table-column prop="workorderNo" label="工单号" width="180">
          <template #default="{ row }">
            <el-link type="primary" @click="goDetail(row.id)">{{ row.workorderNo }}</el-link>
          </template>
        </el-table-column>
        <el-table-column prop="title" label="标题" show-overflow-tooltip />
        <el-table-column label="类型" width="100">
          <template #default="{ row }">{{ formatWorkorderType(row.type) }}</template>
        </el-table-column>
        <el-table-column label="状态" width="100">
          <template #default="{ row }"><StatusTag :status="row.status" /></template>
        </el-table-column>
        <el-table-column label="创建时间" width="180">
          <template #default="{ row }">{{ formatDate(row.createdAt) }}</template>
        </el-table-column>
        <el-table-column label="操作" width="100" fixed="right">
          <template #default="{ row }">
            <el-button size="small" type="primary" link @click="goDetail(row.id)">详情</el-button>
          </template>
        </el-table-column>
      </el-table>
    </el-card>
  </div>
</template>

<style scoped>
.page {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.stat-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
}

.stat-card :deep(.el-card__body) {
  padding: 20px;
}

.stat-item {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.stat-label {
  font-size: 14px;
  color: #606266;
}

.stat-value {
  font-size: 32px;
  font-weight: 700;
  line-height: 1;
}

.stat-total .stat-value {
  color: #409eff;
}

.stat-pending .stat-value {
  color: #f56c6c;
}

.stat-completed .stat-value {
  color: #67c23a;
}

.stat-monthly .stat-value {
  color: #e6a23c;
}

.chart-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}

.card-header {
  font-weight: 600;
}

.pie-chart {
  padding: 8px 0;
}

.pie-row {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 8px 0;
  font-size: 14px;
}

.pie-dot {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  flex-shrink: 0;
}

.pie-label {
  width: 60px;
  color: #606266;
}

.pie-count {
  width: 48px;
  font-weight: 600;
  color: #303133;
}

.pie-bar-wrap {
  flex: 1;
  height: 10px;
  background-color: #f0f2f5;
  border-radius: 5px;
  overflow: hidden;
}

.pie-bar {
  height: 100%;
  border-radius: 5px;
  transition: width 0.3s;
}

.pie-percent {
  width: 50px;
  text-align: right;
  color: #909399;
  font-size: 13px;
}

.bar-chart {
  padding: 16px 0 8px;
}

.bar-row {
  display: flex;
  justify-content: space-around;
  align-items: flex-end;
  height: 200px;
  padding: 0 8px;
}

.bar-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  flex: 1;
  height: 100%;
}

.bar-value {
  font-size: 13px;
  font-weight: 600;
  color: #303133;
  margin-bottom: 6px;
}

.bar-outer {
  flex: 1;
  width: 32px;
  display: flex;
  align-items: flex-end;
}

.bar-inner {
  width: 100%;
  background: linear-gradient(180deg, #409eff 0%, #66b1ff 100%);
  border-radius: 4px 4px 0 0;
  min-height: 4px;
  transition: height 0.3s;
}

.bar-label {
  margin-top: 8px;
  font-size: 12px;
  color: #606266;
}
</style>
