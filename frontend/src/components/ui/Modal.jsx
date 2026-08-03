import { X } from 'lucide-react'

export default function Modal({ titre, ouvert, onFermer, children }) {
  if (!ouvert) return null

  return (
    <div className="fixed inset-0 z-40 flex items-center justify-center bg-black/50 p-4">
      <div className="w-full max-w-lg rounded-xl bg-white shadow-xl max-h-[90vh] overflow-y-auto">
        <div className="flex items-center justify-between border-b px-5 py-4">
          <h2 className="text-lg font-semibold text-gray-800">{titre}</h2>
          <button onClick={onFermer} className="text-gray-400 hover:text-gray-700">
            <X size={22} />
          </button>
        </div>
        <div className="p-5">{children}</div>
      </div>
    </div>
  )
}
