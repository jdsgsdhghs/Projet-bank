import api from './client';

export interface Transaction {
  id: number;
  label: string;
  amount: number;
  category: string;
  type: 'income' | 'expense';
  date: string;
}

export interface TransactionPayload {
  label: string;
  amount: number;
  category: string;
  type: 'income' | 'expense';
  date?: string;
}

export const CATEGORIES = [
  'food', 'transport', 'housing',
  'health', 'entertainment', 'shopping', 'salary', 'other'
];

export const getTransactions = (params?: { category?: string; type?: string }) =>
  api.get<Transaction[]>('/transactions', { params });

export const createTransaction = (data: TransactionPayload) =>
  api.post<Transaction>('/transactions', data);

export const updateTransaction = (id: number, data: Partial<TransactionPayload>) =>
  api.put<Transaction>(`/transactions/${id}`, data);

export const deleteTransaction = (id: number) =>
  api.delete(`/transactions/${id}`);