<div class="d-flex gap-1 justify-content-center">
    @if(isset($orderType) && $orderType === 'enrollment')
        <a href="{{ route('admin.orders.show', $order->id) }}?type=enrollment" class="btn btn-sm btn-info" title="View Details">
            <i class="ri-eye-line"></i>
        </a>
    @else
        <a href="{{ route('admin.orders.show', $order->id) }}?type=purchase" class="btn btn-sm btn-info" title="View Details">
            <i class="ri-eye-line"></i>
        </a>
    @endif
</div>

