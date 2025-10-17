import { defineStore } from "pinia"
import axios from "@/axios"

interface User {
  id: number
  name: string
  email: string
  role?: string
}

interface AuthState {
  user: User | null
  token: string | null
  isAuthenticated: boolean
}

function loadUser(): User | null {
  try {
    const raw = localStorage.getItem("user")
    return raw ? JSON.parse(raw) : null
  } catch {
    return null
  }
}

export const useAuthStore = defineStore("auth", {
  state: (): AuthState => ({
    user: loadUser(),
    token: localStorage.getItem("token"),
    isAuthenticated: !!localStorage.getItem("token"),
  }),

  actions: {
    async login(email: string, password: string) {
      await axios.get("/sanctum/csrf-cookie")
      const response = await axios.post("/api/login", { email, password })

      if (response.status === 200) {
        this.user = response.data.user
        this.token = response.data.token
        this.isAuthenticated = true

        localStorage.setItem("token", this.token!)
        localStorage.setItem("user", JSON.stringify(this.user))

        // ✅ attach token globally
        axios.defaults.headers.common["Authorization"] = `Bearer ${this.token}`
      }

      return response
    },

    async logout() {
      const response = await axios.post("/api/logout")
      if (response.status === 200) {
        this.user = null
        this.token = null
        this.isAuthenticated = false
        localStorage.removeItem("token")
        localStorage.removeItem("user")

        // ✅ remove header
        delete axios.defaults.headers.common["Authorization"]
      }
      return response
    },
  },
})

// ✅ set header on init if token exists
const token = localStorage.getItem("token")
if (token) {
  axios.defaults.headers.common["Authorization"] = `Bearer ${token}`
}
