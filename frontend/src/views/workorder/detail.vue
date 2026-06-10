<script setup lang="ts">
import { ref, reactive, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ElMessage, ElMessageBox } from 'element-plus'
import * as workorderApi from '@/api/modules/workorder'
import type { Workorder, WorkorderLog } from '@/types/workorder'
import StatusTag from '@/components/StatusTag.vue'
import PriorityTag from '@/components/PriorityTag.vue'
import { formatWorkorderType, formatDate } from '@/utils/format'

const route = useRoute()
const router = useRouter()
const id = Number(route.params.id)

const loading = ref(false)
const detail = ref<Workorder | null>(null)
const logs = ref<WorkorderLog[]>([])

const completeDialogVisible = ref(false)
const completeContent = ref('')
const closeDialogVisible = ref(false)
const closeReason = ref('')
const cancelAssignDialogVisible = ref(false)
const cancelAssignReason = ref('')

async function fetchDetail() {
  try {
    loading.value = true
    detail.value = await workorderApi.detail(id)
  } finally {
    loading.value = false
  }
}

async function fetchLogs() {
  logs.value = await workorderApi.logs(id)
}

onMounted(() => {
  fetchDetail()
  fetchLogs()
})

const canStart = computed(() => detail.value?.status === 'ASSIGNED')
const canComplete = computed(() => detail.value?.status === 'PROCESSING')
const canClose = computed(() => detail.value?.status === 'COMPLETED' || detail.value?.status === 'PROCESSING')
const canCancelAssign = computed(() => detail.value?.status === 'ASSIGNED')

async function handleStart() {
  await workorderApi.start(id)
  ElMessage.success('已开始处理')
  fetchDetail()
  fetchLogs()
}

function openComplete() {
  completeContent.value = ''
  completeDialogVisible.value = true
}

async function handleComplete() {
  if (!completeContent.value.trim()) {
    ElMessage.warning('请填写处理内容')
    return
  }
  await workorderApi.complete(id, completeContent.value.trim())
  ElMessage.success('已完成工单')
  completeDialogVisible.value = false
  fetchDetail()
  fetchLogs()
}

function openClose() {
  closeReason.value = ''
  closeDialogVisible.value = true
}

async function handleClose() {
  if (!closeReason.value.trim()) {
    ElMessage.warning('请填写关闭原因')
    return
  }
  await workorderApi.close(id, closeReason.value.trim())
  ElMessage.success('已关闭工单')
  closeDialogVisible.value = false
  fetchDetail()
  fetchLogs()
}

function openCancelAssign() {
  cancelAssignReason.value = ''
  cancelAssignDialogVisible.value = true
}

async function handleCancelAssign() {
  if (!cancelAssignReason.value.trim()) {
    ElMessage.warning('请填写取消分派原因')
    return
  }
  await workorderApi.cancelAssign(id, cancelAssignReason.value.trim())
  ElMessage.success('已取消分派')
  cancelAssignDialogVisible.value = false
  fetchDetail()
  fetchLogs()
}

function goBack() {
  router.push('/workorder/list')
}
</script>

<template>
  <div class="page" v-loading="loading">
    <el-card>
      <template #header>
        <div class="card-header">
          <span>工单详情</span>
          <el-button size="small" @click="goBack">返回列表</el-button>
        </div>
      </template>

      <div v-if="detail" class="detail-body">
        <div class="detail-section">
          <h3 class="section-title">基本信息</h3>
          <el-descriptions :column="2" border>
            <el-descriptions-item label="工单号">{{ detail.workorderNo }}</el-descriptions-item>
            <el-descriptions-item label="标题">{{ detail.title }}</el-descriptions-item>
            <el-descriptions-item label="类型">{{ formatWorkorderType(detail.type) }}</el-descriptions-item>
            <el-descriptions-item label="状态"><StatusTag :status="detail.status" /></el-descriptions-item>
            <el-descriptions-item label="优先级"><PriorityTag :priority="detail.priority" /></el-descriptions-item>
            <el-descriptions-item label="位置">{{ detail.location || '-' }}</el-descriptions-item>
            <el-descriptions-item label="处理人">{{ detail.assigneeName || '-' }}</el-descriptions-item>
            <el-descriptions-item label="版本号">{{ detail.version }}</el-descriptions-item>
            <el-descriptions-item label="创建时间">{{ formatDate(detail.createdAt) }}</el-descriptions-item>
            <el-descriptions-item label="完成时间">{{ formatDate(detail.completedAt) }}</el-descriptions-item>
          </el-descriptions>
        </div>

        <div class="detail-section">
          <h3 class="section-title">工单内容</h3>
          <div class="content-box">{{ detail.content }}</div>
        </div>

        <div class="detail-section actions">
          <el-button v-if="canStart" type="primary" @click="handleStart">开始处理</el-button>
          <el-button v-if="canComplete" type="success" @click="openComplete">完成</el-button>
          <el-button v-if="canClose" type="danger" @click="openClose">关闭</el-button>
          <el-button v-if="canCancelAssign" type="warning" @click="openCancelAssign">取消分派</el-button>
        </div>
      </div>
    </el-card>

    <el-card>
      <template #header>操作日志</template>
      <el-timeline>
        <el-timeline-item
          v-for="log in logs"
          :key="log.id"
          :timestamp="formatDate(log.createdAt)"
          placement="top"
        >
          <el-card shadow="never" class="log-card">
            <div class="log-header">
              <span class="log-operator">{{ log.operatorName || '系统' }}</span>
              <el-tag size="small" type="info">{{ log.action }}</el-tag>
            </div>
            <div class="log-content">{{ log.content }}</div>
            <div class="log-status">
              <span v-if="log.oldStatus"><StatusTag :status="log.oldStatus" /></span>
              <el-icon v-if="log.oldStatus" class="arrow"><ArrowRight /></el-icon>
              <StatusTag :status="log.newStatus" />
            </div>
          </el-card>
        </el-timeline-item>
      </el-timeline>
    </el-card>

    <el-dialog v-model="completeDialogVisible" title="完成工单" width="500px">
      <el-form label-position="top">
        <el-form-item label="处理内容">
          <el-input v-model="completeContent" type="textarea" :rows="4" placeholder="请填写处理内容" />
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="completeDialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleComplete">确定</el-button>
      </template>
    </el-dialog>

    <el-dialog v-model="closeDialogVisible" title="关闭工单" width="500px">
      <el-form label-position="top">
        <el-form-item label="关闭原因">
          <el-input v-model="closeReason" type="textarea" :rows="4" placeholder="请填写关闭原因" />
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="closeDialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleClose">确定</el-button>
      </template>
    </el-dialog>

    <el-dialog v-model="cancelAssignDialogVisible" title="取消分派" width="500px">
      <el-form label-position="top">
        <el-form-item label="取消原因">
          <el-input v-model="cancelAssignReason" type="textarea" :rows="4" placeholder="请填写取消分派原因" />
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="cancelAssignDialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleCancelAssign">确定</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<style scoped>
.page {
  display: flex;
  flex-direction: column;
  gap: 16px;
}
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.detail-section {
  margin-bottom: 24px;
}
.detail-section:last-child {
  margin-bottom: 0;
}
.section-title {
  margin: 0 0 12px 0;
  font-size: 15px;
  color: #303133;
}
.content-box {
  background: #f5f7fa;
  padding: 16px;
  border-radius: 4px;
  line-height: 1.8;
  color: #303133;
  white-space: pre-wrap;
  word-break: break-word;
}
.actions {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}
.log-card :deep(.el-card__body) {
  padding: 12px 16px;
}
.log-header {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 8px;
}
.log-operator {
  font-weight: 600;
  color: #303133;
}
.log-content {
  color: #606266;
  margin-bottom: 8px;
  white-space: pre-wrap;
}
.log-status {
  display: inline-flex;
  align-items: center;
  gap: 6px;
}
.arrow {
  color: #909399;
  font-size: 14px;
}
</style>
