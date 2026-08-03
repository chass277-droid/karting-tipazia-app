import { useEffect, useState } from 'react'
import Swal from 'sweetalert2'
import { Plus } from 'lucide-react'
import api from '../services/api.js'
import Modal from '../components/ui/Modal.jsx'

const POSTES = ['mecanicien', 'pistard', 'accueil', 'superviseur']

export default function Personnel() {
  const [employes, setEmployes] = useState([])
  const [modalOuvert, setModalOuvert] = useState(false)
  const [form, setForm] = useState({ nom: '', prenom: '', poste: 'pistard', telephone: '', date_embauche: '' })
  const [chargement, setChargement] = useState(true)

  const charger = () => {
    api.get('/personnel').then((res) => setEmployes(res.data.data || res.data)).finally(() => setChargement(false))
  }

  useEffect(() => { charger() }, [])

  const creerEmploye = async (e) => {
    e.preventDefault()
    try {
      await api.post('/personnel', form)
      Swal.fire({ icon: 'success', title: 'Employé ajouté', timer: 1500, showConfirmButton: false })
      setModalOuvert(false)
      setForm({ nom: '', prenom: '', poste: 'pistard', telephone: '', date_embauche: '' })
      charger()
    } catch (err) {
      // géré par l'intercepteur
    }
  }

  return (
    <div>
      <div className="mb-6 flex items-center justify-between">
        <h1 className="text-2xl font-bold text-gray-800">Gestion du Personnel</h1>
        <button
          onClick={() => setModalOuvert(true)}
          className="flex items-center gap-2 rounded-lg bg-primary-600 px-4 py-2.5 text-white hover:bg-primary-700"
        >
          <Plus size={18} /> Ajouter un employé
        </button>
      </div>

      <div className="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table className="w-full text-left text-sm">
          <thead className="bg-gray-50 text-gray-500">
            <tr>
              <th className="px-4 py-3">Nom</th>
              <th className="px-4 py-3">Poste</th>
              <th className="px-4 py-3">Téléphone</th>
              <th className="px-4 py-3">Salaire mensuel</th>
              <th className="px-4 py-3">Statut</th>
            </tr>
          </thead>
          <tbody>
            {!chargement && employes.map((p) => (
              <tr key={p.id} className="border-t">
                <td className="px-4 py-3">{p.prenom} {p.nom}</td>
                <td className="px-4 py-3 capitalize">{p.poste}</td>
                <td className="px-4 py-3">{p.telephone}</td>
                <td className="px-4 py-3">{p.salaire_mensuel != null ? `${Number(p.salaire_mensuel).toLocaleString('fr-FR')} DA` : '—'}</td>
                <td className="px-4 py-3 capitalize">{p.statut}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      <Modal titre="Ajouter un employé" ouvert={modalOuvert} onFermer={() => setModalOuvert(false)}>
        <form onSubmit={creerEmploye} className="space-y-4">
          <div className="grid grid-cols-2 gap-3">
            <div>
              <label className="mb-1 block text-sm font-medium">Prénom</label>
              <input required value={form.prenom} onChange={(e) => setForm({ ...form, prenom: e.target.value })} className="w-full rounded-lg border border-gray-300 px-3 py-2.5" />
            </div>
            <div>
              <label className="mb-1 block text-sm font-medium">Nom</label>
              <input required value={form.nom} onChange={(e) => setForm({ ...form, nom: e.target.value })} className="w-full rounded-lg border border-gray-300 px-3 py-2.5" />
            </div>
          </div>

          <div>
            <label className="mb-1 block text-sm font-medium">Poste</label>
            <select value={form.poste} onChange={(e) => setForm({ ...form, poste: e.target.value })} className="w-full rounded-lg border border-gray-300 px-3 py-2.5">
              {POSTES.map((p) => <option key={p} value={p}>{p}</option>)}
            </select>
          </div>

          <div>
            <label className="mb-1 block text-sm font-medium">Téléphone</label>
            <input required value={form.telephone} onChange={(e) => setForm({ ...form, telephone: e.target.value })} className="w-full rounded-lg border border-gray-300 px-3 py-2.5" />
          </div>

          <div>
            <label className="mb-1 block text-sm font-medium">Date d'embauche</label>
            <input required type="date" value={form.date_embauche} onChange={(e) => setForm({ ...form, date_embauche: e.target.value })} className="w-full rounded-lg border border-gray-300 px-3 py-2.5" />
          </div>

          <p className="text-xs text-gray-500">Le salaire par défaut de la grille sera appliqué automatiquement selon le poste.</p>

          <button type="submit" className="w-full rounded-lg bg-primary-600 py-2.5 font-semibold text-white hover:bg-primary-700">
            Ajouter
          </button>
        </form>
      </Modal>
    </div>
  )
}
