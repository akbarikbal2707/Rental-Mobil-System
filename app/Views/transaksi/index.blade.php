<td>
    @if($item->status == 'Disewa')
        <a href="{{ route('pembayaran.create', $item->id) }}" 
           class="btn btn-sm btn-primary">
            Bayar
        </a>
    @else
        -
    @endif
</td>