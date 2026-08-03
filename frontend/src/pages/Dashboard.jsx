import { useEffect, useState } from 'react'
import { DollarSign, Flag, Gauge, AlertTriangle, Wrench, Package } from 'lucide-react'
import api from '../services/api.js'
import StatCard from '../components/ui/StatCard.jsx'

export default function Dashboard() {
  const [kpis, setKpis] = useState(null)
  const [chargement, setChargement] = useState(true)

  useEffect(() => {
    api.get('/dashboard/kpis-jour')
      .then((res) => setKpis(res.data))
      .finally(() => setChargement(false))
  }, [])

  if (chargement) return <p>Chargement du tableau de bord...</p>
  if (!kpis) return <p>Impossible de charger les données.</p>

  return (
    <div>
      <h1 className="mb-1 text-2xl font-bold text-gray-800">Tableau de bord</h1>
      <p className="mb-6 text-sm text-gray-500">{new Date(kpis.date).toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })}</p>

      <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <StatCard
          titre="CA du jour"
          valeur={Number(kpis.chiffre_affaires_sessions).toLocaleString('fr-FR')}
          suffixe=" DA"
          icone={DollarSign}
          couleur="green"
        />
        <StatCard titre="Sessions du jour" valeur={kpis.nombre_sessions} icone={Flag} couleur="blue" />
        <StatCard titre="Taux de remplissage" valeur={kpis.taux_remplissage_pourcent} suffixe="%" icone={Gauge} couleur="primary" />
        <StatCard titre="Karts disponibles" valeur={kpis.karts_disponibles} icone={Wrench} couleur="green" />
      </div>

      <div className="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        {kpis.karts_en_alerte_revision > 0 && (
          <div className="flex items-center gap-3 rounded-xl border border-orange-200 bg-orange-50 p-4">
            <AlertTriangle className="text-orange-500" />
            <div>
              <p className="font-semibold text-orange-700">{kpis.karts_en_alerte_revision} kart(s) à réviser</p>
              <p className="text-sm text-orange-600">Seuil de 40h dépassé</p>
            </div>
          </div>
        )}

        {kpis.pieces_en_alerte_stock > 0 && (
          <div className="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-4">
            <Package className="text-red-500" />
            <div>
              <p className="font-semibold text-red-700">{kpis.pieces_en_alerte_stock} pièce(s) en rupture</p>
              <p className="text-sm text-red-600">Stock sous le seuil d'alerte</p>
            </div>
          </div>
        )}

        <div className="flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-4">
          <Wrench className="text-gray-500" />
          <div>
            <p className="font-semibold text-gray-700">{kpis.karts_en_maintenance} kart(s) en maintenance</p>
            <p className="text-sm text-gray-500">Sur 10 karts au total</p>
          </div>
        </div>
      </div>
    </div>
  )
}
