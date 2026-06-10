<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import type { OrgNode } from '@/types/organization'

const props = defineProps<{
  data: OrgNode[]
  modelValue?: number[]
  multiple?: boolean
  highlightCurrent?: boolean
}>()

const emit = defineEmits<{
  (e: 'update:modelValue', value: number[]): void
  (e: 'node-click', node: OrgNode): void
  (e: 'check-change', checkedNodes: OrgNode[], checkedKeys: number[]): void
}>()

const treeRef = ref()
const defaultExpandedKeys = ref<number[]>([1, 101, 102, 103, 10101, 10201, 10301])
const searchText = ref('')

// 处理节点点击
function handleNodeClick(data: OrgNode) {
  emit('node-click', data)
}

// 复选框变化
function handleCheckChange() {
  if (!props.multiple) return
  const checkedNodes = treeRef.value?.getCheckedNodes(true) || []
  const checkedKeys = checkedNodes.map((n: OrgNode) => n.id)
  emit('update:modelValue', checkedKeys)
  emit('check-change', checkedNodes, checkedKeys)
}

// 过滤节点
function filterNode(value: string, data: any): boolean {
  if (!value) return true
  return data.name.includes(value)
}

// 搜索文字变化
watch(searchText, (val) => {
  treeRef.value?.filter(val)
})

// 清空选择
function clearSelection() {
  if (treeRef.value) {
    treeRef.value.setCheckedKeys([])
    treeRef.value.setCurrentKey(null)
  }
  emit('update:modelValue', [])
}

// 展开全部
function expandAll() {
  const allKeys: number[] = []
  function traverse(nodes: any[]) {
    for (const n of nodes) {
      allKeys.push(n.id)
      if (n.children) traverse(n.children)
    }
  }
  traverse(props.data)
  defaultExpandedKeys.value = allKeys
}

// 折叠全部
function collapseAll() {
  defaultExpandedKeys.value = []
}

// 节点图标
function getNodeIcon(type: string) {
  const map: Record<string, string> = {
    COMPANY: '🏢',
    CITY: '🏙️',
    REGION: '📍',
    PROJECT: '🏘️'
  }
  return map[type] || '📁'
}

// 节点类型标签
function getTypeLabel(type: string) {
  const map: Record<string, string> = {
    COMPANY: '公司',
    CITY: '城市',
    REGION: '大区',
    PROJECT: '项目'
  }
  return map[type] || ''
}

// 节点类型样式
function getTypeColor(type: string) {
  const map: Record<string, string> = {
    COMPANY: 'color:#409eff',
    CITY: 'color:#67c23a',
    REGION: 'color:#e6a23c',
    PROJECT: 'color:#909399'
  }
  return map[type] || ''
}

defineExpose({ clearSelection, expandAll, collapseAll })
</script>

<template>
  <div class="org-tree">
    <div class="tree-header">
      <span class="title">组织架构</span>
      <div class="actions">
        <el-button size="small" text @click="expandAll">展开</el-button>
        <el-button size="small" text @click="collapseAll">折叠</el-button>
        <el-button v-if="multiple" size="small" text @click="clearSelection">清空</el-button>
      </div>
    </div>

    <div class="tree-search">
      <el-input
        v-model="searchText"
        placeholder="搜索组织/项目名称"
        clearable
        size="small"
      >
        <template #prefix>
          <el-icon><Search /></el-icon>
        </template>
      </el-input>
    </div>

    <div class="tree-container">
      <el-tree
        ref="treeRef"
        :data="data"
        :props="{ label: 'name', children: 'children' }"
        :default-expanded-keys="defaultExpandedKeys"
        node-key="id"
        :filter-node-method="filterNode"
        :highlight-current="true"
        :show-checkbox="multiple"
        :check-strictly="true"
        empty-text="暂无数据"
        @node-click="handleNodeClick"
        @check-change="handleCheckChange"
      >
        <template #default="{ node, data }">
          <span class="tree-node">
            <span class="node-icon">{{ getNodeIcon(data.type) }}</span>
            <span class="node-name" :style="getTypeColor(data.type)">
              {{ data.name }}
            </span>
            <el-tag
              v-if="data.type !== 'PROJECT'"
              size="small"
              effect="plain"
              style="margin-left: 6px"
            >
              {{ getTypeLabel(data.type) }}
            </el-tag>
          </span>
        </template>
      </el-tree>
    </div>
  </div>
</template>

<style scoped>
.org-tree {
  display: flex;
  flex-direction: column;
  height: 100%;
  background: #fff;
}
.tree-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 16px;
  border-bottom: 1px solid #ebeef5;
  font-weight: 600;
  color: #303133;
}
.tree-header .title {
  font-size: 14px;
}
.tree-header .actions {
  display: flex;
  gap: 4px;
}
.tree-search {
  padding: 10px 12px;
  border-bottom: 1px solid #f0f2f5;
}
.tree-container {
  flex: 1;
  overflow: auto;
  padding: 8px 4px;
}
.tree-node {
  display: inline-flex;
  align-items: center;
  font-size: 13px;
}
.node-icon {
  margin-right: 4px;
  font-size: 14px;
}
.node-name {
  font-weight: 500;
}
:deep(.el-tree-node__content) {
  height: 32px;
}
:deep(.el-tree-node.is-current > .el-tree-node__content) {
  background-color: #ecf5ff;
}
:deep(.el-tree-node__highlight) {
  background-color: transparent;
}
</style>
