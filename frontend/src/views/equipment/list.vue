<script setup lang="ts">
import { ref, reactive, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import type { Equipment } from '@/types/equipment'
import { formatEquipmentCategory } from '@/types/equipment'
import EquipmentStatusTag from '@/components/EquipmentStatusTag.vue'
import { formatDate } from '@/utils/format'

const router = useRouter()

const loading = ref(false)
const total = ref(0)

const mockList: Equipment[] = [
  { id: 1, equipmentNo: 'EQ-2024-0001', name: '1号楼客梯A', category: 'ELEVATOR', location: '1号楼单元门', brand: '日立', model: 'HGE-1000', installDate: '2022-03-15', status: 'NORMAL', lastMaintainDate: '2024-05-10', nextMaintainDate: '2024-06-10', projectId: 1, projectName: '阳光花园', remark: '定期保养', createdAt: '2024-01-10 09:00:00' },
  { id: 2, equipmentNo: 'EQ-2024-0002', name: '1号楼客梯B', category: 'ELEVATOR', location: '1号楼单元门', brand: '日立', model: 'HGE-1000', installDate: '2022-03-15', status: 'MAINTAIN', lastMaintainDate: '2024-06-01', nextMaintainDate: '2024-07-01', projectId: 1, projectName: '阳光花园', remark: '月度保养中', createdAt: '2024-01-10 09:05:00' },
  { id: 3, equipmentNo: 'EQ-2024-0003', name: '消防水泵1号', category: 'WATER_PUMP', location: '地下一层泵房', brand: '格兰富', model: 'CR64', installDate: '2022-02-20', status: 'NORMAL', lastMaintainDate: '2024-04-15', nextMaintainDate: '2024-07-15', projectId: 1, projectName: '阳光花园', remark: '', createdAt: '2024-01-12 10:00:00' },
  { id: 4, equipmentNo: 'EQ-2024-0004', name: '生活水泵2号', category: 'WATER_PUMP', location: '地下一层泵房', brand: '格兰富', model: 'CR32', installDate: '2022-02-20', status: 'FAULT', lastMaintainDate: '2024-05-20', nextMaintainDate: '2024-08-20', projectId: 1, projectName: '阳光花园', remark: '电机故障待修', createdAt: '2024-01-12 10:10:00' },
  { id: 5, equipmentNo: 'EQ-2024-0005', name: '消防喷淋系统', category: 'FIRE', location: '全楼', brand: '天广', model: 'ZSFZ-150', installDate: '2022-04-01', status: 'NORMAL', lastMaintainDate: '2024-05-01', nextMaintainDate: '2024-08-01', projectId: 1, projectName: '阳光花园', remark: '', createdAt: '2024-01-15 11:00:00' },
  { id: 6, equipmentNo: 'EQ-2024-0006', name: '配电柜A', category: 'POWER', location: '地下一层配电间', brand: '正泰', model: 'GCK-0.4', installDate: '2022-01-10', status: 'NORMAL', lastMaintainDate: '2024-03-10', nextMaintainDate: '2024-09-10', projectId: 1, projectName: '阳光花园', remark: '', createdAt: '2024-01-18 09:30:00' },
  { id: 7, equipmentNo: 'EQ-2024-0007', name: '园区路灯组', category: 'LIGHTING', location: '园区道路', brand: '飞利浦', model: 'BRP101', installDate: '2022-05-20', status: 'NORMAL', lastMaintainDate: '2024-04-25', nextMaintainDate: '2024-10-25', projectId: 1, projectName: '阳光花园', remark: '', createdAt: '2024-01-20 14:00:00' },
  { id: 8, equipmentNo: 'EQ-2024-0008', name: '东门门禁', category: 'ACCESS', location: '园区东门', brand: '海康威视', model: 'DS-K1T671M', installDate: '2022-06-01', status: 'NORMAL', lastMaintainDate: '2024-05-15', nextMaintainDate: '2024-08-15', projectId: 1, projectName: '阳光花园', remark: '', createdAt: '2024-01-22 15:00:00' },
  { id: 9, equipmentNo: 'EQ-2024-0009', name: '西门门禁', category: 'ACCESS', location: '园区西门', brand: '海康威视', model: 'DS-K1T671M', installDate: '2022-06-01', status: 'FAULT', lastMaintainDate: '2024-05-05', nextMaintainDate: '2024-08-05', projectId: 1, projectName: '阳光花园', remark: '读卡器故障', createdAt: '2024-01-22 15:10:00' },
  { id: 10, equipmentNo: 'EQ-2024-0010', name: '监控系统主机', category: 'MONITOR', location: '消控室', brand: '海康威视', model: 'DS-96128N', installDate: '2022-06-15', status: 'NORMAL', lastMaintainDate: '2024-05-20', nextMaintainDate: '2024-08-20', projectId: 1, projectName: '阳光花园', remark: '', createdAt: '2024-01-25 16:00:00' },
  { id: 11, equipmentNo: 'EQ-2024-0011', name: '2号楼货梯', category: 'ELEVATOR', location: '2号楼货梯', brand: '三菱', model: 'LEHY-III', installDate: '2021-12-01', status: 'SCRAP', lastMaintainDate: '2024-02-01', nextMaintainDate: null, projectId: 1, projectName: '阳光花园', remark: '已报废待拆除', createdAt: '2024-02-01 09:00:00' },
  { id: 12, equipmentNo: 'EQ-2024-0012', name: '电梯监控摄像头', category: 'MONITOR', location: '1号楼电梯内', brand: '大华', model: 'DH-IPC-HDBW', installDate: '2022-07-10', status: 'NORMAL', lastMaintainDate: '2024-06-01', nextMaintainDate: '2024-09-01', projectId: 1, projectName: '阳光花园', remark: '', createdAt: '2024-02-10 10:30:00' }
]

const searchForm = reactive({
  name: '',
  category: '',
  status: ''
})

const pagination = reactive({
  page: 1,
  pageSize: 20
})

const filteredList = computed(() => {
  return mockList.filter((item) => {
    if (searchForm.name && !item.name.includes(searchForm.name) && !item.equipmentNo.includes(searchForm.name)) return false
    if (searchForm.category && item.category !== searchForm.category) return false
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
  searchForm.name = ''
  searchForm.category = ''
  searchForm.status = ''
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
  router.push(`/equipment/detail/${id}`)
}

function goCreate() {
  router.push('/equipment/create')
}

function goEdit(id: number) {
  router.push(`/equipment/edit/${id}`)
}

function goMaintain(id: number) {
  router.push(`/equipment/detail/${id}`)
}

onMounted(fetchList)
</script>

<template>
  <div class="page">
    <el-card class="search-card">
      <el-form :inline="true" :model="searchForm" size="default">
        <el-form-item label="设备名称">
          <el-input v-model="searchForm.name" placeholder="设备名称/编号" clearable style="width: 200px" />
        </el-form-item>
        <el-form-item label="类别">
          <el-select v-model="searchForm.category" placeholder="全部" clearable style="width: 140px">
            <el-option label="电梯" value="ELEVATOR" />
            <el-option label="水泵" value="WATER_PUMP" />
            <el-option label="消防" value="FIRE" />
            <el-option label="配电" value="POWER" />
            <el-option label="照明" value="LIGHTING" />
            <el-option label="门禁" value="ACCESS" />
            <el-option label="监控" value="MONITOR" />
          </el-select>
        </el-form-item>
        <el-form-item label="状态">
          <el-select v-model="searchForm.status" placeholder="全部" clearable style="width: 140px">
            <el-option label="正常" value="NORMAL" />
            <el-option label="故障" value="FAULT" />
            <el-option label="维护中" value="MAINTAIN" />
            <el-option label="已报废" value="SCRAP" />
          </el-select>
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
          <span>设备台账</span>
          <el-button type="primary" size="small" @click="goCreate">+ 新增设备</el-button>
        </div>
      </template>

      <el-table :data="list" v-loading="loading" stripe border style="width: 100%">
        <el-table-column prop="equipmentNo" label="设备编号" width="150">
          <template #default="{ row }">
            <el-link type="primary" @click="goDetail(row.id)">{{ row.equipmentNo }}</el-link>
          </template>
        </el-table-column>
        <el-table-column prop="name" label="设备名称" min-width="160" show-overflow-tooltip />
        <el-table-column label="类别" width="100">
          <template #default="{ row }">{{ formatEquipmentCategory(row.category) }}</template>
        </el-table-column>
        <el-table-column prop="location" label="位置" min-width="160" show-overflow-tooltip />
        <el-table-column prop="brand" label="品牌" width="100" />
        <el-table-column label="状态" width="100">
          <template #default="{ row }"><EquipmentStatusTag :status="row.status" /></template>
        </el-table-column>
        <el-table-column label="安装日期" width="120">
          <template #default="{ row }">{{ row.installDate }}</template>
        </el-table-column>
        <el-table-column label="上次维护" width="120">
          <template #default="{ row }">{{ row.lastMaintainDate || '-' }}</template>
        </el-table-column>
        <el-table-column label="下次维护" width="120">
          <template #default="{ row }">{{ row.nextMaintainDate || '-' }}</template>
        </el-table-column>
        <el-table-column label="操作" width="240" fixed="right">
          <template #default="{ row }">
            <el-button size="small" type="primary" link @click="goDetail(row.id)">详情</el-button>
            <el-button size="small" type="primary" link @click="goEdit(row.id)">编辑</el-button>
            <el-button size="small" type="primary" link @click="goMaintain(row.id)">维护记录</el-button>
          </template>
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
