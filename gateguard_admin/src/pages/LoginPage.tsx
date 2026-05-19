import { useState } from 'react'
import { useNavigate } from 'react-router-dom'
import { useAuthStore } from '../store/authStore'
import api from '../lib/axios'

export default function LoginPage() {
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [error, setError] = useState('')
  const [loading, setLoading] = useState(false)
  const { login } = useAuthStore()
  const navigate = useNavigate()

  const handleLogin = async (e: React.FormEvent) => {
    e.preventDefault()
    setLoading(true)
    setError('')
    try {
      const res = await api.post('/login', { email, password, device_name: 'admin_dashboard' })
      login(res.data.token)
      navigate('/dashboard')
    } catch {
      setError('Invalid credentials. Please try again.')
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="min-h-screen bg-[#060A12] flex items-center justify-center p-6">
      <div className="w-full max-w-md bg-[#0D1424] border border-[#1A2840] rounded-2xl p-8">
        <div className="text-4xl mb-4">🏫</div>
        <h1 className="text-white text-2xl font-bold mb-1">GateGuard Admin</h1>
        <p className="text-[#4A6080] text-sm mb-8">Staff access only</p>

        <form onSubmit={handleLogin} className="space-y-4">
          <div>
            <label className="text-[#7090B0] text-sm block mb-2">Email</label>
            <input
              type="email"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              className="w-full bg-[#060A12] border border-[#1A2840] text-white rounded-xl px-4 py-3 focus:outline-none focus:border-[#0EA5E9]"
              placeholder="admin@school.ac.ke"
              required
            />
          </div>
          <div>
            <label className="text-[#7090B0] text-sm block mb-2">Password</label>
            <input
              type="password"
              value={password}
              onChange={(e) => setPassword(e.target.value)}
              className="w-full bg-[#060A12] border border-[#1A2840] text-white rounded-xl px-4 py-3 focus:outline-none focus:border-[#0EA5E9]"
              placeholder="••••••••"
              required
            />
          </div>
          {error && <p className="text-[#F87171] text-sm">{error}</p>}
          <button
            type="submit"
            disabled={loading}
            className="w-full bg-[#0EA5E9] text-white font-bold py-3 rounded-xl hover:bg-[#0284C7] transition disabled:opacity-50"
          >
            {loading ? 'Signing in...' : 'Sign In'}
          </button>
        </form>
      </div>
    </div>
  )
}