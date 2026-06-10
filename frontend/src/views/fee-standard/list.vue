<script setup lang="ts">
import { ref, reactive, computed } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage, ElMessageBox } from 'element-plus'
import type { FeeStandard } from '@/types/fee-standard'
import { CATEGORY_LABELS } from '@/types/fee-standard'
import { formatDate } from '@/utils/format'

const router = useRouter()
const loading = ref(false)

const mockStandards: FeeStandard[] = [
  { id: 1, name: '高层住宅物业费', category: 'PROPERTY', unitPrice: 2.8, unit: '㎡', description: '适用于高层住宅楼，按建筑面积计费', status: 'ENABLED', createdAt: '2026-01-01 10:00:00' },
  { id: 2, name: '多层住宅物业费', category: 'PROPERTY', unitPrice: 1.8, unit: '㎡', description: '适用于多层住宅楼', status: 'ENABLED', createdAt: '2026-01-01 10:00:00' },
  { id: 3, name: '商业物业费', category: 'PROPERTY', unitPrice: 5.0, unit: '㎡', description: '适用于商铺、写字楼', status: 'ENABLED', createdAt: '2026-01-01 10:00:00' },
  { id: 4, name: '地上车位管理费', category: 'PARKING', unitPrice: 30.0, unit: '个/月', description: '地上停车位管理费', status: 'ENABLED', createdAt: '2026-01-01 10:00:00' },
  { id: 5, name: '地下车位管理费', category: 'PARKING', unitPrice: 50.0, unit: '个/月', description: '地下停车位管理费', status: 'ENABLED', createdAt: '2026-01-01 10:00:00' },
  { id: 6, name: '居民水费', category: 'WATER', unitPrice: 3.5, unit: '吨', description: '居民生活用水（第一阶梯）', status: 'ENABLED', createdAt: '2026-01-01 10:00:00' },
  { id: 7, name: '居民电费', category: 'ELECTRIC', unitPrice: 0.6, unit: '度', description: '居民生活用电（第一阶梯）', status: 'ENABLED', createdAt: '2026-01-01 10:00:00' },
  { id: 8, name: '商铺电费', category: 'ELECTRIC', unitPrice: 0.8, unit: '度', description: '商业用电价格', status: 'ENABLED', createdAt: '2026-01-01 10:00:00' }
]

const searchForm = reactive({
  name: '',
  category: '',
  status: ''
})

const standards = ref<FeeStandard[]>([...mockStandards])

const filteredList = computed(() => {
  return standards.value.filter(item => {
    if (searchForm.name && !item.name.includes(searchForm.name)) return false
    if (searchForm.category && item.category !== searchForm.category) return false
    if (searchForm.status && item.status !== searchForm.status) return false
    return true
  })
})

function formatCategory(category: string): string {
  return CATEGORY_LABELS[category] || category
}

function formatStatus(status: string): { text: string; type: 'success' | 'info' } {
  const map: Record<string, { text: string; type: 'success' | 'info' }> = {
    ENABLED: { text: '启用', type: 'success' },
    DISABLED: { text: '禁用', type: 'info' }
  }
  return map[status] || { text: status, type: 'info' }
}

function handleSearch() {
  // 实际项目中这里会调用API
}

function handleReset() {
  searchForm.name = ''
  searchForm.category = ''
  searchForm.status = ''
}

function goCreate() {
  router.push('/fee-standard/create')
}

function handleEdit(row: FeeStandard) {
  router.push(`/fee-standard/create?id=${row.id}`)
}

function handleToggleStatus(row: FeeStandard) {
  const newStatus = row.status === 'ENABLED' ? 'DISABLED' : 'ENABLED'
  row.status = newStatus
  ElMessage.success(`已${newStatus === 'ENABLED' ? '启用' : '禁用'} ${row.name}`)
}

function handleDelete(row: FeeStandard) {
  ElMessageBox.confirm(`确定要删除费用标准「${row.name}」吗？`, '删除确认', {
    confirmButtonText: '删除',
    cancelButtonText: '取消',
    type: 'warning'
  }).then(() => {
    standards.value = standards.value.filter(s => s.id !== row.id)
    ElMessage.success('删除成功')
  }).catch(() => {})
}
</script>

<template>
  <div class="page">
    <el-card class="search-card">
      <el-form :inline="true" :model="searchForm" size="default">
        <el-form-item label="标准名称">
          <el-input v-model="searchForm.name" placeholder="请输入" clearable style="width: 160px" />
        </el-form-item>
        <el-form-item label="费用类别">
          <el-select v-model="searchForm.category" placeholder="全部" clearable style="width: 160px">
            <el-option label="物业费" value="PROPERTY" />
            <el-option label="车位管理费" value="PARKING" />
            <el-option label="水费" value="WATER" />
            <el-option label="电费" value="ELECTRIC" />
          </el-select>
        </el-form-item>
        <el-form-item label="状态">
          <el-select v-model="searchForm.status" placeholder="全部" clearable style="width: 120px">
            <el-option label="启用" value="ENABLED" />
            <el-option label="禁用" value="DISABLED" />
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
        <span>费用标准列表</span>
        <div class="header-actions">
          <el-button type="primary" @click="router.push('/fee-standard/distribute')">项目下发</el-button>
          <el-button type="primary" @click="router.push('/fee-standard/generate')">生成账单</el-button>
          <el-button type="primary" @click="goCreate">新增标准</el-button>
        </div>
      </div>
      <el-table :data="filteredList" stripe border style="width: 100%">
        <el-table-column prop="name" label="标准名称" width="180" />
        <el-table-column label="费用类别" width="120">
          <template #default="{ row }">{{ formatCategory(row.category) }}</template>
        </el-table-column>
        <el-table-column label="单价" width="120">
          <template #default="{ row }">
            <span class="price">¥{{ row.unitPrice.toFixed(2) }}</span>
            <span class="unit">/{{ row.unit }}</span>
          </template>
        </el-table-column>
        <el-table-column prop="unit" label="单位" width="100" />
        <el-table-column prop="description" label="说明" show-overflow-tooltip />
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
        <el-table-column label="操作" width="200" fixed="right">
          <template #default="{ row }">
            <el-button size="small" type="primary" link @click="handleEdit(row)">编辑</el-button>
            <el-button size="small" type="warning" link @click="handleToggleStatus(row)">
              {{ row.status === 'ENABLED' ? '禁用' : '启用' }}
            </el-button>
            <el-button size="small" type="danger" link @click="handleDelete(row)">删除</el-button>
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
.header-actions {
  display: flex;
  gap: 8px;
}
.price {
  color: #f56c6c;
  font-weight: 600;
}
.unit {
  color: #909399;
  font-size: 12px;
}
</style>
