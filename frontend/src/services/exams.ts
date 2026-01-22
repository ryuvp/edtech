import { api } from './api'
import type { Option, Question } from './questions'

export type Exam = {
  id: number
  user_id: number
  title: string | null
  topic: string
  level: 'A1' | 'A2' | 'B1'
  exam_type: 'practice' | 'evaluation'
  status: 'draft' | 'generating' | 'ready' | 'edited' | 'exported'
  created_at: string
  updated_at: string
}

export type ExamListResponse = {
  exams: Exam[]
}

export type ExamResponse = {
  exam: Exam
}

export type ExamDetailResponse = {
  exam: Exam
  sections: ExamSection[]
  assets: Asset[]
}

export type ExamSection = {
  id: number
  exam_id: number
  type: 'reading' | 'grammar' | 'listening'
  content: string | null
  created_at?: string
  updated_at?: string
  questions: Array<Question & { options: Option[] }>
}

export type Asset = {
  id: number
  exam_id: number
  type: 'audio' | 'pdf'
  url: string
  metadata: Record<string, unknown> | null
  created_at?: string
  updated_at?: string
}

export function fetchExams() {
  return api.get<ExamListResponse>('/exams')
}

export function createExam(payload: {
  level: Exam['level']
  exam_type: Exam['exam_type']
  topic: string
  title?: string | null
}) {
  return api.post<ExamResponse>('/exams', payload)
}

export function fetchExam(id: number) {
  return api.get<ExamDetailResponse>(`/exams/${id}`)
}

export function updateExam(id: number, payload: Partial<Pick<Exam, 'title' | 'topic' | 'level' | 'exam_type'>>) {
  return api.patch<ExamResponse>(`/exams/${id}`, payload)
}

export function generateExam(id: number) {
  return api.post<{ status: string }>(`/exams/${id}/generate`)
}

export function exportExam(id: number, payload: { include_answer_key: boolean }) {
  return api.post<{ pdf_url: string }>(`/exams/${id}/export`, payload)
}
