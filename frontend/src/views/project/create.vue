<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { ElMessage, type FormInstance, type FormRules } from 'element-plus'
import { mockProjects, createMockProject } from '@/mock/data'
import type { Project } from '@/types/project'

const router = useRouter()
const route = useRoute()
const formRef = ref<FormInstance>()
const loading = ref(false)

const isEdit = ref(false)
const editId = ref<number | null>(null)

const form = reactive({
  name: '',
  projectCode: '',
  address: '',
  contactPerson: '',
  contactPhone: '',
  remark: ''
})

const rules: FormRules = {
  name: [{ required: true, message: '请输入项目名称', trigger: 'blur' }],
  projectCode: [{ required: true, message: '请输入项目编码', trigger: 'blur' }],
  address: [{ required: true, message: '请输入项目地址', trigger: 'blur' }],
  contactPerson: [{ required: true, message: '请输入联系人', trigger: 'blur' }],
  contactPhone: [
    { required: true, message: '请输入联系电话', trigger: 'blur' },
    { pattern: /^1[3-9]\d{9}$/, message: '请输入正确的手机号', trigger: 'blur' }
  ]
}

function loadEditData() {
  const id = route.query.id
  if (!id) return
  const pid = Number(id)
  const target = mockProjects.find(p => p.id === pid)
  if (target) {
    isEdit.value = true
    editId.value = pid
    form.name = target.name
    form.projectCode = target.projectCode
    form.address = target.address
    form.contactPerson = target.contactPerson
    form.contactPhone = target.contactPhone
    form.remark = target.remark || ''
  }
}

async function handleSubmit() {
  if (!formRef.value) return
  const valid = await formRef.value.validate().catch(() => false)
  if (!valid) return
  try {
    loading.value = true
    if (isEdit.value && editId.value) {
      const target = mockProjects.find(p => p.id === editId.value)
      if (target) {
        target.name = form.name
        target.projectCode = form.projectCode
        target.address = form.address
        target.contactPerson = form.contactPerson
        target.contactPhone = form.contactPhone
        target.remark = form.remark
      }
      ElMessage.success('保存成功')
    } else {
      createMockProject({
        name: form.name,
        projectCode: form.projectCode,
        address: form.address,
        contactPerson: form.contactPerson,
        contactPhone: form.contactPhone,
        buildingCount: 0,
        remark: form.remark,
        status: 'ENABLED'
      })
      ElMessage.success('创建成功')
    }
    router.push('/project/list')
  } finally {
    loading.value = false
  }
}

function handleCancel() {
  router.push('/project/list')
}

onMounted(loadEditData)
</script>

<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <span>{{ isEdit ? '编辑项目' : '新增项目' }}</span>
        </div>
      </template>
      <el-form ref="formRef" :model="form" :rules="rules" label-width="100px" style="max-width: 760px">
        <el-form-item label="项目名称" prop="name">
          <el-input v-model="form.name" placeholder="请输入项目名称" maxlength="100" />
        </el-form-item>
        <el-form-item label="项目编码" prop="projectCode">
          <el-input v-model="form.projectCode" placeholder="请输入项目编码" maxlength="50" />
        </el-form-item>
        <el-form-item label="项目地址" prop="address">
          <el-input v-model="form.address" placeholder="请输入项目地址" />
        </el-form-item>
        <el-form-item label="联系人" prop="contactPerson">
          <el-input v-model="form.contactPerson" placeholder="请输入联系人姓名" maxlength="50" />
        </el-form-item>
        <el-form-item label="联系电话" prop="contactPhone">
          <el-input v-model="form.contactPhone" placeholder="请输入联系电话" maxlength="11" />
        </el-form-item>
        <el-form-item label="备注">
          <el-input v-model="form.remark" type="textarea" :rows="4" placeholder="请输入备注信息（可选）" />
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
