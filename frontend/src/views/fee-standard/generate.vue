<script setup lang="ts">
import { ref, reactive, computed, watch } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import type { ProjectStandard, Room } from '@/types/fee-standard'
import { CATEGORY_LABELS } from '@/types/fee-standard'

const selectedProject = ref<number | null>(null)
const billMonth = ref('')

const mockProjects = [
  { id: 1, name: '阳光花园小区' },
  { id: 2, name: '中央商务大厦' },
  { id: 3, name: '幸福里社区' },
  { id: 4, name: '滨江一号公馆' }
]

// 项目已下发的标准
const projectStandardsMap: Record<number, ProjectStandard[]> = {
  1: [
    { id: 101, projectId: 1, projectName: '阳光花园小区', standardId: 1, standardName: '高层住宅物业费', category: 'PROPERTY', unitPrice: 2.8, unit: '㎡', assignedAt: '2026-01-15' },
    { id: 102, projectId: 1, projectName: '阳光花园小区', standardId: 4, standardName: '地上车位管理费', category: 'PARKING', unitPrice: 30.0, unit: '个/月', assignedAt: '2026-01-15' }
  ],
  2: [
    { id: 201, projectId: 2, projectName: '中央商务大厦', standardId: 3, standardName: '商业物业费', category: 'PROPERTY', unitPrice: 5.0, unit: '㎡', assignedAt: '2026-02-01' },
    { id: 202, projectId: 2, projectName: '中央商务大厦', standardId: 5, standardName: '地下车位管理费', category: 'PARKING', unitPrice: 50.0, unit: '个/月', assignedAt: '2026-02-01' }
  ],
  3: [],
  4: [
    { id: 401, projectId: 4, projectName: '滨江一号公馆', standardId: 2, standardName: '多层住宅物业费', category: 'PROPERTY', unitPrice: 1.8, unit: '㎡', assignedAt: '2026-03-01' }
  ]
}

// 房间数据
const roomsMap: Record<number, Room[]> = {
  1: [
    { id: 1, roomNo: 'A-1-101', buildingNo: 'A栋', ownerName: '张伟', area: 125.5, projectId: 1 },
    { id: 2, roomNo: 'A-1-201', buildingNo: 'A栋', ownerName: '李娜', area: 98.3, projectId: 1 },
    { id: 3, roomNo: 'A-1-301', buildingNo: 'A栋', ownerName: '王强', area: 150.0, projectId: 1 },
    { id: 4, roomNo: 'B-2-101', buildingNo: 'B栋', ownerName: '赵敏', area: 110.8, projectId: 1 },
    { id: 5, roomNo: 'B-2-201', buildingNo: 'B栋', ownerName: '陈刚', area: 105.2, projectId: 1 }
  ],
  2: [
    { id: 6, roomNo: '101商铺', buildingNo: '商业楼', ownerName: '周记餐厅', area: 200.0, projectId: 2 },
    { id: 7, roomNo: '102商铺', buildingNo: '商业楼', ownerName: '时尚服饰', area: 150.0, projectId: 2 },
    { id: 8, roomNo: '201办公室', buildingNo: '写字楼', ownerName: '科技公司', area: 300.0, projectId: 2 }
  ],
  3: [],
  4: [
    { id: 9, roomNo: '1-101', buildingNo: '1栋', ownerName: '孙丽', area: 89.5, projectId: 4 },
    { id: 10, roomNo: '1-201', buildingNo: '1栋', ownerName: '周涛', area: 92.0, projectId: 4 }
  ]
}

const currentStandards = computed(() => {
  if (!selectedProject.value) return []
  return projectStandardsMap[selectedProject.value] || []
})

const currentRooms = computed(() => {
  if (!selectedProject.value) return []
  return roomsMap[selectedProject.value] || []
})

// 账单预览
interface BillPreview {
  roomId: number
  roomNo: string
  ownerName: string
  area: number
  category: string
  categoryName: string
  standardName: string
  unitPrice: number
  unit: string
  amount: number
}

const billPreview = computed<BillPreview[]>(() => {
  if (!selectedProject.value || !currentStandards.value.length || !currentRooms.value.length) return []
  const bills: BillPreview[] = []
  currentStandards.value.forEach(std => {
    currentRooms.value.forEach(room => {
      // 物业费按面积计算，车位费按户计算
      let amount = 0
      if (std.category === 'PROPERTY') {
        amount = std.unitPrice * room.area
      } else if (std.category === 'PARKING') {
        amount = std.unitPrice // 每户一个车位
      } else {
        // 水电费暂时不生成，需要抄表数据
        return
      }
      bills.push({
        roomId: room.id,
        roomNo: room.roomNo,
        ownerName: room.ownerName,
        area: room.area,
        category: std.category,
        categoryName: CATEGORY_LABELS[std.category] || std.category,
        standardName: std.standardName,
        unitPrice: std.unitPrice,
        unit: std.unit,
        amount: Math.round(amount * 100) / 100
      })
    })
  })
  return bills
})

const totalAmount = computed(() => {
  return billPreview.value.reduce((sum, b) => sum + b.amount, 0)
})

// 统计
const stats = computed(() => {
  const byCategory: Record<string, number> = {}
  billPreview.value.forEach(b => {
    if (!byCategory[b.category]) byCategory[b.category] = 0
    byCategory[b.category] += b.amount
  })
  return byCategory
})

watch([selectedProject, billMonth], () => {
  // 数据会自动重新计算
})

function getProjectName(): string {
  if (!selectedProject.value) return ''
  const p = mockProjects.find(p => p.id === selectedProject.value)
  return p?.name || ''
}

function formatMonth(month: string): string {
  return month ? `${month}` : ''
}

function handleGenerate() {
  if (!selectedProject.value) {
    ElMessage.warning('请选择项目')
    return
  }
  if (!billMonth.value) {
    ElMessage.warning('请选择账单月份')
    return
  }
  if (!billPreview.value.length) {
    ElMessage.warning('没有可生成的账单')
    return
  }
  ElMessageBox.confirm(
    `即将为「${getProjectName()}」生成 ${billMonth.value} 月账单，共 ${billPreview.value.length} 笔，合计 ¥${totalAmount.value.toFixed(2)}，是否继续？`,
    '确认生成账单',
    { confirmButtonText: '确认生成', cancelButtonText: '取消', type: 'info' }
  ).then(() => {
    // 模拟生成
    ElMessage.success('账单生成成功，共生成 ' + billPreview.value.length + ' 笔账单')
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
        <el-form-item label="账单月份">
          <el-date-picker
            v-model="billMonth"
            type="month"
            placeholder="选择月份"
            value-format="YYYY-MM"
            style="width: 160px"
          />
        </el-form-item>
      </el-form>
    </el-card>

    <div v-if="selectedProject && billMonth" class="generate-content">
      <!-- 项目信息 -->
      <el-card class="info-card">
        <el-descriptions :column="3" border>
          <el-descriptions-item label="项目名称">{{ getProjectName() }}</el-descriptions-item>
          <el-descriptions-item label="账单月份">{{ formatMonth(billMonth) }}</el-descriptions-item>
          <el-descriptions-item label="已下发费用标准">
            {{ currentStandards.length }} 项
            <template v-if="!currentStandards.length">
              <el-tag type="warning" size="small">未下发费用标准</el-tag>
            </template>
          </el-descriptions-item>
        </el-descriptions>
      </el-card>

      <!-- 费用统计 -->
      <el-card v-if="Object.keys(stats).length" class="stats-card">
        <template #header>
          <span>费用汇总</span>
        </template>
        <el-row :gutter="16">
          <el-col v-for="(amount, category) in stats" :key="category" :span="6">
            <div class="stat-item">
              <div class="stat-label">{{ CATEGORY_LABELS[category] || category }}</div>
              <div class="stat-value">¥{{ amount.toFixed(2) }}</div>
            </div>
          </el-col>
          <el-col :span="6">
            <div class="stat-item stat-total">
              <div class="stat-label">合计</div>
              <div class="stat-value stat-highlight">¥{{ totalAmount.toFixed(2) }}</div>
            </div>
          </el-col>
        </el-row>
      </el-card>

      <!-- 账单预览 -->
      <el-card v-if="billPreview.length" class="preview-card">
        <template #header>
          <div class="preview-header">
            <span>账单预览（共 {{ billPreview.length }} 笔）</span>
            <el-button type="primary" @click="handleGenerate">确认生成账单</el-button>
          </div>
        </template>
        <el-table :data="billPreview" stripe border style="width: 100%">
          <el-table-column prop="roomNo" label="房间号" width="120" />
          <el-table-column prop="ownerName" label="业主" width="120" />
          <el-table-column label="面积(㎡)" width="100">
            <template #default="{ row }">{{ row.area.toFixed(2) }}</template>
          </el-table-column>
          <el-table-column label="费用类型" width="120">
            <template #default="{ row }">
              <el-tag type="info">{{ row.categoryName }}</el-tag>
            </template>
          </el-table-column>
          <el-table-column prop="standardName" label="标准名称" />
          <el-table-column label="单价" width="120">
            <template #default="{ row }">¥{{ row.unitPrice.toFixed(2) }}/{{ row.unit }}</template>
          </el-table-column>
          <el-table-column label="金额" width="120">
            <template #default="{ row }">
              <span class="amount">¥{{ row.amount.toFixed(2) }}</span>
            </template>
          </el-table-column>
        </el-table>
      </el-card>

      <el-empty v-else-if="currentStandards.length === 0" description="该项目未下发费用标准，请先进行项目下发">
        <el-button type="primary" @click="$router.push('/fee-standard/distribute')">去下发费用标准</el-button>
      </el-empty>

      <el-empty v-else-if="currentRooms.length === 0" description="该项目暂无房间信息" />
    </div>

    <el-empty v-else description="请选择项目和账单月份" />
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
.info-card :deep(.el-card__body) {
  padding: 16px 20px;
}
.stats-card :deep(.el-card__body) {
  padding: 16px 20px;
}
.preview-card :deep(.el-card__body) {
  padding: 16px 20px;
}
.generate-content {
  display: flex;
  flex-direction: column;
  gap: 16px;
}
.stat-item {
  text-align: center;
  padding: 12px 8px;
  border-radius: 4px;
  background: #f5f7fa;
}
.stat-label {
  font-size: 14px;
  color: #606266;
  margin-bottom: 8px;
}
.stat-value {
  font-size: 20px;
  font-weight: 600;
  color: #303133;
}
.stat-total {
  background: #ecf5ff;
}
.stat-highlight {
  color: #409eff;
}
.amount {
  color: #f56c6c;
  font-weight: 600;
}
.preview-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
</style>
