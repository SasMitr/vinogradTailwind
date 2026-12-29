@foreach($products as $product)
    @include('admin.shop.product.partials._row', ['product' => $product])
@endforeach
