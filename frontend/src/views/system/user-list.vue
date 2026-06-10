<script setup lang="ts">
import { ref, reactive, computed } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import type { UserSystem } from '@/types/system'
import { formatDate } from '@/utils/format'

const loading = ref(false)

const mockList: UserSystem[] = [
  { id: 1, username: 'admin', realName: '系统管理员', roleName: '系统管理员', projectName: '-', dataScope: 'ALL', status: 'ENABLED', createdAt: '2026-01-01 00:00:00' },
  { id: 2, username: 'manager01', realName: '张经理', roleName: '项目经理', projectName: '阳光花园', dataScope: 'PROJECT', status: 'ENABLED', createdAt: '2026-01-10 09:30:00' },
  { id: 3, username: 'manager02', realName: '李主管', roleName: '项目经理', projectName: '翠湖小区', dataScope: 'PROJECT', status: 'ENABLED', createdAt: '2026-01-12 10:00:00' },
  { id: 4, username: 'service01', realName: '王客服', roleName: '客服人员', projectName: '阳光花园', dataScope: 'PROJECT', status: 'ENABLED', createdAt: '2026-02-01 14:20:00' },
  { id: 5, username: 'service02', realName: '赵客服', roleName: '客服人员', projectName: '翠湖小区', dataScope: 'PROJECT', status: 'ENABLED', createdAt: '2026-02-05 11:00:00' },
  { id: 6, username: 'repair01', realName: '陈师傅', roleName: '维修人员', projectName: '阳光花园', dataScope: 'SELF', status: 'ENABLED', createdAt: '2026-02-10 08:00:00' },
  { id: 7, username: 'repair02', realName: '刘师傅', roleName: '维修人员', projectName: '翠湖小区', dataScope: 'SELF', status: 'ENABLED', createdAt: '2026-02-15 09:15:00' },
  { id: 8, username: 'owner001', realName: '张伟', roleName: '普通用户', projectName: '阳光花园', dataScope: 'SELF', status: 'ENABLED', createdAt: '2026-03-01 10:00:00' },
  { id: 9, username: 'owner002', realName: '李娜', roleName: '普通用户', projectName: '阳光花园', dataScope: 'SELF', status: 'ENABLED', createdAt: '2026-03-05 11:30:00' },
  { id: 10, username: 'owner003', realName: '王强', roleName: '普通用户', projectName: '翠湖小区', dataScope: 'SELF', status: 'DISABLED', createdAt: '2026-03-10 15:45:00' }
]

const searchForm = reactive({
  username: '',
  realName: '',
  roleName: ''
})

const pagination = reactive({
  page: 1,
  pageSize: 20
})

const filteredList = computed(() => {
  return mockList.filter(item => {
    if (searchForm.username && !item.username.includes(searchForm.username)) return false
    if (searchForm.realName && !item.realName.includes(searchForm.realName)) return false
    if (searchForm.roleName && item.roleName !== searchForm.roleName) return false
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
  searchForm.username = ''
  searchForm.realName = ''
  searchForm.roleName = ''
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

function formatStatus(status: string): { text: string; type: 'success' | 'info' } {
  return status === 'ENABLED'
    ? { text: '启用', type: 'success' }
    : { text: '禁用', type: 'info' }
}

function handleEdit(row: UserSystem) {
  ElMessage.info(`编辑用户: ${row.username}`)
}

async function handleResetPwd(row: UserSystem) {
  try {
    await ElMessageBox.confirm(`确定要重置用户「${row.username}」的密码吗？`, '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    ElMessage.success('密码重置成功')
  } catch {
    // cancelled
  }
}

async function handleToggleStatus(row: UserSystem) {
  const action = row.status === 'ENABLED' ? '禁用' : '启用'
  try {
    await ElMessageBox.confirm(`确定要${action}用户「${row.username}」吗？`, '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    row.status = row.status === 'ENABLED' ? 'DISABLED' : 'ENABLED'
    ElMessage.success(`${action}成功`)
  } catch {
    // cancelled
  }
}
</script>

<template>
  <div class="page">
    <el-card class="search-card">
      <el-form :inline="true" :model="searchForm" size="default">
        <el-form-item label="用户名">
          <el-input v-model="searchForm.username" placeholder="请输入" clearable style="width: 140px" />
        </el-form-item>
        <el-form-item label="真实姓名">
          <el-input v-model="searchForm.realName" placeholder="请输入" clearable style="width: 140px" />
        </el-form-item>
        <el-form-item label="角色">
          <el-select v-model="searchForm.roleName" placeholder="全部" clearable style="width: 160px">
            <el-option label="系统管理员" value="系统管理员" />
            <el-option label="项目经理" value="项目经理" />
            <el-option label="客服人员" value="客服人员" />
            <el-option label="维修人员" value="维修人员" />
            <el-option label="普通用户" value="普通用户" />
          </el-select>
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="handleSearch">搜索</el-button>
          <el-button @click="handleReset">重置</el-button>
        </el-form-item>
      </el-form>
    </el-card>

    <el-card class="table-card">
      <div class="table-header">
        <span>用户列表</span>
        <el-button type="primary">新增用户</el-button>
      </div>
      <el-table :data="pagedList" v-loading="loading" stripe border style="width: 100%">
        <el-table-column prop="username" label="用户名" width="140" />
        <el-table-column prop="realName" label="真实姓名" width="120" />
        <el-table-column prop="roleName" label="角色" width="120" />
        <el-table-column prop="projectName" label="所属项目" width="140" />
        <el-table-column label="数据范围" width="120">
          <template #default="{ row }">
            <el-tag :type="formatDataScope(row.dataScope).type" effect="light">
              {{ formatDataScope(row.dataScope).text }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column label="状态" width="100">
          <template #default="{ row }">
            <el-tag :type="formatStatus(row.status).type" effect="light">
              {{ formatStatus(row.status).text }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column label="创建时间" width="180">
          <template #default="{ row }">{{ formatDate(row.createdAt) }}</template>
        </el-table-column>
        <el-table-column label="操作" width="280" fixed="right">
          <template #default="{ row }">
            <el-button size="small" type="primary" link @click="handleEdit(row)">编辑</el-button>
            <el-button size="small" type="warning" link @click="handleResetPwd(row)">重置密码</el-button>
            <el-button size="small" type="danger" link @click="handleToggleStatus(row)">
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
