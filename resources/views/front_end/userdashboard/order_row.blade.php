@foreach($orders as $order)
<tr>
    <td><span class="table-list-code">#{{ $order->order_number }}</span></td>
    <td>{{ $order->created_at->format('d M, Y') }}</td>
    <td>AED {{ number_format($order->grand_total, 2) }}</td>
    <td>
       
      {!!order_status($order->status)!!}
    </td>
    <td>
    <a href="{{ route('order.detail', ['order_number'=>$order->order_number]) }}" class="btn btn-secondary btn-sm rounded-2" title="Details">
            <i class="far fa-eye"></i>
        </a>
    </td>
</tr>
@endforeach
