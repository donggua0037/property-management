<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import * as workorderApi from '@/api/modules/workorder'
import type { Workorder } from '@/types/workorder'
import StatusTag from '@/components/StatusTag.vue'
import PriorityTag from '@/components/PriorityTag.vue'
import { usePermission } from '@/composables/usePermission'
import { formatWorkorderType, formatDate } from '@/utils/format'

const router = useRouter()
const { hasPermission } = usePermission()

const loading = ref(false)
const list = ref<Workorder[]>([])
const total = ref(0)

const searchForm = reactive({
  status: '',
  type: '',
  keyword: ''
})

const pagination = reactive({
  page: 1,
  pageSize: 20
})

async function fetchList() {
  try {
    loading.value = true
    const result = await workorderApi.list({
      page: pagination.page,
      pageSize: pagination.pageSize,
      status: searchForm.status || undefined,
      type: searchForm.type || undefined,
      keyword: searchForm.keyword || undefined
    })
    list.value = result.items
    total.value = result.total
  } finally {
    loading.value = false
  }
}

function handleSearch() {
  pagination.page = 1
  fetchList()
}

function handleReset() {
  searchForm.status = ''
  searchForm.type = ''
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

function goDetail(id: number) {
  router.push(`/workorder/detail/${id}`)
}

async function handleGrab(id: number) {
  try {
    await workorderApi.grab(id)
    ElMessage.success('抢单成功')
    fetchList()
  } catch {
    // error handled by request interceptor
  }
}

onMounted(fetchList)
</script>

<template>
  <div class="page">
    <el-card class="search-card">
      <el-form :inline="true" :model="searchForm" size="default">
        <el-form-item label="状态">
          <el-select v-model="searchForm.status" placeholder="全部" clearable style="width: 140px">
            <el-option label="待分派" value="PENDING" />
            <el-option label="已分派" value="ASSIGNED" />
            <el-option label="处理中" value="PROCESSING" />
            <el-option label="已完成" value="COMPLETED" />
            <el-option label="已关闭" value="CLOSED" />
          </el-select>
        </el-form-item>
        <el-form-item label="类型">
          <el-select v-model="searchForm.type" placeholder="全部" clearable style="width: 140px">
            <el-option label="报事" value="COMPLAINT" />
            <el-option label="报修" value="REPAIR" />
          </el-select>
        </el-form-item>
        <el-form-item label="关键字">
          <el-input v-model="searchForm.keyword" placeholder="工单号 / 标题" clearable style="width: 240px" />
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="handleSearch">搜索</el-button>
          <el-button @click="handleReset">重置</el-button>
        </el-form-item>
      </el-form>
    </el-card>

    <el-card class="table-card">
      <el-table :data="list" v-loading="loading" stripe border style="width: 100%">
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
        <el-table-column label="优先级" width="100">
          <template #default="{ row }"><PriorityTag :priority="row.priority" /></template>
        </el-table-column>
        <el-table-column label="处理人" width="120">
          <template #default="{ row }">{{ row.assigneeName || '-' }}</template>
        </el-table-column>
        <el-table-column label="创建时间" width="180">
          <template #default="{ row }">{{ formatDate(row.createdAt) }}</template>
        </el-table-column>
        <el-table-column label="操作" width="180" fixed="right">
          <template #default="{ row }">
            <el-button v-if="row.status === 'PENDING' && hasPermission('workorder:grab')" size="small" type="primary" link @click="handleGrab(row.id)">
              抢单
            </el-button>
            <el-button size="small" type="primary" link @click="goDetail(row.id)">详情</el-button>
          </template>
        </el-table-column>
      </el-table>

      <div class="pagination">
        <el-pagination
          v-model:current-page="pagination.page"
          v-model:page-size="pagination.pageSize"
          :page-sizes="[10, 20, 50, 100]"
          :total="total"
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
.pagination {
  margin-top: 16px;
  display: flex;
  justify-content: flex-end;
}
</style>
