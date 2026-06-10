<script setup lang="ts">
import { ref, reactive } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { ElMessage, type FormInstance, type FormRules } from 'element-plus'

const router = useRouter()
const route = useRoute()
const isEdit = !!route.params.id
const formRef = ref<FormInstance>()
const loading = ref(false)

const form = reactive({
  name: '',
  equipmentNo: '',
  category: 'ELEVATOR',
  location: '',
  brand: '',
  model: '',
  installDate: '',
  status: 'NORMAL',
  remark: ''
})

const rules: FormRules = {
  name: [{ required: true, message: '请输入设备名称', trigger: 'blur' }],
  equipmentNo: [{ required: true, message: '请输入设备编号', trigger: 'blur' }],
  category: [{ required: true, message: '请选择类别', trigger: 'change' }],
  location: [{ required: true, message: '请输入位置', trigger: 'blur' }],
  status: [{ required: true, message: '请选择状态', trigger: 'change' }]
}

async function handleSubmit() {
  if (!formRef.value) return
  const valid = await formRef.value.validate().catch(() => false)
  if (!valid) return
  try {
    loading.value = true
    ElMessage.success(isEdit ? '保存成功' : '创建成功')
    setTimeout(() => {
      router.push('/equipment/list')
    }, 300)
  } finally {
    loading.value = false
  }
}

function handleCancel() {
  router.push('/equipment/list')
}
</script>

<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <span>{{ isEdit ? '编辑设备' : '新增设备' }}</span>
        </div>
      </template>
      <el-form ref="formRef" :model="form" :rules="rules" label-width="100px" style="max-width: 760px">
        <el-form-item label="设备名称" prop="name">
          <el-input v-model="form.name" placeholder="请输入设备名称" maxlength="100" />
        </el-form-item>
        <el-form-item label="设备编号" prop="equipmentNo">
          <el-input v-model="form.equipmentNo" placeholder="请输入设备编号" maxlength="50" />
        </el-form-item>
        <el-form-item label="类别" prop="category">
          <el-select v-model="form.category" style="width: 240px">
            <el-option label="电梯" value="ELEVATOR" />
            <el-option label="水泵" value="WATER_PUMP" />
            <el-option label="消防" value="FIRE" />
            <el-option label="配电" value="POWER" />
            <el-option label="照明" value="LIGHTING" />
            <el-option label="门禁" value="ACCESS" />
            <el-option label="监控" value="MONITOR" />
          </el-select>
        </el-form-item>
        <el-form-item label="位置" prop="location">
          <el-input v-model="form.location" placeholder="请输入位置" />
        </el-form-item>
        <el-form-item label="品牌">
          <el-input v-model="form.brand" placeholder="请输入品牌" />
        </el-form-item>
        <el-form-item label="型号">
          <el-input v-model="form.model" placeholder="请输入型号" />
        </el-form-item>
        <el-form-item label="安装日期">
          <el-date-picker v-model="form.installDate" type="date" value-format="YYYY-MM-DD" style="width: 240px" />
        </el-form-item>
        <el-form-item label="状态" prop="status">
          <el-select v-model="form.status" style="width: 240px">
            <el-option label="正常" value="NORMAL" />
            <el-option label="故障" value="FAULT" />
            <el-option label="维护中" value="MAINTAIN" />
            <el-option label="已报废" value="SCRAP" />
          </el-select>
        </el-form-item>
        <el-form-item label="备注">
          <el-input v-model="form.remark" type="textarea" :rows="4" placeholder="请输入备注（可选）" />
        </el-form-item>
        <el-form-item>
          <el-button type="primary" :loading="loading" @click="handleSubmit">提交</el-button>
          <el-button @click="handleCancel">取消</el-button>
        </el-form-item>
      </el-form>
    </el-card>
  </div>
</template>

<style scoped>
.page {
  display: flex;
  flex-direction: column;
}
.card-header {
  font-weight: 600;
}
</style>
