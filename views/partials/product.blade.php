<tr>
    <td>
        @if ($product['ProductImage'])
            <img src="uploads/{{ $product['ProductImage'] }}"
                 alt="{{ $product['ProductName'] }}" width="80">
        @endif
    </td>
    <td>{{ $product['ProductName'] }}</td>
    <td>Rs {{ number_format($product['Price'], 2) }}</td>
</tr>
