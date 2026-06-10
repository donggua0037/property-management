// 组织架构树节点
export interface OrgNode {
  id: number
  name: string
  type: 'COMPANY' | 'CITY' | 'REGION' | 'PROJECT'
  parentId: number | null
  children?: OrgNode[]
  // 统计字段
  totalAmount?: number
  unpaidCount?: number
  paidAmount?: number
}

// 物业公司 -> 城市公司 -> 大区 -> 项目
export const mockOrgTree: OrgNode[] = [
  {
    id: 1,
    name: '阳光物业集团',
    type: 'COMPANY',
    parentId: null,
    children: [
      {
        id: 101,
        name: '北京城市公司',
        type: 'CITY',
        parentId: 1,
        children: [
          {
            id: 10101,
            name: '华北区域',
            type: 'REGION',
            parentId: 101,
            children: [
              { id: 1, name: '阳光花园小区', type: 'PROJECT', parentId: 10101 },
              { id: 3, name: '幸福里社区', type: 'PROJECT', parentId: 10101 }
            ]
          }
        ]
      },
      {
        id: 102,
        name: '上海城市公司',
        type: 'CITY',
        parentId: 1,
        children: [
          {
            id: 10201,
            name: '华东区域',
            type: 'REGION',
            parentId: 102,
            children: [
              { id: 4, name: '滨江一号公馆', type: 'PROJECT', parentId: 10201 }
            ]
          }
        ]
      },
      {
        id: 103,
        name: '深圳城市公司',
        type: 'CITY',
        parentId: 1,
        children: [
          {
            id: 10301,
            name: '华南区域',
            type: 'REGION',
            parentId: 103,
            children: [
              { id: 2, name: '中央商务大厦', type: 'PROJECT', parentId: 10301 }
            ]
          }
        ]
      }
    ]
  }
]

// 获取所有项目节点（平铺）
export function getAllProjects(nodes: OrgNode[]): OrgNode[] {
  const projects: OrgNode[] = []
  function traverse(node: OrgNode) {
    if (node.type === 'PROJECT') {
      projects.push(node)
    }
    if (node.children) {
      node.children.forEach(traverse)
    }
  }
  nodes.forEach(traverse)
  return projects
}

// 根据项目ID获取完整路径名称
export function getProjectPath(projectId: number, nodes: OrgNode[]): string {
  const path: string[] = []
  function find(node: OrgNode, currentPath: string[]) {
    const newPath = [...currentPath, node.name]
    if (node.type === 'PROJECT' && node.id === projectId) {
      path.push(...newPath)
      return true
    }
    if (node.children) {
      for (const child of node.children) {
        if (find(child, newPath)) return true
      }
    }
    return false
  }
  nodes.forEach(n => find(n, []))
  return path.join(' / ')
}

// 获取项目的直接父级（大区）
export function getParentRegion(projectId: number, nodes: OrgNode[]): OrgNode | null {
  function findParent(node: OrgNode, parent: OrgNode | null): OrgNode | null {
    if (node.type === 'PROJECT' && node.id === projectId) {
      return parent
    }
    if (node.children) {
      for (const child of node.children) {
        const found = findParent(child, node)
        if (found !== undefined) return found
      }
    }
    return undefined
  }
  for (const node of nodes) {
    const found = findParent(node, null)
    if (found !== undefined) return found
  }
  return null
}
