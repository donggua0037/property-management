<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import type { FeeStandard } from '@/types/fee-standard'
import { FEE_CATEGORIES, getDefaultUnit } from '@/types/fee-standard'

const route = useRoute()
const router = useRouter()
const isEdit = ref(false)
const editId = ref<number | null>(null)

const form = reactive({
  name: '',
  category: '',
  unitPrice: null as number | null,
  unit: '',
  description: '',
  status: 'ENABLED'
})

const rules = {
  name: [{ required: true, message: '请输入标准名称', trigger: 'blur' }],
  category: [{ required: true, message: '请选择费用类别', trigger: 'change' }],
  unitPrice: [
    { required: true, message: '请输入单价', trigger: 'blur' },
    { type: 'number', min: 0.01, message: '单价必须大于0', trigger: 'blur' }
  ]
}

const formRef = ref()

onMounted(() => {
  const id = route.query.id
  if (id) {
    isEdit.value = true
    editId.value = Number(id)
    // 模拟从API加载数据
    const mockData: Record<number, FeeStandard> = {
      1: { id: 1, name: '高层住宅物业费', category: 'PROPERTY', unitPrice: 2.8, unit: '㎡', description: '适用于高层住宅楼', status: 'ENABLED', createdAt: '2026-01-01' },
      2: { id: 2, name: '多层住宅物业费', category: 'PROPERTY', unitPrice: 1.8, unit: '㎡', description: '适用于多层住宅楼', status: 'ENABLED', createdAt: '2026-01-01' },
      3: { id: 3, name: '商业物业费', category: 'PROPERTY', unitPrice: 5.0, unit: '㎡', description: '适用于商铺', status: 'ENABLED', createdAt: '2026-01-01' }
    }
    const data = mockData[editId.value]
    if (data) {
      form.name = data.name
      form.category = data.category
      form.unitPrice = data.unitPrice
      form.unit = data.unit
      form.description = data.description || ''
      form.status = data.status
    }
  }
})

function handleCategoryChange() {
  // 当类别变化时，自动更新单位
  if (!isEdit.value || !form.unit) {
    form.unit = getDefaultUnit(form.category)
  }
}

async function handleSubmit() {
  try {
    await formRef.value.validate()
    // 模拟提交
    ElMessage.success(isEdit.value ? '编辑成功' : '创建成功')
    router.push('/fee-standard/list')
  } catch {
    // 校验失败
  }
}

function handleCancel() {
  router.back()
}
</script>

<template>
  <div class="page">
    <el-card>
      <template #header>
        <span>{{ isEdit ? '编辑费用标准' : '新增费用标准' }}</span>
      </template>
      <el-form ref="formRef" :model="form" :rules="rules" label-width="140px" style="max-width: 600px">
        <el-form-item label="标准名称" prop="name">
          <el-input v-model="form.name" placeholder="如：高层住宅物业费" />
        </el-form-item>
        <el-form-item label="费用类别" prop="category">
          <el-select v-model="form.category" placeholder="请选择类别" style="width: 100%" @change="handleCategoryChange">
            <el-option v-for="cat in FEE_CATEGORIES" :key="cat.value" :label="cat.label" :value="cat.value" />
          </el-select>
        </el-form-item>
        <el-form-item label="单价" prop="unitPrice">
          <el-input-number v-model="form.unitPrice" :precision="2" :min="0.01" :step="0.1" style="width: 100%" />
        </el-form-item>
        <el-form-item label="单位">
          <el-input v-model="form.unit" placeholder="如：㎡、个/月、吨、度" style="width: 100%" />
        </el-form-item>
        <el-form-item label="说明">
          <el-input v-model="form.description" type="textarea" :rows="3" placeholder="请输入费用标准的详细说明" />
        </el-form-item>
        <el-form-item label="状态">
          <el-radio-group v-model="form.status">
            <el-radio label="ENABLED">启用</el-radio>
            <el-radio label="DISABLED">禁用</el-radio>
          </el-radio-group>
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="handleSubmit">保存</el-button>
          <el-button @click="handleCancel">取消</el-button>
        </el-form-item>
      </el-form>
    </el-card>
  </div>
</template>

<style scoped>
.page {
  max-width: 800px;
}
</style>
