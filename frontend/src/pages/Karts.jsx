import { useEffect, useState } from 'react'
import Swal from 'sweetalert2'
import { AlertTriangle } from 'lucide-react'
import api from '../services/api.js'

const STATUT_COULEUR = {
  disponible: 'bg-green-100 text-green-700',
  en_piste: 'bg-blue-100 text-blue-700',
  en_maintenance: 'bg-orange-100 text-orange-700',
  hors_service: 'bg-red-100 text-red-700',
}

export default function Karts() {
  const [karts, setKarts] = useState([])
  const [chargement, setChargement] = useState(true)

  const charger = () => {
    api.get('/karts').then((res) => setKarts(res.data.data || res.data)).finally(() => setChargement(false))
  }

  useEffect(() => { charger() }, [])

  const changerStatut = async (kart, statut) => {
    await api.put(`/karts/${kart.id}`, { ...kart, statut })
    Swal.fire({ icon: 'success', title: 'Statut mis à jour', timer: 1200, showConfirmButton: false })
    charger()
  }

  return (
    <div>
      <h1 className="mb-6 text-2xl font-bold text-gray-800">Gestion des Karts</h1>

      {chargement ? (
        <p>Chargement...</p>
      ) : (
        <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
          {karts.map((kart) => (
            <div key={kart.id} className="rounded-xl bg-white p-5 shadow-sm">
              <div className="mb-3 flex items-center justify-between">
                <h2 className="text-lg font-bold">{kart.nom}</h2>
                <span className={`rounded-full px-2 py-1 text-xs font-medium ${STATUT_COULEUR[kart.statut]}`}>
                  {kart.statut}
                </span>
              </div>

              <p className="text-sm text-gray-500">{kart.modele} — {kart.moteur_type}</p>

              <div className="mt-3 space-y-1 text-sm">
                <p>Heures totales : <span className="font-medium">{kart.heures_fonctionnement} h</span></p>
                <p>Depuis révision : <span className="font-medium">{kart.heures_depuis_revision} h</span></p>
                <p>État coque : <span className="font-medium capitalize">{kart.coque_etat}</span></p>
              </div>

              {kart.necessite_revision && (
                <div className="mt-3 flex items-center gap-2 rounded-lg bg-orange-50 px-3 py-2 text-xs text-orange-700">
                  <AlertTriangle size={14} /> Révision nécessaire (≥ 40h)
                </div>
              )}

              <select
                value={kart.statut}
                onChange={(e) => changerStatut(kart, e.target.value)}
                className="mt-4 w-full rounded-lg border border-gray-300 px-2 py-2 text-sm"
              >
                <option value="disponible">Disponible</option>
                <option value="en_piste">En piste</option>
                <option value="en_maintenance">En maintenance</option>
                <option value="hors_service">Hors service</option>
              </select>
            </div>
          ))}
        </div>
      )}
    </div>
  )
}
