import { useEffect, useState } from 'react'
import Swal from 'sweetalert2'
import { Plus } from 'lucide-react'
import api from '../services/api.js'
import Modal from '../components/ui/Modal.jsx'
import StatCard from '../components/ui/StatCard.jsx'
import { Wallet, TrendingUp, TrendingDown } from 'lucide-react'

export default function Caisse() {
  const [mouvements, setMouvements] = useState([])
  const [recap, setRecap] = useState(null)
  const [modalOuvert, setModalOuvert] = useState(false)
  const [form, setForm] = useState({ type: 'vente', montant: '', mode_paiement: 'especes', description: '', utilisateur_id: '' })
  const [personnel, setPersonnel] = useState([])
  const [chargement, setChargement] = useState(true)

  const charger = () => {
    Promise.all([
      api.get('/caisse', { params: { date: new Date().toISOString().slice(0, 10) } }),
      api.get('/caisse/recapitulatif-jour'),
    ]).then(([resMouv, resRecap]) => {
      setMouvements(resMouv.data.data || resMouv.data)
      setRecap(resRecap.data)
    }).finally(() => setChargement(false))
  }

  useEffect(() => {
    charger()
    api.get('/personnel').then((res) => setPersonnel(res.data.data || res.data))
  }, [])

  const enregistrer = async (e) => {
    e.preventDefault()
    try {
      await api.post('/caisse', { ...form, date: new Date().toISOString().slice(0, 10) })
      Swal.fire({ icon: 'success', title: 'Mouvement enregistré', timer: 1500, showConfirmButton: false })
      setModalOuvert(false)
      setForm({ type: 'vente', montant: '', mode_paiement: 'especes', description: '', utilisateur_id: '' })
      charger()
    } catch (err) {
      // géré par l'intercepteur
    }
  }

  return (
    <div>
      <div className="mb-6 flex items-center justify-between">
        <h1 className="text-2xl font-bold text-gray-800">Caisse du jour</h1>
        <button
          onClick={() => setModalOuvert(true)}
          className="flex items-center gap-2 rounded-lg bg-primary-600 px-4 py-2.5 text-white hover:bg-primary-700"
        >
          <Plus size={18} /> Nouveau mouvement
        </button>
      </div>

      {recap && (
        <div className="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
          <StatCard titre="Total ventes" valeur={Number(recap.total_ventes).toLocaleString('fr-FR')} suffixe=" DA" icone={TrendingUp} couleur="green" />
          <StatCard titre="Total dépenses" valeur={Number(recap.total_depenses).toLocaleString('fr-FR')} suffixe=" DA" icone={TrendingDown} couleur="red" />
          <StatCard titre="Solde théorique" valeur={Number(recap.solde_theorique).toLocaleString('fr-FR')} suffixe=" DA" icone={Wallet} couleur="primary" />
        </div>
      )}

      <div className="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table className="w-full text-left text-sm">
          <thead className="bg-gray-50 text-gray-500">
            <tr>
              <th className="px-4 py-3">Type</th>
              <th className="px-4 py-3">Montant</th>
              <th className="px-4 py-3">Mode</th>
              <th className="px-4 py-3">Utilisateur</th>
              <th className="px-4 py-3">Description</th>
            </tr>
          </thead>
          <tbody>
            {!chargement && mouvements.map((m) => (
              <tr key={m.id} className="border-t">
                <td className="px-4 py-3 capitalize">{m.type}</td>
                <td className="px-4 py-3">{Number(m.montant).toLocaleString('fr-FR')} DA</td>
                <td className="px-4 py-3 capitalize">{m.mode_paiement}</td>
                <td className="px-4 py-3">{m.utilisateur?.prenom} {m.utilisateur?.nom}</td>
                <td className="px-4 py-3 text-gray-500">{m.description}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      <Modal titre="Nouveau mouvement de caisse" ouvert={modalOuvert} onFermer={() => setModalOuvert(false)}>
        <form onSubmit={enregistrer} className="space-y-4">
          <div>
            <label className="mb-1 block text-sm font-medium">Type</label>
            <select value={form.type} onChange={(e) => setForm({ ...form, type: e.target.value })} className="w-full rounded-lg border border-gray-300 px-3 py-2.5">
              <option value="ouverture">Ouverture de caisse</option>
              <option value="vente">Vente</option>
              <option value="depense">Dépense</option>
              <option value="cloture">Clôture</option>
            </select>
          </div>

          <div>
            <label className="mb-1 block text-sm font-medium">Montant (DA)</label>
            <input required type="number" step="0.01" value={form.montant} onChange={(e) => setForm({ ...form, montant: e.target.value })} className="w-full rounded-lg border border-gray-300 px-3 py-2.5" />
          </div>

          <div>
            <label className="mb-1 block text-sm font-medium">Mode de paiement</label>
            <select value={form.mode_paiement} onChange={(e) => setForm({ ...form, mode_paiement: e.target.value })} className="w-full rounded-lg border border-gray-300 px-3 py-2.5">
              <option value="especes">Espèces</option>
              <option value="carte">Carte</option>
              <option value="virement">Virement</option>
            </select>
          </div>

          <div>
            <label className="mb-1 block text-sm font-medium">Enregistré par</label>
            <select required value={form.utilisateur_id} onChange={(e) => setForm({ ...form, utilisateur_id: e.target.value })} className="w-full rounded-lg border border-gray-300 px-3 py-2.5">
              <option value="">Sélectionner</option>
              {personnel.map((p) => <option key={p.id} value={p.id}>{p.prenom} {p.nom}</option>)}
            </select>
          </div>

          <div>
            <label className="mb-1 block text-sm font-medium">Description</label>
            <textarea value={form.description} onChange={(e) => setForm({ ...form, description: e.target.value })} className="w-full rounded-lg border border-gray-300 px-3 py-2.5" rows={2} />
          </div>

          <button type="submit" className="w-full rounded-lg bg-primary-600 py-2.5 font-semibold text-white hover:bg-primary-700">
            Enregistrer
          </button>
        </form>
      </Modal>
    </div>
  )
}
