<div style="display:grid;gap:1rem">
    @include('buyer.assignments',['assignments'=>$product->assignments()->with(['member','tier','submissions'])->latest('id')->get()])
    @include('buyer.history',['history'=>\App\Models\Buyer\Activity::where('product_id',$product->id)->latest('id')->get()])
</div>
