<script setup lang="ts">
import { ref, reactive, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { ElTag } from 'element-plus'
import type { Inspection } from '@/types/inspection'
import { formatInspectionType, formatInspectionStatus } from '@/types/inspection'
import { formatDate } from '@/utils/format'

const router = useRouter()

const loading = ref(false)
const total = ref(0)

const mockList: Inspection[] = [
  { id: 1, inspectionNo: 'INS-20240601-001', type: 'DAILY', location: '1号楼电梯', inspector: '张工', inspectDate: '2024-06-01 09:30:00', status: 'NORMAL', issueCount: 0, remark: '一切正常', projectId: 1, createdAt: '2024-06-01 09:30:00' },
  { id: 2, inspectionNo: 'INS-20240601-002', type: 'DAILY', location: '地下车库', inspector: '李工', inspectDate: '2024-06-01 10:00:00', status: 'ISSUE', issueCount: 2, remark: '发现2处灯具损坏', projectId: 1, createdAt: '2024-06-01 10:00:00' },
  { id: 3, inspectionNo: 'INS-20240601-003', type: 'SPECIAL', location: '消防设施', inspector: '王工', inspectDate: '2024-06-01 14:00:00', status: 'CLOSED', issueCount: 1, remark: '灭火器压力不足，已更换', projectId: 1, createdAt: '2024-06-01 14:00:00' },
  { id: 4, inspectionNo: 'INS-20240531-001', type: 'DAILY', location: '2号楼门禁', inspector: '张工', inspectDate: '2024-05-31 09:15:00', status: 'NORMAL', issueCount: 0, remark: '正常', projectId: 1, createdAt: '2024-05-31 09:15:00' },
  { id: 5, inspectionNo: 'INS-20240531-002', type: 'MONTHLY', location: '配电房', inspector: '李工', inspectDate: '2024-05-31 10:30:00', status: 'NORMAL', issueCount: 0, remark: '月度巡检完成', projectId: 1, createdAt: '2024-05-31 10:30:00' },
  { id: 6, inspectionNo: 'INS-20240530-001', type: 'DAILY', location: '园区监控', inspector: '王工', inspectDate: '2024-05-30 15:00:00', status: 'ISSUE', issueCount: 3, remark: '3个摄像头画面异常', projectId: 1, createdAt: '2024-05-30 15:00:00' },
  { id: 7, inspectionNo: 'INS-20240530-002', type: 'SPECIAL', location: '水泵房', inspector: '张工', inspectDate: '2024-05-30 16:30:00', status: 'CLOSED', issueCount: 1, remark: '水泵异响已处理', projectId: 1, createdAt: '2024-05-30 16:30:00' },
  { id: 8, inspectionNo: 'INS-20240529-001', type: 'DAILY', location: '东门', inspector: '李工', inspectDate: '2024-05-29 08:45:00', status: 'NORMAL', issueCount: 0, remark: '正常', projectId: 1, createdAt: '2024-05-29 08:45:00' },
  { id: 9, inspectionNo: 'INS-20240529-002', type: 'MONTHLY', location: '电梯机房', inspector: '王工', inspectDate: '2024-05-29 11:00:00', status: 'ISSUE', issueCount: 1, remark: '钢丝绳需润滑', projectId: 1, createdAt: '2024-05-29 11:00:00' },
  { id: 10, inspectionNo: 'INS-20240528-001', type: 'DAILY', location: '园区路灯', inspector: '张工', inspectDate: '2024-05-28 20:00:00', status: 'NORMAL', issueCount: 0, remark: '全部正常', projectId: 1, createdAt: '2024-05-28 20:00:00' }
]

const searchForm = reactive({
  type: '',
  status: '',
  keyword: ''
})

const pagination = reactive({
  page: 1,
  pageSize: 20
})

const filteredList = computed(() => {
  return mockList.filter((item) => {
    if (searchForm.keyword) {
      const kw = searchForm.keyword.toLowerCase()
      if (!item.inspectionNo.toLowerCase().includes(kw) &&
          !item.location.toLowerCase().includes(kw) &&
          !item.inspector.toLowerCase().includes(kw)) {
        return false
      }
    }
    if (searchForm.type && item.type !== searchForm.type) return false
    if (searchForm.status && item.status !== searchForm.status) return false
    return true
  })
})

const list = computed(() => {
  const start = (pagination.page - 1) * pagination.pageSize
  return filteredList.value.slice(start, start + pagination.pageSize)
})

function fetchList() {
  loading.value = true
  total.value = filteredList.value.length
  setTimeout(() => {
    loading.value = false
  }, 200)
}

function handleSearch() {
  pagination.page = 1
  fetchList()
}

function handleReset() {
  searchForm.type = ''
  searchForm.status = ''
  searchForm.keyword = ''
  pagination.page = 1
  fetchList()
}

function handlePageChange(page: number) {
  pagination.page = page
  fetchList()
}

function handleSizeChange(size: number) {
  pagination.pageSize = size
  pagination.page = 1
  fetchList()
}

function goCreate() {
  router.push('/inspection/create')
}

function getStatusTagType(status: string): string {
  const map: Record<string, string> = {
    NORMAL: 'success',
    ISSUE: 'danger',
    CLOSED: 'info'
  }
  return map[status] || 'info'
}

function getStatusTagEffect(status: string): string {
  return status === 'CLOSED' ? 'plain' : 'light'
}

onMounted(fetchList)
</script>

<template>
  <div class="page">
    <el-card class="search-card">
      <el-form :inline="true" :model="searchForm" size="default">
        <el-form-item label="类型">
          <el-select v-model="searchForm.type" placeholder="全部" clearable style="width: 140px">
            <el-option label="日常巡检" value="DAILY" />
            <el-option label="专项巡检" value="SPECIAL" />
            <el-option label="月度巡检" value="MONTHLY" />
          </el-select>
        </el-form-item>
        <el-form-item label="状态">
          <el-select v-model="searchForm.status" placeholder="全部" clearable style="width: 140px">
            <el-option label="正常" value="NORMAL" />
            <el-option label="异常" value="ISSUE" />
            <el-option label="已处理" value="CLOSED" />
          </el-select>
        </el-form-item>
        <el-form-item label="关键字">
          <el-input v-model="searchForm.keyword" placeholder="巡检编号/位置/巡检人" clearable style="width: 240px" />
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="handleSearch">搜索</el-button>
          <el-button @click="handleReset">重置</el-button>
        </el-form-item>
      </el-form>
    </el-card>

    <el-card class="table-card">
      <template #header>
        <div class="card-header">
          <span>巡检记录</span>
          <el-button type="primary" size="small" @click="goCreate">+ 新增巡检</el-button>
        </div>
      </template>

      <el-table :data="list" v-loading="loading" stripe border style="width: 100%">
        <el-table-column prop="inspectionNo" label="巡检编号" width="180" />
        <el-table-column label="类型" width="120">
          <template #default="{ row }">{{ formatInspectionType(row.type) }}</template>
        </el-table-column>
        <el-table-column prop="location" label="位置" min-width="180" show-overflow-tooltip />
        <el-table-column prop="inspector" label="巡检人" width="100" />
        <el-table-column label="巡检日期" width="180">
          <template #default="{ row }">{{ formatDate(row.inspectDate) }}</template>
        </el-table-column>
        <el-table-column label="状态" width="100">
          <template #default="{ row }">
            <ElTag :type="getStatusTagType(row.status)" :effect="getStatusTagEffect(row.status)">
              {{ formatInspectionStatus(row.status) }}
            </ElTag>
          </template>
        </el-table-column>
        <el-table-column label="问题数" width="100">
          <template #default="{ row }">
            <el-tag v-if="row.issueCount > 0" type="danger" size="small">{{ row.issueCount }}</el-tag>
            <span v-else style="color: #909399">0</span>
          </template>
        </el-table-column>
        <el-table-column label="备注" min-width="200" show-overflow-tooltip>
          <template #default="{ row }">{{ row.remark || '-' }}</template>
        </el-table-column>
      </el-table>

      <div class="pagination">
        <el-pagination
          v-model:current-page="pagination.page"
          v-model:page-size="pagination.pageSize"
          :page-sizes="[10, 20, 50, 100]"
          :total="filteredList.length"
          layout="total, sizes, prev, pager, next, jumper"
          @current-change="handlePageChange"
          @size-change="handleSizeChange"
        />
      </div>
    </el-card>
  </div>
</template>

<style scoped>
.page {
  display: flex;
  flex-direction: column;
  gap: 16px;
}
.search-card :deep(.el-card__body) {
  padding: 16px 20px;
}
.table-card :deep(.el-card__body) {
  padding: 16px 20px;
}
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.pagination {
  margin-top: 16px;
  display: flex;
  justify-content: flex-end;
}
</style>
