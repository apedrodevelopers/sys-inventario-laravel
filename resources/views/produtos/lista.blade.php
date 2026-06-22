@extends('layouts.base')

@section('conteudo')

<div class="topbar">
  <div>
    <h1>Produtos</h1>
    <p>Gerir produtos do inventário. </p>
  </div>
  <a href="../login.html" class="logout-btn">Sair</a>
</div>

<div class="content">

  <!-- Flash: visível quando $_SESSION['sucesso'] ou $_SESSION['erro'] estiverem definidos -->
  <!-- <div class="flash flash-success">✓ Produto criado com sucesso.</div> -->
  <!-- <div class="flash flash-error">✗ Erro ao apagar o produto.</div> -->

  <!-- Filtros: action="/produtos" method="GET" → ProdutoController@index -->
  <form action="#" method="GET" class="toolbar">
    <div class="search-wrap">
      <input class="search-input" type="text" name="pesquisa" placeholder="Pesquisar por nome…" value="" />
      <select class="filter-select" name="categoria_id">
        <option value="">Todas as categorias</option>
        <!-- foreach ($categorias as $c) -->
        <option value="1">Periféricos</option>
        <option value="2">Cabos</option>
        <option value="3">Armazenamento</option>
        <option value="4">Monitores</option>
        <option value="5">Redes</option>
        <option value="6">Energia</option>
        <!-- endforeach -->
      </select>
      <button class="btn-search" type="submit">
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
          <circle cx="6" cy="6" r="4.5" stroke="currentColor" stroke-width="1.5" />
          <path d="M10 10l2.5 2.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
        </svg>
        Pesquisar
      </button>
    </div>
    <!-- href="/produtos/novo" → ProdutoController@create -->
    <a href="/produtos/create" class="btn-primary">
      <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
        <path d="M6.5 1v11M1 6.5h11" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
      </svg>
      Novo produto
    </a>
  </form>

  <div class="table-card">
    <div class="table-header">
      <h2>Lista de produtos</h2>
      <span></span>
    </div>
    <table>
      <thead>
        <tr>
          <th>Nome</th>
          <th>Categoria</th>
          <th>Preço</th>
          <th>Stock</th>
          <th>Estado</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <!-- foreach ($produtos as $p) -->
        @foreach($produtos as $p)
        <tr>
          <td> {{ $p['nome'] }} </td>
          <td class="muted">Monitores</td>
          <td class="muted">45.000,00 Kz</td>
          <td><span class="stock-num">15</span></td>
          <td><span class="badge badge-ok">OK</span></td>
          <td>
            <div class="actions">

              <a href="/produtos/{{ $p['id'] }}/edit" class="btn-icon" title="Editar">
                <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                  <path d="M9 2l2 2-7 7H2V9l7-7z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round" />
                </svg>
              </a>

              <a href="/produtos/{{ $p['id'] }}/delete" class="btn-icon danger" title="Apagar">
                <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                  <path d="M2 3.5h9M5 3.5V2h3v1.5M5.5 6v4M7.5 6v4M3 3.5l.75 7.5h5.5L10 3.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </a>
            </div>
          </td>
        </tr>
        @endforeach

        <!-- <tr>
          <td>Monitor 24"</td>
          <td class="muted">Monitores</td>
          <td class="muted">45.000,00 Kz</td>
          <td><span class="stock-num">15</span></td>
          <td><span class="badge badge-ok">OK</span></td>
          <td>
            <div class="actions">
              
              <a href="formulario.html" class="btn-icon" title="Editar">
                <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                  <path d="M9 2l2 2-7 7H2V9l7-7z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round" />
                </svg>
              </a>
              
              <a href="apagar.html" class="btn-icon danger" title="Apagar">
                <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                  <path d="M2 3.5h9M5 3.5V2h3v1.5M5.5 6v4M7.5 6v4M3 3.5l.75 7.5h5.5L10 3.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </a>
            </div>
          </td>
        </tr> -->
        <!-- <tr class="stock-low">
          <td>Cabo HDMI 2m</td>
          <td class="muted">Cabos</td>
          <td class="muted">2.500,00 Kz</td>
          <td><span class="stock-num low">2</span></td>
          <td><span class="badge badge-alerta">Alerta</span></td>
          <td>
            <div class="actions">
              <a href="formulario.html" class="btn-icon" title="Editar">
                <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                  <path d="M9 2l2 2-7 7H2V9l7-7z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round" />
                </svg>
              </a>
              <a href="apagar.html" class="btn-icon danger" title="Apagar">
                <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                  <path d="M2 3.5h9M5 3.5V2h3v1.5M5.5 6v4M7.5 6v4M3 3.5l.75 7.5h5.5L10 3.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </a>
            </div>
          </td>
        </tr>
        <tr>
          <td>Teclado USB</td>
          <td class="muted">Periféricos</td>
          <td class="muted">8.000,00 Kz</td>
          <td><span class="stock-num">20</span></td>
          <td><span class="badge badge-ok">OK</span></td>
          <td>
            <div class="actions">
              <a href="formulario.html" class="btn-icon" title="Editar">
                <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                  <path d="M9 2l2 2-7 7H2V9l7-7z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round" />
                </svg>
              </a>
              <a href="apagar.html" class="btn-icon danger" title="Apagar">
                <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                  <path d="M2 3.5h9M5 3.5V2h3v1.5M5.5 6v4M7.5 6v4M3 3.5l.75 7.5h5.5L10 3.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </a>
            </div>
          </td>
        </tr>
        <tr class="stock-low">
          <td>Pen Drive 32GB</td>
          <td class="muted">Armazenamento</td>
          <td class="muted">3.200,00 Kz</td>
          <td><span class="stock-num low">0</span></td>
          <td><span class="badge badge-alerta">Alerta</span></td>
          <td>
            <div class="actions">
              <a href="formulario.html" class="btn-icon" title="Editar">
                <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                  <path d="M9 2l2 2-7 7H2V9l7-7z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round" />
                </svg>
              </a>
              <a href="apagar.html" class="btn-icon danger" title="Apagar">
                <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                  <path d="M2 3.5h9M5 3.5V2h3v1.5M5.5 6v4M7.5 6v4M3 3.5l.75 7.5h5.5L10 3.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </a>
            </div>
          </td>
        </tr>
        <tr>
          <td>Rato sem fio</td>
          <td class="muted">Periféricos</td>
          <td class="muted">7.500,00 Kz</td>
          <td><span class="stock-num">12</span></td>
          <td><span class="badge badge-ok">OK</span></td>
          <td>
            <div class="actions">
              <a href="formulario.html" class="btn-icon" title="Editar">
                <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                  <path d="M9 2l2 2-7 7H2V9l7-7z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round" />
                </svg>
              </a>
              <a href="apagar.html" class="btn-icon danger" title="Apagar">
                <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                  <path d="M2 3.5h9M5 3.5V2h3v1.5M5.5 6v4M7.5 6v4M3 3.5l.75 7.5h5.5L10 3.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </a>
            </div>
          </td>
        </tr> -->
        <!-- endforeach -->
      </tbody>
    </table>
  </div>

</div>
@endsection