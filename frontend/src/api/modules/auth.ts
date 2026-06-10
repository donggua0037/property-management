import request from '@/api/request'
import type { LoginParams, LoginResult, UserInfo } from '@/api/types'
import { mockLoginResult, mockUser } from '@/mock/data'

const USE_MOCK = true

export function login(params: LoginParams): Promise<LoginResult> {
  if (USE_MOCK) {
    return new Promise((resolve, reject) => {
      setTimeout(() => {
        if (params.username === 'admin' && params.password === 'admin123') {
          resolve(mockLoginResult)
        } else if (params.username === 'test' && params.password === 'test123') {
          resolve({
            token: 'mock-token-test',
            userInfo: {
              ...mockUser,
              id: 2,
              username: 'test',
              realName: '测试用户',
              dataScope: 'project',
              permissions: ['workorder:view', 'workorder:grab', 'workorder:process']
            }
          })
        } else {
          reject(new Error('用户名或密码错误'))
        }
      }, 300)
    })
  }
  return request.post('/auth/login', params)
}

export function logout(): Promise<void> {
  if (USE_MOCK) return Promise.resolve()
  return request.post('/auth/logout')
}

export function getUserInfo(): Promise<UserInfo> {
  if (USE_MOCK) {
    return new Promise(resolve => setTimeout(() => resolve(mockUser), 200))
  }
  return request.get('/auth/user-info')
}
