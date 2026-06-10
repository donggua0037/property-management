<script setup lang="ts">
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage, type FormInstance, type FormRules } from 'element-plus'

const router = useRouter()
const formRef = ref<FormInstance>()
const loading = ref(false)

const form = reactive({
  type: 'DAILY',
  location: '',
  inspector: '',
  inspectDate: '',
  status: 'NORMAL',
  issueCount: 0,
  remark: ''
})

const rules: FormRules = {
  type: [{ required: true, message: '请选择类型', trigger: 'change' }],
  location: [{ required: true, message: '请输入巡检位置', trigger: 'blur' }],
  inspector: [{ required: true, message: '请输入巡检人', trigger: 'blur' }],
  inspectDate: [{ required: true, message: '请选择巡检日期', trigger: 'change' }],
  status: [{ required: true, message: '请选择状态', trigger: 'change' }]
}

async function handleSubmit() {
  if (!formRef.value) return
  const valid = await formRef.value.validate().catch(() => false)
  if (!valid) return
  try {
    loading.value = true
    ElMessage.success('创建成功')
    setTimeout(() => {
      router.push('/inspection/list')
    }, 300)
  } finally {
    loading.value = false
  }
}

function handleCancel() {
  router.push('/inspection/list')
}
</script>

<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <span>新增巡检记录</span>
        </div>
      </template>
      <el-form ref="formRef" :model="form" :rules="rules" label-width="100px" style="max-width: 760px">
        <el-form-item label="类型" prop="type">
          <el-select v-model="form.type" style="width: 240px">
            <el-option label="日常巡检" value="DAILY" />
            <el-option label="专项巡检" value="SPECIAL" />
            <el-option label="月度巡检" value="MONTHLY" />
          </el-select>
        </el-form-item>
        <el-form-item label="位置" prop="location">
          <el-input v-model="form.location" placeholder="请输入巡检位置" />
        </el-form-item>
        <el-form-item label="巡检人" prop="inspector">
          <el-input v-model="form.inspector" placeholder="请输入巡检人姓名" />
        </el-form-item>
        <el-form-item label="巡检日期" prop="inspectDate">
          <el-date-picker v-model="form.inspectDate" type="datetime" value-format="YYYY-MM-DD HH:mm:ss" style="width: 240px" />
        </el-form-item>
        <el-form-item label="状态" prop="status">
          <el-select v-model="form.status" style="width: 240px">
            <el-option label="正常" value="NORMAL" />
            <el-option label="异常" value="ISSUE" />
            <el-option label="已处理" value="CLOSED" />
          </el-select>
        </el-form-item>
        <el-form-item label="问题数">
          <el-input-number v-model="form.issueCount" :min="0" :max="999" />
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
