// src/lib/axios.ts
import axios from "axios"
import type { InternalAxiosRequestConfig } from "axios"  // 👈 type-only import

const instance = axios.create({
  baseURL: "http://localhost:8000", // Laravel backend
  withCredentials: true,            // needed if you use Sanctum cookies
})

// attach token dynamically
instance.interceptors.request.use(
  (config: InternalAxiosRequestConfig) => {
    const token = localStorage.getItem("token")
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    return config
  },
  (error) => Promise.reject(error)
)

export default instance
