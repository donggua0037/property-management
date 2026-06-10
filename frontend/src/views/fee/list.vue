<script setup lang="ts">
import { ref, reactive, computed } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import type { FeeBill } from '@/types/fee'
import type { OrgNode } from '@/types/organization'
import { mockOrgTree } from '@/types/organization'
import OrgTree from '@/components/OrgTree.vue'

const router = useRouter()

// Mock 账单数据
const mockBills: FeeBill[] = [
  { id: 1, billNo: 'FEE2026060001', ownerName: '张伟', roomNo: 'A-1-101', feeType: '物业费', amount: 350.00, billMonth: '2026-06', status: 'PAID', payDate: '2026-06-01 10:23:15', projectId: 1, projectName: '阳光花园小区', createdAt: '2026-06-01 09:00:00' },
  { id: 2, billNo: 'FEE2026060002', ownerName: '李娜', roomNo: 'A-1-202', feeType: '水费', amount: 85.50, billMonth: '2026-06', status: 'UNPAID', payDate: null, projectId: 1, projectName: '阳光花园小区', createdAt: '2026-06-01 09:00:00' },
  { id: 3, billNo: 'FEE2026060003', ownerName: '王强', roomNo: 'B-2-305', feeType: '电费', amount: 210.80, billMonth: '2026-06', status: 'PAID', payDate: '2026-06-03 14:15:30', projectId: 1, projectName: '阳光花园小区', createdAt: '2026-06-01 09:00:00' },
  { id: 4, billNo: 'FEE2026050004', ownerName: '赵敏', roomNo: 'A-1-301', feeType: '物业费', amount: 420.00, billMonth: '2026-05', status: 'OVERDUE', payDate: null, remark: '多次催缴未付', projectId: 1, projectName: '阳光花园小区', createdAt: '2026-05-01 09:00:00' },
  { id: 5, billNo: 'FEE2026060005', ownerName: '陈刚', roomNo: 'B-3-501', feeType: '车位费', amount: 300.00, billMonth: '2026-06', status: 'UNPAID', payDate: null, projectId: 1, projectName: '阳光花园小区', createdAt: '2026-06-01 09:00:00' },
  { id: 6, billNo: 'FEE2026060006', ownerName: '刘洋', roomNo: 'C-1-802', feeType: '维修费', amount: 150.00, billMonth: '2026-06', status: 'PAID', payDate: '2026-06-05 09:45:20', projectId: 2, projectName: '中央商务大厦', createdAt: '2026-06-02 09:00:00' },
  { id: 7, billNo: 'FEE2026040007', ownerName: '孙丽', roomNo: 'A-2-105', feeType: '物业费', amount: 380.00, billMonth: '2026-04', status: 'OVERDUE', payDate: null, projectId: 1, projectName: '阳光花园小区', createdAt: '2026-04-01 09:00:00' },
  { id: 8, billNo: 'FEE2026060008', ownerName: '周涛', roomNo: 'B-1-203', feeType: '水费', amount: 62.30, billMonth: '2026-06', status: 'PAID', payDate: '2026-06-02 16:08:42', projectId: 1, projectName: '阳光花园小区', createdAt: '2026-06-01 09:00:00' },
  { id: 9, billNo: 'FEE2026060009', ownerName: '吴芳', roomNo: 'C-2-605', feeType: '电费', amount: 198.70, billMonth: '2026-06', status: 'UNPAID', payDate: null, projectId: 2, projectName: '中央商务大厦', createdAt: '2026-06-01 09:00:00' },
  { id: 10, billNo: 'FEE2026050010', ownerName: '郑建华', roomNo: 'A-3-701', feeType: '物业费', amount: 520.00, billMonth: '2026-05', status: 'OVERDUE', payDate: null, remark: '联系不上业主', projectId: 1, projectName: '阳光花园小区', createdAt: '2026-05-01 09:00:00' },
  { id: 11, billNo: 'FEE2026060011', ownerName: '冯晓', roomNo: 'B-2-402', feeType: '车位费', amount: 300.00, billMonth: '2026-06', status: 'PAID', payDate: '2026-06-04 11:30:00', projectId: 1, projectName: '阳光花园小区', createdAt: '2026-06-01 09:00:00' },
  { id: 12, billNo: 'FEE2026060012', ownerName: '何明', roomNo: 'D-1-101', feeType: '物业费', amount: 280.00, billMonth: '2026-06', status: 'UNPAID', payDate: null, projectId: 3, projectName: '幸福里社区', createdAt: '2026-06-03 09:00:00' },
  { id: 13, billNo: 'FEE2026060013', ownerName: '许丽娟', roomNo: 'A-1-502', feeType: '水费', amount: 95.60, billMonth: '2026-06', status: 'PAID', payDate: '2026-06-06 15:20:18', projectId: 1, projectName: '阳光花园小区', createdAt: '2026-06-01 09:00:00' },
  { id: 14, billNo: 'FEE2026030014', ownerName: '马强', roomNo: 'C-1-303', feeType: '电费', amount: 265.40, billMonth: '2026-03', status: 'OVERDUE', payDate: null, projectId: 2, projectName: '中央商务大厦', createdAt: '2026-03-01 09:00:00' },
  { id: 15, billNo: 'FEE2026060015', ownerName: '黄磊', roomNo: 'B-3-201', feeType: '维修费', amount: 80.00, billMonth: '2026-06', status: 'UNPAID', payDate: null, projectId: 3, projectName: '幸福里社区', createdAt: '2026-06-05 09:00:00' },
  { id: 16, billNo: 'FEE2026060016', ownerName: '李明', roomNo: '1-101', feeType: '物业费', amount: 160.00, billMonth: '2026-06', status: 'PAID', payDate: '2026-06-07 10:00:00', projectId: 4, projectName: '滨江一号公馆', createdAt: '2026-06-01 09:00:00' }
]

// 当前选中的节点（单选模式下用于显示）
const selectedNode = ref<OrgNode | null>(null)

// 搜索表单
const searchForm = reactive({
  ownerName: '',
  roomNo: '',
  feeType: '',
  status: '',
  billMonth: ''
})

// 分页
const pagination = reactive({
  page: 1,
  pageSize: 20
})

// 收集所有项目及其祖先节点的 id 映射（用于判断某 bill 是否归属于某节点）
const projectAncestorMap = computed(() => {
  const map: Record<number, number[]> = {}
  function collect(nodes: any[], ancestors: number[]) {
    for (const node of nodes) {
      if (node.type === 'PROJECT') {
        map[node.id] = [...ancestors, node.id]
      }
      if (node.children) {
        collect(node.children, [...ancestors, node.id])
      }
    }
  }
  collect(mockOrgTree, [])
  return map
})

// 过滤后的账单列表
const filteredBills = computed(() => {
  let result = mockBills

  // 按组织节点过滤
  if (selectedNode.value) {
    const nodeId = selectedNode.value.id
    result = result.filter(bill => {
      const ancestors = projectAncestorMap.value[bill.projectId]
      return ancestors && ancestors.includes(nodeId)
    })
  }

  // 其他过滤条件
  if (searchForm.ownerName) {
    const kw = searchForm.ownerName.toLowerCase()
    result = result.filter(b => b.ownerName.toLowerCase().includes(kw))
  }
  if (searchForm.roomNo) {
    const kw = searchForm.roomNo.toLowerCase()
    result = result.filter(b => b.roomNo.toLowerCase().includes(kw))
  }
  if (searchForm.feeType) {
    result = result.filter(b => b.feeType === searchForm.feeType)
  }
  if (searchForm.status) {
    result = result.filter(b => b.status === searchForm.status)
  }
  if (searchForm.billMonth) {
    result = result.filter(b => b.billMonth === searchForm.billMonth)
  }

  return result
})

// 分页后的列表
const pagedBills = computed(() => {
  const start = (pagination.page - 1) * pagination.pageSize
  return filteredBills.value.slice(start, start + pagination.pageSize)
})

// 统计
const stats = computed(() => {
  const bills = filteredBills.value
  return {
    totalAmount: bills.reduce((sum, b) => sum + b.amount, 0),
    paidAmount: bills.filter(b => b.status === 'PAID').reduce((sum, b) => sum + b.amount, 0),
    unpaidCount: bills.filter(b => b.status === 'UNPAID').length,
    overdueCount: bills.filter(b => b.status === 'OVERDUE').length,
    totalCount: bills.length
  }
})

// 选中节点显示名称
const selectedInfo = computed(() => {
  if (!selectedNode.value) return '全部项目'
  return selectedNode.value.name
})

// 节点点击（单选模式）
function handleNodeClick(node: OrgNode) {
  selectedNode.value = node
  pagination.page = 1
}

// 清除选中
function clearSelection() {
  selectedNode.value = null
  pagination.page = 1
}

// 搜索
function handleSearch() {
  pagination.page = 1
}

// 重置
function handleReset() {
  searchForm.ownerName = ''
  searchForm.roomNo = ''
  searchForm.feeType = ''
  searchForm.status = ''
  searchForm.billMonth = ''
  pagination.page = 1
}

// 格式化
function formatAmount(amount: number) {
  return `¥${amount.toFixed(2)}`
}

function formatStatus(status: string) {
  const map: Record<string, { text: string; type: 'success' | 'warning' | 'danger' }> = {
    PAID: { text: '已缴', type: 'success' },
    UNPAID: { text: '未缴', type: 'warning' },
    OVERDUE: { text: '逾期', type: 'danger' }
  }
  return map[status] || { text: status, type: 'warning' }
}

function handleMarkPaid(row: FeeBill) {
  row.status = 'PAID'
  row.payDate = new Date().toISOString().replace('T', ' ').slice(0, 19)
  ElMessage.success('标记已缴成功')
}

function handleRemind(row: FeeBill) {
  ElMessage.success(`已向 ${row.ownerName} 发送催缴通知`)
}
</script>

<template>
  <div class="page">
    <!-- 左侧：组织架构树 -->
    <div class="left-panel">
      <OrgTree
        :data="mockOrgTree"
        @node-click="handleNodeClick"
      />
    </div>

    <!-- 右侧：账单列表 -->
    <div class="right-panel">
      <!-- 选中信息提示 -->
      <el-card v-if="selectedNode" class="selected-info">
        <div class="info-content">
          <el-icon class="info-icon"><LocationFilled /></el-icon>
          <span>当前范围：</span>
          <span class="highlight">{{ selectedInfo }}</span>
          <span>（{{ stats.totalCount }} 笔账单，总额 {{ formatAmount(stats.totalAmount) }}）</span>
          <el-button text @click="clearSelection" class="clear-btn">
            <el-icon><Close /></el-icon>
            清除筛选
          </el-button>
        </div>
      </el-card>

      <!-- 统计卡片 -->
      <el-card class="stats-card">
        <el-row :gutter="16">
          <el-col :span="5">
            <div class="stat-item">
              <div class="stat-label">账单总额</div>
              <div class="stat-value">{{ formatAmount(stats.totalAmount) }}</div>
            </div>
          </el-col>
          <el-col :span="5">
            <div class="stat-item">
              <div class="stat-label">已缴金额</div>
              <div class="stat-value stat-success">{{ formatAmount(stats.paidAmount) }}</div>
            </div>
          </el-col>
          <el-col :span="4">
            <div class="stat-item">
              <div class="stat-label">未缴</div>
              <div class="stat-value stat-warning">{{ stats.unpaidCount }} 笔</div>
            </div>
          </el-col>
          <el-col :span="4">
            <div class="stat-item">
              <div class="stat-label">逾期</div>
              <div class="stat-value stat-danger">{{ stats.overdueCount }} 笔</div>
            </div>
          </el-col>
          <el-col :span="4">
            <div class="stat-item">
              <div class="stat-label">账单总数</div>
              <div class="stat-value">{{ stats.totalCount }} 笔</div>
            </div>
          </el-col>
        </el-row>
      </el-card>

      <!-- 搜索区域 -->
      <el-card class="search-card">
        <el-form :inline="true" :model="searchForm" size="default">
          <el-form-item label="业主姓名">
            <el-input
              v-model="searchForm.ownerName"
              placeholder="支持模糊查询"
              clearable
              style="width: 140px"
            />
          </el-form-item>
          <el-form-item label="房间号">
            <el-input
              v-model="searchForm.roomNo"
              placeholder="支持模糊查询"
              clearable
              style="width: 140px"
            />
          </el-form-item>
          <el-form-item label="费用类型">
            <el-select v-model="searchForm.feeType" placeholder="全部" clearable style="width: 120px">
              <el-option label="物业费" value="物业费" />
              <el-option label="水费" value="水费" />
              <el-option label="电费" value="电费" />
              <el-option label="车位费" value="车位费" />
              <el-option label="维修费" value="维修费" />
            </el-select>
          </el-form-item>
          <el-form-item label="状态">
            <el-select v-model="searchForm.status" placeholder="全部" clearable style="width: 100px">
              <el-option label="未缴" value="UNPAID" />
              <el-option label="已缴" value="PAID" />
              <el-option label="逾期" value="OVERDUE" />
            </el-select>
          </el-form-item>
          <el-form-item label="账单月份">
            <el-date-picker
              v-model="searchForm.billMonth"
              type="month"
              placeholder="选择月份"
              value-format="YYYY-MM"
              style="width: 140px"
            />
          </el-form-item>
          <el-form-item>
            <el-button type="primary" @click="handleSearch">搜索</el-button>
            <el-button @click="handleReset">重置</el-button>
          </el-form-item>
        </el-form>
      </el-card>

      <!-- 账单列表 -->
      <el-card class="table-card">
        <div class="table-header">
          <span>账单列表</span>
          <el-button type="primary" @click="router.push('/fee/create')">新增账单</el-button>
        </div>

        <el-table :data="pagedBills" stripe border style="width: 100%">
          <el-table-column prop="billNo" label="账单编号" width="160" />
          <el-table-column prop="projectName" label="所属项目" width="150" />
          <el-table-column label="业主/房间" width="150">
            <template #default="{ row }">
              <div>{{ row.ownerName }}</div>
              <div class="room-no">{{ row.roomNo }}</div>
            </template>
          </el-table-column>
          <el-table-column prop="feeType" label="费用类型" width="100" />
          <el-table-column label="金额" width="120" align="right">
            <template #default="{ row }">
              <span class="amount">{{ formatAmount(row.amount) }}</span>
            </template>
          </el-table-column>
          <el-table-column prop="billMonth" label="账单月份" width="110" />
          <el-table-column label="状态" width="100">
            <template #default="{ row }">
              <el-tag :type="formatStatus(row.status).type" effect="light" size="small">
                {{ formatStatus(row.status).text }}
              </el-tag>
            </template>
          </el-table-column>
          <el-table-column label="缴费日期" width="160">
            <template #default="{ row }">{{ row.payDate || '-' }}</template>
          </el-table-column>
          <el-table-column label="操作" width="220" fixed="right">
            <template #default="{ row }">
              <el-button size="small" type="primary" link>详情</el-button>
              <el-button
                v-if="row.status !== 'PAID'"
                size="small"
                type="success"
                link
                @click="handleMarkPaid(row)"
              >标记已缴</el-button>
              <el-button
                v-if="row.status !== 'PAID'"
                size="small"
                type="warning"
                link
                @click="handleRemind(row)"
              >催缴</el-button>
            </template>
          </el-table-column>
        </el-table>

        <!-- 分页 -->
        <div class="pagination">
          <el-pagination
            v-model:current-page="pagination.page"
            v-model:page-size="pagination.pageSize"
            :page-sizes="[10, 20, 50, 100]"
            :total="filteredBills.length"
            layout="total, sizes, prev, pager, next, jumper"
          />
        </div>
      </el-card>
    </div>
  </div>
</template>

<style scoped>
.page {
  display: flex;
  gap: 12px;
  height: calc(100vh - 60px - 20px);
}
.left-panel {
  width: 280px;
  flex-shrink: 0;
  border-radius: 4px;
  overflow: hidden;
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
}
.right-panel {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 12px;
  overflow-y: auto;
}

.selected-info :deep(.el-card__body) {
  padding: 10px 16px;
}
.info-content {
  display: flex;
  align-items: center;
  font-size: 13px;
  color: #606266;
}
.info-icon {
  color: #409eff;
  margin-right: 4px;
}
.highlight {
  color: #409eff;
  font-weight: 600;
  margin: 0 4px;
}
.clear-btn {
  margin-left: auto;
  color: #909399;
}

.stats-card :deep(.el-card__body) {
  padding: 16px 24px;
}
.stat-item {
  text-align: center;
  padding: 4px 0;
}
.stat-label {
  font-size: 13px;
  color: #606266;
  margin-bottom: 6px;
}
.stat-value {
  font-size: 22px;
  font-weight: 600;
  color: #303133;
}
.stat-success { color: #67c23a; }
.stat-warning { color: #e6a23c; }
.stat-danger { color: #f56c6c; }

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
.room-no {
  font-size: 12px;
  color: #909399;
}
.amount {
  color: #f56c6c;
  font-weight: 500;
}
.pagination {
  margin-top: 16px;
  display: flex;
  justify-content: flex-end;
}
</style>
