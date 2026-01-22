import { api } from './api'

export type Question = {
  id: number
  exam_id: number
  section_type: 'reading' | 'grammar' | 'listening'
  external_id: string | null
  question: string
  answer_index: number
  sort_order: number
}

export type Option = {
  id: number
  question_id: number
  text: string
  sort_order: number
}

export type QuestionResponse = {
  question: Question
}

export type OptionResponse = {
  option: Option
}

export function updateQuestion(id: number, payload: { question: string; answer_index: number }) {
  return api.patch<QuestionResponse>(`/questions/${id}`, payload)
}

export function updateOption(id: number, payload: { text: string }) {
  return api.patch<OptionResponse>(`/options/${id}`, payload)
}
