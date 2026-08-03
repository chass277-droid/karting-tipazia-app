import { useEffect, useState } from 'react'
import Swal from 'sweetalert2'
import { Plus, Play, Square, Printer } from 'lucide-react'
import api from '../services/api.js'
import Modal from '../components/ui/Modal.jsx'

const TYPES_SESSION = [
  { value: 'decouverte_enfant', label: 'Découverte enfant (5min) — 900 DA' },
  { value: 'sportive_adulte', label: 'Sportive adulte (5min) — 1 500 DA' },
  { value: 'endurance', label: 'Endurance (10min) — 2 500 DA' },
  { value: 'groupe', label: 'Pack Groupe (10 pers) — 14 000 DA' },
  { value: 'abonnement', label: 'Abonnement mensuel — 15 000 DA' },
]

export default function Reservations() {
  const [sessions, setSessions] = useState([])
  const [clients, setClients] = useState([])
  const [modalOuvert, setModalOuvert] = useState(false)
  const [form, setForm] = useState({ client_id: '', type_session: 'sportive_adulte', duree: '5min', date_heure: '' })
  const [chargement, setChargement] = useState(true)

  const chargerSessions = () => {
    api.get('/sessions', { params: { date: new Date().toISOString().slice(0, 10) } })
      .then((res) => setSessions(res.data.data || res.data))
      .finally(() => setChargement(false))
  }

  useEffect(() => {
    chargerSessions()
    api.get('/clients').then((res) => setClients(res.data.data || res.data))
  }, [])

  const creerReservation = async (e) => {
    e.preventDefault()
    try {
      await api.post('/sessions', {
        ...form,
        date_heure: form.date_heure || new Date().toISOString(),
      })
      Swal.fire({ icon: 'success', title: 'Réservation créée', timer: 1800, showConfirmButton: false })
      setModalOuvert(false)
      setForm({ client_id: '', type_session: 'sportive_adulte', duree: '5min', date_heure: '' })
      chargerSessions()
    } catch (err) {
      // erreur déjà affichée par l'intercepteur axios
    }
  }

  const demarrer = async (id) => {
    await api.post(`/sessions/${id}/demarrer`)
    Swal.fire({ icon: 'success', title: 'Chrono démarré', timer: 1200, showConfirmButton: false })
    chargerSessions()
  }

  const arreter = async (id) => {
    const { value: formValues } = await Swal.fire({
      title: 'Terminer la session',
      html:
        '<input id="swal-tours" type="number" class="swal2-input" placeholder="Nombre de tours">' +
        '<input id="swal-temps" type="number" class="swal2-input" placeholder="Temps total (secondes)">' +
        '<input id="swal-meilleur" type="number" class="swal2-input" placeholder="Meilleur tour (secondes)">',
      focusConfirm: false,
      showCancelButton: true,
      confirmButtonText: 'Valider',
      cancelButtonText: 'Annuler',
      preConfirm: () => ({
        nombre_tours: document.getElementById('swal-tours').value,
        temps_total: document.getElementById('swal-temps').value,
        temps_meilleur_tour: document.getElementById('swal-meilleur').value,
      }),
    })

    if (formValues) {
      await api.post(`/sessions/${id}/arreter`, formValues)
      Swal.fire({ icon: 'success', title: 'Session terminée', timer: 1500, showConfirmButton: false })
      chargerSessions()
    }
  }

  const imprimerTicket = (id) => {
    window.open(`${api.defaults.baseURL}/sessions/${id}/ticket`, '_blank')
  }

  const badgeStatut = {
    planifiee: 'bg-blue-100 text-blue-700',
    en_cours: 'bg-orange-100 text-orange-700',
    terminee: 'bg-green-100 text-green-700',
    annulee: 'bg-gray-100 text-gray-500',
  }

  return (
    <div>
      <div className="mb-6 flex items-center justify-between">
        <h1 className="text-2xl font-bold text-gray-800">Réservations du jour</h1>
        <button
          onClick={() => setModalOuvert(true)}
          className="flex items-center gap-2 rounded-lg bg-primary-600 px-4 py-2.5 text-white hover:bg-primary-700"
        >
          <Plus size={18} /> Nouvelle réservation
        </button>
      </div>

      <div className="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table className="w-full text-left text-sm">
          <thead className="bg-gray-50 text-gray-500">
            <tr>
              <th className="px-4 py-3">Heure</th>
              <th className="px-4 py-3">Client</th>
              <th className="px-4 py-3">Kart</th>
              <th className="px-4 py-3">Type</th>
              <th className="px-4 py-3">Tarif</th>
              <th className="px-4 py-3">Statut</th>
              <th className="px-4 py-3">Actions</th>
            </tr>
          </thead>
          <tbody>
            {!chargement && sessions.map((s) => (
              <tr key={s.id} className="border-t">
                <td className="px-4 py-3">{new Date(s.date_heure).toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' })}</td>
                <td className="px-4 py-3">{s.client?.prenom} {s.client?.nom}</td>
                <td className="px-4 py-3">{s.kart?.nom}</td>
                <td className="px-4 py-3">{s.type_session}</td>
                <td className="px-4 py-3">{Number(s.tarif).toLocaleString('fr-FR')} DA</td>
                <td className="px-4 py-3">
                  <span className={`rounded-full px-2 py-1 text-xs font-medium ${badgeStatut[s.statut]}`}>
                    {s.statut}
                  </span>
                </td>
                <td className="px-4 py-3">
                  <div className="flex gap-2">
                    {s.statut === 'planifiee' && (
                      <button onClick={() => demarrer(s.id)} className="text-green-600 hover:text-green-800" title="Démarrer">
                        <Play size={18} />
                      </button>
                    )}
                    {s.statut === 'en_cours' && (
                      <button onClick={() => arreter(s.id)} className="text-red-600 hover:text-red-800" title="Arrêter">
                        <Square size={18} />
                      </button>
                    )}
                    {s.statut === 'terminee' && (
                      <button onClick={() => imprimerTicket(s.id)} className="text-gray-600 hover:text-gray-900" title="Imprimer le ticket">
                        <Printer size={18} />
                      </button>
                    )}
                  </div>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
        {!chargement && sessions.length === 0 && (
          <p className="p-6 text-center text-gray-400">Aucune réservation aujourd'hui.</p>
        )}
      </div>

      <Modal titre="Nouvelle réservation" ouvert={modalOuvert} onFermer={() => setModalOuvert(false)}>
        <form onSubmit={creerReservation} className="space-y-4">
          <div>
            <label className="mb-1 block text-sm font-medium">Client</label>
            <select
              required
              value={form.client_id}
              onChange={(e) => setForm({ ...form, client_id: e.target.value })}
              className="w-full rounded-lg border border-gray-300 px-3 py-2.5"
            >
              <option value="">Sélectionner un client</option>
              {clients.map((c) => (
                <option key={c.id} value={c.id}>{c.prenom} {c.nom} — {c.telephone}</option>
              ))}
            </select>
          </div>

          <div>
            <label className="mb-1 block text-sm font-medium">Type de session</label>
            <select
              value={form.type_session}
              onChange={(e) => setForm({ ...form, type_session: e.target.value })}
              className="w-full rounded-lg border border-gray-300 px-3 py-2.5"
            >
              {TYPES_SESSION.map((t) => <option key={t.value} value={t.value}>{t.label}</option>)}
            </select>
          </div>

          <div>
            <label className="mb-1 block text-sm font-medium">Durée</label>
            <select
              value={form.duree}
              onChange={(e) => setForm({ ...form, duree: e.target.value })}
              className="w-full rounded-lg border border-gray-300 px-3 py-2.5"
            >
              <option value="5min">5 minutes</option>
              <option value="10min">10 minutes</option>
            </select>
          </div>

          <p className="text-xs text-gray-500">
            Le kart sera attribué automatiquement parmi les karts disponibles.
          </p>

          <button type="submit" className="w-full rounded-lg bg-primary-600 py-2.5 font-semibold text-white hover:bg-primary-700">
            Créer la réservation
          </button>
        </form>
      </Modal>
    </div>
  )
}
