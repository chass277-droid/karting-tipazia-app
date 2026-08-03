import { useEffect, useState } from 'react'
import { LineChart, Line, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer, PieChart, Pie, Cell, Legend } from 'recharts'
import api from '../services/api.js'

const COULEURS = ['#f5670a', '#3b82f6', '#22c55e', '#eab308', '#a855f7']

export default function Statistiques() {
  const [evolution, setEvolution] = useState([])
  const [repartition, setRepartition] = useState([])
  const [classement, setClassement] = useState([])
  const [periode, setPeriode] = useState({
    date_debut: new Date(Date.now() - 6 * 86400000).toISOString().slice(0, 10),
    date_fin: new Date().toISOString().slice(0, 10),
  })

  const chargerEvolution = () => {
    api.get('/dashboard/evolution-ca', { params: periode }).then((res) => setEvolution(res.data))
  }

  useEffect(() => {
    chargerEvolution()
    api.get('/dashboard/repartition-type').then((res) => setRepartition(res.data))
    api.get('/dashboard/classement-karts').then((res) => setClassement(res.data))
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [])

  const exporterExcel = () => {
    window.open(`${api.defaults.baseURL}/export/sessions?date_debut=${periode.date_debut}&date_fin=${periode.date_fin}`, '_blank')
  }

  return (
    <div>
      <div className="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 className="text-2xl font-bold text-gray-800">Statistiques</h1>
        <div className="flex flex-wrap items-center gap-2">
          <input type="date" value={periode.date_debut} onChange={(e) => setPeriode({ ...periode, date_debut: e.target.value })} className="rounded-lg border border-gray-300 px-2 py-2 text-sm" />
          <input type="date" value={periode.date_fin} onChange={(e) => setPeriode({ ...periode, date_fin: e.target.value })} className="rounded-lg border border-gray-300 px-2 py-2 text-sm" />
          <button onClick={chargerEvolution} className="rounded-lg bg-primary-600 px-3 py-2 text-sm text-white hover:bg-primary-700">Filtrer</button>
          <button onClick={exporterExcel} className="rounded-lg border border-primary-600 px-3 py-2 text-sm text-primary-600 hover:bg-primary-50">Exporter Excel</button>
        </div>
      </div>

      <div className="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div className="rounded-xl bg-white p-5 shadow-sm">
          <h2 className="mb-4 font-semibold text-gray-700">Évolution du chiffre d'affaires</h2>
          <ResponsiveContainer width="100%" height={280}>
            <LineChart data={evolution}>
              <CartesianGrid strokeDasharray="3 3" />
              <XAxis dataKey="jour" tick={{ fontSize: 12 }} />
              <YAxis tick={{ fontSize: 12 }} />
              <Tooltip formatter={(v) => `${Number(v).toLocaleString('fr-FR')} DA`} />
              <Line type="monotone" dataKey="total" stroke="#f5670a" strokeWidth={2} />
            </LineChart>
          </ResponsiveContainer>
        </div>

        <div className="rounded-xl bg-white p-5 shadow-sm">
          <h2 className="mb-4 font-semibold text-gray-700">Répartition des sessions par type (aujourd'hui)</h2>
          <ResponsiveContainer width="100%" height={280}>
            <PieChart>
              <Pie data={repartition} dataKey="nombre" nameKey="type_session" cx="50%" cy="50%" outerRadius={90} label>
                {repartition.map((_, i) => <Cell key={i} fill={COULEURS[i % COULEURS.length]} />)}
              </Pie>
              <Tooltip />
              <Legend />
            </PieChart>
          </ResponsiveContainer>
        </div>
      </div>

      <div className="mt-6 overflow-x-auto rounded-xl bg-white shadow-sm">
        <h2 className="p-5 pb-0 font-semibold text-gray-700">Classement des karts par utilisation</h2>
        <table className="w-full text-left text-sm">
          <thead className="bg-gray-50 text-gray-500">
            <tr>
              <th className="px-4 py-3">Kart</th>
              <th className="px-4 py-3">Sessions terminées</th>
              <th className="px-4 py-3">Heures totales</th>
              <th className="px-4 py-3">Statut</th>
            </tr>
          </thead>
          <tbody>
            {classement.map((k) => (
              <tr key={k.id} className="border-t">
                <td className="px-4 py-3 font-medium">{k.nom}</td>
                <td className="px-4 py-3">{k.sessions_count}</td>
                <td className="px-4 py-3">{k.heures_fonctionnement} h</td>
                <td className="px-4 py-3 capitalize">{k.statut}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  )
}
