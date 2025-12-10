@extends('admin.layouts.edit.parts.index')

@section('content')
  <div class="css-admin-parts-wrapper">

    <div class="css-admin-parts-left-block">
      <div class="css-admin-parts-top-block">
        <strong>Верхний блок — 50% ширины страницы, max 800px</strong>
      </div>

      <div class="css-admin-parts-preview-row" aria-label="Пять блоков">
        <div class="css-admin-parts-cell">1</div>
        <div class="css-admin-parts-cell">2</div>
        <div class="css-admin-parts-cell">3</div>
        <div class="css-admin-parts-cell">4</div>
        <div class="css-admin-parts-cell">5</div>
      </div>
    </div>

    <div id="app" class="css-admin-parts-right-block"></div>

  </div>
@endsection
