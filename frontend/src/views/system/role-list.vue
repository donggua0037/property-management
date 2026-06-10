<script setup lang="ts">
import { ref, reactive, computed } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import type { Role } from '@/types/system'
import { formatDate } from '@/utils/format'

const loading = ref(false)

const mockList: Role[] = [
  { id: 1, code: 'ADMIN', name: '系统管理员', dataScope: 'ALL', description: '拥有系统全部权限', createdAt: '2026-01-01 00:00:00' },
  { id: 2, code: 'PROJECT_MANAGER', name: '项目经理', dataScope: 'PROJECT', description: '负责本项目的管理工作', createdAt: '2026-01-01 00:00:00' },
  { id: 3, code: 'SERVICE', name: '客服人员', dataScope: 'PROJECT', description: '处理业主投诉与咨询', createdAt: '2026-01-01 00:00:00' },
  { id: 4, code: 'REPAIR', name: '维修人员', dataScope: 'SELF', description: '负责工单处理和维修', createdAt: '2026-01-01 00:00:00' },
  { id: 5, code: 'OWNER', name: '普通用户', dataScope: 'SELF', description: '业主/住户，查看个人信息', createdAt: '2026-01-01 00:00:00' }
]

const searchForm = reactive({
  name: ''
})

const pagination = reactive({
  page: 1,
  pageSize: 20
})

const filteredList = computed(() => {
  return mockList.filter(item => {
    if (searchForm.name && !item.name.includes(searchForm.name)) return false
    return true
  })
})

const total = computed(() => filteredList.value.length)

const pagedList = computed(() => {
  const start = (pagination.page - 1) * pagination.pageSize
  return filteredList.value.slice(start, start + pagination.pageSize)
})

function handleSearch() {
  pagination.page = 1
}

function handleReset() {
  searchForm.name = ''
  pagination.page = 1
}

function handlePageChange(page: number) {
  pagination.page = page
}

function handleSizeChange(size: number) {
  pagination.pageSize = size
  pagination.page = 1
}

function formatDataScope(scope: string): { text: string; type: 'success' | 'warning' | 'info' } {
  const map: Record<string, { text: string; type: 'success' | 'warning' | 'info' }> = {
    ALL: { text: '全部项目', type: 'success' },
    PROJECT: { text: '本项目', type: 'warning' },
    SELF: { text: '仅自己', type: 'info' }
  }
  return map[scope] || { text: scope, type: 'info' }
}

function handleEdit(row: Role) {
  ElMessage.info(`编辑角色: ${row.name}`)
}

function handleAssign(row: Role) {
  ElMessage.info(`为角色 ${row.name} 分配权限`)
}

async function handleDelete(row: Role) {
  try {
    await ElMessageBox.confirm(`确定要删除角色「${row.name}」吗？`, '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    ElMessage.success('删除成功')
  } catch {
    // cancelled
  }
}
</script>

<template>
  <div class="page">
    <el-card class="search-card">
      <el-form :inline="true" :model="searchForm" size="default">
        <el-form-item label="角色名称">
          <el-input v-model="searchForm.name" placeholder="请输入" clearable style="width: 240px" />
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="handleSearch">搜索</el-button>
          <el-button @click="handleReset">重置</el-button>
        </el-form-item>
      </el-form>
    </el-card>

    <el-card class="table-card">
      <div class="table-header">
        <span>角色列表</span>
        <el-button type="primary">新增角色</el-button>
      </div>
      <el-table :data="pagedList" v-loading="loading" stripe border style="width: 100%">
        <el-table-column prop="code" label="角色编码" width="180" />
        <el-table-column prop="name" label="角色名称" width="160" />
        <el-table-column label="数据范围" width="120">
          <template #default="{ row }">
            <el-tag :type="formatDataScope(row.dataScope).type" effect="light">
              {{ formatDataScope(row.dataScope).text }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="description" label="描述" show-overflow-tooltip />
        <el-table-column label="创建时间" width="180">
          <template #default="{ row }">{{ formatDate(row.createdAt) }}</template>
        </el-table-column>
        <el-table-column label="操作" width="260" fixed="right">
          <template #default="{ row }">
            <el-button size="small" type="primary" link @click="handleEdit(row)">编辑</el-button>
            <el-button size="small" type="success" link @click="handleAssign(row)">分配权限</el-button>
            <el-button size="small" type="danger" link @click="handleDelete(row)">删除</el-button>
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
.search-card :deep(.el-card__body),
.table-card :deep(.el-card__body) {
  padding: 16px 20px;
}
.table-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
  font-weight: 600;
}
.pagination {
  margin-top: 16px;
  display: flex;
  justify-content: flex-end;
}
</style>
