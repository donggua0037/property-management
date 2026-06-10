<script setup lang="ts">
import { ref, reactive, computed, watch } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import type { ProjectStandard, FeeStandard } from '@/types/fee-standard'
import { CATEGORY_LABELS } from '@/types/fee-standard'
import { formatDate } from '@/utils/format'

const selectedProject = ref<number | null>(null)

const mockProjects = [
  { id: 1, name: '阳光花园小区' },
  { id: 2, name: '中央商务大厦' },
  { id: 3, name: '幸福里社区' },
  { id: 4, name: '滨江一号公馆' }
]

const allStandards: FeeStandard[] = [
  { id: 1, name: '高层住宅物业费', category: 'PROPERTY', unitPrice: 2.8, unit: '㎡', description: '', status: 'ENABLED', createdAt: '2026-01-01' },
  { id: 2, name: '多层住宅物业费', category: 'PROPERTY', unitPrice: 1.8, unit: '㎡', description: '', status: 'ENABLED', createdAt: '2026-01-01' },
  { id: 3, name: '商业物业费', category: 'PROPERTY', unitPrice: 5.0, unit: '㎡', description: '', status: 'ENABLED', createdAt: '2026-01-01' },
  { id: 4, name: '地上车位管理费', category: 'PARKING', unitPrice: 30.0, unit: '个/月', description: '', status: 'ENABLED', createdAt: '2026-01-01' },
  { id: 5, name: '地下车位管理费', category: 'PARKING', unitPrice: 50.0, unit: '个/月', description: '', status: 'ENABLED', createdAt: '2026-01-01' },
  { id: 6, name: '居民水费', category: 'WATER', unitPrice: 3.5, unit: '吨', description: '', status: 'ENABLED', createdAt: '2026-01-01' },
  { id: 7, name: '居民电费', category: 'ELECTRIC', unitPrice: 0.6, unit: '度', description: '', status: 'ENABLED', createdAt: '2026-01-01' },
  { id: 8, name: '商铺电费', category: 'ELECTRIC', unitPrice: 0.8, unit: '度', description: '', status: 'ENABLED', createdAt: '2026-01-01' }
]

// 每个项目已下发的标准
const projectStandardsMap = reactive<Record<number, ProjectStandard[]>>({
  1: [
    { id: 101, projectId: 1, projectName: '阳光花园小区', standardId: 1, standardName: '高层住宅物业费', category: 'PROPERTY', unitPrice: 2.8, unit: '㎡', assignedAt: '2026-01-15 10:00:00' },
    { id: 102, projectId: 1, projectName: '阳光花园小区', standardId: 4, standardName: '地上车位管理费', category: 'PARKING', unitPrice: 30.0, unit: '个/月', assignedAt: '2026-01-15 10:00:00' }
  ],
  2: [
    { id: 201, projectId: 2, projectName: '中央商务大厦', standardId: 3, standardName: '商业物业费', category: 'PROPERTY', unitPrice: 5.0, unit: '㎡', assignedAt: '2026-02-01 10:00:00' },
    { id: 202, projectId: 2, projectName: '中央商务大厦', standardId: 5, standardName: '地下车位管理费', category: 'PARKING', unitPrice: 50.0, unit: '个/月', assignedAt: '2026-02-01 10:00:00' },
    { id: 203, projectId: 2, projectName: '中央商务大厦', standardId: 8, standardName: '商铺电费', category: 'ELECTRIC', unitPrice: 0.8, unit: '度', assignedAt: '2026-02-01 10:00:00' }
  ],
  3: [],
  4: [
    { id: 401, projectId: 4, projectName: '滨江一号公馆', standardId: 2, standardName: '多层住宅物业费', category: 'PROPERTY', unitPrice: 1.8, unit: '㎡', assignedAt: '2026-03-01 10:00:00' }
  ]
})

const currentProjectStandards = computed(() => {
  if (!selectedProject.value) return []
  return projectStandardsMap[selectedProject.value] || []
})

// 已下发类别的ID集合
const assignedCategorySet = computed(() => {
  return new Set(currentProjectStandards.value.map(s => s.category))
})

// 可下发的标准（按类别分组）
const availableStandardsByCategory = computed(() => {
  const enabledStandards = allStandards.filter(s => s.status === 'ENABLED')
  const grouped: Record<string, FeeStandard[]> = {}
  enabledStandards.forEach(s => {
    if (!grouped[s.category]) grouped[s.category] = []
    grouped[s.category].push(s)
  })
  return grouped
})

// 每个类别可选的标准
const selectedStandard = reactive<Record<string, number | null>>({})

watch(selectedProject, () => {
  // 切换项目时清空选择
  Object.keys(selectedStandard).forEach(k => delete selectedStandard[k])
})

function getCategoryLabel(category: string): string {
  return CATEGORY_LABELS[category] || category
}

function getProjectName(): string {
  if (!selectedProject.value) return ''
  const p = mockProjects.find(p => p.id === selectedProject.value)
  return p?.name || ''
}

function handleDistribute(category: string) {
  const standardId = selectedStandard[category]
  if (!standardId || !selectedProject.value) {
    ElMessage.warning('请先选择要下发的标准')
    return
  }
  const standard = allStandards.find(s => s.id === standardId)
  if (!standard) return

  ElMessageBox.confirm(
    `确定要将「${standard.name}」下发到「${getProjectName()}」吗？`,
    '确认下发',
    { confirmButtonText: '确定', cancelButtonText: '取消', type: 'info' }
  ).then(() => {
    const newRecord: ProjectStandard = {
      id: Date.now(),
      projectId: selectedProject.value!,
      projectName: getProjectName(),
      standardId: standard.id,
      standardName: standard.name,
      category: standard.category,
      unitPrice: standard.unitPrice,
      unit: standard.unit,
      assignedAt: new Date().toISOString().replace('T', ' ').slice(0, 19)
    }
    if (!projectStandardsMap[selectedProject.value!]) {
      projectStandardsMap[selectedProject.value!] = []
    }
    projectStandardsMap[selectedProject.value!].push(newRecord)
    delete selectedStandard[category]
    ElMessage.success('下发成功')
  }).catch(() => {})
}

function handleCancelDistribute(record: ProjectStandard) {
  ElMessageBox.confirm(
    `确定要取消「${record.standardName}」的下发吗？`,
    '确认取消',
    { confirmButtonText: '确定', cancelButtonText: '取消', type: 'warning' }
  ).then(() => {
    const list = projectStandardsMap[record.projectId]
    const idx = list.findIndex(s => s.id === record.id)
    if (idx !== -1) list.splice(idx, 1)
    ElMessage.success('已取消下发')
  }).catch(() => {})
}
</script>

<template>
  <div class="page">
    <el-card class="search-card">
      <el-form :inline="true">
        <el-form-item label="选择项目">
          <el-select v-model="selectedProject" placeholder="请选择项目" style="width: 240px" clearable>
            <el-option v-for="p in mockProjects" :key="p.id" :label="p.name" :value="p.id" />
          </el-select>
        </el-form-item>
      </el-form>
    </el-card>

    <div v-if="selectedProject" class="distribute-container">
      <!-- 已下发标准 -->
      <el-card class="assigned-card">
        <template #header>
          <span>已下发标准（{{ currentProjectStandards.length }}项）</span>
        </template>
        <el-table :data="currentProjectStandards" stripe border style="width: 100%">
          <el-table-column prop="category" label="类别" width="140">
            <template #default="{ row }">
              <el-tag type="info">{{ getCategoryLabel(row.category) }}</el-tag>
            </template>
          </el-table-column>
          <el-table-column prop="standardName" label="标准名称" />
          <el-table-column label="单价" width="140">
            <template #default="{ row }">
              ¥{{ row.unitPrice.toFixed(2) }}/{{ row.unit }}
            </template>
          </el-table-column>
          <el-table-column label="下发时间" width="180">
            <template #default="{ row }">{{ formatDate(row.assignedAt) }}</template>
          </el-table-column>
          <el-table-column label="操作" width="120" fixed="right">
            <template #default="{ row }">
              <el-button size="small" type="danger" link @click="handleCancelDistribute(row)">取消下发</el-button>
            </template>
          </el-table-column>
        </el-table>
        <el-empty v-if="currentProjectStandards.length === 0" description="该项目暂无下发标准" />
      </el-card>

      <!-- 可下发标准 -->
      <el-card class="available-card">
        <template #header>
          <span>下发新标准到「{{ getProjectName() }}」</span>
        </template>
        <div v-for="(standards, category) in availableStandardsByCategory" :key="category" class="category-section">
          <div class="category-header">
            <span class="category-label">{{ getCategoryLabel(category) }}</span>
            <span v-if="assignedCategorySet.has(category)" class="category-tip">
              <el-tag type="success" size="small">已下发</el-tag>
            </span>
            <span v-else class="category-tip">
              <el-tag type="warning" size="small">未下发</el-tag>
            </span>
          </div>
          <div class="standards-list">
            <el-radio-group v-model="selectedStandard[category]" :disabled="assignedCategorySet.has(category)">
              <el-radio v-for="s in standards" :key="s.id" :value="s.id">
                {{ s.name }} - ¥{{ s.unitPrice.toFixed(2) }}/{{ s.unit }}
              </el-radio>
            </el-radio-group>
          </div>
          <div v-if="!assignedCategorySet.has(category) && selectedStandard[category]" class="distribute-action">
            <el-button type="primary" size="small" @click="handleDistribute(category)">确认下发</el-button>
          </div>
        </div>
      </el-card>
    </div>

    <el-empty v-else description="请先选择项目" />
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
.distribute-container {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}
@media (max-width: 1200px) {
  .distribute-container {
    grid-template-columns: 1fr;
  }
}
.assigned-card :deep(.el-card__body) {
  padding: 16px 20px;
}
.available-card :deep(.el-card__body) {
  padding: 16px 20px;
}
.category-section {
  margin-bottom: 20px;
  padding-bottom: 16px;
  border-bottom: 1px solid #ebeef5;
}
.category-section:last-child {
  border-bottom: none;
  margin-bottom: 0;
}
.category-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 12px;
}
.category-label {
  font-weight: 600;
  color: #303133;
}
.category-tip {
  margin-left: auto;
}
.standards-list {
  padding: 8px 0;
}
.standards-list :deep(.el-radio) {
  margin-right: 16px;
  margin-bottom: 8px;
}
.distribute-action {
  margin-top: 12px;
  padding-left: 4px;
}
</style>
