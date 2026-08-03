export default function StatCard({ titre, valeur, icone: Icone, couleur = 'primary', suffixe = '' }) {
  const couleurs = {
    primary: 'bg-primary-50 text-primary-600',
    green: 'bg-green-50 text-green-600',
    red: 'bg-red-50 text-red-600',
    blue: 'bg-blue-50 text-blue-600',
  }

  return (
    <div className="flex items-center gap-4 rounded-xl bg-white p-5 shadow-sm">
      <div className={`flex h-12 w-12 items-center justify-center rounded-lg ${couleurs[couleur]}`}>
        {Icone && <Icone size={22} />}
      </div>
      <div>
        <p className="text-sm text-gray-500">{titre}</p>
        <p className="text-xl font-bold text-gray-800">
          {valeur}
          {suffixe}
        </p>
      </div>
    </div>
  )
}
