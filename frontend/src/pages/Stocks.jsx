import { useEffect, useState } from 'react'
import Swal from 'sweetalert2'
import { Plus, AlertTriangle } from 'lucide-react'
import api from '../services/api.js'
import Modal from '../components/ui/Modal.jsx'

export default function Stocks() {
  const [pieces, setPieces] = useState([])
  const [modalOuvert, setModalOuvert] = useState(false)
  const [form, setForm] = useState({ nom_piece: '', reference_fournisseur: '', quantite_stock: 0, seuil_alerte: 5, prix_unitaire: '', fournisseur: '' })
  const [chargement, setChargement] = useState(true)

  const charger = () => {
    api.get('/stocks').then((res) => setPieces(res.data.data || res.data)).finally(() => setChargement(false))
  }

  useEffect(() => { charger() }, [])

  const creerPiece = async (e) => {
    e.preventDefault()
    try {
      await api.post('/stocks', form)
      Swal.fire({ icon: 'success', title: 'Pièce ajoutée', timer: 1500, showConfirmButton: false })
      setModalOuvert(false)
      setForm({ nom_piece: '', reference_fournisseur: '', quantite_stock: 0, seuil_alerte: 5, prix_unitaire: '', fournisseur: '' })
      charger()
    } catch (err) {
      // géré par l'intercepteur
    }
  }

  const ajuster = async (piece, operation) => {
    const { value: quantite } = await Swal.fire({
      title: operation === 'ajout' ? 'Ajouter au stock' : 'Retirer du stock',
      input: 'number',
      inputLabel: 'Quantité',
      showCancelButton: true,
      confirmButtonText: 'Valider',
      cancelButtonText: 'Annuler',
    })

    if (quantite) {
      await api.post(`/stocks/${piece.id}/ajuster`, { quantite: Number(quantite), operation })
      charger()
    }
  }

  return (
    <div>
      <div className="mb-6 flex items-center justify-between">
        <h1 className="text-2xl font-bold text-gray-800">Gestion des Stocks</h1>
        <button
          onClick={() => setModalOuvert(true)}
          className="flex items-center gap-2 rounded-lg bg-primary-600 px-4 py-2.5 text-white hover:bg-primary-700"
        >
          <Plus size={18} /> Nouvelle pièce
        </button>
      </div>

      <div className="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table className="w-full text-left text-sm">
          <thead className="bg-gray-50 text-gray-500">
            <tr>
              <th className="px-4 py-3">Pièce</th>
              <th className="px-4 py-3">Fournisseur</th>
              <th className="px-4 py-3">Quantité</th>
              <th className="px-4 py-3">Prix unitaire</th>
              <th className="px-4 py-3">Actions</th>
            </tr>
          </thead>
          <tbody>
            {!chargement && pieces.map((p) => (
              <tr key={p.id} className="border-t">
                <td className="px-4 py-3 font-medium">{p.nom_piece}</td>
                <td className="px-4 py-3 text-gray-500">{p.fournisseur}</td>
                <td className="px-4 py-3">
                  <span className="flex items-center gap-2">
                    {p.quantite_stock}
                    {p.quantite_stock <= p.seuil_alerte && <AlertTriangle size={14} className="text-red-500" />}
                  </span>
                </td>
                <td className="px-4 py-3">{Number(p.prix_unitaire).toLocaleString('fr-FR')} DA</td>
                <td className="px-4 py-3">
                  <div className="flex gap-2">
                    <button onClick={() => ajuster(p, 'ajout')} className="rounded bg-green-100 px-2 py-1 text-xs text-green-700 hover:bg-green-200">+ Entrée</button>
                    <button onClick={() => ajuster(p, 'retrait')} className="rounded bg-red-100 px-2 py-1 text-xs text-red-700 hover:bg-red-200">- Sortie</button>
                  </div>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      <Modal titre="Nouvelle pièce détachée" ouvert={modalOuvert} onFermer={() => setModalOuvert(false)}>
        <form onSubmit={creerPiece} className="space-y-4">
          <div>
            <label className="mb-1 block text-sm font-medium">Nom de la pièce</label>
            <input required value={form.nom_piece} onChange={(e) => setForm({ ...form, nom_piece: e.target.value })} className="w-full rounded-lg border border-gray-300 px-3 py-2.5" />
          </div>
          <div className="grid grid-cols-2 gap-3">
            <div>
              <label className="mb-1 block text-sm font-medium">Quantité initiale</label>
              <input required type="number" value={form.quantite_stock} onChange={(e) => setForm({ ...form, quantite_stock: e.target.value })} className="w-full rounded-lg border border-gray-300 px-3 py-2.5" />
            </div>
            <div>
              <label className="mb-1 block text-sm font-medium">Seuil d'alerte</label>
              <input required type="number" value={form.seuil_alerte} onChange={(e) => setForm({ ...form, seuil_alerte: e.target.value })} className="w-full rounded-lg border border-gray-300 px-3 py-2.5" />
            </div>
          </div>
          <div>
            <label className="mb-1 block text-sm font-medium">Prix unitaire (DA)</label>
            <input required type="number" step="0.01" value={form.prix_unitaire} onChange={(e) => setForm({ ...form, prix_unitaire: e.target.value })} className="w-full rounded-lg border border-gray-300 px-3 py-2.5" />
          </div>
          <div>
            <label className="mb-1 block text-sm font-medium">Fournisseur</label>
            <input value={form.fournisseur} onChange={(e) => setForm({ ...form, fournisseur: e.target.value })} className="w-full rounded-lg border border-gray-300 px-3 py-2.5" />
          </div>
          <button type="submit" className="w-full rounded-lg bg-primary-600 py-2.5 font-semibold text-white hover:bg-primary-700">
            Ajouter au stock
          </button>
        </form>
      </Modal>
    </div>
  )
}
