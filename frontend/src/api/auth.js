import api from './client';

export interface LoginPayload { username: string; password: string; }
export interface RegisterPayload {
  email: string; password: string;
  firstName: string; lastName: string;
}

export const login = (data: LoginPayload) =>
  api.post<{ token: string }>('/login_check', data);

export const register = (data: RegisterPayload) =>
  api.post('/register', data);

export const getMe = () =>
  api.get<{ id: number; email: string; firstName: string; lastName: string }>('/me');