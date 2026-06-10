<script setup lang="ts">
import { ref, reactive, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage, ElMessageBox } from 'element-plus'
import type { Project } from '@/types/project'
import { mockProjects, createMockProject } from '@/mock/data'
import { formatDate, formatProjectStatus } from '@/utils/format'
import { usePermission } from '@/composables/usePermission'

const router = useRouter()
const { hasPermission } = usePermission()

const loading = ref(false)
const list = ref<Project[]>([])
const total = ref(0)

const searchForm = reactive({
  name: ''
})

const pagination = reactive({
  page: 1,
  pageSize: 20
})

const filteredList = computed(() => {
  let result = [...mockProjects]
  if (searchForm.name) {
    const keyword = searchForm.name.trim().toLowerCase()
    result = result.filter(item => item.name.toLowerCase().includes(keyword))
  }
  return result
})

function fetchList() {
  loading.value = true
  setTimeout(() => {
    const filtered = filteredList.value
    const start = (pagination.page - 1) * pagination.pageSize
    list.value = filtered.slice(start, start + pagination.pageSize)
    total.value = filtered.length
    loading.value = false
  }, 100)
}

function handleSearch() {
  pagination.page = 1
  fetchList()
}

function handleReset() {
  searchForm.name = ''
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
  router.push('/project/create')
}

function goEdit(id: number) {
  router.push(`/project/create?id=${id}`)
}

async function handleToggleStatus(row: Project) {
  const nextStatus = row.status === 'ENABLED' ? 'DISABLED' : 'ENABLED'
  const actionText = nextStatus === 'ENABLED' ? '启用' : '禁用'
  try {
    await ElMessageBox.confirm(`确定要${actionText}项目 "${row.name}" 吗？`, '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    const target = mockProjects.find(p => p.id === row.id)
    if (target) {
      target.status = nextStatus
    }
    ElMessage.success(`${actionText}成功`)
    fetchList()
  } catch {
    // user canceled
  }
}

onMounted(fetchList)
</script>

<template>
  <div class="page">
    <el-card class="search-card">
      <el-form :inline="true" :model="searchForm" size="default">
        <el-form-item label="项目名称">
          <el-input v-model="searchForm.name" placeholder="请输入项目名称" clearable style="width: 240px" />
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="handleSearch">搜索</el-button>
          <el-button @click="handleReset">重置</el-button>
        </el-form-item>
      </el-form>
    </el-card>

    <el-card class="table-card">
      <div class="table-header">
        <el-button type="primary" @click="goCreate" v-if="hasPermission('project:create')">
          <el-icon><Plus /></el-icon>
          新增项目
        </el-button>
      </div>
      <el-table :data="list" v-loading="loading" stripe border style="width: 100%; margin-top: 16px">
        <el-table-column prop="projectCode" label="项目编码" width="140" />
        <el-table-column prop="name" label="项目名称" width="180" />
        <el-table-column prop="address" label="项目地址" show-overflow-tooltip />
        <el-table-column prop="contactPerson" label="联系人" width="100" />
        <el-table-column prop="contactPhone" label="联系电话" width="140" />
        <el-table-column prop="buildingCount" label="楼栋数" width="90" align="center" />
        <el-table-column label="状态" width="90">
          <template #default="{ row }">
            <el-tag :type="row.status === 'ENABLED' ? 'success' : 'info'">
              {{ formatProjectStatus(row.status) }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column label="创建时间" width="180">
          <template #default="{ row }">{{ formatDate(row.createdAt) }}</template>
        </el-table-column>
        <el-table-column label="操作" width="160" fixed="right">
          <template #default="{ row }">
            <el-button size="small" type="primary" link @click="goEdit(row.id)">编辑</el-button>
            <el-button
              size="small"
              :type="row.status === 'ENABLED' ? 'danger' : 'primary'"
              link
              @click="handleToggleStatus(row)"
            >
              {{ row.status === 'ENABLED' ? '禁用' : '启用' }}
            </el-button>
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
.table-header {
  display: flex;
  justify-content: flex-end;
}
.pagination {
  margin-top: 16px;
  display: flex;
  justify-content: flex-end;
}
</style>
