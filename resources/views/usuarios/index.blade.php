<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Estoque - Sistema de Gestão de EPIs</title>
</head>
<body>

    <header class="topbar">
        <section>
            <h1>Sistema de Gestão de EPIs</h1>
            <p>Controle de Estoque</p>
            <a href="{{ route('admhome') }}">&larr; Voltar ao Painel</a>
        </section>
        <section class="topbar-right">
            <p class="pills">
                <span class="pill-green">Administrador</span>
                <span class="pill-green">Ativo</span>
            </p>
            <strong>&#128100; {{ Auth::user()->name ?? 'Administrador' }}</strong>
        </section>
    </header>

    <main class="content">

        @if (session('sucesso'))
            <p class="alert-sucesso">{{ session('sucesso') }}</p>
        @endif

        @if ($errors->any())
            <section class="alert-erro">
                <ul>
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </section>
        @endif

        <!-- 3 CARDS DE RESUMO -->
        <section class="kpi-grid">
            <article class="kpi-card">
                <span class="kpi-icon">&#128230;</span>
                <p class="kpi-info">
                    <span>EPIs em estoque</span>
                    <strong>{{ $totalEmEstoque }}</strong>
                </p>
            </article>

            <article class="kpi-card">
                <span class="kpi-icon">&#9888;&#65039;</span>
                <p class="kpi-info">
                    <span>EPIs Abaixo</span>
                    <strong>{{ $totalAbaixo }}</strong>
                </p>
            </article>

            <article class="kpi-card">
                <span class="kpi-icon">&#10060;</span>
                <p class="kpi-info">
                    <span>EPIs Esgotado</span>
                    <strong>{{ $totalEsgotado }}</strong>
                </p>
            </article>
        </section>

        <!-- PESQUISA E FILTRO -->
        <form action="{{ route('estoque.index') }}" method="GET" class="filter-row">
            <input type="text" name="busca" value="{{ request('busca') }}" placeholder="Pesquisar pelo nome ou ID...">
            <select name="situacao" onchange="this.form.submit()">
                <option value="Todos" {{ request('situacao') == 'Todos' ? 'selected' : '' }}>Situação: Todos</option>
                <option value="Disponivel" {{ request('situacao') == 'Disponivel' ? 'selected' : '' }}>Disponível</option>
                <option value="Abaixo" {{ request('situacao') == 'Abaixo' ? 'selected' : '' }}>Abaixo</option>
                <option value="Esgotado" {{ request('situacao') == 'Esgotado' ? 'selected' : '' }}>Esgotado</option>
            </select>
        </form>

        <!-- BOTÕES DE AÇÃO -->
        <section class="action-row">
            <button type="button" class="btn-verde-grande" onclick="abrirModal('modalSeletor')">
                &#128230; + Registrar movimentação no Estoque
            </button>
            <button type="button" class="btn-verde-grande" onclick="abrirModal('modalAbastecimento')">
                &#128230; Fazer pedido de abastecimento
            </button>
        </section>

        <!-- POSIÇÃO ATUAL DO ESTOQUE -->
        <section class="panel-card">
            <header class="panel-header">
                <hgroup>
                    <h2>Posição atual do estoque</h2>
                    <p>Quantidade disponível sincronizada automaticamente com entradas, entregas e devoluções reutilizáveis.</p>
                </hgroup>
                <span class="badge-itens">{{ $estoques->count() }} Itens</span>
            </header>

            <table>
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Equipamento</th>
                        <th>Qtd. Disponível</th>
                        <th>Situação</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($estoques as $item)
                        <tr>
                            <td>#{{ $item->id_estoque }}</td>
                            <td>{{ $item->epi->nome ?? 'EPI #' . $item->idEpi }}</td>
                            <td>{{ $item->quantidade_disponivel }}</td>
                            <td>{{ $item->situacao }}</td>
                            <td>
                                <button type="button" class="btn-editar"
                                    onclick="abrirModalEditar({{ $item->id_estoque }}, {{ $item->quantidade_disponivel }}, {{ $item->quantidade_minima }}, '{{ $item->localizacao }}')">
                                    Editar
                                </button>
                                <form action="{{ route('estoque.destroy', $item->id_estoque) }}" method="POST" onsubmit="return confirm('Remover este item do estoque?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-excluir">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Nenhum equipamento registrado no estoque ainda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <!-- HISTÓRICO DE MOVIMENTAÇÃO EM ESTOQUE -->
        <section class="panel-card">
            <header class="panel-header">
                <h2>Histórico de movimentação em estoque</h2>
            </header>

            <table>
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Tipo de movimentação</th>
                        <th>Equipamento</th>
                        <th>Quantidade</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($historico as $mov)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($mov->data_movimentacao)->format('d/m/Y') }}</td>
                            <td>{{ $mov->tipo_movimentacao }}</td>
                            <td>{{ $mov->epi->nome ?? 'EPI #' . $mov->idEpi }}</td>
                            <td>{{ $mov->quantidade }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Nenhuma movimentação registrada ainda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>