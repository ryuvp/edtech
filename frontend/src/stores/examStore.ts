import { defineStore } from 'pinia'
import { createExam, fetchExam, fetchExams, type Exam } from '@/services/exams'

export const useExamStore = defineStore('exam', {
  state: () => ({
    exams: [] as Exam[],
    currentExam: null as Exam | null,
    loading: false,
  }),
  actions: {
    async loadExams() {
      this.loading = true
      try {
        const response = await fetchExams()
        this.exams = response.exams
        return response
      } finally {
        this.loading = false
      }
    },
    async createExam(payload: {
      level: Exam['level']
      exam_type: Exam['exam_type']
      topic: string
      title?: string | null
    }) {
      this.loading = true
      try {
        const response = await createExam(payload)
        this.exams = [response.exam, ...this.exams]
        return response.exam
      } finally {
        this.loading = false
      }
    },
    async loadExam(id: number) {
      this.loading = true
      try {
        const response = await fetchExam(id)
        this.currentExam = response.exam
        return response
      } finally {
        this.loading = false
      }
    },
  },
})
