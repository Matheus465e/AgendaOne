<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Financeiro
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">

                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Receitas recebidas</p>
                    <h3 class="text-2xl font-bold text-green-600">
                        R$ {{ number_format($received, 2, ',', '.') }}
                    </h3>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Pagamentos pendentes</p>
                    <h3 class="text-2xl font-bold text-yellow-600">
                        R$ {{ number_format($pending, 2, ',', '.') }}
                    </h3>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Lucro (receitas - despesas pagas)</p>
                    <h3 class="text-2xl font-bold text-blue-600">
                        R$ {{ number_format($profit, 2, ',', '.') }}
                    </h3>
                </div>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">

                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Despesas pagas</p>
                    <h3 class="text-xl font-bold">
                        R$ {{ number_format($expensesPaid, 2, ',', '.') }}
                    </h3>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Despesas pendentes</p>
                    <h3 class="text-xl font-bold">
                        R$ {{ number_format($expensesPending, 2, ',', '.') }}
                    </h3>
                </div>

            </div>

            <div class="bg-white p-6 rounded-lg shadow mb-8">
                <h3 class="text-lg font-bold mb-4">Registrar pagamento</h3>

                @if($appointments->count() > 0)

                    <form method="POST" action="{{ route('finance.store') }}">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            <div>
                                <label class="block text-sm font-medium mb-1">
                                    Agendamento
                                </label>

                                <select name="appointment_id" required
                                    class="w-full border-gray-300 rounded-md">
                                    <option value="">Selecione um agendamento</option>

                                    @foreach($appointments as $appointment)
                                        <option value="{{ $appointment->id }}">
                                            {{ $appointment->client->name }}
                                            - {{ $appointment->service->name }}
                                            - {{ \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">
                                    Valor (R$)
                                </label>

                                <input type="number" name="amount"
                                    step="0.01" min="0.01" required
                                    class="w-full border-gray-300 rounded-md"
                                    placeholder="0,00">
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">
                                    Forma de pagamento
                                </label>

                                <select name="payment_method" required
                                    class="w-full border-gray-300 rounded-md">
                                    <option value="pix">PIX (simulado)</option>
                                    <option value="cash">Dinheiro</option>
                                    <option value="credit_card">Cartão de crédito (simulado)</option>
                                    <option value="debit_card">Cartão de débito (simulado)</option>
                                    <option value="other">Outro</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">
                                    Situação
                                </label>

                                <select name="status" required
                                    class="w-full border-gray-300 rounded-md">
                                    <option value="pending">Pendente</option>
                                    <option value="paid">Pago</option>
                                </select>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium mb-1">
                                    Observações
                                </label>

                                <textarea name="notes"
                                    class="w-full border-gray-300 rounded-md"
                                    rows="2"></textarea>
                            </div>

                        </div>

                        <button type="submit"
                            class="mt-4 px-5 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Registrar pagamento
                        </button>
                    </form>

                @else
                    <p class="text-gray-500">
                        Não há agendamentos sem pagamento registrado.
                    </p>
                @endif
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-bold mb-4">Histórico de pagamentos</h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="border-b">
                                <th class="py-3 px-2">Cliente</th>
                                <th class="py-3 px-2">Serviço</th>
                                <th class="py-3 px-2">Valor</th>
                                <th class="py-3 px-2">Forma</th>
                                <th class="py-3 px-2">Situação</th>
                                <th class="py-3 px-2">Ação</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($payments as $payment)
                                <tr class="border-b">
                                    <td class="py-3 px-2">
                                        {{ $payment->appointment->client->name }}
                                    </td>

                                    <td class="py-3 px-2">
                                        {{ $payment->appointment->service->name }}
                                    </td>

                                    <td class="py-3 px-2">
                                        R$ {{ number_format($payment->amount, 2, ',', '.') }}
                                    </td>

                                    <td class="py-3 px-2">
                                        {{ [
                                            'pix' => 'PIX',
                                            'cash' => 'Dinheiro',
                                            'credit_card' => 'Crédito',
                                            'debit_card' => 'Débito',
                                            'other' => 'Outro'
                                        ][$payment->payment_method] ?? 'Outro' }}
                                    </td>

                                    <td class="py-3 px-2">
                                        @if($payment->status === 'paid')
                                            <span class="text-green-600 font-semibold">Pago</span>
                                        @elseif($payment->status === 'refunded')
                                            <span class="text-red-600 font-semibold">Estornado</span>
                                        @else
                                            <span class="text-yellow-600 font-semibold">Pendente</span>
                                        @endif
                                    </td>

                                    <td class="py-3 px-2">
                                        <form method="POST"
                                            action="{{ route('finance.updateStatus', $payment) }}">
                                            @csrf
                                            @method('PATCH')

                                            <select name="status"
                                                class="border-gray-300 rounded-md text-sm"
                                                onchange="this.form.submit()">

                                                <option value="pending"
                                                    @selected($payment->status === 'pending')>
                                                    Pendente
                                                </option>

                                                <option value="paid"
                                                    @selected($payment->status === 'paid')>
                                                    Pago
                                                </option>

                                                <option value="refunded"
                                                    @selected($payment->status === 'refunded')>
                                                    Estornado
                                                </option>

                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-6 text-center text-gray-500">
                                        Nenhum pagamento registrado.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $payments->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
