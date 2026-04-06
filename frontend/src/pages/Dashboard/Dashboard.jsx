export default function Dashboard() {
  const user = JSON.parse(localStorage.getItem("user"));

  return (
    <div className="p-6">
      <h1 className="text-2xl font-bold">Bem-vindo, {user?.name}</h1>

      <p className="text-gray-600">Especialidade: {user?.specialty}</p>
    </div>
  );
}
