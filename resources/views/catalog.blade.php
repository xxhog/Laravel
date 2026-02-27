@extends('layouts.app')

@section('content')

<div class="container py-4">

<h2 class="mb-4">Каталог</h2>


<form method="GET" class="row mb-4">

<div class="col-md-4">
<input
type="text"
name="search"
value="{{ request('search') }}"
class="form-control"
placeholder="Поиск">
</div>


<div class="col-md-3">

<select name="category" class="form-control">

<option value="">Все категории</option>

@foreach($categories as $category)

<option
value="{{ $category->id }}"
@if(request('category')==$category->id) selected @endif>

{{ $category->name }}

</option>

@endforeach

</select>

</div>


<div class="col-md-3">

<select name="sort" class="form-control">

<option value="">Без сортировки</option>

<option value="price_asc">
Цена ↑
</option>

<option value="price_desc">
Цена ↓
</option>

</select>

</div>


<div class="col-md-2">

<button class="btn btn-primary w-100">

Найти

</button>

</div>

</form>


<div class="row">

@foreach($products as $product)

<div class="col-md-4 mb-4">

<div class="card h-100">

<img
src="{{ $product->image ?? 'https://via.placeholder.com/300x200' }}"
class="card-img-top">

<div class="card-body">

<h5>

{{ $product->name }}

</h5>

<p>

{{ $product->price }} ₽

</p>

</div>

</div>

</div>

@endforeach

</div>


<div class="mt-4">

{{ $products->links() }}

</div>

</div>

@endsection