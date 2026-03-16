<div class="w-full h-screen p-6 bg-white">



    <form method="POST" action="{{ route('logout') }}" class="fixed top-2 right-2">
        @csrf

        <x-button :href="route('logout')"
                onclick="event.preventDefault();
                            this.closest('form').submit();">
           Sair
        </x-button>
    </form>

    <header id="page-header" class="l-header flex justify-center pos_fixed shadow_thin bg_solid id_3049 sticky" itemscope="" itemtype="https://schema.org/WPHeader">




        <div id="barra"></div>
		<div id="logo"><img src="logo.png"></div>
		<div id="barra">

		</div>
	</header>

    {{-- <div class="bg-red-200 text-red-700 p-6 rounded-lg">
        ATENÇÃO!! Esta página é destinada exclusivamente para a reintegração de pedidos da radiologia. Informe o número do pedido e clique no botão salvar.
    </div> --}}

    <body class="bg-gray-100">
        <div class="container mx-auto py-8">
            <div class="flex justify-center mb-8">
                <div class="flex flex-col">
                <label>Conselho:</label>
                <select class="border rounded px-4 py-2 mr-2" wire:model="conselho">
                    <option>Selecione</option>
                    <option value="1">CRM</option>
                    <option value="2">COREN</option>
                    <option value="3">CRF</option>
                    <option value="4">CREFITO</option>
                    <option value="5">CRO</option>
                    <option value="6">CRA</option>
                    <option value="7">CRFA</option>
                    <option value="8">CRN</option>
                    <option value="9">CRP</option>
                    <option value="10">CRMV</option>
                    <option value="11">OBA</option>
                    <option value="12">CRESS</option>
                    <option value="13">CRC</option>
                    <option value="14">CORECON</option>
                    <option value="15">CREA</option>
                    <option value="16">CRQ</option>
                    <option value="17">CRBM</option>
                    <option value="18">CRAS</option>
                    <option value="19">CREI</option>
                    <option value="20">CRSS</option>
                    <option value="21">CRTR</option>
                    <option value="22">CRBIO</option>
                    <option value="24">CGES</option>
                    <option value="25">ADMBS</option>
                    <option value="26">CREF</option>
                </select>
                </div>

                <div class="flex flex-col">
                    <label>Número:</label>
                <input type="integer" placeholder="Número do Conselho" wire:model="numero" class="border rounded px-4 py-2 mr-2">
                </div>

                <div class="flex flex-col">
                    <label>Tipo de Contrato:</label>
                <select class="border rounded px-4 py-2 mr-2" wire:model="tipo">
                    <option value="">Selecione...</option>
                    <option value="PJ">Jurídico</option>
                    <option value="PF">Celetista</option>
                </select>
                </div>

                <div class="flex flex-col">
                    <label class="text-white">.</label>
                <button wire:click.prevent="salvarPedido" class="bg-red-500 text-white px-4 py-2 rounded">Gerar</button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                            <th class="py-3 px-6 text-left">Data e Hora</th>
                            <th class="py-3 px-6 text-left">IP da Máquina</th>
                            <th class="py-3 px-6 text-left">Usuário</th>
                            <th class="py-3 px-6 text-left">Número do Conselho</th>
                            <th class="py-3 px-6 text-left">Prestador</th>

                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm font-light">


                        @foreach($pedidos as $pedido)

                        <tr class="border-b border-gray-200 hover:bg-gray-100">
                            <td class="py-3 px-6 text-left whitespace-nowrap">{{ \Carbon\Carbon::parse($pedido->created_at)->format('d/m/Y H:i') }}
                            </td>
                            <td class="py-3 px-6 text-left">{{ $pedido->ip }}</td>
                            <td class="py-3 px-6 text-left">{{ $pedido->usuario }}</td>
                            <td class="py-3 px-6 text-left">{{ $pedido->pedido }}</td>
                            <td class="py-3 px-6 text-left">{{ $pedido->paciente }}</td>

                            <td ><i class="fa fa-file-arrow-down cursor-pointer fa-2x  text-gray-500"  wire:click="downloadPdf('{{$pedido->id}}')"></i> {{ json_decode($pedido->prestador)->TIPO }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- @livewireScripts --}}
    </body>




</div>
